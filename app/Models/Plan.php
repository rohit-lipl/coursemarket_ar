<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','is_active','type','price','stripe_product_id','stripe_price_id','course_count','sales_fee'
    ];

    public function features(){
        return $this->hasMany(PlanFeature::class);
    }





}
