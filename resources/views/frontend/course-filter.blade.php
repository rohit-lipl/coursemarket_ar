@extends('frontend.layouts.app')
 @section('styles')
 <link rel="stylesheet" href="{{asset('jqueryui/jquery-ui.min.css')}}">
 <link href="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.css') }}" rel="stylesheet">
 <style type="text/css">
     .loading_ajx_bg {
                background-color: #ffffff;
                opacity: 0.1;
        }

        div#for_loading {
            position: absolute;
            top: 70%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        div#for_loading img {
            width: 73px;
        }
        .my-rating-4 .jq-star {
            cursor: default;
        }

        .serach-data {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
        }

        .dig0btn {
            width: 36px;
            height: auto;
            padding: 10px;
        }

        .serach-data input {
            border: 0px;
        }

        .serach-data {
            border: 1px solid #ced4da;
        }

        .serach-data .form-control:focus{
             box-shadow: unset;
        }

 </style>
 @endsection
@section('content')

    <section class="inner-banner inner-small-banner">
        <div class="container">
            <h1>@lang('website.common.course_catalog')</h1>
        </div>
    </section>

    <section class="course-catalog-main">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-4">
                    <form id="frmFilter">
                    <div class="course-catalog-sidebar">
                        <div class="accordion" id="accordionCatalog">


                            <div class="course-catalog-sidebar-check">
                                <?php

                                   $search_categories =  session('search_categories')??[];
                                   $search_tags =  session('search_tags')??[];
                                   $price_range_min = session('price_range_min')??'0';
                                   $price_range_max = session('price_range_max')??'1000';
                                   $sort_by = session('sort_by')??'most_relevant';
                                   $is_download = session('is_download')??'';
                                ?>
                                <div class="serach-data">
                                {!! Form::text('title', old('title',session('search_title')), ['id'=>'title', 'class' => 'form-control', 'placeholder' => __('website.common.search')]) !!}
                                 <div class="dig0btn"><i class="fa fa-search" onclick="getFilterCourses()" role="button"></i></div>
                                </div>

                                {!! Form::hidden('page',1, ['id'=>'page']) !!}
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        <h4>@lang('website.common.categories')</h4>
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#accordionCatalog">
                                    <div class="accordion-body">
                                     @if(count($categories))
                                     @foreach($categories as $category)
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">{{$category->title}}</label>
                                            <input class="form-check-input category" type="checkbox" name="categories[]" value="{{$category->id}}" <?php if(in_array($category->id, $search_categories)){ ?> checked <?php } ?> >
                                        </div>
                                     @endforeach
                                     @endif   
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        <h4>@lang('website.common.sub_categories')</h4>
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#accordionCatalog">
                                     <div class="accordion-body" id="subcat" >
                                         
                                   
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item" style="display:none;">
                                <h2 class="accordion-header" id="heading5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                        <h4>@lang('website.common.tags')</h4>
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#accordionCatalog">
                                    <div class="accordion-body">
                                         @if(count($tags))
                                         @foreach($tags as $tag)
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">{{$tag->title}}</label>
                                            <input class="form-check-input" type="checkbox" name="tags[]" value="{{$tag->id}}" <?php if(in_array($tag->id, $search_tags)){ ?> checked <?php } ?>>
                                        </div>
                                         @endforeach
                                         @endif   
                                    </div>
                                </div>
                            </div>


                             <div class="accordion-item">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        <h4>@lang('website.common.price')</h4>
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#accordionCatalog">
                                    <div class="accordion-body">
                                        <!--  -->
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="form-group">
                                                    <input type="hidden" id="price_range_min" value="{{$price_range_min}}">
                                                    <input type="hidden" id="price_range_max" value="{{$price_range_max}}">
                                                  <input type="text" id="price_range" readonly style="border:0; color:#f6931f; font-weight:bold;">
                                                </div>
                                                <div class="price_range"></div>
                                            </div>
                                        </div>


                                          
                                        <!--  -->
                                    </div>
                                </div>
                            </div>

                           <!--  <div class="accordion-item">
                                <h2 class="accordion-header" id="heading21">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse51" aria-expanded="false" aria-controls="collapse51">
                                        <h4>Duration</h4>
                                    </button>
                                </h2>
                                <div id="collapse51" class="accordion-collapse collapse" aria-labelledby="heading21" data-bs-parent="#accordionCatalog">
                                    <div class="accordion-body">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">Academic Subject</label>
                                            <input class="form-check-input" type="checkbox" value="">
                                        </div>
    
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">Professional Development</label>
                                            <input class="form-check-input" type="checkbox" value="">
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                           
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        <h4>@lang('website.common.sort_by')</h4>
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#accordionCatalog">
                                    <div class="accordion-body">
                                        <div class="d-flex justify-content-between">
                                           {!! Form::select('sort_by',config('constants.filter_sort'), old('sort_by',$sort_by), ['id'=>'sort_by', 'class' => 'form-select form-control']) !!}
                                        </div>
    
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="course-catalog-sidebar-check">
                            <h4>@lang('website.common.download')</h4>
                            <input class="form-check-input" type="checkbox" value="1" id="is_download" @if($is_download) checked @endif >
                        </div>
                        <div>
                            <button type="button" class="btn blue-btn" onclick="getFilterCourses()" >@lang('buttons.filter')</button>
                            <button type="button" class="btn dark-btn" onclick="resetFilter()">@lang('buttons.reset')</button>
                        </div>
                    </div>
                    </form>
                </div>

                <div class="col-xl-9 col-md-8 mt-5 mt-md-0">
                    <h3 class="text-blue mb-4">@lang('website.common.search_result')</h3>
                    <div class="row" id="filter_data">

                    </div>
                </div>
            </div>
        </div>
    </section>
      <!--  -->
        <div id="for_loading" style="display:none">
          <img src="{{asset('web_assets/frontend/images/loader.gif')}}">
      </div>  
        <!--  -->
    @endsection


