@extends('frontend.layouts.app')

@section('styles')
<style type="text/css">
    div.stripe_inputs {
    height: 100%;
    min-height: 45px;
    /*background-color: rgb(239 239 239) !important;*/
    /* border: 1px solid #28292F; */
    border-radius: 10px;
    min-height: 50px;
    padding-top: 16px;
    padding-left: 11px;
    padding-right: 14px;
}

.stripe_text{
    padding: 12px 6%;
    font-size: 22px;
    font-weight: 700;
    transition: all 0.5s;
    color: #fff;
    box-shadow: none !important;
    outline: none !important;
    border: none;
}
</style>
@endsection
@section('content')

    <section class="payment-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="payment-content">
                        <?php
                
                            //if(Storage::disk('s3')->exists($course->poster_image_url)) {
                            if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                             //$poster_image_url = \Storage::disk('s3')->url($course->poster_image_url);
                            $poster_image_url = $course->getFirstMedia('course_picture')->getFullUrl();
                            }else{
                             $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                            }
                        ?>
                        @if(isset($course) && $poster_image_url)
                            <img src="{{ $poster_image_url }}" alt="" width="100%">
                       @else
                        <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""  width="100%"> 
                       @endif
                        <div class="payment-content-inner">
                            <p class="text-danger mb-5">

                               @if($type=="online")   
                                @lang('website.payment.online_only_notice')
                               @else 
                                @lang('website.payment.download_only_notice')
                               @endif 
                            </p>
                            <h3 class="my-4">
                                 @if(isset($course->user) && $course->user->getMedia('profile_picture')->count() > 0 && file_exists($course->user->getFirstMedia('profile_picture')->getPath()))
                                    <img src="{{ $course->user->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid course-detail-img" style="border-radius: 100px;"> 
                                @else
                                    <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class=" course-detail-img" style="border-radius: 100px;"> 
                                @endif

                                @lang('website.payment.created_by') <span class="text-yellow">{{$course->user->full_name??''}}</span></h3>
                            <h2>{{$course->title}}</h2>
                            <p><b>{{$course->category->title??''}}</b></p>
                            <div class="listing-review-content">
                                <img class="img-fluid" src="{{ asset('web_assets/frontend')}}/images/stars.png" alt="">
                                <p class="p2 mb-0">( 20 @lang('website.common.reviews') )</p>
                            </div>
                            @if($type=="online")
                                <h2 class="payment-content-price">${{number_format($course->online_price??0,2)}} </h2>
                            @else
                                <h2 class="payment-content-price">${{number_format($course->download_price??0,2)}} </h2>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="payment-box">
                        <button type="button" class="blue-btn w-100 stripe_text"  disabled>Stripe</button>
                        <form id="payforcourse">

                            <div class="mb-2">
                                   @if($flash = session('successs'))
                                      <div class="alert alert-success alert-dismissible" role="alert">
                                           {{ $flash }}
                                      </div>
                                  @endif

                                   @if($flash = session('errors'))
                                      <div class="alert alert-danger alert-dismissible" role="alert">
                                           {{ $flash }}
                                      </div>
                                  @endif


                                
                                <h4 class="mt-4">@lang('website.payment.card_information')   
                
                              </h4>
                                <div class="input-group">
                                    <div id="example3-card-number" class="stripe_inputs form-control rounded-top"></div>
                                </div>
                                <div class="input-group">
                                    <div id="example3-card-expiry" class="stripe_inputs form-control border-top-0"></div>
                                    <div id="example3-card-cvc" class="stripe_inputs form-control border-top-0"></div>
                                </div>
                                 <p class="error" id="card-errors"></p>
                            </div>
                            @if($transaction)
                                <button type="type" class="btn dark-btn w-100" id="confirm_pay" disabled>@lang('website.actions.paid')</button>

                            @else

                                @if($type=="online")
                                    <button type="submit" class="btn dark-btn w-100" id="confirm_pay">@lang('website.payment.pay') (${{$course_amount_online??''}})</button>
                                @else
                                    <button type="submit" class="btn dark-btn w-100" id="confirm_pay">@lang('website.payment.pay') (${{$course->download_price??''}})</button>
                                @endif

                            @endif
                            
                             <p id="error_message" class="text-danger"></p>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @endsection

@section('scripts')
<script  src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
<script  src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>
<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">

jQuery(document).ready(function(){
     jQuery('#payforcourse').validate({
        rules: {
            
        }, submitHandler: function(form) { 
          return false;
        }
    });

     $('#payforcourse').submit(function(e) {
         if($('#payforcourse').valid()){
            $('#confirm_pay').prop('disabled', true);
            var confirm_pay = $('#confirm_pay').text();
            $('#confirm_pay').text('Processing...');
            $('#error_message').text('');

              e.preventDefault();
              stripe.createToken(cardNumber).then(function(result) {
                if (result.error) {
                  var errorElement = document.getElementById('card-errors');
                  errorElement.textContent = result.error.message;

                   $('#confirm_pay').prop('disabled', false);
                   $('#confirm_pay').html(confirm_pay);
                }else {
                  var stripeToken=result.token.id;

                 //var coupon_code = $('#coupon_code_apply').val();
                  jQuery.post("{{route('coursePaymentPay')}}",{stripeToken:stripeToken,course_id:'{{$course->id}}',type:'{{$type}}',coupon_id:'{{$coupons_id}}'}, function(response){
                    if(response.status==false){
                        $('#confirm_pay').prop('disabled', false);
                        $('#confirm_pay').text(confirm_pay);
                        $('#error_message').text(response.message);
                    }else{

                       window.location = "{{route('course-details',$course->slug)}}";
                        
                    }
                    
                  });
                }
              });
          return false;
         }
     });
});


   // var stripePubkey= "{{env('STRIPEPUBKEY')}}";
   var stripePubkey= "{{getSetting('stripe_public_key')}}";
   var stripe = Stripe(stripePubkey);
   var elements = stripe.elements();
   var style = {
                  base: {
                      color: '#32325d',
                      fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                      fontSmoothing: 'antialiased',
                      fontSize: '16px',
                      '::placeholder': {
                        color: '#aab7c4'
                      }
                  },
                  invalid: {
                    color: '#ffffffcc',
                    iconColor: '#fa755a'
                  }
                };
    //var card = elements.create('card', {style: style,hidePostalCode:true});

    // 
      var cardNumber = elements.create('cardNumber');
      cardNumber.mount('#example3-card-number');

      var cardExpiry = elements.create('cardExpiry');
      cardExpiry.mount('#example3-card-expiry');

      var cardCvc = elements.create('cardCvc');
      cardCvc.mount('#example3-card-cvc');
    // 
    //card.mount('#card-element');
    cardNumber.on('change', function(event) {
       var displayError = document.getElementById('card-errors');
       if (event.error) {
           displayError.textContent = event.error.message;
       } else {
           displayError.textContent = '';
       }
    });

    cardExpiry.on('change', function(event) {
       var displayError = document.getElementById('card-errors');
       if (event.error) {
           displayError.textContent = event.error.message;
       } else {
           displayError.textContent = '';
       }
    });

</script>
@endsection
