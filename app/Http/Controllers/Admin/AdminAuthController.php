<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use Hash;
use Session;

class AdminAuthController extends Controller
{
    public function index() 
    { 
      $user = auth()->user();
        if($user){
            if($user->hasRole(config('constants.ROLE_TYPE_SUPERADMIN_ID'))){
                return redirect("admin/dashboard");
            }else{
                 return redirect("users-profile");
            }
        }
        
        return view('admin.auth.login');
    }  
      
    public function adminLogin(Request $request)
    {  
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
                $user = Auth::user();
            if($user->hasRole(config('constants.ROLE_TYPE_SUPERADMIN_ID'))){
                return redirect("admin/dashboard");
            }else{
                return redirect("users-profile");
            }
 
        }
  
        return redirect("admin/login")->withError('Login details are not valid');
    }

 
    public function logout() { 
        Session::flush();
        Auth::logout();
        return Redirect('admin/login');
       
    }

    public function admin(){
        return Redirect('admin/login');
    }
}