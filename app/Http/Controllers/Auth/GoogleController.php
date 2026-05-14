<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Socialite;
use Auth;
use Exception;
use App\Models\User;

class GoogleController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
      
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleGoogleCallback()
    {
        try {
    
            $user = Socialite::driver('google')->user();
            $finduser = User::where('provider_id', $user->id)->first();
     
            if($finduser){
     
                Auth::login($finduser);
    
                return redirect('users-profile');
     
            }else{

                $is_exist = User::where(['email'=>$user->email])->first();
                if($is_exist){
                    $is_exist->update(['provider_id'=>$user->id]);
                    Auth::login($is_exist);
                }else{
                    $newUser = User::create([
                        'first_name' => $user->name,
                        'email' => $user->email,
                        'provider' => 'google',
                        'provider_id'=> $user->id,
                        'password' =>Hash::make('password'), 
                        'email_verified_at'=>date("Y-m-d H:i:s")
                    ]);

                    $newUser->assignRole(config('constants.ROLE_TYPE_USER_ID'));
                    Auth::login($newUser);
                }
                
                return redirect('users-profile');
            }
    
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
