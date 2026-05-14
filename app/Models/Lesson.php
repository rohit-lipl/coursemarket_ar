<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Lesson extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;


    /**
     * The attributes that are mass lesson.
     *
     * @var array
     */
    protected $fillable = [
        'course_id','section_id','title','file_type','file_extension','url','duration','user_id','is_scorm','zip_url'
    ];


    /**
     * Register media collection for the course.
     */

    public function registerMediaCollections(): void {
        $this->addMediaCollection('lesson_file')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')));
            // ->singleFile()

    } 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }



}
