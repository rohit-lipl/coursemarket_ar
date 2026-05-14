<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
     use HasFactory, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title','is_active','parent_id'
    ];


     /**
     * Register media collection for the category.
     */

    public function registerMediaCollections(): void {
        $this->addMediaCollection('category_picture')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')))
             ->singleFile();
   
    } 


      // For get parent category of a category
    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

}
