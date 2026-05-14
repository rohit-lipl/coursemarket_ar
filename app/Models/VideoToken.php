<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoToken extends Model
{
    use HasFactory;


     /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'video_tokens';
    protected $fillable = [
        'user_id','token','is_view','view_time','video_url','course_id'
    ];


     public function course(){
        return $this->belongsTo(Course::class);
    }
}
