<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\OAuth;
use Stripe\Account;
use Auth;

class SellerController extends Controller
{
    public function createAccount()
    {
        return $url = OAuth::authorizeUrl([
            'client_id' => config('services.stripe.client_id'),
            'scope' => 'read_write', // adjust scope based on your needs
        ]);
    
        return redirect()->to($url);


         //$url = 'https://connect.stripe.com/express/oauth/authorize?response_type=code&client_id=' . config('services.stripe.client_id') . '&scope=read_write';

       return $url = "https://connect.stripe.com/oauth/authorize?response_type=code&client_id=".config('services.stripe.client_id')."&scope=read_write";

        return redirect($url);
    }

    public function handleOAuthCallback(Request $request)
    {   
        $user = Auth::user();

        if($user){
            $code = $request->input('code');
            $stripe_secret = getSetting('stripe_secret_key')??'';
            Stripe::setApiKey($stripe_secret);

            try {
                $response = OAuth::token([
                    'grant_type' => 'authorization_code',
                    'code' => $code,
                ]);

            $connected_account_id = $response->stripe_user_id;
            $user->update(['stripe_account_id'=>$connected_account_id,'stripe_account_response'=>$response]);
            $request->session()->flash('success', __('messages.stripe_account_added'));

            } catch (\Stripe\Exception\InvalidRequestException $e) {
                // Handle invalid requests (e.g., invalid authorization code)
                $request->session()->flash('danger', __('messages.invalid_authorization_code').' '.$e->getMessage());
                //return response()->json(['error' => 'Invalid authorization code. Please try again.'.$e->getMessage()], 400);
            } catch (\Stripe\Exception\AuthenticationException $e) {
                // Handle authentication errors (e.g., invalid API keys)
                $request->session()->flash('danger', __('messages.auth_stripe_failed').' '.$e->getMessage());
               // return response()->json(['error' => 'Authentication with Stripe API failed.'.$e->getMessage()], 401);
            } catch (\Stripe\Exception\ApiConnectionException $e) {
                // Handle network errors
                $request->session()->flash('danger', __('messages.network_error').' '.$e->getMessage());
                //return response()->json(['error' => 'Network error. Please try again later.'.$e->getMessage()], 500);
            } catch (\Stripe\Exception\ApiErrorException $e) {
                // Handle generic Stripe API errors
                $request->session()->flash('danger', __('messages.stripe_api_error').' '.$e->getMessage());
                //return response()->json(['error' => 'An error occurred with the Stripe API.'.$e->getMessage()], 500);
            } catch (\Exception $e) {
                // Handle any other exceptions
                $request->session()->flash('danger', __('messages.unexpected_error').' '.$e->getMessage());
                //return response()->json(['error' => 'An unexpected error occurred. Please try again.'.$e->getMessage()], 500);
            }

            // Save this connected_account_id to your database associated with the seller

            return redirect()->route('user-memberships');

            //return response()->json(['connected_account_id' => $connected_account_id]);
        }else{
                $request->session()->flash('danger', __('global.messages.something_wrong'));
                return redirect()->route('user-memberships');
        }
        
    }
}
