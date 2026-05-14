<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Socialite;
use Auth;
use Exception;
use App\Models\User;

class LinkedinController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToLinkedIn()  
    {
        return Socialite::driver('linkedin')->redirect();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleLinkedInCallback()
    {
        try {
            
            $user = Socialite::driver('linkedin')->stateless()->user();
         
            $finduser = User::where('provider_id', $user->id)->first();
         
            if($finduser){
         
                Auth::login($finduser);
       
                 return redirect('users-profile');
         
            }else{
                $newUser = User::updateOrCreate(['email' => $user->email],[
                        'name' => $user->name,
                        'provider' => 'linkedin',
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
