<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\CustomerModel;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pageTitle  = 'All Customers';
        return view('admin.customer.list', compact('pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle  = 'Add Customers';
        return view('admin.customer.add', compact('pageTitle'));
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
            'name'     => 'required',
            'mobile'   => 'required|min:7|max:20',
            'password' => 'required|min:6',
            'cpassword'=> 'required|min:6|same:password',
            'email'    => 'required|email|unique:customers,email',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }else{
            $customer_data = [
                'name'      => $request->name,
                'mobile'    => $request->mobile,
                'password'  => bcrypt($request->password),
                'email'     => $request->email,
                'address'   => $request->address,
                'gender'    => $request->gender,
                'gst_number'=> $request->gst_number,
            ];

            if ($request->hasFile('profile')) {
                $image  = $request->file('profile');
                $name = Str::slug(md5(time())).'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/profile');
                $imagePath = $destinationPath. "/". $name;
                $image->move($destinationPath, $name);
                $customer_data['image_url'] = 'uploads/profile/'.$name;
            }
            CustomerModel::create($customer_data);
            return redirect('admin/customers')->with('success', 'Customer created successfully.');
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
        $totalRecords = CustomerModel::select('count(*) as allcount')->count();
        $totalRecordswithFilter = CustomerModel::select('count(*) as allcount')->where('name', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        $records = CustomerModel::orderBy($columnName,$columnSortOrder)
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
                    "email"         => $record->email, 
                    "mobile"        => $record->mobile, 
                    "gender"        => ucwords($record->gender), 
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
        $pageTitle  = 'Edit Customers';
        $customer = CustomerModel::select('*')->where('id', $id)->first();
        return view('admin.customer.edit', compact('pageTitle', 'customer'));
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
        $customer = CustomerModel::find($id);
        $validator = Validator::make($request->all(), [
            'name'     => 'required',
            'mobile'   => 'required|min:7|max:20',
            'email'    => 'required|email|unique:customers,email,'.$id
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }else{
            $customer_data = [
                'name'      => $request->name,
                'mobile'    => $request->mobile,
                'email'     => $request->email,
                'address'   => $request->address,
                'gender'    => $request->gender,
                'gst_number'=> $request->gst_number,
            ];

            if(!empty($request->password)){
                $customer_data['password']  = bcrypt($request->password);
            }
            
            if ($request->hasFile('profile')) {
                $image  = $request->file('profile');
                $name = Str::slug(md5(time())).'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/profile');
                $imagePath = $destinationPath. "/". $name;
                $image->move($destinationPath, $name);
                $image_path = 'public/'.$customer['image_url'];
                if(file_exists($image_path)){
                    unlink($image_path);
                }
                $customer_data['image_url'] = 'uploads/profile/'.$name;

            }
            CustomerModel::where('id',$id)->update($customer_data);
            return redirect('admin/customers')->with('success', 'Customer updated successfully.');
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
        $customer = CustomerModel::find($id);
        $image_path = 'public/'.$customer['image_url'];
        if(file_exists($image_path)){
            unlink($image_path);
        }
        $customer->delete();
        return redirect('admin/customers')->with('success', 'Customer deleted successfully.');
    }
}
