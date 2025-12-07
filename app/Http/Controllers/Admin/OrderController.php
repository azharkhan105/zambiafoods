<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use App\Models\OrderModel;
use App\Models\OrderDetailsModel;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\PackingModel;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pageTitle  = 'All Orders';
        return view('admin.order.list', compact('pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');

        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = OrderModel::select('count(*) as allcount')->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')->whereBetween('orders.order_date', [$from_date, $to_date])->count();
        
        $totalRecordswithFilter = OrderModel::select('count(*) as allcount')->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')->where('customers.name', 'like', '%' .$searchValue . '%')->whereBetween('orders.order_date', [$from_date, $to_date])->count();

        // Fetch records
        $records = OrderModel::where('customers.name', 'like', '%' .$searchValue . '%')
                ->whereBetween('orders.order_date', [$from_date, $to_date])      
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                ->select('orders.*', 'customers.name as customer_name','customers.email','customers.mobile')
                ->orderBy('orders.id','desc')
                ->skip($start)
                ->take($rowperpage)
                ->get();
        $data_arr = array();
        $i=1;
        if(count($records)>0){
            foreach($records as $record){
                $id = $record->id;
                $data_arr[] = array(
                    "encrypted_id"  => $record['id'],
                    "id"            => $i+$start,
                    "customer_name" => ucwords($record->customer_name),
                    "customer_email" => $record->email,
                    "customer_mobile" => $record->mobile,
                    "order_date"    => date('d-m-Y', strtotime($record->order_date)),
                    "total_amount"  => '&#8377;'.$record->total_amount,
                    "discount"      => '&#8377;'.$record->discount,
                    "final_amount"  => '&#8377;'.$record->final_amount
                );
                $i++;
            }
        }

        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function details($id){
        $pageTitle  = 'Orders Details';
        $orders = OrderModel::select('orders.*','order_details.id as order_details_id','order_details.price as order_price','order_details.quantity', 'customers.name as customer_name','customers.email','customers.mobile','customers.address', 'products.name as product_name','products.amount as product_price', 'packing.size as packing_style')
                ->leftJoin('order_details', 'order_details.order_id', '=', 'orders.id')
                ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
                ->leftJoin('packing', 'packing.id', '=', 'order_details.packing_id')         
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                ->where('orders.id', $id)
                ->orderBy('orders.id','desc')
                ->get();
        return view('admin.order.details', compact('pageTitle','orders'));
    }

    // public function generate_invoice($id){
    //     $pageTitle  = 'Generate Invoice';
    //     $orders = OrderModel::select('orders.*','order_details.quantity', 'customers.name as customer_name','customers.email','customers.mobile','customers.address', 'products.name as product_name','products.amount as product_price', 'packing.size as packing_style')
    //     ->leftJoin('order_details', 'order_details.order_id', '=', 'orders.id')
    //     ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
    //     ->leftJoin('packing', 'packing.id', '=', 'order_details.packing_id')         
    //     ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
    //     ->where('orders.id', $id)
    //     ->orderBy('orders.id','desc')
    //     ->get()->toArray();
    //     //return view('admin.order.order_invoice', compact("orders"));
    //     $pdf = PDF::loadView('admin.order.order_invoice', compact('orders', 'pageTitle'));
    //     // (Optional) Setup the paper size and orientation
    //     $pdf->set_option('isRemoteEnabled', TRUE);
    //     // $pdf->setPaper('A4', 'landscape');
    //     // $pdf->setPaper('A5', 'portrait');
    //     $pdf->setPaper([0, 0, 420, 595], 'portrait');
    //     // Render the HTML as PDF
    //     $pdf->render();
    //     return $pdf->download('invoice.pdf');
    // }
    
    public function generate_invoice($id){
        $pageTitle  = 'Generate Invoice';
        $orders = OrderModel::select(
                'orders.*',
                'order_details.quantity',
                'order_details.price as order_price',
                'customers.name as customer_name',
                'customers.email',
                'customers.mobile',
                'customers.address', 
                'products.name as product_name',
                'products.amount as product_price', 
                'packing.size as packing_style'
            )
            ->leftJoin('order_details', 'order_details.order_id', '=', 'orders.id')
            ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
            ->leftJoin('packing', 'packing.id', '=', 'order_details.packing_id')         
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->where('orders.id', $id)
            ->orderBy('orders.id','desc')
            ->get()
            ->toArray();
        //echo "<pre>";print_r($orders); exit;
        // Load the view into PDF
        $pdf = PDF::loadView('admin.order.order_invoice', compact('orders', 'pageTitle'));
        
        // Fix Paper Size for A5
        $pdf->set_option('isRemoteEnabled', TRUE);
        $pdf->setPaper([0, 0, 520, 750], 'portrait'); // A5 size in points
    
        return $pdf->download('invoice.pdf');
    }


    public function addDiscount(Request $request, $id){
        $OrderData = OrderModel::find($id);
        $update_order = [
            'discount'    => $request->discount,
            'old_balance' => $request->old_balance,
            'final_amount'=> ($OrderData->total_amount+$request->old_balance)-$request->discount,
        ];
        OrderModel::where('id',$id)->update($update_order);
        return redirect('admin/orders/details/'.$id)->with('success', 'Discount added successfully.');
    }

    public function updateStatus(Request $request){
        $status = $request->status;
        $order_id = $request->order_id;
        if($status!='' && !empty($order_id)){
            OrderModel::where('id',$order_id)->update(['status'=>$status]);
            $data = [
                'status' => 'Success',
                'msg'    => 'Order Status Changed Successfully'
            ];
        }else{
            $data = [
                'status' => 'Error',
                'msg'    => 'Something went wrong'
            ];
        }
        echo json_encode($data);
    }
    
    public function deleteItem(Request $request){
        $total_amount = 0;
        $final_amount = 0;
        
        $order_details = OrderDetailsModel::find($request->item_id);
        $order_details->delete();
        
        $order_data = OrderDetailsModel::where(['order_id'=>$request->order_id])->get()->toArray();
        if(count($order_data)>0){
            foreach($order_data as $order){
                $total_amount = $total_amount+($order['price']*$order['quantity']);   
            }
        }
        
        $update_order = [
            'total_amount'=> $total_amount,
            'discount'    => 00.00,
            'old_balance' => 00.00,
            'final_amount'=> $total_amount,
        ];
        OrderModel::where(['id'=>$request->order_id])->update($update_order);
        
        $data = [
            'status' => 'Success',
            'msg'    => 'Order Item Deleted Successfully'
        ];
        echo json_encode($data);
    }
    
    public function update_quantity(Request $request){
        $total_amount = 0;
        $final_amount = 0;
        $order_details = OrderDetailsModel::where(['id'=>$request->order_detail_id])->first();
        if(!empty($order_details)){
            
            $order_details_update['quantity'] =  $request->quantity;
            OrderDetailsModel::where(['id'=>$request->order_detail_id])->update($order_details_update);

            $order_data = OrderDetailsModel::where(['order_id'=>$order_details['order_id']])->get()->toArray();
            
            if(count($order_data)>0){
                foreach($order_data as $order){
                    $total_amount = $total_amount+($order['price']*$order['quantity']);   
                }
            }
        
            $update_order = [
                'total_amount'=> $total_amount,
                'discount'    => 00.00,
                'old_balance' => 00.00,
                'final_amount'=> $total_amount,
            ];
            OrderModel::where(['id'=>$order_details['order_id']])->update($update_order);
            $data = [
                'status' => 'Success',
                'msg'    => 'Order Item Quantity Updated Successfully'
            ];
        }else{
            $data = [
                'status' => 'Error',
                'msg'    => 'Record not found'
            ];
        }
        echo json_encode($data);
    }
}
