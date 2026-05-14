@extends('frontend.layouts.app')
@section('content')

    <section class="inner-banner">
        <div class="container">
            <h1>{!! __('website.membership_page.user_memberships') !!}</h1>
        </div>
    </section>

    <section class="account-setting over-banner pt-0 pb-4">
        <div class="container">
            <div class="box-with-shadow">
                <div class="py-5 px-4 px-md-5">
                    <div class="section-title mb-5">
                        <h2 class="text-blue">@lang('website.membership_page.memberships')</h2>
                    </div>
                   <div>
                    <div class="table-responsive">
                        <table class="table table-striped" id="memberships" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">@lang('website.membership_page.plan')</th>
                                    <th scope="col">@lang('website.membership_page.start_date')</th>
                                    <th scope="col">@lang('website.membership_page.renewal_date')</th>
                                    <th scope="col">@lang('website.common.status')</th>
                                    <th scope="col">@lang('website.common.action')</th> 
                                </tr>
                            </thead>
                        </table>
                        <p class="text-danger">@lang('website.membership_page.renewal_note')</p>
                    </div>
                </div>
                </div>
                
            </div>
        </div>
    </section>

    <section class="membership-main p-0">
        <div class="container">
            <div class="section-title mb-0">
                <h2 class="text-blue">@lang('website.membership_page.membership_plan')</h2>
            </div>
            <div class=" py-md-5 slider membership-slider">

                @foreach($plans as $plan)
                 <div>
                    <div class="pricing-box">
                        <div class="pricing-box-content">
                            <h3>{{$plan->name}}</h3>
                            <h2>${{$plan->price}}<small>/{{$plan->type}}</small></h2>

                            <ul> 
                                 @foreach($plan->features as $feature) 
                                <li>{{$feature->title??''}}</li>
                                 @endforeach
                            </ul>
                        </div>
                        <a href="{{route('stripe.subcription.subcribe',$plan->id)}}" class="btn blue-btn d-block mt-auto">@lang('website.actions.purchase_now')</a>
                    </div>
                </div>
                @endforeach

            </div>

            <div class="text-center">
                <p>@lang('website.about_page.billing_note')</p>
            </div>
        </div>
        @if($user->stripe_account_id==NULL)
        <div class="container">
            <div class="stripe-account-box footer-subscribe mb-5 ">
                <div class="scb-one">
                    <h3>@lang('website.membership_page.stripe_account')</h3>
                    <p>@lang('website.membership_page.stripe_account_note')</p>
                </div>
                 <div class="scb-two">
                    <h5 class="text-red">@lang('website.membership_page.not_active')</h5>
                    <a  href="{{$stripe_connect_url}}" target="_blank"><button type="button" class="white-btn m-0">@lang('website.membership_page.create_account')</button></a>
                </div>
            </div>
        </div>
        @else
        <div class="container">
            <div class="stripe-account-box footer-subscribe mb-5">
                <div class="scb-one">
                    <h3>@lang('website.membership_page.stripe_account')</h3>
                    <p>@lang('website.membership_page.stripe_account_note')</p>
                </div>
                 <div class="scb-two">
                    <h5 class="text-success">@lang('website.membership_page.activated')</h5>
                
                </div>
            </div>
        </div>
        @endif


    </section>

    <!--  -->
  <div class="modal fade" id="planModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body py-5 px-4" id="plan_model_body">
                </div>
            </div>
        </div>
    </div>
    <!--  -->
 @endsection
@section('styles')
<!-- Custom styles for this page -->
<link href="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<style type="text/css">
    
.stripe-account-box {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    max-width: 50%;
    border: 4px solid #214d6d;
    margin: 0px auto;
    padding: 25px 40px;
}

.scb-two {
    text-align: center;
}

.scb-two h5.text-red {
    color: red;
}

.stripe-account-box p {
    color: #000;
    line-height: 24px;
    font-weight: 600;
}

.scb-one h3 {
    color: #ff7d4f;
}

.py-md-5.slider.membership-slider{
    padding-top: 5px !important;
}


</style>
@endsection 

@section('scripts')
<script src="{{ asset('admin-theme/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript">
    
jQuery(document).ready(function(){
    getUserMemberships();
});

function openPlanModel(id){
     $.post("{{route('view-membership')}}", { id:id }, function(response){
        $('#plan_model_body').html(response);
        $('#planModel').modal('show');
    });
}
 
function getUserMemberships(){
    jQuery('#memberships').dataTable().fnDestroy();
    jQuery('#memberships tbody').empty();
    jQuery('#memberships').DataTable({
        processing: false,
        serverSide: true,
        "language": {
            "emptyTable": "No active subscriptions"
        },
        ajax: {
            url: '{{ route('getUserMemberships') }}',
            method: 'POST'
        },
        columns: [
            {data: 'plan.name', name: 'plan.name'},
            {data: 'current_period_start', name: 'current_period_start'},
            {data: 'current_period_end', name: 'current_period_end'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[1, 'desc']]
    });
}  

</script>


<script>

        jQuery(document).ready(function () {
            jQuery('.membership-slider').slick({
                infinite: true,
                speed: 1000,
                slidesToShow: 3,
                //autoplay: true,
                centerMode: true,
                centerPadding: '0px',
                autoplaySpeed: 1500,
                responsive: [{
                breakpoint: 1200,
                settings: {
                slidesToShow: 3,
                }
            },
            {
                breakpoint: 991,
                settings: {
                slidesToShow: 2,
                arrows: false,
                dots: true,
                }
            },
            {
                breakpoint: 767,
                settings: {
                slidesToShow: 2,
                arrows: false,
                dots: true,
                }
            }]
            });
        });



    </script>
@endsection

