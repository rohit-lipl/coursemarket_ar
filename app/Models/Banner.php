<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Banner extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'course_id','title','sub_heading_one','sub_heading_two','sub_heading_three','sub_title','is_active'
    ];


    /**
     * Register media collection for the banner.
     */

    public function registerMediaCollections(): void {
        $this->addMediaCollection('banner_picture')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')))
             ->singleFile();
    } 

    public function course(){
        return $this->belongsTo(Course::class);
    }



}
