<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Course;
use App\Models\CourseTag;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class CourseController extends Controller
{


public function myCourse(Request $request){
  $courses = Course::where(['is_active'=>TRUE])->get();
  return view('frontend.courses.mycourse');    
}

public function courseCreate(Request $request){
    $authUser = Auth::user();
    $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->pluck('title','id');
    $tags = Tag::where(['is_active'=>TRUE])->pluck('title','id');
    return view('frontend.courses.course-create',compact('categories','tags'));       
 }


public function submitCourse(Request $request){
        $rules = [
            'title'=>'required',
            'course_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],
            // 'course_video' => 'required|mimes:mp4,mov,avi|max:2048'
        ];

        $request->validate($rules);
        $data = $request->all();
        $data['user_id'] = Auth::user()->id;
        $data['title'] = $request->title??'';
        $data['description'] = $request->description??'';
        $data['category_id'] = $request->category??'';
        $data['subcategory_id'] = $request->subcategory??'';
        $data['length'] = $request->length??'';
        $data['download_price'] = $request->download_price??'';
        $data['online_price'] = $request->online_price??'';
        $course = Course::create($data);
        $course->tags()->sync($request->input('tag'));
        
        if($request->hasFile('course_picture')){
            $file = $request->file('course_picture');
            $customname = time() . '.' . $file->getClientOriginalExtension();
            $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_picture');
        }

        // if($request->hasFile('course_video')){
        //     $file = $request->file('course_video');
        //     $customname = time() . '.' . $file->getClientOriginalExtension();
        //     $course->addMedia($file)->usingFileName($customname)->toMediaCollection('course_video');
        // }
        //$request->session()->flash('success',__('global.messages.add'));

        return redirect()->route('course-edit', [$course->id])->with('success', 'Course Added Successfully!');

} 



public function courseEdit(Request $request){
   $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->pluck('title','id');
   $tags = Tag::where(['is_active'=>TRUE])->pluck('title','id');
   return view('frontend.courses.course-create',compact('categories','tags'));     

}


public function updateCourse(Request $request){

  echo "update course";
}


public function courseSubcategory(Request $request){
        $category_id = $request->category_id;
        $subcategores = Category::where(['is_active'=>TRUE,'parent_id'=>$category_id])->get();   
        $selected = '';
        $html = "<option value=''>Select Subcategory</option>";
        foreach ($subcategores as $subcategory) {
            if($category_id == $subcategory->id){
                $selected = 'selected'; 
               }else{
                 $selected ="";
               } 
          $html .= "<option value='".$subcategory->id."'  ".$selected.">".ucwords($subcategory->title)."</option>";
        }
       echo $html; 
    }


 // public function courseSubcategory(Request $request){
 //       $category_id = $request->category_id;
 //       $categories = Category::where(['is_active'=>TRUE,'parent_id'=>$category_id])->get();
 //       $html = "";
 //       if($categories->count()>0){
 //        $html .='';
 //        foreach($categories as $category){
 //          $html .='<option value="'.$category->id.'">'.$category->title.'</option>';
 //        }
 //         return response()->json(['html'=>$html]);
 //       }
 //    }
   
    
}
