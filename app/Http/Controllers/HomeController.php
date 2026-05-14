<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;

use App\Models\Banner;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\NewsLetter;
use App\Models\Tag;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Review;
use App\Models\User;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\Like;
use App\Models\VideoToken;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Aws\S3\S3Client;

use Auth;
use Stripe;
use Validator;
use DataTables;
use Config;
use Form;
use DB;

use ZipArchive;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index(Request $request){  

        $search_categories = session('search_categories'); 
        $category_courses = array();
        $course_category = array();
        if(!empty($search_categories)){
            $category_id =  $search_categories[0];  
            $course_category = Category::where(['id'=>$category_id])->first();
            if($course_category){
                $category_courses = Course::with(['media','category','subCategory','reviews'])->where(['is_active'=>true,'is_approved'=>true])->whereHas('category', function($query) use($course_category){
                        $query->where('id',$course_category->id);
                    })->limit(30)->get();
            } 
        }
        $courses = Course::with(['media','category','subCategory','reviews'])->withCount('transactions')->where(['is_active'=>true,'is_approved'=>true,'is_top'=>true])->orderByDesc('transactions_count')->limit(30)->get();
        $banner = Banner::first();
       $premium_courses = Course::with(['media','category','subCategory','reviews'])->where(['is_active'=>true,'is_approved'=>true,'is_premium'=>true])->limit(30)->get();

       

        $categories = Category::with(['media'])->where(['parent_id'=>0, 'is_active'=>TRUE])->get();
        return view('frontend.home',compact('courses','categories','premium_courses','category_courses','course_category','banner'));
    }



    public function courseDetails(Request $request,$slug){
        
         $user = Auth::user();
         $user_id = $user->id??'';  
         $request->session()->forget('coupon_id');

        $course = Course::with(['media','tags','category','subcategory','sections'])->where(['slug'=>$slug])->firstOrfail();

        $online_transaction =  Transaction::where(['user_id'=>$user_id,'course_id'=>$course->id,'type'=>config('constants.ONLINE_COURSE_TYPE')])->first();

        $download_transaction =  Transaction::where(['user_id'=>$user_id,'course_id'=>$course->id,'type'=>config('constants.DOWNLOAD_COURSE_TYPE')])->first();

        $reviews = Review::with(['user'])->where(['course_id'=>$course->id,'is_approved'=>true])->get();


        $user_reviews = Review::where(['course_id'=>$course->id,'user_id'=>$user_id])->count();
        $course_like = Like::where(['course_id'=>$course->id,'user_id'=>$user_id])->count();

        return view('frontend.course-details',compact('course','online_transaction','download_transaction','reviews','user_reviews','course_like'));

    }

    public function showVideoPreview(Request $request){
        $course_id = $request->course_id;
        $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();

        //if(Storage::disk('s3')->exists($course->poster_image_url)){
         if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                //$poster_image = Storage::disk('s3')->url($course->poster_image_url);
                $poster_image = $course->getFirstMedia('course_picture')->getFullUrl();
        }else{
                $poster_image = asset(config('constants.NO_IMAGE_URL'));
        }

        if($course->preview_video_url && Storage::disk('s3')->exists($course->preview_video_url)){

                $video_url  = Storage::disk('s3')->url($course->preview_video_url);
        }else{
                $video_url = asset(config('constants.NO_IMAGE_URL'));
        }
        $user_id =  Auth::user()->id??NULL;

        //
           $session_id = Session::getId();
           $hash = md5($user_id.$session_id.time());
            VideoToken::create(['token'=>$hash,'user_id'=>$user_id,'course_id'=>$course_id,'video_url'=>$course->preview_video_url]);
        //
       // session([$hash=> $video_url]); 
            $view = view('frontend.custom-video.player', compact('video_url', 'poster_image','hash'))->render();
            return response()->json(['status'=>true,'html'=>$view]);
        // } else {
        //      return response()->json(['status'=>false,'html'=>'','message'=>"Failed to fetch video"]);
        // }
    }



    public function blobUrl(Request $request){

      
       $header_referer =  $request->headers->get('referer');
      $videoToken = VideoToken::where(['token'=>$request->video])->first();
       $user = Auth::user();
       $user_id = $user->id??'';  
       if($user_id==config('constants.ROLE_TYPE_SUPERADMIN_ID')){
        $check_referer = route('admin.admin-courses.show',$videoToken->course->id??0);
       }else{
        $check_referer = route('course-details',$videoToken->course->slug??0);
       }
      
     if($videoToken && $videoToken->is_view<1  && $header_referer==$check_referer){

           $file = $videoToken->video_url; //Get the filename
           $videoToken->update(['is_view'=>$videoToken->is_view+1]);
           // return redirect(Storage::disk('s3')->temporaryUrl($file,
           //              now()->addHour(),
           //              ['ResponseContentDisposition' => 'inline']
           //          ));
         return   redirect(Storage::disk('s3')->url($file,['ResponseContentDisposition' => 'inline']));

           die();  

      }else{
        abort(404);
      }
    }

    public function videoPlayRequest(Request $request){
        $current_time = time();
        $videoToken = VideoToken::where(['token'=>$request->hash_id])->first();
        if($videoToken){
           // $videoToken->update(['view_time'=>$current_time]);
        }
    }



     public function showLessonVideo(Request $request){

        $course_id = $request->course_id;
        $lesson_id = $request->lesson_id;
        $user = Auth::user();
        if(!$user){
             return response()->json(['status'=>false,'html'=>'','message'=>__('messages.please_login_first')]);
        }
        $user_id = $user->id??'';

        $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course_id,'type'=>config('constants.ONLINE_COURSE_TYPE')])->orderBy('id','desc')->first();
        if($transaction || $user_id==config('constants.ROLE_TYPE_SUPERADMIN_ID')){
             $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();
            $lesson = Lesson::where(['id'=>$lesson_id])->first();
             
           // if(Storage::disk('s3')->exists($course->poster_image_url)){
             if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                    //$poster_image = Storage::disk('s3')->url($course->poster_image_url);
                    $poster_image = $course->getFirstMedia('course_picture')->getFullUrl();
            }else{
                    $poster_image = asset(config('constants.NO_IMAGE_URL'));
            }

            if($lesson->url && Storage::disk('s3')->exists($lesson->url)){

                    $video_url  = Storage::disk('s3')->url($lesson->url);
            }else{
                    $video_url = asset(config('constants.NO_IMAGE_URL'));
            }

              $session_id = Session::getId();
             $hash = md5($user_id.$session_id.time());
            VideoToken::create(['token'=>$hash,'user_id'=>$user_id,'course_id'=>$course_id,'video_url'=>$lesson->url]);

                // Pass the blob URL to the view
                $view = view('frontend.custom-video.player', compact('video_url', 'poster_image','course_id','lesson_id','transaction','hash'))->render();
                return response()->json(['status'=>true,'html'=>$view]);
          
        }else{

            return response()->json(['status'=>false,'html'=>'','message'=>__('messages.first_purchase_course')]);
        }
       
    }

        // public function index(Request $request)
        // {
        //             return redirect(Storage::disk('s3')->temporaryUrl(
        //                 'V/1714639537/tg8A35bmQKKZflLs6bvutynxEDuVyiOXiUO4Tmhh.mp4',
        //                 now()->addHour(),
        //                 ['ResponseContentDisposition' => 'attachment']
        //             ));
        // }


    public function clickToDownload(Request $request){

        $crypt_course_id = $request->cD;
        $crypt_lesson_id = $request->lD;
        $course_id = Crypt::decryptString($crypt_course_id);
        $lesson_id = Crypt::decryptString($crypt_lesson_id);
        $user = Auth::user();
        if(!$user){
            $request->session()->flash('error', __('messages.please_login_first'));
            return redirect()->back();
        }
        $user_id = $user->id??'';

        $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course_id,'type'=>config('constants.DOWNLOAD_COURSE_TYPE')])->orderBy('id','desc')->first();

        if($transaction){
            $transaction_type = $transaction->type;
        }

        if($user_id == config('constants.ROLE_TYPE_SUPERADMIN_ID')){
            $transaction_type = "download";
        }

        if($transaction || $user_id==config('constants.ROLE_TYPE_SUPERADMIN_ID')){
             $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();
            $lesson = Lesson::where(['id'=>$lesson_id])->first();
             
            //if(Storage::disk('s3')->exists($course->poster_image_url)){
             if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                    //$poster_image = Storage::disk('s3')->url($course->poster_image_url);
                    $poster_image = $course->getFirstMedia('course_picture')->getFullUrl();
            }else{
                    $poster_image = asset(config('constants.NO_IMAGE_URL'));
            }

            if($lesson->url && Storage::disk('s3')->exists($lesson->url)){

                 $originalFileName = basename($lesson->url); 
                $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION); 
                // Define the new filename
                // Convert to lowercase
                $lesson_title = strtolower($lesson->title);
                // Replace spaces with underscores
                $lesson_title = str_replace(' ', '_', $lesson_title);

                $new_lesson_title = $lesson_title.'.'.$fileExtension; // lesson.pdf


                   // $video_url  = Storage::disk('s3')->url($lesson->url);
                if($lesson->file_type=="video" && $transaction_type=="download"){


                     return redirect(Storage::disk('s3')->temporaryUrl($lesson->url,
                        now()->addHour(),
                        ['ResponseContentDisposition' => 'attachment; filename="' . $new_lesson_title . '"']
                    ));
                 }elseif($lesson->file_type!="video" && $transaction_type=="download"){

                    if($lesson->file_extension=="zip"){
                        if($lesson->zip_url && Storage::disk('s3')->exists($lesson->zip_url)){

                            $originalFileName = basename($lesson->zip_url); 
                            $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION); 
                            $new_lesson_title = $lesson_title.'.'.$fileExtension; // lesson.pdf

                            return redirect(Storage::disk('s3')->temporaryUrl($lesson->zip_url,
                                now()->addHour(),
                                ['ResponseContentDisposition' => 'attachment; filename="' . $new_lesson_title . '"']
                            ));
                        }else{
                            $request->session()->flash('error', __('messages.file_not_exists'));
                            return redirect()->back();
                        }
                    }

                     return redirect(Storage::disk('s3')->temporaryUrl($lesson->url,
                        now()->addHour(),
                        ['ResponseContentDisposition' => 'attachment; filename="' . $new_lesson_title . '"']
                    ));
                 }else{

                    $request->session()->flash('error', __('messages.view_only_purchase'));
                    return redirect()->back();
                 }
                   

            }else{
                    $video_url = asset(config('error','constants.NO_IMAGE_URL'));
            }
                
            $request->session()->flash('error', __('messages.file_not_exists'));
            return redirect()->back();
          
        }else{

            $request->session()->flash('error', __('messages.first_purchase_course'));
            return redirect()->back();
        }
       
    }



    public function showLessonFileDownload(Request $request){

        $course_id = $request->course_id;
        $lesson_id = $request->lesson_id;
        $user = Auth::user();
        if(!$user){
             return response()->json(['status'=>false,'html'=>'','message'=>__('messages.please_login_first')]);
        }
        $user_id = $user->id??'';

        $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course_id])->first();
        if($transaction){
             $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();
            $lesson = Lesson::where(['id'=>$lesson_id])->first();
             
            //if(Storage::disk('s3')->exists($course->poster_image_url)){
             if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                    //$poster_image = Storage::disk('s3')->url($course->poster_image_url);
                     $poster_image = $course->getFirstMedia('course_picture')->getFullUrl();
            }else{
                    $poster_image = asset(config('constants.NO_IMAGE_URL'));
            }

            if($lesson->url && Storage::disk('s3')->exists($lesson->url)){

                    $video_url  = Storage::disk('s3')->url($lesson->url);
            }else{
                    $video_url = asset(config('constants.NO_IMAGE_URL'));
            }
    
                return response()->json(['status'=>true,'html'=>$video_url]);
          
        }else{

            return response()->json(['status'=>false,'html'=>'','message'=>__('messages.first_purchase_course')]);
        }
       
    }



    public function showLessonFile(Request $request){

        $course_id = $request->course_id;
        $lesson_id = $request->lesson_id;
        $user = Auth::user();
        if(!$user){
             return response()->json(['status'=>false,'html'=>'','message'=>__('messages.please_login_first')]);
        }
        $user_id = $user->id??'';

        $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course_id,'type'=>config('constants.ONLINE_COURSE_TYPE')])->first();
        if($transaction || $user_id==config('constants.ROLE_TYPE_SUPERADMIN_ID')){
             $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();
            $lesson = Lesson::where(['id'=>$lesson_id])->first();
             
            //if(Storage::disk('s3')->exists($course->poster_image_url)){
             if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                    //$poster_image = Storage::disk('s3')->url($course->poster_image_url);
                  $poster_image = $course->getFirstMedia('course_picture')->getFullUrl();
            }else{
                    $poster_image = asset(config('constants.NO_IMAGE_URL'));
            }

            if($lesson->url && Storage::disk('s3')->exists($lesson->url)){

                    $video_url  = Storage::disk('s3')->url($lesson->url);
            }else{
                    $video_url = asset(config('constants.NO_IMAGE_URL'));
            }
                // Pass the blob URL to the view
                $view = view('frontend.document-viwer.viewer', compact('video_url', 'poster_image'))->render();
                return response()->json(['status'=>true,'html'=>$view]);
          
        }else{

            return response()->json(['status'=>false,'html'=>'','message'=>__('messages.first_purchase_course')]);
        }
       
    }

     public function coursePayment(Request $request){

        $user = Auth::user();
        $crypt_course_id = $request->cD;
        $crypt_lesson_type = $request->tY;
        $course_id = Crypt::decryptString($crypt_course_id);
        $type = Crypt::decryptString($crypt_lesson_type);

        $application_fee_amount = 0;
        $coupon_amount = 0;
        $course = Course::with(['media'])->where(['id'=>$course_id])->firstOrfail(); 
        if($type=="online"){
            $course_amount_new = $course->online_price;
            $course_amount = $course->online_price;
        }else{
            $course_amount_new = $course->download_price; 
            $course_amount = $course->download_price; 
        }

        // coupon code
        $coupon_id = $request->session()->get('coupon_id');
        $coupon = Coupon::where(['id'=>$coupon_id,'is_active'=>true])->first();
        if($coupon){  
            
            if($coupon->limitation=="one_time"){ 
               $transaction_check_coupon = Transaction::where(['user_id'=>$user->id,'coupon_id'=>$coupon->id])->first();
               if($transaction_check_coupon){  
                  $course_amount_new = $course_amount; 
                }else{
                    $coupon_amount = $coupon->amount;
                    $coupon_type = $coupon->type;
                     if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                        $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                        $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                    }
                    $course_amount_new = $course_amount - $coupon_amount;
                    $course_amount_new = number_format((float)$course_amount_new, 2, '.', ''); 

                }

               
            }elseif($coupon->limitation=="expiration_date"){  
                if($coupon->expiry_date<=date('Y-m-d')){
                    $course_amount_new = $course_amount;
                 }else{

                    $coupon_amount = $coupon->amount;
                    $coupon_type = $coupon->type;
                     if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                        $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                        $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                    }
                    $course_amount_new = $course_amount - $coupon_amount;
                    $course_amount_new = number_format((float)$course_amount_new, 2, '.', ''); 
                 }

               
            }else{ 

                $coupon_amount = $coupon->amount;
                $coupon_type = $coupon->type;
                 if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                    $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                    $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                }
                $course_amount_new = $course_amount - $coupon_amount;
                $course_amount_new = number_format((float)$course_amount_new, 2, '.', ''); 

            } 

        }
        // coupon end

        $total_amount = floatval($course_amount_new*100);
        //$subscription_id = $course->subscription_id;
        //$subscription = Subscription::with(['plan'])->where(['id'=>$subscription_id])->first();
        $subscription = Subscription::with(['plan'])->where(['user_id'=>$course->user_id,'is_active'=>1])->first();
        if($subscription){
            $sales_fee_per = $subscription->plan->sales_fee??0;
            $application_fee_amount = ($total_amount*$sales_fee_per)/100;
            //add $3 fees 
           // $application_fee_amount = $application_fee_amount+300;
        }

        $course_user_id = $course->user_id;
        $course_user = User::where(['id'=>$course_user_id])->first();

        if($course_user && $course_user->stripe_account_id!=NULL){
            
            //$stripe_account_id ="acct_1Cw6IFBXcVbfkmm7";
            $stripe_account_id = $course_user->stripe_account_id;
        }else{
            $stripe_account_id ="";
        }

       

        if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
            $course_picture = $course->getFirstMedia('course_picture')->getFullUrl();
        }else{
            $course_picture = asset(config('constants.NO_IMAGE_URL'));
        }


        // Create a PaymentIntent

        try {

            $stripe_secret = getSetting('stripe_secret_key')??'';
            Stripe\Stripe::setApiKey($stripe_secret);

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $total_amount, // Amount in cents (e.g., $10.00)
                'currency' => 'usd',
                'payment_method_types' => ['card'],
                'application_fee_amount' => $application_fee_amount,
                'transfer_data' => [
                    'destination' => $stripe_account_id,
                ],
                'metadata' => [
                    'user_id' => $user->id,
                ],
                'description' => 'Payment for course: ' . $course->title,
            ]);

            // Create a Checkout Session
            //$request->session()->flash('success','Course purchased successfully.');

            $stripe_session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'customer_email' =>$user->email,
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $course->title,
                            'description' => 'Payment for course: ' . $course->title.' ('.$type.')',
                           // 'images' => ['https://example.com/path/to/product-image.jpg'], // Add your product image URL here
                        ],
                        'unit_amount' => $total_amount, // Amount in cents (e.g., $10.00)
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'payment_intent_data' => [
                    'metadata' => [
                        'user_id' => $user->id,
                    ],
                    'application_fee_amount' => $application_fee_amount,
                    'transfer_data' => [
                        'destination' => $stripe_account_id,
                    ],
                ],
                'success_url' => route('course.success'),
                'cancel_url' => route('course.cancel'),
            ]);

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            $request->session()->flash('error',$e->getMessage());
            return redirect()->route('course.cancel');
        } catch (ApiErrorException $e) {

            // Return an error response to the user
            $request->session()->flash('error',$e->getMessage());
            return redirect()->route('course.cancel');
        } catch (Exception $e) {
             $request->session()->flash('error',$e->getMessage());
            return redirect()->route('course.cancel');
        }


        if($type=="online"){

           $course_checkout_data = array('user_id'=>$user->id,'course_id'=>$course_id,'type'=>$type,'actual_amount'=>$course->online_price,'amount'=>$course_amount_new,'discount_amount'=>$coupon_amount,'coupon_id'=>$coupon_id,'course_user_id'=>$course->user_id,'stripe_session_id'=>$stripe_session->id);
           Session::put('course_checkout_data',$course_checkout_data);
        }else{


            $course_checkout_data = array('user_id'=>$user->id,'course_id'=>$course_id,'type'=>$type,'actual_amount'=>$course->download_price,'amount'=>$course_amount_new,'discount_amount'=>$coupon_amount,'coupon_id'=>$coupon_id,'course_user_id'=>$course->user_id,'stripe_session_id'=>$stripe_session->id);
            Session::put('course_checkout_data',$course_checkout_data);
        } 

        
       

        return redirect($stripe_session->url);
    }

    public function courseSuccess(Request $request){

         
        $checkout = Session::get('course_checkout');
        $course_checkout = Session::get('course_checkout_data');
        $transaction = Transaction::create($course_checkout);
        $course_id = $transaction->course_id;
        $course = Course::where(['id'=>$course_id])->first();
        $request->session()->forget('course_checkout');
        $request->session()->forget('course_checkout_data');
        $request->session()->flash('success', __('messages.course_purchased'));
        $request->session()->flash('open_tab2','1');
        return redirect()->route('courses.index');
       // return view('frontend.checkout.success');
    }

    public function courseCancel(Request $request){
         $request->session()->forget('success');
         $request->session()->forget('course_checkout');
         $request->session()->forget('course_checkout_data');
         return view('frontend.checkout.cancel');
    }


    ///


    public function coursePaymentOld(Request $request,$type,$slug){
        if($type=="online" || $type=="download"){

            $user = Auth::user();
            $user_id = $user->id??'';  
            $course = Course::with(['media','tags','category','subcategory','sections'])->where(['slug'=>$slug])->firstOrfail(); 
            $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course->id,'type'=>$type])->first();
            if( $request->session()->get('coupon_course_id')!=$course->id){
                $request->session()->forget('coupon_id');
            }
            $coupon_id = $request->session()->get('coupon_id');
            $coupon = Coupon::where(['id'=>$coupon_id,'is_active'=>true])->first();
            $course_amount_online = $course->online_price;

            if($coupon){  
                if($coupon->limitation=="one_time"){ 
                   $transaction_check_coupon = Transaction::where(['user_id'=>$user_id,'coupon_id'=>$coupon->id])->first();
                   if($transaction_check_coupon){  
                      $course_amount_online = $course->online_price; 
                      $request->session()->flash('errors','Coupon code ' .$coupon->code. ' has already been used.');
                          $request->session()->forget('coupon_id');
                          $request->session()->forget('coupon_course_id');

                    }else{
                            
                        $coupon_amount = $coupon->amount;
                        $coupon_type = $coupon->type;
                         if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                            $coupon_amount =  ($coupon_amount / 100) * $course->online_price;
                            $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                        }
                        $course_amount_online = $course->online_price - $coupon_amount;
                        $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 

                        $request->session()->flash('successs','Coupon code ' .$coupon->code. ' applied  '.$coupon_amount);
                    }

                   
                }elseif($coupon->limitation=="expiration_date"){  
                    if($coupon->expiry_date<=date('Y-m-d')){
                        $course_amount_online = $course->online_price;
                        $request->session()->flash('errors','Coupon code ' .$coupon->code. ' has expired.');
                        $request->session()->forget('coupon_id');
                        $request->session()->forget('coupon_course_id');
                     }else{

                        $coupon_amount = $coupon->amount;
                        $coupon_type = $coupon->type;
                         if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                            $coupon_amount =  ($coupon_amount / 100) * $course->online_price;
                            $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                        }
                        $course_amount_online = $course->online_price - $coupon_amount;
                        $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 
                        $request->session()->flash('successs','Coupon code ' .$coupon->code. ' applied  '.$coupon_amount);

                     }

                   
                }else{ 

                    $coupon_amount = $coupon->amount;
                    $coupon_type = $coupon->type;
                     if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                        $coupon_amount =  ($coupon_amount / 100) * $course->online_price;
                        $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                    }
                    $course_amount_online = $course->online_price - $coupon_amount;
                    $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 
                    $request->session()->flash('successs','Coupon code ' .$coupon->code. ' applied  '.$coupon_amount); 

                } 

            }
            $coupons_id = $coupon->id??NULL;
            $request->session()->forget('coupon_id');
            $request->session()->forget('coupon_course_id');
            return view('frontend.course_payment',compact('course','type','transaction','course_amount_online','coupons_id'));
        }else{
            $request->session()->forget('coupon_id');
            $request->session()->forget('coupon_course_id');
            return redirect()->back();
        }
        
    } 


    public function scormView(Request $request){

        $crypt_course_id = $request->cD;
        $crypt_lesson_id = $request->lD;
        $course_id = Crypt::decryptString($crypt_course_id);
        $lesson_id = Crypt::decryptString($crypt_lesson_id);
        $user = Auth::user();
        if(!$user){
            $request->session()->flash('error', __('messages.please_login_first'));
            return redirect()->back();
        }
        $user_id = $user->id??'';

        $transaction = Transaction::where(['user_id'=>$user_id,'course_id'=>$course_id,'type'=>config('constants.ONLINE_COURSE_TYPE')])->orderBy('id','desc')->first();
        if($transaction || $user_id==config('constants.ROLE_TYPE_SUPERADMIN_ID')){
             $course = Course::with(['media','sections'])->where(['id'=>$course_id])->first();
            $lesson = Lesson::where(['id'=>$lesson_id])->first();
             
            if($lesson->url && Storage::disk('s3')->exists($lesson->url)){
                $url  = Storage::disk('s3')->url($lesson->url);
                return view('frontend.web-view.index',compact('url','course'));

            }else{
                    $request->session()->flash('error', __('messages.file_not_exists'));
                    return redirect()->back();
            }
                
            $request->session()->flash('error', __('messages.file_not_exists'));
            return redirect()->back();
          
        }else{

            $request->session()->flash('error', __('messages.first_purchase_course'));
            return redirect()->back();
        }
       
    }






    public function coursePaymentPay(Request $request){
       //$coupon_id = $request->session()->get('coupon_id');
       $user = Auth::user();    
       $course_id = $request->course_id;
       $type =$request->type;

       $coupon_id = $request->coupon_id;

       // $stripe_secret = env('STRIPE_SECRET');
       $stripe_secret = getSetting('stripe_secret_key')??'';

       $course = Course::where(['id'=>$course_id])->first();

        // new code 
        $course_amount_online = 0;
        $coupon_amount = 0;
        $sales_fee_per = 0;

        if($type=="online"){
         $course_amount = $course->online_price; 
        }else{
            $course_amount = $course->download_price; 
        }

         $coupon = Coupon::where(['id'=>$coupon_id,'is_active'=>true])->first();
            if($coupon){  
                
                if($coupon->limitation=="one_time"){ 
                   $transaction_check_coupon = Transaction::where(['user_id'=>$user->id,'coupon_id'=>$coupon->id])->first();
                   if($transaction_check_coupon){  
                      $course_amount_online = $course_amount; 
                    }else{
                        $coupon_amount = $coupon->amount;
                        $coupon_type = $coupon->type;
                         if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                            $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                            $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                        }
                        $course_amount_online = $course_amount - $coupon_amount;
                        $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 

                    }

                   
                }elseif($coupon->limitation=="expiration_date"){  
                    if($coupon->expiry_date<=date('Y-m-d')){
                        $course_amount_online = $course_amount;
                     }else{

                        $coupon_amount = $coupon->amount;
                        $coupon_type = $coupon->type;
                         if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                            $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                            $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                        }
                        $course_amount_online = $course_amount - $coupon_amount;
                        $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 
                     }

                   
                }else{ 

                    $coupon_amount = $coupon->amount;
                    $coupon_type = $coupon->type;
                     if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                        $coupon_amount =  ($coupon_amount / 100) * $course_amount;
                        $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');
                    }
                    $course_amount_online = $course_amount - $coupon_amount;
                    $course_amount_online = number_format((float)$course_amount_online, 2, '.', ''); 

                } 

            }


        //


       if($course){

                 if($course_amount_online){
                  $total_price = $course_amount_online;
                 }else{
                   $total_price = $course_amount;
                 }

                 //sales_fee
                  //$subscription_id = $course->subscription_id;
                 // $subscription = Subscription::with(['plan'])->where(['id'=>$subscription_id])->first();
                 $subscription = Subscription::with(['plan'])->where(['user_id'=>$course->user_id,'is_active'=>1])->first();
                  if($subscription){
                     $sales_fee_per = $subscription->plan->sales_fee??0;
                  } 
                    $course_user_id = $course->user_id;

                     $course_user = User::where(['id'=>$course_user_id])->first();
                  //

               // $total_price = $course_amount;

           
       }else{
            $response =array('status'=>FALSE,'payment'=>'','message'=>"Course Not found.");
            return $response;
       }
       
        try{

            if($stripe_secret && $total_price){

                // 

                

                if($course_user && $course_user->stripe_account_id!=NULL){
                    //$stripe_account_id ="acct_1Cw6IFBXcVbfkmm7";
                    $stripe_account_id =$course_user->stripe_account_id;
                }else{
                    $stripe_account_id ="";
                }

                $total_amount = floatval($total_price*100);
                $application_fee_amount = ($total_amount*$sales_fee_per)/100;
                //add $3 Transaction fee
                $application_fee_amount = $application_fee_amount+300;
                //$application_fee_amount =$sales_fee??0;
               
                    if($application_fee_amount>0 && $stripe_account_id!=NULL){

                        $stripe = new \Stripe\StripeClient($stripe_secret);
                        $payment = $stripe->charges->create([
                            'amount' =>floatval($total_price*100),
                            'source' => $request->stripeToken,
                            'currency' =>"usd",
                             "description" =>$user->id, 
                            'application_fee_amount' => $application_fee_amount,
                            'on_behalf_of' => $stripe_account_id,
                            'transfer_data' => [
                                'destination' => $stripe_account_id,
                            ],
                            'metadata' => [
                                'user_id' => $user->id,
                            ],
                            
                            
                        ]);
                    }else{

                           Stripe\Stripe::setApiKey($stripe_secret);
                           $payment= Stripe\Charge::create ([
                                    "amount" => $total_price*100,
                                    "currency" => "usd",
                                    "source" => $request->stripeToken,
                                    "description" => '', 
                            ]);
                    }
                    

                // 
               

               $stripe_id = $payment->id;

             if($type=="online"){

               $transaction = Transaction::create(['user_id'=>$user->id,'course_id'=>$course_id,'type'=>$type,'actual_amount'=>$course->online_price,'amount'=>$total_price,'discount_amount'=>$coupon_amount,'txn_id'=>$stripe_id,'coupon_id'=>$coupon_id,'course_user_id'=>$course->user_id]);

              }else{

               $transaction = Transaction::create(['user_id'=>$user->id,'course_id'=>$course_id,'type'=>$type,'actual_amount'=>$course->download_price,'amount'=>$total_price,'txn_id'=>$stripe_id,'coupon_id'=>$coupon_id,'course_user_id'=>$course->user_id]);
              } 

               //coupon id remove
               $request->session()->forget('coupon_id');
               //

               $user->courses()->attach($course_id);

               $request->session()->flash('success', __('messages.payment_successful'));
               $response =array('status'=>TRUE,'payment'=>$payment,'message'=>'payment successful');

            }else{
                $response =array('status'=>false,'message'=>'Invalid coach fees.');
            }
        }catch(\Stripe\Exception\CardException $e) {
          // Since it's a decline, \Stripe\Exception\CardException will be caught
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
          ///die('here');
        } catch (\Stripe\Exception\RateLimitException $e) {
          // Too many requests made to the API too quickly
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
        } catch (\Stripe\Exception\InvalidRequestException $e) {
          // Invalid parameters were supplied to Stripe's API
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
        } catch (\Stripe\Exception\AuthenticationException $e) {
          // Authentication with Stripe's API failed
          // (maybe you changed API keys recently)
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
        } catch (\Stripe\Exception\ApiConnectionException $e) {
          // Network communication with Stripe failed
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
        } catch (\Stripe\Exception\ApiErrorException $e) {
          // Display a very generic error to the user, and maybe send
           $errorMsg=$e->getHttpStatus().' '.$e->getError()->message;
           $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
          // yourself an email
        } catch (Exception $e) {
          // Something else happened, completely unrelated to Stripe
          $response =array('status'=>FALSE,'payment'=>'','message'=>$errorMsg);
        }
        return $response;
    }

    public function userMemberships(Request $request){


        $user = Auth::user();
        $stripe_connect_url = "https://connect.stripe.com/oauth/authorize?response_type=code&client_id=".config('services.stripe.client_id')."&scope=read_write";

        $plans = Plan::with(['features'])->where(['is_active'=>true])->get();
        return view('frontend.user-memberships',compact('plans','stripe_connect_url','user'));
    }


    public function viewMemberships(Request $request){
        
        $id = $request->id;
        $subscription = Subscription::with(['plan'])->where(['id'=>$id])->firstOrfail();
        return view('frontend.membership.view-membership',compact('subscription'));
    }



    public function getUserMemberships(Request $request){

        $user = auth()->user();
        $subscriptions = Subscription::with(['plan'])->where(['user_id'=>$user->id??'']); 
         $subscriptions = $subscriptions->select(\DB::raw(with(new Subscription)->getTable().'.*'))->groupBy('id');
        return DataTables::of($subscriptions)

            ->editColumn('plan.name', function ($subscription) {
                return $subscription->plan->name??'';
            })
            ->editColumn('current_period_start', function ($subscription) {
                return date("F-d-Y",$subscription->current_period_start);
            })
            ->editColumn('current_period_end', function ($subscription) {
                return date("F-d-Y",$subscription->current_period_end);
            })
            ->editColumn('is_active', function ($subscription) {
                if($subscription->is_active == TRUE )
                {
                    return "<span class='badge bg-success'>".__('website.common.active')."</span>";
                }else{
                    return "<span class='badge bg-danger'>".__('website.common.inactive')."</span>";
                }
            })
             
            
            ->addColumn('action', function ($subscription) {
                $return ='<button onclick="openPlanModel('.$subscription->id.')" role="button" class="badge bg-success border-0 me-2">'.__('buttons.view').'</button>';
                if($subscription->is_active){
                     $return .='<a href="'.route("stripe.subcription.cancelSubscription",$subscription->id).'" onclick="return confirm(\''.__('messages.confirm_unsubscribe').'\');" class="badge bg-danger text-white ml-5">'.__('buttons.unsubscribe').'</a>';
                }
               
                return $return;
            })
            ->rawColumns(['is_active','action','view'])
            ->make(true);

    }

    /**
     * Show the access denied page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function accessDenied(){
        return view('access-denied');
    }

    public function about(Request $request){
        $plans = Plan::with(['features'])->where(['is_active'=>true])->get();
        $email = Setting::where('option_name','email')->first();
        $contact_number = Setting::where('option_name','contact_number')->first();
        return view('frontend.about',compact('plans','email','contact_number'));
    }


    public function contactSave(Request $request){
             
        $rules = [
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email',
            'phone'=>'required|numeric|digits:10',
            'comment'=>'required'
        ];

        $data = $request->all();
        $validator = Validator::make($data, $rules);
        if($validator->fails())
        return redirect()->back()->withErrors($validator)->withInput();
        $user = Auth::user();
        if($user){
            $data["user_id"] = $user->id;
        }
        $contact = Contact::create($data);
        return redirect()->route('about')->with('success', __('messages.submit_successful'));
    }


    public function userProfile(Request $request,$slug){
        $user_review_count = 0;
        $course_like_count = 0;
        $course_purchase_count = 0;
        //$user_details = User::where(['id'=>$user_id])->firstOrfail();
        $user_details = User::where(['slug'=>$slug])->firstOrfail();
        $courses = Course::with(['reviews'])->where(['user_id'=>$user_details->id,'is_active'=>1,'is_approved'=>1])->get();
        $reviews = Review::with(['user'])->where(['course_user_id'=>$user_details->id,'is_approved'=>true])->get();
        $user_review_count = Review::where(['course_user_id'=>$user_details->id,'is_approved'=>true])->count();
        $course_like_count = Like::where(['course_user_id'=>$user_details->id])->count();
        $course_purchase_count = Transaction::where(['course_user_id'=>$user_details->id])->count();
                   
        return view('frontend.profile',compact('user_details','courses','reviews','user_review_count','course_like_count','course_purchase_count'));
    }

    public function searchCourse(Request $request){

        //
        $request->session()->forget('search_title'); 
        $request->session()->forget('search_categories'); 
        $request->session()->forget('search_sub_categories'); 
        $request->session()->forget('search_tags'); 
        $request->session()->forget('is_download'); 
        $request->session()->forget('price_range_min'); 
        $request->session()->forget('price_range_max'); 
        $request->session()->forget('sort_by');

        //

        $search_title = $request->search_title??'';
        $category_id = $request->category_id??'';
        $tag_id = $request->tag_id??'';

        if($search_title){
           session(['search_title' => $search_title]); 
        }
        if($category_id){
           session(['search_categories' =>[$category_id]]); 
        }

        if($tag_id){
           session(['search_tags' =>[$tag_id]]); 
        }
        return redirect()->route('course-filter');
    }

    public function courseFilter(Request $request){  
        $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->get();
        $tags = Tag::where(['is_active'=>TRUE])->get();
        return view('frontend.course-filter',compact('categories','tags'));
    }


    public function getFilterCourses(Request $request){ 

        $title = $request->title??'';
        $sort_by = $request->sort_by??'most_relevant';
        $is_download = $request->is_download??'';
        $price_range_min = $request->price_range_min??'0';
        $price_range_max = $request->price_range_max??'1000';
        $categories = $request->categories??[];
        $sub_categories = $request->sub_categories??[];
        $tags = $request->tags??[];

        //
        session(['is_download' => $is_download]);
        session(['price_range_min' => $price_range_min]);
        session(['price_range_max' => $price_range_max]);
        session(['search_categories' => $categories]);
        session(['search_sub_categories' => $sub_categories]);
        session(['search_tags' => $tags]);
        session(['search_title' => $title]);
        session(['sort_by' => $sort_by]);
        //
        $courses = Course::with(['media','category','subCategory','reviews','tags'])->where(['is_active'=>true,'is_approved'=>true])->withCount('transactions')->withCount('reviews')->withAvg('reviews', 'rating');

        if($is_download){
            
            $courses->where('is_download', '=',$is_download);
        }
        if($price_range_min){
           
            $courses->where('online_price', '>=',$price_range_min);
        }

        if($price_range_max){
            $courses->where('online_price', '<=',$price_range_max);
        }

        if(!empty($categories)){
            $courses->whereHas('category', function($query) use($categories){
                
                $query->whereIn('id',$categories);
            });
        }

        if(!empty($sub_categories)){
            $courses->whereHas('subCategory', function($query) use($sub_categories){
                $query->whereIn('id',$sub_categories);
            });
        }

        if(!empty($tags)){
            $courses->whereHas('tags', function($query) use($tags){
                $query->whereIn('id',$tags);
            });
        }

        if($title){
            $courses->where('title', 'like', '%'.$title.'%');
        }

        if($sort_by=="most_reviewed"){
            $courses->orderByDesc('reviews_count');
        }elseif($sort_by=="highest_rated"){
            $courses->orderByDesc('reviews_avg_rating');
        }elseif($sort_by=="newest"){
            $courses->orderByDesc('id');
        }else{
             $courses->orderByDesc('transactions_count');
        }
        
        
        $courses = $courses->paginate(50);
       return view('frontend.inc_course_filter',compact('courses'));
    }
    


    public function privacyPolicy(Request $request){
        return view('frontend.privacy-policy');
    }

    public function terms(Request $request){
        return view('frontend.term');
    }

    public function eula(Request $request){
        return view('frontend.eula');
    }

    public function returnPolicy(Request $request){
        return view('frontend.return_policy');
    }

    public function disclaimer(Request $request){
        return view('frontend.disclaimer');
    }

    public function acceptablePolicy(Request $request){
        return view('frontend.acceptable_policy');
    }


    public function userCourse(Request $request){
     return view('admin.courses.index');
    }


    public function courseDetail(Request $request){
        return view('frontend.customers.course-detail');
    }

    public function courseSection(Request $request){
        return view('frontend.customers.course-section');
    }

    public function courseOverview(Request $request){
        return view('frontend.customers.course-builder-overview');
    }


    public function subCategories(Request $request){
       $categories = $request->category_id??[];
       $sub_categories = Category::whereIn('parent_id',$categories)->where(['is_active'=>TRUE])->get();

       $html = "";
       if(count($sub_categories)>0){
        $html .='';
        foreach($sub_categories as $sub_category){
          
             $html .='<div class="d-flex justify-content-between">';
             $html .='<label class="form-label">'.$sub_category->title.'</label>';
             $html .='<input class="form-check-input subcategory" type="checkbox" name="sub_categories[]" value="'.$sub_category->id.'">';
             $html .='</div>';  
        }
         return response()->json(['html'=>$html]);
       }  

    }

    public function subscribe(Request $request){

       $rules = [
             'email' => 'required|email|unique:'.with(new NewsLetter)->getTable().',email',
        ];

        $data = $request->all();
        $validator = Validator::make($data, $rules);
        if($validator->fails())
        return redirect()->back()->withErrors($validator)->withInput();
        //return redirect()->back()->with('error','Not Subscribe');  
        $newsletter = NewsLetter::create($data);
        return redirect()->back()->with('success', __('messages.subscribe_successful'));

    }


    public function submitReview(Request $request){
        $user = Auth::user();
        $user_id = $user->id??NULL;
        $rules = [
             'comment' => 'required',
             'rating' => 'required',
        ];

        $data = $request->all();
        $validator = Validator::make($data, $rules);
        if($validator->fails())
        return redirect()->back()->withErrors($validator)->withInput();

        if($user){
           $course_user = Course::where('id',$request->course_id)->first();
           $datas = array(
            'course_id'=> $request->course_id,
            'user_id'=> $user_id,
            'course_user_id'=> $course_user->user_id,
            'comment'=> $request->comment,
            'rating'=> $request->rating,
        );
        $reviews = Review::create($datas);
        return redirect()->back()->with('success', __('messages.review_added'));
        }else{
        return redirect()->back()->with('error', __('messages.please_login_for_rating'));    
        }

    }   

    public function verifyCoupon(Request $request){
  
        $user_id = Auth::id();
        $coupon_code = $request->coupon_code;
        $amount = $request->amount;
        $download_price = $request->download_price;
        $course_id = $request->course_id;
        $coupon = Coupon::where(['code'=>$coupon_code,'is_active'=>true])->first();
        if(!$user_id){
           return response()->json(['status'=>false,'message'=>__('messages.please_login_for_coupon')]); 
        }
        if($coupon){

                $coupon_amount = $coupon->amount;
                 $coupon_amount_d = $coupon->amount;
                $coupon_type = $coupon->type;
                if($coupon_type == strtolower(config('constants.COUPONS_TYPE.percentage'))){
                    $coupon_amount =  ($coupon_amount / 100) * $amount;
                    $coupon_amount =   number_format((float)$coupon_amount, 2, '.', '');

                    $coupon_amount_d =  ($coupon_amount / 100) * $download_price;
                    $coupon_amount_d =   number_format((float)$coupon_amount_d, 2, '.', '');

                }
                $order_total = $amount - $coupon_amount;
                $order_total = number_format((float)$order_total, 2, '.', '');


                if($coupon->limitation=="one_time"){        
                    $transaction = Transaction::where(['user_id'=>$user_id,'coupon_id'=>$coupon->id])->first();
                    if($transaction){ 
                          //$request->session()->put('coupon_id',  $coupon->id);
                         return response()->json(['status'=>false,'message'=>__('messages.coupon_already_used')]);
                    }
                }elseif($coupon->limitation=="expiration_date"){
                     if($coupon->expiry_date<=date('Y-m-d')){
                        //$request->session()->put('coupon_id',  $coupon->id);
                        return response()->json(['status'=>false,'message'=>__('messages.coupon_expired')]);
                     }
                }

                if($coupon_amount >= $amount || $coupon_amount_d >= $download_price){
                   return response()->json(['status'=>false,'message'=>__('messages.coupon_not_applicable')]);
                }

            $request->session()->put('coupon_id',  $coupon->id);
            $request->session()->put('coupon_course_id',  $course_id);
           return response()->json(['status'=>true,'message'=>__('messages.coupon_applied'),'coupon_id'=>$coupon->id,'discount_value'=>$coupon_amount,'order_total'=>$order_total]);
        }
        else{
            return response()->json(['status'=>false,'message'=>__('messages.invalid_coupon')]);
        }

    } 


    public function courseLike(Request $request){
      $course_id = $request->course_id;
      $course_user_id = $request->course_user_id;
      $user = Auth::user();
      $user_id = $user->id??NULL;
      $course = Course::where(['id'=>$course_id])->first();
      $course_like = Like::where(['course_id'=>$course_id,'user_id'=>$user_id])->first();
      if(empty($course_like)){
        $data = array(
            'course_id'=>$course_id,
            'course_user_id'=>$course_user_id,
            'user_id'=> $user_id,
        );
       $like = Like::create($data);
       return response()->json(['status'=>true,'message'=>__('messages.course_liked'),'is_like'=>1]);

      }else{
        Like::where(['course_id'=>$course_id,'user_id'=>$user_id])->delete(); 
        return response()->json(['status'=>true,'message'=>__('messages.course_unliked'),'is_like'=>0]);
      }
   
  } 



    public function downloadAwsFolder($folderPath){
        // Initialize AWS S3 client
        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => config('filesystems.disks.s3.region'),
            'credentials' => [
                'key'    => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        $bucket = config('filesystems.disks.s3.bucket');

        // Create a temporary directory to store downloaded files
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        // List objects in the folder
        $objects = $s3->getIterator('ListObjects', [
            'Bucket'    => $bucket,
            'Prefix'    => $folderPath,
        ]);

        // Download each object (file) to the temporary directory
        foreach ($objects as $object) {
            $key = $object['Key'];
            $localFilePath = $tempDir . '/' . basename($key);

            // Download the object
            $result = $s3->getObject([
                'Bucket' => $bucket,
                'Key'    => $key,
                'SaveAs' => $localFilePath,
            ]);
        }

        // Create a zip file
        $zipFilePath = storage_path("app/{$folderPath}.zip");
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $files = glob("{$tempDir}/*");
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        }

        // Clean up temporary directory
        foreach ($files as $file) {
            unlink($file);
        }
        rmdir($tempDir);

        // Download the zip file
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    } 



}
