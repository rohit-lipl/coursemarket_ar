<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Course extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id','category_id','subcategory_id','title','description','length','online_price','download_price','remarks','is_active','is_approved','old_price','is_download','subscription_id','is_complete','is_premium','is_top','poster_image_url','preview_video_url','slug'
    ];


    /**
     * Register media collection for the course.
     */

    public function registerMediaCollections(): void {
        $this->addMediaCollection('course_picture')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')))
             ->singleFile();

        $this->addMediaCollection('course_video')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')))
             ->singleFile();     
    } 

   
      /**
     * Get the tags that belong to this query.
     */
    public function tags(){         
        return $this->belongsToMany(Tag::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function sections(){
        return $this->hasMany(Section::class);
    }

     public function category(){
        return $this->belongsTo(Category::class);
    }

    public function subCategory(){
        return $this->belongsTo(Category::class,'subcategory_id');
    }

     /**
     * Get the courses that belong to this query.
     */
    public function purchaseUsers(){         
        return $this->belongsToMany(User::class);
    }


    public function transactions(){
        return $this->hasMany(Transaction::class);
    }


    /**
     * Get the courses that hasmany to this query.
     */
    public function reviews(){         
        return $this->hasMany(Review::class);
    }


   public function likes(){         
        return $this->hasMany(Like::class);
    }

    /**
     * Get the poster image URL attribute.
     *
     * @return string|null
     */
    public function getPosterImageUrlAttribute($value)
    {
        if(!empty($value)){
            return $value;
        }else{
            return 'no-image';
        }
    }

     /**
     * Get the poster image URL attribute.
     *
     * @return string|null
     */
    public function getPreviewVideoUrlAttribute($value)
    {
        if(!empty($value)){
            return $value;
        }else{
            return 'no-image';
        }
    }

    

}
