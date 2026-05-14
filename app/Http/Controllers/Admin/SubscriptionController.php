<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Subscription;
use Stripe\StripeClient;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('admin.subscriptions.index');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSubscriptions(Request $request){
        $subscriptions = Subscription::with(['user','plan']); 
        $subscriptions = $subscriptions->select(\DB::raw(with(new Subscription)->getTable().'.*'))->groupBy('id');
        return DataTables::of($subscriptions)
            ->editColumn('user.first_name', function ($subscription) {
                return isset($subscription->user)?$subscription->user->first_name:'';
            })
            ->editColumn('user.email', function ($subscription) {
                return isset($subscription->user)?$subscription->user->email:'';
            })
            ->editColumn('plan.name', function ($subscription) {
                return isset($subscription->plan)?$subscription->plan->name:'';
            })

            ->editColumn('status', function ($subscription) {
                 if($subscription->is_active == TRUE ){
                  return $status = '<span class="bg-success rounded text-center text-white mb-0 px-1">'.__('website.common.active').'</span>'; 
                 }else{
                  return $status = '<span class="bg-danger rounded text-center text-white mb-0 px-1">'.__('website.common.inactive').'</span>';
                 }

            })


            ->editColumn('is_active', function ($subscription) {
                if($subscription->is_active == TRUE )
                {
                    return "<a onclick=\"return confirm('".__('messages.confirm_delete')."')\" href='".route('admin.subscriptions.status',$subscription->id)."'><span class='bg-danger rounded text-center text-white mb-0 px-1'>".__('buttons.unsubscribe')."</span></a>";
                }
            })

            ->rawColumns(['is_active','status'])
            ->make(true);
    }




    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }



    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, $id){

      $subscription = Subscription::where('is_active',1)->where(['id'=>$id])->first();
        if (isset($subscription->subscription_id) && $subscription->subscription_id!="" && $subscription->is_active) {
            try {
                  // $stripe = new StripeClient(config('stripe.SECRET_KEY'));
                  $stripe = new StripeClient(getSetting('stripe_secret_key'));
                  $cancel = $stripe->subscriptions->cancel($subscription->subscription_id,[]);

                   if($cancel->status=="canceled") {
                      $subscription->update(['is_active'=>FALSE]); 
                   }

             } catch (\Exception $e) {

              
             }
        }

        $request->session()->flash('success', __('messages.plan_unsubscribe'));
        return redirect()->route('admin.subscriptions.index');

    }




    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


}
