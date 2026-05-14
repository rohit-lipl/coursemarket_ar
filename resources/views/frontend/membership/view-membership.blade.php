
    <div class="col-md-12">
        <div class="pricing-box center-price">
            <div class="pricing-box-content">
                <h3>{{$subscription->plan->name??''}}</h3>
                <h2>${{$subscription->plan->price??''}}<small>/{{$subscription->plan->type??''}}</small></h2>
                <ul>
                    <li></li>
                    
                </ul>
            </div>

            @if($subscription->is_active)
            <a href="{{route('stripe.subcription.cancelSubscription',$subscription->id)}}" class="btn dark-btn d-block">@lang('buttons.cancel')</a>
            <div class="text-center mt-4">
                <p class="p1">@lang('website.membership_page.auto_renew_note')</p>
            </div>
            @endif
        </div>
    </div>
    
