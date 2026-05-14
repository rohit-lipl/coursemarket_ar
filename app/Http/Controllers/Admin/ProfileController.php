<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Auth;
use Validator;
use App\Models\User;


class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request){
        $user = Auth::user();
        $rules = [
            'first_name'         => 'required',
            'last_name'          => 'required',
            'email'      => 'required|email|unique:'.with(new User)->getTable().',email,'.$user->getKey(),
            'username'   => 'required|unique:'.with(new User)->getTable().',username,'.$user->getKey(),
            'profile_picture'=>[
                'file',
                'image',
                'max:'.(config('media-library.max_file_size') / 1024),
            ],
        ];

        if(isset($request->reset_password) && $request->reset_password==TRUE) {
            $rules['password'] = 'required|confirmed';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes()) {
            $data = $request->all();

            if (isset($request->reset_password) && $request->reset_password==TRUE) {
                $data['password'] = Hash::make($request->password);
            }else{
                unset($data['password']);
            }
             
            $user->update($data);
            if($request->hasFile('profile_picture')){
                $file = $request->file('profile_picture');
                $customname = time() . '.' . $file->getClientOriginalExtension();
                $user->addMedia($file)
                        ->usingFileName($customname)
                        ->toMediaCollection('profile_picture');
            }
            $request->session()->flash('success',__('global.messages.update'));
            return redirect()->route('admin.profile.index');
        }else {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    }
}
