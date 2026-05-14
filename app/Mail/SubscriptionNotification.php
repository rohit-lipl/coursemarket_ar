<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;


    public $plan;
    public $user;
    public $action;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user,$plan,$action)
    {
          $this->user = $user;
          $this->plan = $plan;
          $this->action = $action;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {   
        $plan = $this->plan;
        $user = $this->user;
        $action = $this->action;
        if($action=="subscription"){
            return $this->view('emails.subscription.subscription-template',compact('plan','user','action'))->subject('Subscription Notification');
        }elseif($action=="cancel_subscription"){
            return $this->view('emails.subscription.subscription-cancel',compact('plan','user','action'))->subject('Cancel Subscription');
        }
        
    }
}
