<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Form;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {    
       return view('admin.pages.index');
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
        $rules = [
            'about'           => 'required',
            'privacy_policy'  => 'required',
            'term_condition'  => 'required',
            'about_logo'      => 'image',
            'community_logo'  => 'image',
        ];

        $request->validate($rules, [], []);
        
        $data = array(
                        array('option_name'=>'about','option_value'=>$request->about),
                        array('option_name'=>'privacy_policy','option_value'=>$request->privacy_policy),
                        array('option_name'=>'term_condition','option_value'=>$request->term_condition),
                        array('option_name'=>'eula','option_value'=>$request->eula),
                        array('option_name'=>'return_policy','option_value'=>$request->return_policy),
                        array('option_name'=>'disclaimer','option_value'=>$request->disclaimer),
                        array('option_name'=>'acceptable_policy','option_value'=>$request->acceptable_policy),
                        array('option_name'=>'top_courses','option_value'=>$request->top_courses),
                        array('option_name'=>'premium_listings','option_value'=>$request->premium_listings),
                        array('option_name'=>'community','option_value'=>$request->community),
                        array('option_name'=>'mycourse','option_value'=>$request->mycourse),
                        array('option_name'=>'about_logo','option_value'=>$request->about_logo),
                        array('option_name'=>'community_logo','option_value'=>$request->community_logo),
                    
                    );

        if(!empty($data)) {

            foreach ($data as $row) {
                $is_file = FALSE;
                if (isset($row['option_value']) && $row['option_value']!='' && $row['option_name']!='about_logo' && $row['option_name']!='community_logo') {
                    setSetting($row['option_name'],$row['option_value']);
                }else{
                    if ($row['option_name'] != 'about_logo' && $row['option_name'] != 'community_logo') {
                        Setting::where('option_name',$row['option_name'])->delete();
                    }    
                }

                if ($row['option_name']=='about_logo') {
                    $is_file = TRUE;
                    if ($request->hasFile('about_logo')){
                        $file = $request->file('about_logo');
                        $customimagename  = time() . 'about_logo.' . $file->getClientOriginalExtension();
                        $file->storeAs(config('constants.SETTING_IMAGE_URL'), $customimagename);
                        $setting=Setting::where(array('option_name'=>$row['option_name']))->first();
                        if (isset($setting->option_value) && $setting->option_value!='' && \Storage::exists(config('constants.SETTING_IMAGE_URL').$setting->option_value)) {
                            \Storage::delete(config('constants.SETTING_IMAGE_URL').$setting->option_value);
                        }
                        $row['option_value'] = $customimagename;
                        setSetting($row['option_name'],$customimagename);
                    } 
                }


                if ($row['option_name']=='community_logo') {
                    $is_file = TRUE;
                    if ($request->hasFile('community_logo')){
                        $file = $request->file('community_logo');
                        $customimagename  = time() . 'community_logo.' . $file->getClientOriginalExtension();
                        $file->storeAs(config('constants.SETTING_IMAGE_URL'), $customimagename);
                        $setting=Setting::where(array('option_name'=>$row['option_name']))->first();

                        if (isset($setting->option_value) && $setting->option_value!='' && \Storage::exists(config('constants.SETTING_IMAGE_URL').$setting->option_value)) {
                            \Storage::delete(config('constants.SETTING_IMAGE_URL').$setting->option_value);
                        }
                        $row['option_value'] = $customimagename;
                        setSetting($row['option_name'],$customimagename);
                    } 
                }
            }
        }

        // For set setting in cache
        Cache::put('app_settings', Setting::get());
        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('admin.pages.index');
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
