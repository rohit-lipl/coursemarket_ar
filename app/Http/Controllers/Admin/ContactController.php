<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Contact;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.contacts.index');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getContacts(Request $request){
        $contacts = Contact::query(); 
        return DataTables::of($contacts)
            // ->editColumn('user.first_name', function ($contact) {
            //     return isset($contact->user)?$contact->user->first_name:'';
            // })
            ->editColumn('first_name', function ($contact) {
                return isset($contact->first_name)?$contact->first_name:'';
            })
            ->editColumn('last_name', function ($contact) {
                return isset($contact->last_name)?$contact->last_name:'';
            })  
            ->editColumn('email', function ($contact) {
                return isset($contact->email)?$contact->email:'';
            })

            ->editColumn('phone', function ($contact) {
                return isset($contact->phone)?$contact->phone:'';
            })
            ->editColumn('comment', function ($contact) {
                return isset($contact->comment)?$contact->comment:'';
            })

            ->rawColumns([''])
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
}
