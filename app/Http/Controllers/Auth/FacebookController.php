<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Socialite;
use Auth;
use Exception;
use App\Models\User;

class FacebookController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }
           
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleFacebookCallback()
    {
        try {
        
            $user = Socialite::driver('facebook')->user();
         
            $finduser = User::where('provider_id', $user->id)->first();
         
            if($finduser){
         
                Auth::login($finduser);
       
                 return redirect('users-profile');
         
            }else{
                $newUser = User::updateOrCreate(['email' => $user->email],[
                        'name' => $user->name,
                        'provider' => 'facebook',
                        'provider_id'=> $user->id,
                        'password' => encrypt('password')
                    ]);

                $newUser->assignRole('user');
        
                Auth::login($newUser);
        
                 return redirect('users-profile');
            }
       
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
