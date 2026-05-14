<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Review;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('admin.reviews.index');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getReviews(Request $request){
        $reviews = Review::with(['user','course']); 
        $reviews = $reviews->select(\DB::raw(with(new Review)->getTable().'.*'))->groupBy('id');
        return DataTables::of($reviews)
            ->editColumn('course.title', function ($review) {
                return isset($review->course->title)?$review->course->title:'';
            })
            ->editColumn('user.first_name', function ($review) {
                return isset($review->user)?$review->user->first_name:'';
            })

            ->editColumn('rating', function ($review) {
                return isset($review->rating)?$review->rating:'';
            })
            ->editColumn('comment', function ($review) {
                return isset($review->comment)?$review->comment:'';
            })

            ->editColumn('is_approved', function ($review) {
               if($review->is_approved == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.reviews.status',$review) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.reviews.status',$review) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })

            ->rawColumns(['is_approved'])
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
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Review $review){
        if (isset($review->is_approved) && $review->is_approved==FALSE) {
            $review->update(['is_approved'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $review->update(['is_approved'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.reviews.index');
    }


}
