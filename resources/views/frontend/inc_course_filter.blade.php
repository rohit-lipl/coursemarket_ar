@if(count($courses))
@foreach($courses as $course)
<div class="col-xl-4 col-6">
    <div class="listing-box p-0 mb-4">
      <a href="{{route('course-details',$course->slug)}}" style="color: #313E3B !important;">
        <div class="listing-image">
             <?php
               //if(Storage::disk('s3')->exists($course->poster_image_url)) {
              if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                 $poster_image_url = $course->getFirstMedia('course_picture')->getFullUrl();
                 //$poster_image_url = \Storage::disk('s3')->url($course->poster_image_url);
                }else{
                 $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                }
            ?>
             @if(isset($course) && $poster_image_url)
                <img class="img-fluid course-inner-img" src="{{ $poster_image_url }}" alt="" width="325">
            @else
                <img class="img-fluid course-inner-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""width="325">
            @endif
        </div>
        <div class="listing-box-content">
            <p>{{$course->title??''}}</p>
            <p class="p1">{{$course->category->title??''}}</p>
            <p class="p2">{{$course->subCategory->title??''}}</p>
            <div class="listing-review-content">
                @php
                    $course_ratings = $course->reviews->avg('rating');
                    $course_review_count = $course->reviews->count();
                @endphp
                <p class="p2 mb-0">
                    <i class="my-rating-4" data-rating="{{$course_ratings??0}}"></i>
                    ( {{$course_review_count}} @lang('website.common.reviews') )
                </p>
            </div>
             <div class="listing-price-row d-flex justify-content-between">
                <p class="listing-price">${{ number_format($course->online_price??0,2)}}
                  @if($course->old_price>0)
                 <del>${{number_format( $course->old_price??0,2)}}</del>
                 @endif
             </p>
                @if($course->is_download)
                <p class="listing-price"><i class="fa fa-download" aria-hidden="true"></i> ${{number_format( $course->download_price??0,2)}}</p>
                @endif
            </div>
        </div>
        </a>
    </div>
</div>
@endforeach
@else
<p>@lang('website.common.no_course_found')</p>
@endif
<nav>
<div class="pagination justify-content-center mt-4">
{!! $courses->links() !!}
</div>
</nav>
