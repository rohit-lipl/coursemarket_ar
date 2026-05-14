<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\Categories;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\Tags;
use App\Http\Controllers\Admin\Plans;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BannerController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StripeWebhook\StripeWebhookController;

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LinkedinController;
use App\Http\Controllers\Auth\FacebookController;


use App\Http\Controllers\SellerController;
use App\Http\Controllers\PaymentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes(['verify' => true]);

Route::get('/language/{locale}', function ($locale) {
    abort_unless(array_key_exists($locale, config('app.supported_locales')), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');


//
Route::get('create-account', [SellerController::class, 'createAccount']);
Route::get('oauth/callback', [SellerController::class, 'handleOAuthCallback']);




//

// Route::get('/{url?}', [HomeController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/uploadDirectory', [CourseController::class, 'uploadDirectory'])->name('uploadDirectory');
Route::get('/uploadDirectoryAWS', [CourseController::class, 'uploadDirectoryAWS'])->name('uploadDirectoryAWS');
Route::post('/uploadzip', [CourseController::class, 'uploadzip'])->name('uploadzip');
//Route::get('/my-courses', [HomeController::class, 'myCourses'])->name('my-courses');
Route::get('/course-details/{slug}', [HomeController::class, 'courseDetails'])->name('course-details');
Route::get('/user-profile/{slug}', [HomeController::class, 'userProfile'])->name('user-profile');
Route::get('/account-setting', [HomeController::class, 'accountSetting'])->name('account-setting');
Route::get('/course-filter', [HomeController::class, 'courseFilter'])->name('course-filter');
Route::post('/subcategories', [HomeController::class, 'subCategories'])->name('subcategories');
Route::post('/getFilterCourses', [HomeController::class, 'getFilterCourses'])->name('getFilterCourses');
Route::any('/searchCourse', [HomeController::class, 'searchCourse'])->name('searchCourse');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/eula', [HomeController::class, 'eula'])->name('eula');
Route::get('/return-policy', [HomeController::class, 'returnPolicy'])->name('return-policy');
Route::get('/disclaimer', [HomeController::class, 'disclaimer'])->name('disclaimer');
Route::get('/acceptable-policy', [HomeController::class, 'acceptablePolicy'])->name('acceptable-policy');

Route::any('/handleWebhook', [StripeWebhookController::class, 'handleWebhook'])->name('handleWebhook');
Route::post('verifyCoupon', [HomeController::class, 'verifyCoupon'])->name('verifyCoupon');





//customers
Route::get('/course-detail', [HomeController::class, 'courseDetail'])->name('course-detail');
Route::post('/showVideoPreview', [HomeController::class, 'showVideoPreview'])->name('showVideoPreview');
Route::post('/showLessonVideo', [HomeController::class, 'showLessonVideo'])->name('showLessonVideo');
Route::post('/showLessonFile', [HomeController::class, 'showLessonFile'])->name('showLessonFile');
Route::post('/showLessonFileDownload', [HomeController::class, 'showLessonFileDownload'])->name('showLessonFileDownload');
Route::get('/clickToDownload', [HomeController::class, 'clickToDownload'])->name('clickToDownload');
Route::get('/scorm-view', [HomeController::class, 'scormView'])->name('scorm-view');
Route::get('/course-section', [HomeController::class, 'courseSection'])->name('course-section');
Route::get('/course-overview', [HomeController::class, 'courseOverview'])->name('course-overview');
Route::get('/blob-url', [HomeController::class, 'blobUrl'])->name('blob-url');
Route::post('/videoPlayRequest', [HomeController::class, 'videoPlayRequest'])->name('videoPlayRequest');


//admins
Route::get('/user-listing', [HomeController::class, 'userlisting'])->name('user-listing');
Route::get('/user-edit', [HomeController::class, 'userEdit'])->name('user-edit');
Route::get('/user-course', [HomeController::class, 'userCourse'])->name('user-course');

//subcribe newsletter
Route::post('subscribe', [HomeController::class, 'subscribe'])->name('subscribe');
Route::post('submi-review', [HomeController::class, 'submitReview'])->name('submit-review');
Route::post('contact-save', [HomeController::class, 'contactSave'])->name('contact-save');

Route::get('admin', [AdminAuthController::class, 'admin'])->name('admin');
Route::group(['prefix'=>'admin','as'=>'admin.'], function(){

Route::get('login', [AdminAuthController::class, 'index'])->name('login');
Route::post('admin-login', [AdminAuthController::class, 'adminLogin'])->name('admin-login'); 
Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

});

// for google login
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

  // for linkdin  login                                             
Route::get('auth/linkedin', [LinkedinController::class, 'redirectToLinkedIn'])->name('auth.linkedin');
Route::get('auth/linkedin/callback', [LinkedinController::class, 'handleLinkedInCallback']);

 //for facebook login
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);



// front user signup

  Route::group(['middleware' => ['auth']], function(){

  	Route::get('/stripe/subcribe/{planId?}', [StripeController::class, 'subcribe'])->name('stripe.subcription.subcribe');
		Route::get('/stripe/subcription/success', [StripeController::class, 'success'])->name('stripe.subcription.success');
		Route::get('/stripe/subcription/cancel', [StripeController::class, 'cancel'])->name('stripe.subcription.cancel');
		Route::get('/stripe/subcription/cancelSubscription/{id}', [StripeController::class, 'cancelSubscription'])->name('stripe.subcription.cancelSubscription');


  	//Route::get('/course-payment/{type}/{slug}', [HomeController::class, 'coursePayment'])->name('course-payment');
  	Route::get('/course-payment', [HomeController::class, 'coursePayment'])->name('course-payment');
		Route::get('/course/success', [HomeController::class, 'courseSuccess'])->name('course.success');
		Route::get('/course/cancel', [HomeController::class, 'courseCancel'])->name('course.cancel');

		Route::post('/coursePaymentPay', [HomeController::class, 'coursePaymentPay'])->name('coursePaymentPay');
		Route::get('/user-memberships', [HomeController::class, 'userMemberships'])->name('user-memberships');
		Route::post('/view-membership', [HomeController::class, 'viewMemberships'])->name('view-membership');
		Route::post('/getUserMemberships', [HomeController::class, 'getUserMemberships'])->name('getUserMemberships');

		// for course like
		Route::post('course-like', [HomeController::class, 'courseLike'])->name('course-like');

  // for users
    Route::get('/user-logout', [UserController::class, 'userLogout'])->name('user-logout');
    Route::get('/users-profile', [UserController::class, 'usersProfile'])->name('users-profile');
    Route::post('/user-update-profile', [UserController::class, 'userUpdateProfile'])->name('user-update-profile');
    Route::post('/update-user-social-link', [UserController::class, 'updateUserSocialLink'])->name('update-user-social-link');

  
   //course route
    Route::resource('courses', CourseController::class);
    Route::post('/course-subcategory', [CourseController::class, 'courseSubcategory'])->name('course-subcategory');

   //sections 
    Route::get('/sections/{id}', [SectionController::class, 'sections'])->name('sections'); 
    Route::post('/submit-section', [SectionController::class, 'submitSection'])->name('submit-section');
    Route::post('getSections', [SectionController::class, 'getSections'])->name('getSections');
    Route::get('sections/edit', [SectionController::class, 'edit'])->name('sections.edit');
    Route::post('sections/delete/{id}', [SectionController::class, 'delete'])->name('sections.delete');

    //lessons
    Route::get('/lessons/{id}', [LessonController::class, 'lessons'])->name('lessons'); 
    Route::post('/submit-lesson', [LessonController::class, 'submitLesson'])->name('submit-lesson');

    Route::post('/add-lesson', [LessonController::class, 'addLesson'])->name('add-lesson');

 
  });



  
   
Route::group(['middleware' => ['auth','admin']], function(){
  
	Route::get('access-denied', [HomeController::class, 'accessDenied'])->name('access-denied');

	Route::group(['middleware' => ['verified'],'prefix'=>'admin','as'=>'admin.'], function(){

	Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
	// Route::resource('profile', ProfileController::class)->only(['index', 'store'])->middleware('password.confirm');
	
	Route::resource('profile', ProfileController::class)->only(['index', 'store']);

	Route::resource('users', UsersController::class);
	Route::post('users/getUsers', [UsersController::class, 'getUsers'])->name('users.getUsers');
	Route::get('users/{user}/status',[UsersController::class, 'status'])->name('users.status');


	//For Categories
	// Route::resource('categories', Categories::class)->except(['show']);
	Route::resource('categories', Categories::class);
	Route::post('categories/getCategories', [Categories::class, 'getCategories'])->name('categories.getCategories');
	Route::get('categories/{category}/status', [Categories::class, 'status'])->name('categories.status');


	//for tags
	Route::resource('tags', Tags::class);
	Route::post('tags/getTags', [Tags::class, 'getTags'])->name('tags.getTags');
	Route::get('tags/{tag}/status', [Tags::class, 'status'])->name('tags.status');

	// for plans
	Route::resource('plans', Plans::class);
	Route::post('plans/getPlans', [Plans::class, 'getPlans'])->name('plans.getPlans');
	Route::get('plans/{plan}/status', [Plans::class, 'status'])->name('plans.status');

  //for courses
  Route::resource('admin-courses', CoursesController::class);
  Route::post('admin-courses/getCourses', [CoursesController::class, 'getCourses'])->name('admin-courses.getCourses');
	Route::get('admin-courses/{course}/status', [CoursesController::class, 'status'])->name('admin-courses.status');
	Route::get('admin-courses/{id}/{status}/approveStatus', [CoursesController::class, 'approveStatus'])->name('admin-courses.approveStatus');
	Route::get('admin-courses/{course}/premiumStatus', [CoursesController::class, 'premiumStatus'])->name('admin-courses.premiumStatus');
	Route::get('admin-courses/{course}/topStatus', [CoursesController::class, 'topStatus'])->name('admin-courses.topStatus');

	// for coupon
	 Route::resource('coupons', CouponController::class);
	 Route::post('coupons/getCoupons', [CouponController::class, 'getCoupons'])->name('coupons.getCoupons');
	 Route::get('coupons/{coupon}/status', [CouponController::class, 'status'])->name('coupons.status');

	 // for review
	 Route::resource('reviews', ReviewController::class);
	 Route::post('reviews/getReviews', [ReviewController::class, 'getReviews'])->name('reviews.getReviews');
	 Route::get('reviews/{review}/status', [ReviewController::class, 'status'])->name('reviews.status');

	 // for contacts
	 	Route::resource('contacts', ContactController::class);
	 	Route::post('contacts/getContacts', [ContactController::class, 'getContacts'])->name('contacts.getContacts');
	 //for transaction id	
	 	Route::resource('transactions', TransactionController::class);
	 	Route::post('transactions/getTransactions', [TransactionController::class, 'getTransactions'])->name('transactions.getTransactions');

	 	//for subscription	
	 	Route::resource('subscriptions', SubscriptionController::class);
	 	Route::post('subscriptions/getSubscriptions', [SubscriptionController::class, 'getSubscriptions'])->name('subscriptions.getSubscriptions');

	 	Route::get('subscriptions/{id}/status', [SubscriptionController::class, 'status'])->name('subscriptions.status');

	 	//for pages
	 	Route::resource('pages', PageController::class);
	 	
	 	//for banners
	 	Route::resource('banners', BannerController::class);
	 	Route::post('banners/getBanners', [BannerController::class, 'getBanners'])->name('banners.getBanners');
	  Route::get('banners/{banner}/status', [BannerController::class, 'status'])->name('banners.status');

		Route::group(['middleware' => ['check_permission']], function(){
			 Route::resource('settings', SettingsController::class)->only(['index', 'store']);
		});

	});
});
