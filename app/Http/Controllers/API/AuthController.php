<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Validator;
use Auth;
use File;

use App\Notifications\SendOTP;
use App\Models\User;
use App\Models\PasswordReset;

class AuthController extends Controller
{
    /** 
     * Register api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function index(Request $request){ 
        $validator = Validator::make($request->all(), [ 
            'first_name' => 'required', 
            'email' => 'required|email|unique:'.with(new User)->getTable().',email',
            'password' => 'required|confirmed'
        ]);

        if ($validator->fails()) { 
            return response()->json(['status'=>false,'message'=>$validator->errors()->first()]);            
        }
        $input = array_map('trim', $request->all());
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input); 
        if($user){
            $user->assignRole(config('constants.ROLE_TYPE_USER_ID'));
            $response['status'] = true; 
            $response['message'] = "You has been successful registered, please login with your email and password.";
            return response()->json($response);
        }else{
            return response()->json(['status'=>false,'message'=>__('messages.registration_failed')]);
        }
    }

    /** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 

    public function login(Request $request){        
        $rules =   ['email' => 'required', 
                    'password' => 'required'];
                    
        $messages = [];
        $validator = Validator::make($request->all(), $rules, $messages)->setAttributeNames(['email'=>'email or username']);        
        if ($validator->fails()) { 
            return response()->json(['status'=>false,'message'=>$validator->errors()->first()]);    
        }       

        $email = $request->input('email');
        $fieldType = filter_var($email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials= [$fieldType => $email, 'password'=>$request->get('password')];

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            if($user->hasRole(config('constants.ROLE_TYPE_SUPERADMIN_ID')))
                return response()->json(['status'=>false,'message'=>trans('auth.failed')]);

            if($user->is_active==false){
                return response()->json(['status'=>false,'message'=>trans('auth.noactive')]);
            }
            // For store access token of user
            $tokenResult = $user->createToken('Login Token');
            $token = $tokenResult->token;

            $response['status'] = true; 
            $response['message'] = "Logged in successful.";
            $response['user'] = $user->getUserDetail();
            $response['access_token'] = $tokenResult->accessToken;
            $response['token_type'] = 'Bearer';
            $response['expires_at'] = Carbon::parse(
                $tokenResult->token->expires_at
            )->toDateTimeString();
            return response()->json($response); 
        }else{
            return response()->json(['status'=>false,'message'=>trans('auth.failed')]); 
        }
    }

    /**
     * Logout user (Revoke the token)
     *
     * @return [string] message
     */
    public function logout(Request $request){
        $request->user()->token()->revoke();
        $response['status'] = true;  
        $response['message'] = "Successful logged out";
        return response()->json($response);
    }

    /** 
     * forgotPassword api 
     * 
     * @return \Illuminate\Http\Response 
    */ 

    public function forgotPassword(Request $request){        
        $rules =   ['email' => 'required'];
        $credentials= ['email' => $request->get('email')];
        
        $messages = [
            'email.required' => "The email field is required.",
        ];
        $validator = Validator::make($request->all(), $rules,$messages);
        
        if ($validator->fails()) { 
            return response()->json(['status'=>false,'message'=>$validator->errors()->first()]);    
        }

        $user=User::where($credentials)->first();

        if($user){
            PasswordReset::where('email', $user->email)->delete();
            $passwordReset = PasswordReset::create(
                [
                    'email' => $user->email,
                    'token' => Str::random(6)
                ]
            );

            if ($user && $passwordReset)
                $user->notify(
                    new SendOTP('forget_password', $passwordReset->token)
                );
            
            $response['status'] = true; 
            $response['response'] = array();
            $response['message'] = "We have sent a verification code on your email";
            return response()->json($response); 
        }else{
            return response()->json(['status'=>false,'message'=>__('messages.account_details_not_found')]);
        }
    }

    /** 
     * resetPassword api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function resetPassword(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'token' => 'required', 
            'password' => 'required|confirmed'
        ]);
        if ($validator->fails()) { 
            return response()->json(['status'=>false,'message'=>$validator->errors()->first()]);            
        }

        $user = User::where('email', $request->input('email'))->first();
        if (!$user)
            return response()->json([
                'status'=>false,
                'message' => 'We can\'t find a user with that e-mail address.'
            ]);

        $passwordReset = PasswordReset::where([
            ['token', $request->token],
            ['email', $request->email]
        ])->first();

        if (!$passwordReset)
            return response()->json([
                'status'=>false,
                'message' => 'This password reset token is invalid.'
            ]);

        $user->password = bcrypt($request->password);
        $user->save();
        $passwordReset->where('email', $passwordReset->email)->delete();

        $response['status'] = true;
        $response['message'] = "Update Password successful.";
        return response()->json($response); 
    }

    /**
     * update user
     *
     * @return [string] message
     */
    public function updateProfile(Request $request){
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'email' => 'required|email|unique:'.with(new User)->getTable().',email,'.$user->getKey(),
            'profile_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ]
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->first()]);
        }

        $data = $request->all();
        $user->update($data);

        if ($request->hasFile('profile_picture')){
            $file = $request->file('profile_picture');
            $customname = time() . '.' . $file->getClientOriginalExtension();
            $user->addMedia($file)
                    ->usingFileName($customname)
                    ->toMediaCollection('profile_picture');
        }

        $response['status'] = true;  
        $response['user'] = $user->getUserDetail();
        $response['message'] = "Profile updated Successful.";
        return response()->json($response);
    }
}
