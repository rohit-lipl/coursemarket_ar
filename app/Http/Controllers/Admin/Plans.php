<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use Form;
use App\Models\Plan;
use App\Models\PlanFeature;
use App\Stripe\Traits\HasStripeProduct;

class Plans extends Controller
{   
    use HasStripeProduct;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return view('admin.plans.index');
    }


    /* Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPlans(Request $request){

        $plans = Plan::query(); 
        return DataTables::of($plans)

            ->editColumn('is_active', function ($plan) {
               if($plan->is_active == TRUE )
                {
                   
                 return $activeHTML = '<a href="' . route('admin.plans.status',$plan) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input" checked="">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';

                }else{
    
                     return $activeHTML = '<a href="' . route('admin.plans.status',$plan) . '" class="switch switch-green">
                        <input type="checkbox" class="switch-input">
                        <span class="switch-label" data-on="On" data-off="Off"></span>
                        <span class="switch-handle"></span>
                    </a>';    
                }  

            })



            ->addColumn('action', function ($plan) {
                $return ='';
                     // edit
                     
                    $imagePathedit = asset('web_assets/admin') . '/images/admin-edit.svg';
                    $imagePathdelete = asset('web_assets/admin') . '/images/admin-delete.svg';
                    $return.='<a href="'.route('admin.plans.edit',[$plan->id]).'" class="btn-circle btn-sm"><img src="'.$imagePathedit.'"></a> ';

                   
                     $return .= '<a href="' . route('admin.plans.destroy', $plan->id) . '" 
                     style="display: inline-block;"
                     onclick="event.preventDefault();
                              if(confirm(\'Do you really want to delete?\')) {
                                  document.getElementById(\'delete-form-' . $plan->id . '\').submit();
                              }">
                        <img src="' . $imagePathdelete . '" class="btn-circle btn-sm" alt="Delete">
                    </a>';
                     $return .= '<form id="delete-form-' . $plan->id . '" action="' . route('admin.plans.destroy', $plan->id) . '" 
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
        $plan_features = array();
        return view('admin.plans.form',compact('plan_features'));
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
            'name'=> 'required|unique:'.with(new Plan)->getTable().',name',
            'price'=>'required',
            'sales_fee'=>'required'
        ];

        $request->validate($rules);
        $data = $request->all();
        $plan = Plan::create($data);
        $priceCents = round($plan->price*100); 
        $this->syncStripeProduct($plan);

        $titles = $request->title;
        foreach($titles as $title){
         PlanFeature::create([
            'title'=> $title,
            'plan_id' => $plan->id
          ]);
        }

        $request->session()->flash('success',__('global.messages.add'));
        return redirect()->route('admin.plans.index');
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
    public function edit(Plan $plan)
    {

     $plan_features = PlanFeature::where('plan_id',$plan->id)->get();
     return view('admin.plans.form',compact('plan','plan_features'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Plan $plan)
    {
        $rules = [
           'name' => 'required|unique:'.with(new Plan)->getTable().',name,'.$plan->getKey(),
           'price' =>'required',
           'sales_fee'=>'required'
        ];

        $request->validate($rules);
        $data = $request->all();
        $planfeature_ids = $request->planfeature_ids;
        $titles = $request->title;
        $this->syncStripeProduct($plan);
         $plan = Plan::where(['id'=>$plan->id])->first();
         if($plan){
         $plan->update($data);
         $preserve_ids = array();
         foreach($titles as $key=> $title){
              if(!empty($title)){
                $planfeature_id = $planfeature_ids[$key]??'';
                $planfeature = PlanFeature::where(['id'=>$planfeature_id,'plan_id'=>$plan->id])->first();
                if($planfeature){
                    $planfeature->update([
                     'title'=>$title
                    ]);
                    $preserve_ids[] = $planfeature->id;
                }else{
                  $planfeature = PlanFeature::create([
                   'title'=>$title,
                   'plan_id'=>$plan->id,
                  ]);
                  $preserve_ids[] = $planfeature->id;
                }   
              }
             }
            //delete remove PlanFeature
           PlanFeature::where(['plan_id'=>$plan->id])->whereNotIn('id',$preserve_ids)->delete();
            }
        $request->session()->flash('success',__('global.messages.update'));
        return redirect()->route('admin.plans.index');
    }


    /**
     * Change status the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request, Plan $plan){
        if (isset($plan->is_active) && $plan->is_active==FALSE) {
            $plan->update(['is_active'=>TRUE]);
            $request->session()->flash('success',__('global.messages.activate'));
        }else{
            $plan->update(['is_active'=>FALSE]);
            $request->session()->flash('danger',__('global.messages.deactivate'));
        }
        return redirect()->route('admin.plans.index');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,Plan $plan)
    {
        $plan->delete();
        $request->session()->flash('danger',__('global.messages.delete'));
        return redirect()->route('admin.plans.index');
    }
}
