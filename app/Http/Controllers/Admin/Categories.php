<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DataTables;
use Form;

use App\Models\Category;

class Categories extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.categories.index');
    }

    /* Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getCategories(Request $request){

        $categories = Category::query(); 
        return DataTables::of($categories)
            ->editColumn('category_picture', function ($category) {
                $image = asset($category->getFirstMediaUrl('category_picture'));
                return '<img src="'.$image.'" width="100">';
            })
            ->editColumn('parent.title', function ($category) {
                return isset($category->parent)?$category->parent->title:'';
            })
            ->filterColumn('parent.title', function ($query, $keyword) {
                $keyword = strtolower($keyword);
                $query->whereHas('parent', function($query) use ($keyword){
                    $query->whereRaw("LOWER(title) like ?", ["%$keyword%"]);
                });
            })

            ->editColumn('is_active', function ($category) {
               if($category->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.categories.status',$category) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.categories.status',$category) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })



            ->addColumn('action', function ($category) {
                $return ='';
                     // edit
                     
                    $imagePathedit = asset('web_assets/admin') . '/images/admin-edit.svg';
                    $imagePathdelete = asset('web_assets/admin') . '/images/admin-delete.svg';
                    $return.='<a href="'.route('admin.categories.edit',[$category->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';

                   
                     $return .= '<a href="' . route('admin.categories.destroy', $category->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'Do you really want to delete?\')) {
                                  document.getElementById(\'delete-form-' . $category->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="Delete">
                    </a>';
                     $return .= '<form id="delete-form-' . $category->id . '" action="' . route('admin.categories.destroy', $category->id) . '" 
                      method="POST" style="display: none;">
                      ' . method_field('DELETE') . csrf_field() . '
                    </form>';
           
             return $return;
            })
            ->rawColumns(['is_active','action','category_picture'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where(['parent_id'=>0, 'is_active'=>TRUE])->pluck('title', 'id');
        return view('admin.categories.form',compact('categories'));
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
            'title'=> 'required|unique:'.with(new Category)->getTable().',title',
            'category_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],
        ];

        $request->validate($rules);
        $data = $request->all();
        if(isset($data['parent_id'])){
            $data['parent_id'] = intval($data['parent_id']);
        }else{
            $data['parent_id'] = 0;
        }       

        $category = Category::create($data);

        if($request->hasFile('category_picture')){
         $file = $request->file('category_picture');
         $customname = time() . '.' . $file->getClientOriginalExtension();
         $category->addMedia($file)->usingFileName($customname)->toMediaCollection('category_picture');
        }


        $request->session()->flash('success',__('global.messages.add'));
        return redirect()->route('admin.categories.index');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {

        $categories = Category::where(['parent_id'=>0])->pluck('title', 'id');
        return view('admin.categories.form',compact('category','categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $rules = [
           'title' => 'required|unique:'.with(new Category)->getTable().',title,'.$category->getKey(),
        ];

        $request->validate($rules);
        $data = $request->all();
        if(isset($data['parent_id'])){
            $data['parent_id'] = intval($data['parent_id']);
        }else{
            $data['parent_id'] = 0;
        }          

        $category->update($data);

        if($request->hasFile('category_picture')){
         $file = $request->file('category_picture');
         $customname = time() . '.' . $file->getClientOriginalExtension();
         $category->addMedia($file)->usingFileName($customname)->toMediaCollection('category_picture');
        }


        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('admin.categories.index');
    }


    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Category $category){
        if (isset($category->is_active) && $category->is_active==FALSE) {
            $category->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $category->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.categories.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Category $category)
    {
        $category->delete();
        $request->session()->flash('danger',__('global.messages.delete'));
        return redirect()->route('admin.categories.index');
    }
}
