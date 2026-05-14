<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;
use Illuminate\Support\Facades\Storage;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.courses.index');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getCourses(Request $request){
        
        $courses = Course::with(['user']); 
        $courses = $courses->select(\DB::raw(with(new Course)->getTable().'.*'))->groupBy('id');
        return DataTables::of($courses)
            ->editColumn('title', function ($course) {
                return isset($course->title)?$course->title:'';
            })
            ->addColumn('user.first_name', function ($course) {
                return isset($course->user)?$course->user->first_name:'';
            })
            ->addColumn('user.email', function ($course) {
                return isset($course->user)?$course->user->email:'';
            })

            ->editColumn('is_active', function ($course) {
               if($course->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.admin-courses.status',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.admin-courses.status',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })

            ->editColumn('is_premium', function ($course) {
               if($course->is_premium == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.admin-courses.premiumStatus',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
            
                     return $activeHTML = '<a href="' . route('admin.admin-courses.premiumStatus',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })

            ->editColumn('is_top', function ($course) {
               if($course->is_top == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.admin-courses.topStatus',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
            
                     return $activeHTML = '<a href="' . route('admin.admin-courses.topStatus',$course) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })


            ->editColumn('is_complete', function ($course) {
                 if($course->is_complete == TRUE ){
                  return $is_complete = '<p class="bg-success rounded text-center text-white mb-0 px-1">'.__('admin.requested').'</p>'; 
                 }else{
                  return $is_complete = '<p class="bg-secondary rounded text-center text-white mb-0">'.__('website.common.pending').'</p>';
                 }

            })

            ->editColumn('is_approved', function ($course) {
                    return Form::select('is_approved', [
                        '1' => __('website.common.approved'),
                        '2' => __('website.common.rejected'),
                        '0' => __('website.common.pending'),
                    ], $course->is_approved, ['class' => 'form-control status_change','data-id'=>$course->id]);
            })

            ->addColumn('action', function ($course) {
                   return '<a href="'.route('admin.admin-courses.show',[$course->id]).'" class=""><i class="fa fa-eye"></i></a>'; 
               })   

            ->rawColumns(['is_active','is_premium','is_top','is_complete','action'])
            ->make(true);

    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Course $course){
        if (isset($course->is_active) && $course->is_active==FALSE) {
            $course->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $course->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.admin-courses.index');
    }


    public function approveStatus(Request $request,$id,$status){
        $id; 
        $status; 
        Course::where(['id'=>$id])->update(['is_approved'=>$status]);
        $request->session()->flash('success', __('messages.status_changed'));
        return redirect()->route('admin.admin-courses.index');
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {  
      $course = Course::with(['category','subCategory','tags'])->where(['id'=>$id])->first();
       // if(Storage::disk('s3')->exists($course->poster_image_url)) {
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
      return view('admin.courses.detail',compact('course','poster_image_url','preview_video_url')); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Change status of the premium 
     *
     * @return \Illuminate\Http\Response
     */
    public function premiumStatus(Request $request, Course $course) {
        if (isset($course->is_premium) && $course->is_premium==FALSE) {
            $course->update(['is_premium'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $course->update(['is_premium'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.admin-courses.index');
    }

    /**
     * Change status of the top 
     *
     * @return \Illuminate\Http\Response
     */
    public function topStatus(Request $request, Course $course) {
        if (isset($course->is_top) && $course->is_top==FALSE) {
            $course->update(['is_top'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $course->update(['is_top'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.admin-courses.index');
    }
}
