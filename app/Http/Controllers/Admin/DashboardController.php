<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Review;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {  
        $total_users = User::with('roles')->where(function($query){
            $query->whereHas('roles', function($query){
                $query->where('id','!=' ,config('constants.ROLE_TYPE_SUPERADMIN_ID'));
            });
            $query->orWhereDoesntHave('roles');
        })->count();

        $approve_courses = Course::where(['is_approved'=>true])->count();
        $total_review = Review::count();
        $total_approve_review = Review::where(['is_approved'=>true])->count();
        if($total_review!=0){
            $review_per= ($total_approve_review*100)/$total_review;
           $review_per = round($review_per,2);

        }else{
            $review_per ="100";
        }
        
        return view('admin.dashboard',compact('total_users','approve_courses','review_per'));
    }
}
