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
use ZipArchive;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
  
  public function lessons(Request $request,$section_id){

    $section = Section::where(['id'=>$section_id])->first();
    $course = Course::where(['id'=>$section->course_id])->first();

    //if($course && $course->poster_image_url && Storage::disk('s3')->exists($course->poster_image_url)){
     if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
     // $poster_image_url = Storage::disk('s3')->url($course->poster_image_url);
        $poster_image_url = $course->getFirstMedia('course_picture')->getFullUrl();
    }else{
      $poster_image_url = asset(config('constants.NO_IMAGE_URL'));
    }
    $lessons = Lesson::where(['section_id'=>$section_id])->get();

     $user_id = Auth::user()->id;
     if($user_id!=$section->user_id){
          $request->session()->flash('danger', __('messages.access_denied'));
          return redirect()->route('home');
     }

    return view('frontend.lessons.lesson-create',compact('section_id','section','lessons','poster_image_url')); 
  }


  public function submitLesson(Request $request){
    
    //ini_set('upload_max_filesize', '200M');
   // ini_set('post_max_size', '25M');
      $rules = [
          'section_title'=>'required',
      ];

      $request->validate($rules);
      $data = $request->all();
      $titles = $request->title;
      $files = $request->file('lesson_file');
      $section_id = $request->section_id;
      $lesson_ids = $request->lesson_ids;
      $durations = $request->duration;
      $section = Section::where(['id'=>$section_id])->first();
      if($section){
          $section->update(['title'=>$request->section_title]);
          $preserve_ids = array();
          if(!empty($titles)){
                foreach($titles as $key=> $title){
                    if(!empty($title)){
                        $lesson_id = $lesson_ids[$key]??'';
                        $duration = $durations[$key]??0;
                        $duration = round($duration);
                        $lesson = Lesson::where(['id'=>$lesson_id,'course_id'=>$request->course_id,
                          'section_id'=>$request->section_id])->first();
                        if($lesson){

                            $lesson->update([
                             'title'=>$title,
                             'duration'=>$duration
                            ]);
                            $preserve_ids[] = $lesson->id;
                        }else{
                          $lesson = Lesson::create([
                           'title'=>$title,
                           'course_id'=>$request->course_id,
                           'section_id'=>$request->section_id,
                           'duration'=>$duration,
                          ]);
                          $preserve_ids[] = $lesson->id;
                        }
                         
                        if(isset($files[$key]) && $lesson){
                            $file = $files[$key];

                            $extension = strtolower($file->getClientOriginalExtension());
                            $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'wmv', 'flv'];
                            if(in_array($extension, $videoExtensions)) {
                               $lesson->update(['file_type'=>'video','file_extension'=>$extension]);
                            }else{
                                $lesson->update(['file_type'=>'file','file_extension'=>$extension]);

                            }
                            if($extension=="zip"){
                              // check if zip folder has parent folder 
                              $firstFolderName = null;
                              $hasSingleParentFolder = true;

                              $zip = new ZipArchive;
                              if ($zip->open($file) === TRUE) {
                                  for ($i = 0; $i < $zip->numFiles; $i++) {
                                      $stat = $zip->statIndex($i);
                                      $entryName = $stat['name'];

                                      // Get the top-level folder name
                                      $parts = explode('/', $entryName);
                                      if (count($parts) > 1) {
                                          $folderName = $parts[0];
                                          if (is_null($firstFolderName)) {
                                              $firstFolderName = $folderName;
                                          } else if ($firstFolderName !== $folderName) {
                                              $hasSingleParentFolder = false;
                                              break;
                                          }
                                      } else {
                                          $hasSingleParentFolder = false;
                                          break;
                                      }
                                  }
                                  $zip->close();


                                  ///add code for upload zip file
                                    $customname_zip = 'L/V/'.time() . '.' . $file->getClientOriginalExtension();
                                    $get_path_zip =  Storage::disk('s3')->put($customname_zip, $file);
                                    $lesson->update(['zip_url'=>$get_path_zip]);
                                  ///

                                  if ($hasSingleParentFolder && !is_null($firstFolderName)) {
                                      // If the ZIP contains a single parent folder, adjust the paths accordingly

                                      $upload_path =   $this->uploadzip($lesson->id,$file);

                                      $make_upload_path = $upload_path . $firstFolderName . '/story.html';
                                      //
                                      $filePath = public_path('scorm-file/new-story.html');
                                      $new_make_upload_path =$upload_path . $firstFolderName . '/new-story.html';
                                      $fileContent = file_get_contents($filePath);
                                      Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      //
                                      if (!\Storage::disk('s3')->exists($make_upload_path)) {
                                          $make_upload_path = $upload_path . $firstFolderName . '/index.html';
                                          // 
                                          $filePath = public_path('scorm-file/new-index.html');
                                          $new_make_upload_path =$upload_path . $firstFolderName . '/new-index.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                          // 
                                      }
                                  } else {
                                      // If no single parent folder, use the original paths
                                      $upload_path =   $this->uploadzip($lesson->id,$file);

                                      $make_upload_path = $upload_path . 'story.html';
                                      //
                                          $filePath = public_path('scorm-file/new-story.html');
                                          $new_make_upload_path =$upload_path.'new-story.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      //
                                      if (!\Storage::disk('s3')->exists($make_upload_path)) {
                                          $make_upload_path = $upload_path . 'index.html';

                                          $filePath = public_path('scorm-file/new-index.html');
                                          $new_make_upload_path =$upload_path.'new-index.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      }
                                  }
                              } else {
                                  // Handle ZIP open error
                                  throw new Exception("Unable to open the ZIP file");
                              }
                                // parent folder in zip
                              /*previous code*/
                                // $file_name =  str_replace('.zip','',$file->getClientOriginalName()); 
                                //  $upload_path =   $this->uploadzip($lesson->id,$file);
                                //  // $make_upload_path =  $upload_path.$file_name.'/story.html';
                                //  $make_upload_path =  $upload_path.'story.html';
                                //  if(\Storage::disk('s3')->exists($make_upload_path)){
                                //     // $make_upload_path =  $upload_path.$file_name.'/story.html';
                                //     $make_upload_path =  $upload_path.'story.html';
                                //  }else{
                                //     // $make_upload_path =  $upload_path.$file_name.'/index.html';
                                //     $make_upload_path =  $upload_path.'index.html';
                                //  }
                                //
                                \Storage::deleteDirectory(config('constants.AWS_ZIP_URL').'/'.$lesson->id);
                                
                               $lesson->update(['url'=>$new_make_upload_path,'is_scorm'=>true,'duration'=>NULL]);
                             }else{
                                $customname = 'L/V/'.time() . '.' . $file->getClientOriginalExtension();
                                $get_path =  Storage::disk('s3')->put($customname, $file);
                                $lesson->update(['url'=>$get_path,'duration'=>NULL]);
                             }
                            ///
                           
                            ///
                        

                          //$lesson->addMedia($file)->usingFileName($customname)->toMediaCollection('lesson_file');
                        }
                    }
                    
                }
          }


          //delete remove lession
           $remove_lessions= Lesson::where(['course_id'=>$request->course_id,'section_id'=>$request->section_id])->whereNotIn('id',$preserve_ids)->get();
           foreach($remove_lessions as $remove_lession){

            if($remove_lession->url && Storage::disk('s3')->exists($remove_lession->url)) {
                $lession_url = Storage::disk('s3')->url($remove_lession->url);
                if($remove_lession->is_scorm){
                    $this->deleteS3Folder('scorm/'.$remove_lession->id);
                }else{
                    $this->deleteS3ObjectByUrl($lession_url);
                }
                
            }
              $remove_lession->delete();
           }
          //delete remove lession end

         return redirect()->route('lessons', [$request->section_id])->with('success', __('messages.lesson_added'));;


      }else{
        $request->session()->flash('danger', __('messages.section_not_found'));
        return redirect()->back();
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



         public function uploadDirectoryAWS($path,$lession_id){
        // $path = public_path('storage/aws/logo');
        // $file = $request->file('folder');  

        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => config('filesystems.disks.s3.region'),
            'credentials' => [
                'key'    => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        $bucket = config('filesystems.disks.s3.bucket');

        $localDirectory = $path; // Path to the local directory you want to upload
        $remoteDirectory = 'scorm/'.$lession_id.'/'; // Path in the S3 bucket where you want to upload

        $s3->uploadDirectory($localDirectory, $bucket, $remoteDirectory);
        return $remoteDirectory;
        //return "Directory uploaded successfully to S3 bucket!";
        
    }

    // public function uploadDirectory(Request $request)
    // {
    //     return view('aws.upload');
    // }


    public function uploadzip($lession_id,$request_zip_file)
    {
       
        $zipFile = $request_zip_file;
        $zipFileName = $zipFile->getClientOriginalName();
        //$lession_id ="1";
        // Store the zip file
         $customimagename  = time() . 'zip_.'.$zipFile->getClientOriginalExtension();
        $path =  $zipFile->storeAs(config('constants.AWS_ZIP_URL').'/'.$lession_id, $customimagename);
        //Unzip the file
        $zip = new ZipArchive;
        $zip->open(storage_path('app/' . $path));
        $unzip_path = storage_path('app/'.config('constants.AWS_ZIP_URL').'/'.$lession_id.'/unzip');
        $zip->extractTo($unzip_path);
        $zip->close();

    return    $this->uploadDirectoryAWS($unzip_path,$lession_id);

        // Do something with the unzipped files

        //return redirect()->back()->with('success', 'File uploaded and unzipped successfully.');
    }



    //add new lesson in section

    public function addLesson(Request $request){
      
      $rules = [
          'section_title'=>'required',
      ];

      $request->validate($rules);
      $data = $request->all();
      $titles = $request->title;
      $files = $request->file('lesson_file');
      $section_id = $request->section_id;
      $lesson_ids = $request->lesson_ids;
      $durations = $request->duration;
      $section = Section::where(['id'=>$section_id])->first();
      if($section){
          $section->update(['title'=>$request->section_title]);
          $preserve_ids = array();
          if(!empty($titles)){
                foreach($titles as $key=> $title){
                    if(!empty($title)){
                        $lesson_id = $lesson_ids[$key]??'';
                        $duration = $durations[$key]??0;
                        $duration = round($duration);
                        $lesson = Lesson::where(['id'=>$lesson_id,'course_id'=>$request->course_id,
                          'section_id'=>$request->section_id])->first();
                        if($lesson){

                            $lesson->update([
                             'title'=>$title,
                             'duration'=>$duration
                            ]);
                            $preserve_ids[] = $lesson->id;
                        }else{
                          $lesson = Lesson::create([
                           'title'=>$title,
                           'course_id'=>$request->course_id,
                           'section_id'=>$request->section_id,
                           'duration'=>$duration,
                          ]);
                          $preserve_ids[] = $lesson->id;
                        }
                         
                         if(isset($files[$key]) && $lesson){
                            $file = $files[$key];

                            $extension = strtolower($file->getClientOriginalExtension());
                            $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'wmv', 'flv'];
                            if(in_array($extension, $videoExtensions)) {
                               $lesson->update(['file_type'=>'video','file_extension'=>$extension]);
                            }else{
                                $lesson->update(['file_type'=>'file','file_extension'=>$extension]);

                            }
                            if($extension=="zip"){
                              // check if zip folder has parent folder 
                              $firstFolderName = null;
                              $hasSingleParentFolder = true;

                              $zip = new ZipArchive;
                              if ($zip->open($file) === TRUE) {
                                  for ($i = 0; $i < $zip->numFiles; $i++) {
                                      $stat = $zip->statIndex($i);
                                      $entryName = $stat['name'];

                                      // Get the top-level folder name
                                      $parts = explode('/', $entryName);
                                      if (count($parts) > 1) {
                                          $folderName = $parts[0];
                                          if (is_null($firstFolderName)) {
                                              $firstFolderName = $folderName;
                                          } else if ($firstFolderName !== $folderName) {
                                              $hasSingleParentFolder = false;
                                              break;
                                          }
                                      } else {
                                          $hasSingleParentFolder = false;
                                          break;
                                      }
                                  }
                                  $zip->close();


                                  ///add code for upload zip file
                                    $customname_zip = 'L/V/'.time() . '.' . $file->getClientOriginalExtension();
                                    $get_path_zip =  Storage::disk('s3')->put($customname_zip, $file);
                                    $lesson->update(['zip_url'=>$get_path_zip]);
                                  ///

                                  if ($hasSingleParentFolder && !is_null($firstFolderName)) {
                                      // If the ZIP contains a single parent folder, adjust the paths accordingly

                                      $upload_path =   $this->uploadzip($lesson->id,$file);

                                      $make_upload_path = $upload_path . $firstFolderName . '/story.html';
                                      //
                                      $filePath = public_path('scorm-file/new-story.html');
                                      $new_make_upload_path =$upload_path . $firstFolderName . '/new-story.html';
                                      $fileContent = file_get_contents($filePath);
                                      Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      //
                                      if (!\Storage::disk('s3')->exists($make_upload_path)) {
                                          $make_upload_path = $upload_path . $firstFolderName . '/index.html';
                                          // 
                                          $filePath = public_path('scorm-file/new-index.html');
                                          $new_make_upload_path =$upload_path . $firstFolderName . '/new-index.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                          // 
                                      }
                                  } else {
                                      // If no single parent folder, use the original paths
                                      $upload_path =   $this->uploadzip($lesson->id,$file);

                                      $make_upload_path = $upload_path . 'story.html';
                                      //
                                          $filePath = public_path('scorm-file/new-story.html');
                                          $new_make_upload_path =$upload_path.'new-story.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      //
                                      if (!\Storage::disk('s3')->exists($make_upload_path)) {
                                          $make_upload_path = $upload_path . 'index.html';

                                          $filePath = public_path('scorm-file/new-index.html');
                                          $new_make_upload_path =$upload_path.'new-index.html';
                                          $fileContent = file_get_contents($filePath);
                                          Storage::disk('s3')->put($new_make_upload_path, $fileContent);
                                      }
                                  }
                              } else {
                                  // Handle ZIP open error
                                  throw new Exception("Unable to open the ZIP file");
                              }
                                // parent folder in zip
                              /*previous code*/
                                // $file_name =  str_replace('.zip','',$file->getClientOriginalName()); 
                                //  $upload_path =   $this->uploadzip($lesson->id,$file);
                                //  // $make_upload_path =  $upload_path.$file_name.'/story.html';
                                //  $make_upload_path =  $upload_path.'story.html';
                                //  if(\Storage::disk('s3')->exists($make_upload_path)){
                                //     // $make_upload_path =  $upload_path.$file_name.'/story.html';
                                //     $make_upload_path =  $upload_path.'story.html';
                                //  }else{
                                //     // $make_upload_path =  $upload_path.$file_name.'/index.html';
                                //     $make_upload_path =  $upload_path.'index.html';
                                //  }
                                //
                                \Storage::deleteDirectory(config('constants.AWS_ZIP_URL').'/'.$lesson->id);
                                
                               $lesson->update(['url'=>$new_make_upload_path,'is_scorm'=>true,'duration'=>NULL]);
                             }else{
                                $customname = 'L/V/'.time() . '.' . $file->getClientOriginalExtension();
                                $get_path =  Storage::disk('s3')->put($customname, $file);
                                $lesson->update(['url'=>$get_path,'duration'=>NULL]);
                             }
                            ///
                           
                            ///
                        

                          //$lesson->addMedia($file)->usingFileName($customname)->toMediaCollection('lesson_file');
                        }
                    }
                    
                }
          }

        return redirect()->route('sections', [$request->course_id])->with('success', __('messages.lessons_added'));

      }else{
        $request->session()->flash('danger', __('messages.section_not_found'));
        return redirect()->back();
      }


    }




}
