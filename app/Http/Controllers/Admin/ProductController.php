<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\ProductModel;
use App\Models\PackingModel;
use App\Models\PackingProductModel;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pageTitle  = 'All Products';
        return view('admin.product.list', compact('pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle  = 'Add Products';
        $packings = PackingModel::select('id', 'size')->where('status', 1)->get();
        return view('admin.product.add', compact('pageTitle', 'packings'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'amount'        => 'required',
            'packing_id'    => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }else{
            $product_data = [
                'name'        => $request->name,
                'amount'      => $request->amount,
                'status'      => $request->status,
                'description' => $request->description
            ];

            if ($request->hasFile('productImage')) {
                $image  = $request->file('productImage');
                $name = Str::slug(md5(time())).'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/products');
                $imagePath = $destinationPath. "/". $name;
                $image->move($destinationPath, $name);
                $product_data['image_url'] = 'uploads/products/'.$name;
            }
            $product = ProductModel::create($product_data);

            if($request->packing_id!=''){
                //foreach($request->packing_id as $packing_id){
                $product_packing_data = [
                    'product_id' => $product->id,
                    'packing_id' => $request->packing_id
                ];
                PackingProductModel::create($product_packing_data);
                //}
            }
            return redirect('admin/products')->with('success', 'Product created successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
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
        $totalRecords = ProductModel::select('count(*) as allcount')->count();
        $totalRecordswithFilter = ProductModel::select('count(*) as allcount')->where('name', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        $records = ProductModel::orderBy($columnName,$columnSortOrder)
                ->select('*')->where('name', 'like', '%' .$searchValue . '%')
                ->skip($start)->take($rowperpage)->get();
        // dd($records);
        $data_arr = array();
        $i=1;
        if(count($records)>0){
            foreach($records as $record){
                $id = $record->id;
                $data_arr[] = array(
                    "encrypted_id"  => $record['id'],
                    "id"            => $i+$start,
                    "name"          => ucwords($record->name), 
                    "amount"        => $record->amount, 
                    "description"   => $record->description,  
                    "status"        => ($record->status==1)?'Active':'Inactive'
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
        $pageTitle = 'Edit Products';
        $product= ProductModel::select('products.*','product_packing.packing_id')
                ->leftJoin('product_packing', 'products.id', '=', 'product_packing.product_id')
                ->where('products.id', $id)->get()->toArray();
        $packing_id = array_column($product, 'packing_id');
        $packings = PackingModel::select('id', 'size')->where('status', 1)->get();
        // dd($packing_id);
        return view('admin.product.edit', compact('pageTitle', 'packings', 'product', 'packing_id'));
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
        $productbyId = ProductModel::find($id);
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'amount'        => 'required',
            'packing_id'    => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }else{
            $product_data = [
                'name'        => $request->name,
                'amount'      => $request->amount,
                'status'      => $request->status,
                'description' => $request->description
            ];

            if ($request->hasFile('productImage')) {
                $image  = $request->file('productImage');
                $name = Str::slug(md5(time())).'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/products');
                $imagePath = $destinationPath. "/". $name;
                $image->move($destinationPath, $name);
                $image_path = 'public/'.$productbyId['image_url'];
                if($productbyId['image_url']!=''){
                    unlink($image_path);
                }
                $product_data['image_url'] = 'uploads/products/'.$name;
            }
            ProductModel::where('id',$id)->update($product_data);

            if($request->packing_id!=''){
                DB::table('product_packing')->where('product_id', $id)->delete();
                //foreach($request->packing_id as $packing_id){
                    $product_packing_data = [
                        'product_id' => $id,
                        'packing_id' => $request->packing_id
                    ];
                    PackingProductModel::create($product_packing_data);
                //}
            }
            return redirect('admin/products')->with('success', 'Product updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = ProductModel::find($id);
        $image_path = 'public/'.$product['image_url'];
        if($product['image_url']!=''){
            unlink($image_path);
        }
        $product->delete();
        DB::table('product_packing')->where('product_id', $id)->delete();
        return redirect('admin/products')->with('success', 'Product deleted successfully.');
    }
}
