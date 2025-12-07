<?php
namespace App\Http\Controllers\Admin\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller {

    public function index() {
        return view('admin.auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $email = $request->post('email');
        $password = $request->post('password');

        if(\Auth::attempt(['email' => $email, 'password' => $password, 'status'=>2])){
            return redirect('admin/dashboard');
        }
        return redirect('admin/login')->withError('Login details are not valid.');
    }

    public function logout(){
        \Session::flush();
        \Auth::logout();

        return redirect('admin/login');
    }
}