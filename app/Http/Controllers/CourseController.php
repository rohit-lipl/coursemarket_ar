<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Course;
use App\Models\CourseTag;
use App\Models\Section;
use App\Models\Review;
use App\Models\Plans;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\Lesson;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;
use Illuminate\Support\Str;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       $user = Auth::user();
       $user_id = $user->id;

       $subcription = Subscription::where(['user_id'=>$user_id,'is_active'=>true])->orderBy('id','desc')->first();
       $user_purchase_courses = Course::with(['media','category','subCategory','reviews','transactions'])
        ->whereHas('transactions', function($query) use($user_id){
                $query->where('user_id',$user_id);
        })->get();
       $user_courses = Course::with(['media','category','subCategory','reviews'])->where(['user_id'=>$user_id])->get();

       return view('frontend.courses.mycourse',compact('user_courses','user_purchase_courses','subcription'));  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {   
        $user_id = Auth::user()->id;
        $subcription = Subscription::where(['user_id'=>$user_id,'is_active'=>true])->orderBy('id','desc')->first();
        if($subcription && $subcription->available_course_count > 0){
        $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->pluck('title','id');
        $tags = Tag::where(['is_active'=>TRUE])->pluck('title','id');
        return view('frontend.courses.course-create',compact('categories','tags')); 
        }else{
         return redirect()->route('courses.index')->with('error', __('messages.no_subscription_found'));  
        }
 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $user_id = Auth::user()->id;
        $subcription = Subscription::where(['user_id'=>$user_id,'is_active'=>true])->orderBy('id','desc')->first();
       
        if($subcription && $subcription->available_course_count > 0){
         $available_course_count = $subcription->available_course_count;
            $rules = [
                'title'=>'required',
                'description'=>'required',
                'category'=>'required',
                // 'subcategory'=>'required',
                'online_price'=>'required|numeric',
                // 'old_price' => 'numeric',
                'course_picture'=>[
                    'file',
                    'image',
                    'max:'.(config('media-library.max_file_size') / 1024),
                ],

            ];

            $request->validate($rules);
            $data = $request->all();


            $slug = Str::slug($request->title);
            // Check if the slug already exists in the database
            if (Course::where('slug', $slug)->exists()) {
                // If it exists, generate a new slug with a unique identifier
                $i = 1;
                while (Course::where('slug', $slug)->exists()) {
                    $slug = Str::slug($request->title) . '-' . $i;
                    $i++;
                }
            }

            $data['user_id'] = $user_id;
            $data['title'] = $request->title??NULL;
            $data['slug'] = $slug??NULL;
            $data['description'] = $request->description??NULL;
            $data['category_id'] = $request->category??NULL;
            $data['subcategory_id'] = $request->subcategory??NULL;
            $data['length'] = $request->length??NULL;
            $data['download_price'] = $request->download_price??NULL;
            $data['online_price'] = $request->online_price??NULL;
            $data['old_price'] = $request->old_price??NULL;
            $data['is_download'] = $request->is_download??0;
            $data['subscription_id'] = $subcription->id??'';

            if($request->has('save') && $request->input('save') === '1') { 
             $data['is_complete'] = '1';
            }

            $course = Course::create($data);
            $update_available_course_count = $available_course_count-1;
            $subcription->update(['available_course_count'=>$update_available_course_count]);

            $course->tags()->sync($request->input('tag'));
            
            if($request->hasFile('course_picture')){
                $file = $request->file('course_picture');
                //$customname = 'I/'.time() . '.' . $file->getClientOriginalExtension();
                //$get_path =  Storage::disk('s3')->put($customname, $file);
               // $course->update(['poster_image_url'=>$get_path]);
                $customname = time() . '.' . $file->getClientOriginalExtension();
                $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_picture');
            }

            if($request->hasFile('course_video')){
                $file = $request->file('course_video');
                $customname = 'V/'.time() . '.' . $file->getClientOriginalExtension();
                $get_path =  Storage::disk('s3')->put($customname, $file);
                $course->update(['preview_video_url'=>$get_path]);
               // $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_video');
            }
            return redirect()->route('courses.edit', [$course->id])->with('success', __('messages.course_added'));

       }else{

       return redirect()->route('courses.index')->with('error', __('messages.no_subscription_found'));

        }


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request,Course $course)
    {  
       $user_id = Auth::user()->id;
       if($user_id!=$course->user_id){
            $request->session()->flash('danger', __('messages.access_denied'));
            return redirect()->route('home');
       }
       
        //if(Storage::disk('s3')->exists($course->poster_image_url)) {
        if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
            //$poster_image_url = Storage::disk('s3')->url($course->poster_image_url);
            $poster_image_url = $course->getFirstMedia('course_picture')->getFullUrl();
        }else{
            $poster_image_url = "";
        }

        if($course->preview_video_url && Storage::disk('s3')->exists($course->preview_video_url)) {
            $preview_video_url = Storage::disk('s3')->url($course->preview_video_url);
        }else{
            $preview_video_url = "";
        }
       $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->pluck('title','id');
       $tags = Tag::where(['is_active'=>TRUE])->pluck('title','id');
       return view('frontend.courses.course-create',compact('categories','tags','course','preview_video_url','poster_image_url')); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course)
    {   

        if($request->has('save') && $request->input('save') ==='1') { 
             $data['is_complete'] = '1';
             $course->update($data);
             return redirect()->back()->with('success', __('messages.course_sent_for_approval'));
        }

        $rules = [
            'title'=>'required',
            'description'=>'required',
            'category'=>'required',
            // 'subcategory'=>'required',
            'online_price'=>'required',
            'course_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],

        ];

        $request->validate($rules);
        $data = $request->all();
        $data['user_id'] = Auth::user()->id;
        $data['title'] = $request->title??NULL;
        $data['description'] = $request->description??NULL;
        $data['category_id'] = $request->category??NULL;
        $data['subcategory_id'] = $request->subcategory??NULL;
        $data['length'] = $request->length??NULL;
        $data['download_price'] = $request->download_price??NULL;
        $data['online_price'] = $request->online_price??NULL;
        $data['old_price'] = $request->old_price??NULL;
        $data['is_download'] = $request->is_download??0;

        

        $course->update($data); 
        $course->tags()->sync($request->input('tag'));
        
        if($request->hasFile('course_picture')){
            //delete old file
            // if(Storage::disk('s3')->exists($course->poster_image_url)) {
            //     $poster_image_url = Storage::disk('s3')->url($course->poster_image_url);
            //     $this->deleteS3ObjectByUrl($poster_image_url);
            // }
            //
            $file = $request->file('course_picture');
           // $customname = 'I/'.time() . '.' . $file->getClientOriginalExtension();
           // $get_path =  Storage::disk('s3')->put($customname, $file);
            //$course->update(['poster_image_url'=>$get_path]);
            $customname = time() . '.' . $file->getClientOriginalExtension();
            $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_picture');
        }

        if($request->hasFile('course_video')){
            //delete old file
            if($course->preview_video_url && Storage::disk('s3')->exists($course->preview_video_url)) {
                $preview_video_url = Storage::disk('s3')->url($course->preview_video_url);
                $this->deleteS3ObjectByUrl($preview_video_url);
            }
            //
            $file = $request->file('course_video');
            //$customname = 'V/'.time() . '.' . $file->getClientOriginalExtension();
            $customname = 'V/'.time();
            $get_path =  Storage::disk('s3')->put($customname, $file);
            $course->update(['preview_video_url'=>$get_path]);

           // $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_video');
        }         
        return redirect()->route('courses.edit', [$course->id])->with('success', __('messages.course_updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Course $course){
        $transaction = Transaction::where(['course_id'=>$course->id])->first();
        if($transaction){
            $request->session()->flash('danger',__('This course has been purchased by some people, you cannot delete it.'));
        }else{
            $lessons = Lesson::where(['course_id'=>$course->id])->get();
            foreach($lessons as $lesson){
                if($lesson->url && Storage::disk('s3')->exists($lesson->url)) {
                    $lession_url = Storage::disk('s3')->url($lesson->url);
                    if($lesson->is_scorm){
                        $this->deleteS3Folder('scorm/'.$lesson->id);
                    }else{
                        $this->deleteS3ObjectByUrl($lession_url);
                    }
                }
            }

            if($course->preview_video_url && Storage::disk('s3')->exists($course->preview_video_url)) {
                $preview_video_url = Storage::disk('s3')->url($course->preview_video_url);
                $this->deleteS3ObjectByUrl($preview_video_url);
            }

            $course->delete();
            $request->session()->flash('danger',__('global.messages.delete'));
        }
        
        return redirect()->route('courses.index');
    }

    public function courseSubcategory(Request $request){
       $category_id = $request->category_id;
       $categories = Category::where(['is_active'=>TRUE,'parent_id'=>$category_id])->get();
       $html = "";
       if($categories->count()>0){
        $html .='';
        foreach($categories as $category){
          $html .='<option value="'.$category->id.'">'.$category->title.'</option>';
        }
         return response()->json(['html'=>$html]);
       }  

    }



    function deleteS3ObjectByUrl($url)
    {
        // Extract bucket name and key from the URL
        $urlParts = parse_url($url);
        $bucketName = config('filesystems.disks.s3.bucket');
        $key = ltrim($urlParts['path'], '/');

        // Initialize the S3 client
        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => config('filesystems.disks.s3.region'),
            'credentials' => [
                'key'    => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        // Delete the object
        try {
            $s3->deleteObject([
                'Bucket' => $bucketName,
                'Key'    => $key,
            ]);
            
            // Object deleted successfully
            echo "Object deleted successful.";
        } catch (\Exception $e) {
            // Handle any errors
            echo "Error deleting object: " . $e->getMessage();
        }
    }

    function deleteS3Folder($folderPath)
    {
        // Initialize the S3 client
        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => config('filesystems.disks.s3.region'),
            'credentials' => [
                'key'    => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        // List objects in the folder
        $objects = $s3->getIterator('ListObjects', [
            'Bucket'    => config('filesystems.disks.s3.bucket'),
            'Prefix'    => $folderPath
        ]);

        // Delete each object
        foreach ($objects as $object) {
            $s3->deleteObject([
                'Bucket' => config('filesystems.disks.s3.bucket'),
                'Key'    => $object['Key'],
            ]);
        }

        // Delete the folder itself (empty folder deletion)
        $s3->deleteObject([
            'Bucket' => config('filesystems.disks.s3.bucket'),
            'Key'    => $folderPath,
        ]);

        echo "Folder deleted successful.";
    }
    





}
