<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Models\OrderModel;
use App\Models\OrderDetailsModel;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\PackingModel;
use App\Models\PackingProductModel;

class OrderController extends Controller
{
    public function __construct(){
        \Config::set('auth.defaults.guard', 'customers');
    }

    public function index(Request $request)
    {
        $token = $request->header('token');
        if(!empty($token)){
            $customer = CustomerModel::select('*')->where('remember_token', $token)->first();
            if(!empty($customer)){
                if(isset($request->per_page) && !empty($request->per_page) && ctype_digit($request->per_page)){
                    $per_page = $request->per_page;
                }else{
                    $per_page = 7;
                }

                $orderLists = OrderModel::where('customers.id', $customer->id)     
                        ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                        ->leftJoin('order_details', 'order_details.order_id', '=', 'orders.id')
                        ->select('orders.id as order_id', 'orders.total_amount', 'orders.discount', 'orders.final_amount')
                        ->selectRaw("DATE_FORMAT(orders.order_date, '%d-%m-%Y') as created_date")
                        ->selectRaw("CASE WHEN orders.status = 1 THEN  'Completed' WHEN orders.status = 2 THEN  'Rejected' ELSE 'Pending' END AS status")
                        ->selectRaw("SUM(order_details.quantity) as total_quantity")
                        ->groupBy('orders.id')
                        ->orderBy('orders.id','desc')
                        ->paginate($per_page)
                        ->toArray();
                if(count($orderLists['data'])>0){
                    return response()->json(['status'=>'success','orders' => $orderLists]);
                }else{
                    return response()->json(['status'=>'error','msg' => 'No records found']);
                }
            }else{
                return response()->json(['status'=>'error','msg' => 'User not found']);
            }
        }else{
            return response()->json(['status'=>'error','msg' => 'The token is required']);
        }
    }

    public function order_place(Request $request)
    {
        $token = $request->header('token');
        $validator = Validator::make($request->all(), [
            'product' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 401);
        }

        if(!empty($token)){
            $customer = CustomerModel::select('*')->where('remember_token', $token)->first();
            if(!empty($customer)){
                $product_details = $request->product;
                $product_array = json_decode($product_details, true);
                if(count($product_array)>0){
                    $total_amount = 0;
                    foreach($product_array as $p_array){
                        $product_data = ProductModel::select('*')->where('id', $p_array['product_id'])->first()->toArray();
                        if(!empty($product_data)){
                            $total_amount = $total_amount+($product_data['amount']*$p_array['quantity']);
                        }
                    }
                    $order_creation = [
                        'customer_id' => $customer->id,
                        'order_date'  => date('Y-m-d', strtotime('+1 day')),
                        'total_amount'=> $total_amount,
                        'discount'    => '00.00',
                        'old_balance' => '00.00',
                        'final_amount'=> $total_amount
                    ];
                    $order = OrderModel::create($order_creation);

                    foreach ($product_array as $key => $p) {
                        $product_amount = ProductModel::select('amount')->where('id', $p['product_id'])->first();
                        $product_packing = PackingProductModel::select('packing_id')->where('product_id', $p['product_id'])->first();
                        //if(!empty($p['product_id']) && !empty($p['quantity'])){
                            $order_details = [
                                'order_id'   => $order->id,
                                'product_id' => $p['product_id'],
                                'quantity'   => $p['quantity'],
                                'packing_id' => $product_packing->packing_id,
                                'price' => $product_amount->amount
                            ];
                            OrderDetailsModel::create($order_details);
                        //}
                    }
                    return response()->json(['status'=>'success','msg' => 'Order Created successfully']);
                }else{
                    return response()->json(['status'=>'error','msg' => 'Please select product']);
                }
            }else{
                return response()->json(['status'=>'error','msg' => 'User not found']);
            }
        }else{
            return response()->json(['status'=>'error','msg' => 'The token is required']);
        }
    }


    public function show(Request $request)
    {
        $token = $request->header('token');
        if(!empty($token)){
            $customer = CustomerModel::select('*')->where('remember_token', $token)->first();
            if(!empty($customer)){
                $orders = OrderModel::select('orders.*','order_details.quantity', 'customers.name as customer_name','customers.email','customers.mobile','customers.address', 'products.id as product_id', 'products.name as product_name','products.amount as product_price', 'packing.size as packing_style')
                        ->leftJoin('order_details', 'order_details.order_id', '=', 'orders.id')
                        ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
                        ->leftJoin('packing', 'packing.id', '=', 'order_details.packing_id')         
                        ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                        ->where('orders.id', $request->id)
                        ->where('orders.customer_id', $customer->id)
                        ->orderBy('orders.id','desc')
                        ->get();
                if(count($orders)>0){
                    $order_details = [];
                    $order_products= [];
                    foreach($orders as $o){
                        $order_products['id']           = $o['product_id'];
                        $order_products['name']         = $o['product_name'];
                        $order_products['price']        = $o['product_price'];
                        $order_products['packing_style']= $o['packing_style'];
                        $order_products['quantity']     = $o['quantity'];

                        $order_details['order_id']            = $o['id'];
                        $order_details['customer_id']   = $o['customer_id'];
                        $order_details['customer_name'] = $o['customer_name'];
                        $order_details['email']         = $o['email'];
                        $order_details['mobile']        = $o['mobile'];
                        $order_details['address']       = $o['address'];
                        $order_details['total_amount']  = $o['total_amount'];
                        $order_details['discount']      = $o['discount'];
                        $order_details['final_amount']  = $o['final_amount'];
                        $order_details['status']        = ($o['status']==0)?'Pending':(($o['status']==1)?'Completed':'Rejected');
                        $order_details['created_at']    = date('d-m-Y', strtotime($o['order_date']));
                        $order_details['products'][]    = $order_products;
                    }

                    $data = [
                        'status'=>'success',
                        'data' => $order_details
                    ];
                    return response()->json($data);
                }else{
                    return response()->json(['status'=>'error','msg' => 'No records found']);
                }
            }else{
                return response()->json(['status'=>'error','msg' => 'User not found']);
            }
        }else{
            return response()->json(['status'=>'error','msg' => 'The token is required']);
        }
    }

    public function destroy($id)
    {
        //
    }
}
