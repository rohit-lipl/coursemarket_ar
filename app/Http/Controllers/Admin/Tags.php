<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use Form;
use App\Models\Tag;

class Tags extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return view('admin.tags.index');
    }


    /* Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getTags(Request $request){

        $tags = Tag::query(); 
        return DataTables::of($tags)

            ->editColumn('is_active', function ($tag) {
               if($tag->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.tags.status',$tag) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.tags.status',$tag) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })



            ->addColumn('action', function ($tag) {
                $return ='';
                     // edit
                     
                    $imagePathedit = asset('web_assets/admin') . '/images/admin-edit.svg';
                    $imagePathdelete = asset('web_assets/admin') . '/images/admin-delete.svg';
                    $return.='<a href="'.route('admin.tags.edit',[$tag->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';

                   
                     $return .= '<a href="' . route('admin.tags.destroy', $tag->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'Do you really want to delete?\')) {
                                  document.getElementById(\'delete-form-' . $tag->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="Delete">
                    </a>';
                     $return .= '<form id="delete-form-' . $tag->id . '" action="' . route('admin.tags.destroy', $tag->id) . '" 
                      method="POST" style="display: none;">
                      ' . method_field('DELETE') . csrf_field() . '
                    </form>';
           
             return $return;
            })
            ->rawColumns(['is_active','action'])
            ->make(true);
    }




    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.tags.form');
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
            'title'=> 'required|unique:'.with(new Tag)->getTable().',title',
        ];

        $request->validate($rules);
        $data = $request->all();
        $tag = Tag::create($data);
        $request->session()->flash('success',__('global.messages.add'));
        return redirect()->route('admin.tags.index');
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
    public function edit(Tag $tag)
    {
     return view('admin.tags.form',compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tag $tag)
    {
        $rules = [
           'title' => 'required|unique:'.with(new Tag)->getTable().',title,'.$tag->getKey(),
        ];

        $request->validate($rules);
        $data = $request->all();
        $tag->update($data);
        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('admin.tags.index');
    }


    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Tag $tag){
        if (isset($tag->is_active) && $tag->is_active==FALSE) {
            $tag->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $tag->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.tags.index');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,Tag $tag)
    {
        $tag->delete();
        $request->session()->flash('danger',__('global.messages.delete'));
        return redirect()->route('admin.tags.index');
    }
}
