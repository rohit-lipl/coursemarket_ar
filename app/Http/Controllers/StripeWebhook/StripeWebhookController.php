<?php
namespace App\Http\Controllers\StripeWebhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\Plan;
use App\Models\User;
use App\Models\Webhook as Webhooks;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // Set Stripe API key
        Stripe::setApiKey(getSetting('stripe_secret_key'));

        $payload = $request->getContent();
        $sig_header = $request->server('HTTP_STRIPE_SIGNATURE');
        $webhook_secret = env('STRIPE_WEBHOOK_SECRET_KEY');
        $event = null;

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $webhook_secret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Invalid payload', ['error' => $e->getMessage()]);
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Invalid signature', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        // Log received event for debugging
        $webhook_array = ["json" => json_encode($event)];
        Webhooks::create($webhook_array);

        // Handle specific event types
        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handleCheckoutSessionCompleted($event);
                break;

            case 'invoice.payment_succeeded':
                $this->handleInvoicePaymentSucceeded($event);
                break;

            case 'charge.succeeded':
                $this->handleChargeSucceeded($event);
                break;

            case 'customer.created':
                $this->handleCustomerCreated($event);
                break;

            default:
                Log::info('Received unknown event type', ['type' => $event->type]);
                break;
        }

        return response('Webhook handled successful', 200);
    }

    private function handleCheckoutSessionCompleted($event)
    {
        $stripe_session_id = $event->data->object->id;
        $transaction = Transaction::where(['stripe_session_id' => $stripe_session_id])->first();
        if ($transaction) {
            $payment_intent = $event->data->object->payment_intent;
            $stripe_secret = getSetting('stripe_secret_key');
            Stripe::setApiKey($stripe_secret);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($payment_intent);
            if ($paymentIntent->status == "succeeded") {
                $transaction->update(['stripe_payment_status' => 1]);
            }
        }
    }

    private function handleInvoicePaymentSucceeded($event)
    {
        $payload = $event->data->object;
        $user = User::where(['email' => $payload->customer_email])->first();

        if ($user) {
            $plan = Plan::where(['stripe_price_id' => $payload->lines->data[0]->plan->id])->first();
            $currentPlan = Subscription::where(['is_active' => 1, 'user_id' => $user->id, 'subscription_id' => $payload->subscription])
                ->orderBy('id', 'desc')
                ->first();

            if ($currentPlan) {
                $currentPlan->is_active = 0;
                $currentPlan->save();

                $userPlan = new Subscription();
                $userPlan->plan_id = $plan->id;
                $userPlan->user_id = $user->id;
                $userPlan->customer_id = $payload->customer;
                $userPlan->subscription_id = $payload->subscription;
                $userPlan->current_period_start = $payload->lines->data[0]->period->start;
                $userPlan->current_period_end = $payload->lines->data[0]->period->end;
                $userPlan->amount_total = $payload->subtotal;
                $userPlan->total_course_count = $plan->course_count;
                $userPlan->available_course_count = $plan->course_count;
                $userPlan->is_active = 1;
                $userPlan->save();
            }
        }
    }

    private function handleChargeSucceeded($event)
    {
        $payload = $event->data->object;
        // Add your logic for charge.succeeded here
    }

    private function handleCustomerCreated($event)
    {
        $payload = $event->data->object;
        // Add your logic for customer.created here
    }
}
