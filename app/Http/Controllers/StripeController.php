<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth;
use Session;
use Stripe\StripeClient;
use App\Stripe\Traits\HasStripeProduct;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionNotification;

class StripeController extends Controller
{
   use HasStripeProduct;
   

   public function subcribe($planId){ 
       
       $plan = Plan::findOrFail($planId);
       $user = auth()->user();
       $check_subscription = Subscription::where(['is_active'=>1,'user_id'=>$user->id])->first();
       if($check_subscription){
        request()->session()->flash('error', __('messages.active_membership_exists'));
        return  redirect()->back();
       }
       // if($plan->price=="0"){

       //  $this->cancel_previous_subscription($user);
       //  Subscription::create(['amount_total'=>$plan->price,'total_course_count'=>$plan->course_count,'available_course_count'=>$plan->course_count,'user_id'=>$user->id,'plan_id'=>$plan->id,'status'=>'complete','current_period_start'=>strtotime(now()),'current_period_end'=>strtotime(now()->addDays(($plan->type == 'year')?365:30))]);
       // //return view('frontend.membership.success');
       //   $stripe_connect_url = "https://connect.stripe.com/oauth/authorize?client_id=".config('services.stripe.client_id')."&scope=read_write&response_type=code";
       //  return view('frontend.membership.success',compact('stripe_connect_url','user'));
       // }
       $checkout = $this->checkout($plan,$user->email);
       Session::put('plan',$plan);
       Session::put('checkout',$checkout);

       return redirect($checkout->url);

   }

   public function success(Request $request){
     // echo "success"; echo "</br>";
      $user = auth()->user();
      $user_id = $user->id??'';



      if (!empty(Session::get('checkout')) && !empty(Session::get('plan')) ) {
         
           $checkout = Session::get('checkout');
           $plan = Session::get('plan');

           // $stripe = new StripeClient(config('stripe.SECRET_KEY'));
           $stripe = new StripeClient(getSetting('stripe_secret_key'));

           $sessions= $stripe->checkout->sessions->retrieve($checkout->id,[]);

           $customer_id = $sessions->customer;
           $amount_total = $sessions->amount_total;
           $sub_id = $sessions->id;
           $status = $sessions->status;
           $expires_at = $sessions->expires_at;

            if( isset($sessions->payment_status) && $sessions->payment_status=='paid') {

                 
               $this->cancel_previous_subscription($user);

               $subscription =  $stripe->subscriptions->retrieve($sessions->subscription, []);

               Subscription::create(['user_id'=>$user_id,'plan_id'=>$plan->id,'total_course_count'=>$plan->course_count,'available_course_count'=>$plan->course_count,'customer_id'=>$customer_id,'subscription_id'=>$subscription->id,'amount_total'=>$amount_total,'sub_id'=>$sub_id,'status'=>$status,'current_period_start'=>$subscription->current_period_start,'current_period_end'=>$subscription->current_period_end]);


               try{
                     Mail::to($user->email)->queue(new SubscriptionNotification($user,$plan,'subscription'));
                }catch(\Exception $e){

                }
            }

           // 
           
           // echo "<pre>";
           // print_r($subscription);
           // die;
           // 

        $stripe_connect_url = "https://connect.stripe.com/oauth/authorize?client_id=".config('services.stripe.client_id')."&scope=read_write&response_type=code";

         return view('frontend.membership.success',compact('stripe_connect_url','user'));

         // echo "<pre>"; print_r($sessions); die;
        }

        return view('frontend.membership.error');

        
   } 
 

   public function cancel(Request $request){
      return view('frontend.membership.cancel');
   } 



   private function cancel_previous_subscription($user){
        
        $subscription = Subscription::where('is_active',1)->where('user_id',$user->id)->orderBy('id','desc')->first(); 
        
        if (isset($subscription->subscription_id) && $subscription->subscription_id!="" && $subscription->is_active) {
            
            try {
           
              // $stripe = new StripeClient(config('stripe.SECRET_KEY'));
              $stripe = new StripeClient(getSetting('stripe_secret_key'));

               $cancel = $stripe->subscriptions->cancel($subscription->subscription_id,[]);

               if ($cancel->status=="canceled") {
                  $subscription->update(['is_active'=>FALSE]);
                  $user = auth()->user();
               }

         } catch (\Exception $e) {

          
         }
        }
        
    } 

    public function cancelSubscription(Request $request, $id){
        
        $user = auth()->user();
        $subscription = Subscription::where('is_active',1)->where(['user_id'=>$user->id,'id'=>$id])->orderBy('id','desc')->first(); 
        
        if (isset($subscription->subscription_id) && $subscription->subscription_id!="" && $subscription->is_active) {
            
            try {
               
                  // $stripe = new StripeClient(config('stripe.SECRET_KEY'));
                  $stripe = new StripeClient(getSetting('stripe_secret_key'));
                  
                  $cancel = $stripe->subscriptions->cancel($subscription->subscription_id,[]);

                   if ($cancel->status=="canceled") {
                      $subscription->update(['is_active'=>FALSE]);
                      
                   }

             } catch (\Exception $e) {

              
             }
        }

        $request->session()->flash('success', __('messages.plan_unsubscribe'));
        return  redirect()->back();
        
    } 






}
