<?php

namespace App\Stripe\Traits;

use Stripe\Stripe;
use Stripe\StripeClient;

trait HasStripeProduct
{  
   /**
    * It generates the checkout url
    * @param App\Models\Plan $Plan
    * @method checkout
    */
    public function checkout($plan,$email=""){

    	if($plan->stripe_price_id!="" && $plan->stripe_price_id!=NULL){
    		 $data =[
	            'line_items' => [[
	              'price' =>$plan->stripe_price_id,
	              'quantity' => 1,
	            ]],
	            'customer_email' =>$email,
	            'mode' => 'subscription',
	            'success_url' => route('stripe.subcription.success'),
	            'cancel_url' =>route('stripe.subcription.cancel'),
	        ];

	  
	        // Stripe::setApiKey(config('stripe.SECRET_KEY'));
	        Stripe::setApiKey(getSetting('stripe_secret_key'));

	        $checkout_session = \Stripe\Checkout\Session::create($data);
	        
	        return $checkout_session;
    	}else{

    		 $request->session()->flash('danger','Something went wrong');
    		 return redirect()->back();
    	}
       
          
    }	
   /**
	* It creates the stripe prodcuts
	* @param App\Model\Plan $plan
	* @method syncStripeProduct
	*/
	public function syncStripeProduct($plan){

		// $stripe = new StripeClient(config('stripe.SECRET_KEY'));
		$stripe = new StripeClient(getSetting('stripe_secret_key'));

        // create the prodcut
        if ((is_null($plan->stripe_product_id) && is_null($plan->stripe_price_id)) || $plan->stripe_price_id=='' || $plan->stripe_product_id == '') {
        	
	        $product = $stripe->products->create([
	          'name' => $plan->name,
	          'description' => $plan->name,
	        ]);

	        $price = $stripe->prices->create([
		          'unit_amount' => $plan->price*100,
		          'currency' => config('stripe.CURRENCY'),
		          'recurring' => ['interval' => $plan->type],
		         // 'recurring'=>['interval'=>'day','interval_count'=>$plan->validity],
		          'product' => $product->id,
		    ]);

	        $plan->stripe_product_id = $product->id;
	        $plan->stripe_price_id = $price->id;

        }
        //update the prodcut
        else{
         
            $stripe->products->update(
			  $plan->stripe_product_id,
			  [
                'name' => $plan->name,
	            'description' => $plan->name,
			  ]
			);

			$price = $stripe->prices->retrieve($plan->stripe_price_id,[]);

			$unit_amount = $price->unit_amount;
			$plan_price = $plan->price;

            if ($plan_price > 0 && $unit_amount > 0 ) {
                $unit_amount = $unit_amount/100;
      
                if ($plan_price != $unit_amount) {
			        
			       // $price = $stripe->prices->update($plan->stripe_price_id,['active'=>false]);
                    
                    $price = $stripe->prices->create([
				          'unit_amount' => $plan->price*100,
				          'currency' => config('stripe.CURRENCY'),
				          'recurring' => ['interval' => $plan->type],
				         // 'recurring'=>['interval'=>'day','interval_count'=>$plan->validity],
				          'product' => $plan->stripe_product_id,
				    ]);

				    $plan->stripe_price_id = $price->id;
                	
                }

            }
			
        }

	    $plan->save();

        return $plan;
        
	}
}