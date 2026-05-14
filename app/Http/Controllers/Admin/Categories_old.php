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

            ->editColumn('is_active', function ($category) {
                if($category->is_active == TRUE )
                {
                    return "<a href='".route('admin.categories.status',$category)."'><span class='badge badge-success'>".__('website.common.active')."</span></a>";
                }else{
                    return "<a href='".route('admin.categories.status',$category)."'><span class='badge badge-danger'>".__('website.common.inactive')."</span></a>";
                }
            })
            ->addColumn('action', function ($category) {
                $return ='';

                    // edit
                    $return.='<a href="'.route('admin.categories.edit',[$category->id]).'" class="btn btn-success btn-circle btn-sm"><i class="fas fa-edit"></i></a> ';
                     
                    // Delete
                   $return.= Form::open(array(
                        'style' => 'display: inline-block;',
                        'method' => 'DELETE',
                        'onsubmit'=>"return confirm('".__('messages.confirm_delete')."')",
                        'route' => ['admin.categories.destroy', $category->id])).
                    ' <button type="submit" class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></button>'.
                    Form::close();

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
        return view('admin.categories.form');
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
            'title'=>'required'
        ];

        $request->validate($rules);
        $data = $request->all();

        $category = Category::create($data);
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
        return view('admin.categories.form',compact('category'));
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
            'title'=>'required'
        ];

        $request->validate($rules);
        $data = $request->all();
        $category->update($data); 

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
