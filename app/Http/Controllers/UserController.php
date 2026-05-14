<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\User;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class UserController extends Controller
{

 public function userLogout(){
      Auth::logout();
     return redirect('/');
  } 

 public function usersProfile(){
   $user_details = Auth::user();
   return view('frontend.users.user-profile',compact('user_details'));    
 }

 public function userUpdateProfile(Request $request){
       $user = Auth::user();
       $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            // 'designation' => 'required',
            'username' => 'required|unique:'.with(new user)->getTable().',username,'.$user->getKey(),
            'email' => 'required|unique:'.with(new user)->getTable().',email,'.$user->getKey(),
        ];

        $reset_password = $request->input('reset_password');
        if($reset_password==TRUE){
            $rules['old_password'] = 'required';
            $rules['password'] = 'required|confirmed';
        }

        $data = $request->all();
        $validator = Validator::make($data, $rules);

        if($validator->fails())
            return redirect()->back()->withErrors($validator)->withInput();

        if($reset_password==TRUE){
            if (!Hash::check($request->input('old_password'), $user->password)) { 
                $validator->errors()->add('old_password', __('global.messages.password_mismatch'));
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data['password'] = Hash::make($request->input('password'));
        }else{
            unset($data['password']);
        }
        if(!$user->slug){
            $data['slug'] = $request->username;
        }
        $user->update($data);
        if($request->hasFile('profile_picture')){
            $file = $request->file('profile_picture');
            $customname = time() . '.' . $file->getClientOriginalExtension();
            $user->addMedia($file)
                    ->usingFileName($customname)
                    ->toMediaCollection('profile_picture');
        }

        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('users-profile');

 }  

 public function updateUserSocialLink(Request $request){
      $user = Auth::user();
      // $rules = [
      //       'website_link' => 'required',
      //   ];

        $data = $request->all();
        // $validator = Validator::make($data, $rules);
        // if($validator->fails())
        // return redirect()->back()->withErrors($validator)->withInput();
        $user->update($data);
        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('users-profile');

 } 

  
}
