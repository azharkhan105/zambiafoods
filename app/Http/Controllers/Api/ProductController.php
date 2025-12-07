<?php

namespace App\Http\Controllers\Api;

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
    // public function index(Request $request)
    // {
    //     if(isset($request->per_page) && !empty($request->per_page) && ctype_digit($request->per_page)){
    //         $per_page = $request->per_page;
    //     }else{
    //         $per_page = 10;
    //     }

    //     $product = ProductModel::orderBy('id','DESC')
    //             ->select('id', 'name', 'amount', 'description')
    //             ->selectRaw("DATE_FORMAT(products.created_at, '%d-%m-%Y') as created_date")
    //             ->selectRaw("DATE_FORMAT(products.updated_at, '%d-%m-%Y') as updated_date")
    //             ->selectRaw("CASE WHEN products.image_url != '' THEN  image_url ELSE 'uploads/products/default.jpeg' END AS image_url")
    //             ->where('products.status', 1)
    //             ->paginate($per_page)->toArray();

    //     if(count($product['data'])>0){
    //         return response()->json(['status'=>'success','products' => $product]);
    //     }else{
    //         return response()->json(['status'=>'error','msg' => 'No records found']);
    //     }
    // }
    
    public function index(Request $request)
    {
        $per_page = isset($request->per_page) && !empty($request->per_page) && ctype_digit($request->per_page)
            ? $request->per_page
            : 10;
        $per_page = 100;
        $query = ProductModel::orderBy('id', 'DESC')
            ->select('products.id', 'products.name', 'products.amount', 'products.description', 'packing.size as product_size')
            ->selectRaw("DATE_FORMAT(products.created_at, '%d-%m-%Y') as created_date")
            ->selectRaw("DATE_FORMAT(products.updated_at, '%d-%m-%Y') as updated_date")
            ->selectRaw("CASE WHEN products.image_url != '' THEN image_url ELSE 'uploads/products/default.jpeg' END AS image_url")
            ->join('product_packing', 'products.id', '=', 'product_packing.product_id')
            ->join('packing', 'packing.id', '=', 'product_packing.packing_id')
            ->where('products.status', 1);
    
        // Apply search filter
        if (!empty($request->search)) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'LIKE', "%{$search}%")
                  ->orWhere('products.description', 'LIKE', "%{$search}%");
            });
        }
    
        $products = $query->paginate($per_page)->toArray();
    
        if (count($products['data']) > 0) {
            return response()->json(['status' => 'success', 'products' => $products]);
        } else {
            return response()->json(['status' => 'error', 'msg' => 'No records found']);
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
        $product = ProductModel::where('id', $request->id)
                    ->where('products.status', 1)
                    ->select('id', 'name', 'amount', 'description')
                    ->selectRaw("DATE_FORMAT(products.created_at, '%d-%m-%Y') as created_date")
                    ->selectRaw("DATE_FORMAT(products.updated_at, '%d-%m-%Y') as updated_date")
                    ->selectRaw("CASE WHEN products.image_url != '' THEN  image_url ELSE 'uploads/products/default.jpeg' END AS image_url")
                    ->get()->toArray();

        $packing = PackingProductModel::where('product_packing.product_id', $request->id) 
                ->join('packing', 'packing.id', '=', 'product_packing.packing_id')
                ->select('packing.id', 'packing.size')
                ->selectRaw("DATE_FORMAT(packing.created_at, '%d-%m-%Y') as created_date")
                ->selectRaw("DATE_FORMAT(packing.updated_at, '%d-%m-%Y') as updated_date")
                ->orderBy('packing.id','desc')
                ->get();
        if(count($product)>0){

            $data = [
                'status'=>'success',
                'product' => $product,
                'packing' => $packing
            ];
            return response()->json($data);
        }else{
            return response()->json(['status'=>'error','msg' => 'No records found']);
        }
    }

    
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