@section('scripts')
<script src="{{asset('jqueryui/jquery-ui.min.js')}}"></script>
<script src="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.js') }}"></script>
    <script type="text/javascript">

    $(document).ready(function() {

         $('#title').keypress(function(event) {
            if (event.which == 13) { // 13 is the enter key code
                getFilterCourses();
            }
        });


        jQuery(document).on('click', '.page-link', function(event){
            event.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            jQuery("#page").val(page);
            getFilterCourses();
        });

       $(".price_range").slider({
            range: true,
            min: 0,
            max: 1000,
            values: ['{{$price_range_min}}', '{{$price_range_max}}'],
            slide: function(event, ui) {
              $("#price_range").val("$" + ui.values[0] + " - $" + ui.values[1]);
              $("#price_range_min").val(ui.values[0]);
              $("#price_range_max").val(ui.values[1]);
            }
        });
        $("#price_range").val("$" + $(".price_range").slider("values", 0) +" - $" + $(".price_range").slider("values", 1));

       getFilterCourses();
    });

    function priceSlider(){
        $(".price_range").slider({
            range: true,
            min: 0,
            max: 1000,
            values: ['0', '1000'],
            slide: function(event, ui) {
              $("#price_range").val("$" + ui.values[0] + " - $" + ui.values[1]);
              $("#price_range_min").val(ui.values[0]);
              $("#price_range_max").val(ui.values[1]);
            }
        });
        $("#price_range").val("$" + $(".price_range").slider("values", 0) +" - $" + $(".price_range").slider("values", 1));
    }

      
    jQuery('.category').on('change', function() {
       var category_id = [];
           $("input[type=checkbox].category:checked").each(function() {
            category_id.push($(this).val());
        });

        $.post("{{route('subcategories')}}", { category_id:category_id}, function(response){
            if(response){
                jQuery('#subcat').html(response.html);
            }else{
                jQuery('#subcat').html('');
            }
         });

    }).trigger('change');

    function getCheckboxValuesByName(name) {
        var values = [];
        $('input[name="' + name + '"]:checked').each(function() {
            values.push($(this).val());
        });
        return values;
    }

    function resetFilter(){
        priceSlider();
        $("#price_range_min").val(0);
        $("#price_range_max").val(1000);

       jQuery('#frmFilter :input:not(:button)').each(function(){
            if (this.type == 'text') {
                this.value = '';
            } else if (this.type == 'checkbox') {
                this.checked = false;
            } else if (this.tagName.toLowerCase() == 'select') {
                this.selectedIndex = 0;
            }
        });

       setTimeout(function() {getFilterCourses();}, 100);
        
    }

     function getFilterCourses(){


        $('.course-catalog-main').addClass('loading_ajx_bg');
        $('#for_loading').show();
        var title = $('#title').val();
        var page = $('#page').val();
        var categories = getCheckboxValuesByName('categories[]');
        var sub_categories = getCheckboxValuesByName('sub_categories[]');
        var tags = getCheckboxValuesByName('tags[]');
        var price_range_min = $('#price_range_min').val();
        var price_range_max = $('#price_range_max').val();
        var sort_by = $('#sort_by').val();
        var is_download = $("#is_download").is(":checked");
        if(is_download){
            var is_download =1;
        }else{
            var is_download =0;
        }

        $.post("{{route('getFilterCourses')}}", { title:title,page:page,categories:categories,sub_categories:sub_categories,tags:tags,price_range_min:price_range_min,price_range_max:price_range_max,is_download:is_download,sort_by:sort_by}, function(response){
            if(response){
                jQuery('#filter_data').html(response);
                reloadStars();
            }else{
                jQuery('#filter_data').html('');
            }

            $('.course-catalog-main').removeClass('loading_ajx_bg');
            $('#for_loading').hide();
         });
     }

     function reloadStars(){
        $(".my-rating-4").starRating({
            totalStars: 5,
            strokeColor: '#efc273',
            activeColor: '#ff9041',
            starShape: 'rounded',
            starSize: 20,
            useGradient: false,
            readOnly: true

        });
     }


    </script>


    @endsection

