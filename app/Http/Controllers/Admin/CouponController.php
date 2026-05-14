<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.coupons.index');
    }


        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getCoupons(Request $request){
        $coupons = Coupon::query(); 
        return DataTables::of($coupons)
            ->editColumn('name', function ($coupon) {
                return isset($coupon->name)?$coupon->name:'';
            })
            ->editColumn('code', function ($coupon) {
                return isset($coupon->code)?$coupon->code:'';
            })
            ->editColumn('amount', function ($coupon) {
                return isset($coupon->amount)?$coupon->amount:'';
            })
            ->editColumn('type', function ($coupon) {
                return isset($coupon->type)?$coupon->type:'';
            })
            ->editColumn('limit', function ($coupon) {
                return isset($coupon->limit)?$coupon->limit:'';
            })

            ->editColumn('is_active', function ($coupon) {
               if($coupon->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.coupons.status',$coupon) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.coupons.status',$coupon) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })

            ->addColumn('action', function ($coupon) {
                $return ='';
                     // edit
                     
                    $imagePathedit = asset('web_assets/admin') . '/images/admin-edit.svg';
                    $imagePathdelete = asset('web_assets/admin') . '/images/admin-delete.svg';
                    $return.='<a href="'.route('admin.coupons.edit',[$coupon->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';

                   
                     $return .= '<a href="' . route('admin.coupons.destroy', $coupon->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'Do you really want to delete?\')) {
                                  document.getElementById(\'delete-form-' . $coupon->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="Delete">
                    </a>';
                     $return .= '<form id="delete-form-' . $coupon->id . '" action="' . route('admin.coupons.destroy', $coupon->id) . '" 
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
      return view('admin.coupons.form'); 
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
            'name'=>'required',
            'code' => 'required|unique:'.with(new Coupon)->getTable().',code',
            'amount'=>'required',
            'type'=>'required',
        ];
        
        $request->validate($rules);
        $expiry_date =  date("Y-m-d", strtotime($request->expiry_date));
        $data = $request->all();
        if($request->limitation=="expiration_date"){
            $data['expiry_date'] = $expiry_date;
        }else{
            $data['expiry_date'] = null;
        }
        
        $coupon = Coupon::create($data);
        $request->session()->flash('success',__('global.messages.add'));
        return redirect()->route('admin.coupons.index'); 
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
    public function edit(Coupon $coupon)
    {
       return view('admin.coupons.form',compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Coupon $coupon)
    {
      $rules = [
            'name'=>'required',
            'code'=> 'required|unique:'.with(new Coupon)->getTable().',code,'.$coupon->getKey(),
            'amount'=>'required',
            'type'=>'required',
        ];

        $request->validate($rules);
        $data = $request->all();
        $expiry_date =  date("Y-m-d", strtotime($request->expiry_date));
        $data = $request->all();
        if($request->limitation=="expiration_date"){
            $data['expiry_date'] = $expiry_date;
        }else{
            $data['expiry_date'] = null;
        }
        
        $coupon->update($data); 
        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('admin.coupons.index');  
    }


    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Coupon $coupon){
        if (isset($coupon->is_active) && $coupon->is_active==FALSE) {
            $coupon->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $coupon->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.coupons.index');
    }




    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Coupon $coupon)
    {
        $coupon->delete();
        $request->session()->flash('danger',__('global.messages.delete'));
        return redirect()->route('admin.coupons.index');    
    }
}
