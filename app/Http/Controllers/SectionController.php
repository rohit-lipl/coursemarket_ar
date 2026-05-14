<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Course;
use App\Models\CourseTag;
use App\Models\Section;
use App\Models\Lesson;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;

class SectionController extends Controller
{
  public function sections(Request $request,$course_id){
                        
    $user_id = Auth::user()->id;
    $course = Course::where(['id'=>$course_id])->first();
    if($user_id!=$course->user_id){
          $request->session()->flash('danger', __('messages.access_denied'));
          return redirect()->route('home');
    }
    return view('frontend.sections.index',compact('course_id','course')); 
  }


 /* Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
 public function getSections(Request $request){
       $course_id = $request->course_id;
        $sections = Section::with(['lessons'])->where(['course_id'=>$course_id]); 
        return DataTables::of($sections)
            ->addIndexColumn()
            ->addColumn('file_count', function($section){
                return $section->lessons->count();
            })
            ->addColumn('action', function ($section) {
                $return ='';
                     // edit
                    $imagePathedit = asset('web_assets/frontend') . '/images/edit-pen.svg';
                    $imagePathdelete = asset('web_assets/frontend') . '/images/delete-box.svg';
                    $section_title = "'".$section->title."'";
                    $return.='<a  class="btn blue2-btn small-btn md-btn mt-0 addButton"  onclick="addLesson('.$section->id.','.$section_title.')"><i class="fa fa-plus-circle" aria-hidden="true"></i> '.__('website.lesson.add_lesson').'</a>';

                    $return.='<a href="'.route('lessons',[$section->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';

                     $return .= '<a href="' . route('sections.delete', $section->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'' . __('messages.confirm_delete') . '\')) {
                                  document.getElementById(\'delete-form-' . $section->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="' . __('buttons.delete') . '">
                    </a>';
                     $return .= '<form id="delete-form-' . $section->id . '" action="' . route('sections.delete', $section->id) .'" 
                      method="POST" style="display: none;">
                      ' . method_field('post') . csrf_field() . '
                    </form>';
           
             return $return;
            })
            ->rawColumns(['action','file_count'])
            ->make(true);
    }



 public function submitSection(Request $request){
        $rules = [
            'title'=> 'required',
        ];

        $request->validate($rules);
        $data = $request->all();
        $user_id = Auth::user()->id;
        $data['title'] = $request->title??'';
        $data['course_id'] = $request->course_id??'';
        $data['user_id'] = $user_id;
        $section = Section::create($data);
        return redirect()->route('sections', [$request->course_id])->with('success', __('messages.section_added'));

  }


 public function delete(Request $request){
   $section = Section::where('id',$request->id)->first();
   $course_id = $section->course_id;
   $lessons = Lesson::where('section_id',$request->id)->get();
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
   $section->delete();
   return redirect()->route('sections', [$course_id])->with('success', __('messages.section_deleted'));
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
            echo __('messages.record_deleted');
        } catch (\Exception $e) {
            // Handle any errors
            echo __('messages.unexpected_error') . ' ' . $e->getMessage();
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

        echo __('messages.folder_deleted');
    }



}
