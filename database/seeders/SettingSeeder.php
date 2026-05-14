<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
        //////
        //logo
        $file = public_path('logo/admin_logo.svg');
        $customimagename  = time() . 'logo.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'logo')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'logo'],
                    ['option_name'=>'logo','option_value'=>$customimagename]
                );

        // about logo
        $file = public_path('logo/about_logo.png');
        $customimagename  = time() . 'about_logo.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'about_logo')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'about_logo'],
                    ['option_name'=>'about_logo','option_value'=>$customimagename]
                );
        // about logo

        // community logo
        $file = public_path('logo/community_logo.png');
        $customimagename  = time() . 'community_logo.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'community_logo')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'community_logo'],
                    ['option_name'=>'community_logo','option_value'=>$customimagename]
                );
        // community logo

       

        //footer logo
        $file = public_path('logo/front_footer_logo.png');
        $customimagename  = time() . 'footer_logo.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'footer_logo')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'footer_logo'],
                    ['option_name'=>'footer_logo','option_value'=>$customimagename]
                );


            //favicon
        $file = public_path('logo/favicon.svg');
        $customimagename  = time() . 'favicon.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'favicon')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'favicon'],
                    ['option_name'=>'favicon','option_value'=>$customimagename]
                );



                    //favicon
        $file = public_path('logo/front_header_logo.png');
        $customimagename  = time() . 'front_logo.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'front_logo')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'front_logo'],
                    ['option_name'=>'front_logo','option_value'=>$customimagename]
                );


        ///////////




        $setting = Setting::updateOrcreate(
            ['option_name'=>'email'],
            ['option_name'=>'email','option_value'=>'admin@example.com']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'contact_number'],
            ['option_name'=>'contact_number','option_value'=>'1234567897']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'address'],
            ['option_name'=>'address','option_value'=>'indore']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'about'],
            ['option_name'=>'about','option_value'=>'<p>The course marketplace is a website dedicated for content creators and consumers to get online courses for download . Weather your a business, individual buyer, gym trainer, cooking enthusiast, lab expert, OSHA regulator, you can search our catalog of courses to find the perfect course for you. We want to make buying and selling courses to be an easy process. Being in the eLearning industry for over 10 years we have learned that online learning is essential to business operation. Now with just a click of a button you can have a course downloaded ready to be installed in your Ims.
             </p>']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'privacy_policy'],
            ['option_name'=>'privacy_policy','option_value'=>'<div name="termly-embed" data-id="d8b79da7-4723-4a6d-98b9-a3a527d7da16"></div>
                <script type="text/javascript">(function(d, s, id) {
                  var js, tjs = d.getElementsByTagName(s)[0];
                  if (d.getElementById(id)) return;
                  js = d.createElement(s); js.id = id;
                  js.src = "https://app.termly.io/embed-policy.min.js";
                  tjs.parentNode.insertBefore(js, tjs);
                }(document, "script", "termly-jssdk"));</script>']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'term_condition'],
            ['option_name'=>'term_condition','option_value'=>'<div name="termly-embed" data-id="feb81f69-e155-4bef-8a4c-f387408c7f9d"></div>
                <script type="text/javascript">(function(d, s, id) {
                  var js, tjs = d.getElementsByTagName(s)[0];
                  if (d.getElementById(id)) return;
                  js = d.createElement(s); js.id = id;
                  js.src = "https://app.termly.io/embed-policy.min.js";
                  tjs.parentNode.insertBefore(js, tjs);
                }(document, "script", "termly-jssdk"));</script>']
        );


        $setting = Setting::updateOrcreate(
            ['option_name'=>'eula'],
            ['option_name'=>'eula','option_value'=>'<div name="termly-embed" data-id="28fb5fc6-8e35-49e0-bae8-d736fca032d6"></div>
                <script type="text/javascript">(function(d, s, id) {
                  var js, tjs = d.getElementsByTagName(s)[0];
                  if (d.getElementById(id)) return;
                  js = d.createElement(s); js.id = id;
                  js.src = "https://app.termly.io/embed-policy.min.js";
                  tjs.parentNode.insertBefore(js, tjs);
                }(document, "script", "termly-jssdk"));</script>']
        );


        $setting = Setting::updateOrcreate(
            ['option_name'=>'return_policy'],
            ['option_name'=>'return_policy','option_value'=>'<div name="termly-embed" data-id="43527cdc-aead-4aeb-83fd-97f4596da01a"></div>
                <script type="text/javascript">(function(d, s, id) {
                  var js, tjs = d.getElementsByTagName(s)[0];
                  if (d.getElementById(id)) return;
                  js = d.createElement(s); js.id = id;
                  js.src = "https://app.termly.io/embed-policy.min.js";
                  tjs.parentNode.insertBefore(js, tjs);
                }(document, "script", "termly-jssdk"));</script>']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'disclaimer'],
            ['option_name'=>'disclaimer','option_value'=>'<div name="termly-embed" data-id="a1c41ce8-d4a7-4dbe-8d8c-6b6246d3ff5e"></div>
            <script type="text/javascript">(function(d, s, id) {
              var js, tjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) return;
              js = d.createElement(s); js.id = id;
              js.src = "https://app.termly.io/embed-policy.min.js";
              tjs.parentNode.insertBefore(js, tjs);
            }(document, "script", "termly-jssdk"));</script>']
        );


        $setting = Setting::updateOrcreate(
            ['option_name'=>'acceptable_policy'],
            ['option_name'=>'acceptable_policy','option_value'=>'<div name="termly-embed" data-id="52065773-1e93-4c62-9860-d62df3acb948"></div>
            <script type="text/javascript">(function(d, s, id) {
              var js, tjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) return;
              js = d.createElement(s); js.id = id;
              js.src = "https://app.termly.io/embed-policy.min.js";
              tjs.parentNode.insertBefore(js, tjs);
            }(document, "script", "termly-jssdk"));
            </script>']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'top_courses'],
            ['option_name'=>'top_courses','option_value'=>'Top Courses']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'premium_listings'],
            ['option_name'=>'premium_listings','option_value'=>'Premium Listings']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'community'],
            ['option_name'=>'community','option_value'=>'<div class="join-community-content px-md-5">
                            <h2 class="h1"><span>Join the community</span> and begin to sell your courses.</h2>
                            <p class="p1 mt-4 mb-5">Engage in forums and discussions, blog and become an engaged member
                            within the eLearning industry. With a Standard member ship you will be give x
                            access to uploading up to 10 courses. With the premium member ship you will
                            be able to upload So plus courses.</p>
                            <div class="community-count-row">
                            <h3>01</h3>
                            <p class="p1">Engage in forums and discussions, blog and become an engaged member within the eLearning industry.</p>
                            </div>

                            <div class="community-count-row">
                            <h3>02</h3>
                            <p class="p1">With a Standard member ship you will be give x access to uploading up to 10 courses. </p>
                            </div>

                            <div class="community-count-row">
                            <h3>03</h3>
                            <p class="p1">With the premium member ship you will be able to upload So plus courses.</p>
                            </div></div>']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'mycourse'],
            ['option_name'=>'mycourse','option_value'=>'View your uploaded and purchased content in one convenient location!']
        );

        $setting = Setting::updateOrcreate(
            ['option_name'=>'facebook_url'],
            ['option_name'=>'facebook_url','option_value'=>'https://www.facebook.com/profile.php?id=61555895145712']
        );
        $setting = Setting::updateOrcreate(
            ['option_name'=>'instagram_url'],
            ['option_name'=>'instagram_url','option_value'=>'https://www.instagram.com/thecoursemarketplace/']
        );
        $setting = Setting::updateOrcreate(
            ['option_name'=>'youtube_url'],
            ['option_name'=>'youtube_url','option_value'=>'https://www.youtube.com/channel/UCNpg4mDsdqKqBal3sbKodAw']
        );
        $setting = Setting::updateOrcreate(
            ['option_name'=>'linkedin_url'],
            ['option_name'=>'linkedin_url','option_value'=>'https://www.linkedin.com/company/the-course-marketplace/']
        );

        

      Cache::put('app_settings', Setting::get());
    }
}
