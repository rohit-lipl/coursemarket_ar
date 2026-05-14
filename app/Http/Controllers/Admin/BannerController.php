<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Banner;
use App\Models\Setting;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        return redirect()->route('admin.banners.edit', '1');
        // return view('admin.banners.index');
    }

    /* Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getBanners(Request $request){

        $banners = Banner::with(['course']); 
        $banners = $banners->select(\DB::raw(with(new Banner)->getTable().'.*'))->groupBy('id');
        return DataTables::of($banners)
            ->editColumn('banner_picture', function ($banner) {
                // $image = asset($banner->getFirstMediaUrl('banner_picture'));
                if(isset($banner) && $banner->getMedia('banner_picture')->count() > 0 && file_exists($banner->getFirstMedia('banner_picture')->getPath())) {
                    $image = asset($banner->getFirstMedia('banner_picture')->getUrl());
                    return '<img src="'.$image.'" width="100">';

                }
            })
            ->editColumn('course.title', function ($banner) {
                return isset($banner->course)?$banner->course->title:'';
            })
            ->editColumn('title', function ($banner) {
                return isset($banner->title)?$banner->title:'';
            })
            ->editColumn('sub_title', function ($banner) {
                return isset($banner->sub_title)?$banner->sub_title:'';
            })

            ->editColumn('is_active', function ($banner) {
               if($banner->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.banners.status',$banner) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.banners.status',$banner) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })


            ->addColumn('action', function ($banner) {
                $return ='';
                     // edit
                     
                    $imagePathedit = asset('web_assets/admin') . '/images/admin-edit.svg';
                    $imagePathdelete = asset('web_assets/admin') . '/images/admin-delete.svg';
                    $return.='<a href="'.route('admin.banners.edit',[$banner->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';
                   
                     $return .= '<a href="' . route('admin.banners.destroy', $banner->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'Do you really want to delete?\')) {
                                  document.getElementById(\'delete-form-' . $banner->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="Delete">
                    </a>';
                     $return .= '<form id="delete-form-' . $banner->id . '" action="' . route('admin.banners.destroy', $banner->id) . '" 
                      method="POST" style="display: none;">
                      ' . method_field('DELETE') . csrf_field() . '
                    </form>';
           
             return $return;
            })
            ->rawColumns(['is_active','action','banner_picture'])
            ->make(true);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
       $courses = Course::where(['is_active'=>TRUE])->pluck('title', 'id');
       return view('admin.banners.form',compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'title'=> 'required|unique:'.with(new Banner)->getTable().',title',
            'sub_title'=> 'required',
            'banner_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],
        ];

        $request->validate($rules);
        $data = $request->all();
        $banner = Banner::create($data);
        if($request->hasFile('banner_picture')){
         $file = $request->file('banner_picture');
         $customname = time() . '.' . $file->getClientOriginalExtension();
         $banner->addMedia($file)->usingFileName($customname)->toMediaCollection('banner_picture');
        }

        $request->session()->flash('success',__('global.messages.add'));
        return redirect()->route('admin.banners.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Banner $banner)
    {
       $courses = Course::where(['is_active'=>TRUE])->pluck('title', 'id');
       return view('admin.banners.form',compact('courses','banner'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,Banner $banner)
    {
        $rules = [
            // 'title' => 'required|unique:'.with(new Banner)->getTable().',title,'.$banner->getKey(),
            'sub_title'=> 'required',
            'banner_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],
        ];

        $request->validate($rules);
        $data = $request->all();
        $banner->update($data);
        if($request->hasFile('banner_picture')){
         $file = $request->file('banner_picture');
         $customname = time() . '.' . $file->getClientOriginalExtension();
         $banner->addMedia($file)->usingFileName($customname)->toMediaCollection('banner_picture');
        }

        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->back();
        // return redirect()->route('admin.banners.index');
    }

    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Banner $banner){
        if (isset($banner->is_active) && $banner->is_active==FALSE) {
            $banner->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $banner->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.banners.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Banner $banner)
    {
        $banner->delete();
        $request->session()->flash('danger',__('global.messages.delete'));
        return redirect()->route('admin.banners.index');
    }
}
