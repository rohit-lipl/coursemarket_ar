<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Transaction;
use Validator;
use Auth;
use DataTables;
use Config;
use Form;
use DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('admin.transactions.index');
    }


  /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getTransactions(Request $request){
        $transactions = Transaction::with(['user','course']); 
        $transactions = $transactions->select(\DB::raw(with(new Transaction)->getTable().'.*'))->groupBy('id');
        return DataTables::of($transactions)
            ->editColumn('course.title', function ($transaction) {
                return isset($transaction->course->title)?$transaction->course->title:'';
            })
            ->editColumn('user.first_name', function ($transaction) {
                return isset($transaction->user)?$transaction->user->first_name:'';
            })

            ->editColumn('type', function ($transaction) {
                return isset($transaction->type)?$transaction->type:'';
            })
            ->editColumn('amount', function ($transaction) {
                return isset($transaction->amount)?$transaction->amount:'';
            })
            ->editColumn('discount_amount', function ($transaction) {
                return isset($transaction->discount_amount)?$transaction->discount_amount:0;
            })
            ->editColumn('txn_id', function ($transaction) {
                return isset($transaction->txn_id)?$transaction->txn_id:'';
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
