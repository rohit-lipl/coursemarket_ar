<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use Laravel\Sanctum\HasApiTokens;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name', 'last_name','username', 'email','bio','provider','provider_id','website_link','twitter_link','facebook_link','linkedin_link','youtube_link','instagram_link','password', 'is_active','stripe_customer_id','designation','slug','stripe_account_id','stripe_account_response'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


      /**
     * Register media collection for the user.
     */

    public function registerMediaCollections(): void {
        $this->addMediaCollection('profile_picture')
             ->useFallbackUrl(asset(config('constants.NO_IMAGE_URL')))
             ->useFallbackPath(public_path(config('constants.NO_IMAGE_URL')))
             ->singleFile();
    }

    public function getFullNameAttribute(){
         return "{$this->first_name} {$this->last_name}";
    }



    // For get user detail
    public function getUserDetail(){
        $user = $this;

        // get user image
        $user->profile_picture = asset($user->getFirstMediaUrl('profile_picture'));

        // remove extra fields
        unset($user->email_verified_at);
        unset($user->is_active);
        unset($user->deleted_at);
        
        return $user;
    }

      /**
     * Get the courses that belong to this query.
     */
    public function courses(){         
        return $this->belongsToMany(Course::class)->withTimestamps();
    }

}
