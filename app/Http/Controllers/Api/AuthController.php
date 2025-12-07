<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\CustomerModel;

use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    public function __construct(){
        \Config::set('auth.defaults.guard', 'customers');
    }

    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 401);
        }

        // $email = $request->post('email');
        // $password = $request->post('password');
        // $customer = CustomerModel::where('email', $email)->first();
        $credentials = $request->only('email', 'password');
        $token = Auth::attempt($credentials);
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $accessToken = md5(bin2hex(random_bytes(16)) . env('JWT_SECRET'));
        $customer = Auth::user();
        CustomerModel::where('id',$customer->id)->update(['remember_token'=>$accessToken]);
        return response()->json([
            'status'=> 'success',
            'token' => $accessToken,
            'customer_name'  => $customer->name
        ]);
    }


    public function profile(Request $request){
        $token = $request->header('token');
        if(!empty($token)){
            $customer = CustomerModel::select('id', 'name', 'email', 'mobile', 'gender', 'address')
                ->where('remember_token', $token)
                ->selectRaw("DATE_FORMAT(created_at, '%d-%m-%Y') as created_date")
                ->selectRaw("DATE_FORMAT(updated_at, '%d-%m-%Y') as updated_date")
                ->selectRaw("CASE WHEN image_url != '' THEN  image_url ELSE 'uploads/profile/profile.jpeg' END AS image_url")
                ->first();
            if(!empty($customer)){
                return response()->json(['status'=>'success','data' => $customer]);
            }else{
                return response()->json(['status'=>'error','msg' => 'No records found']);
            }
        }else{
            return response()->json(['status'=>'error','msg' => 'The token is required']);
        }
    }
}
