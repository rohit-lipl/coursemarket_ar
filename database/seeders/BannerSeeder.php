<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bannerData = [
          'title' => 'A course marketplace for the eLearning community.',
          'sub_title' => 'Buy and sell Courses',
          'sub_heading_one' => 'Take courses online or download',
          'sub_heading_two' => 'Build your first course here.',
          'is_active' => true,
        ];

        $banner = Banner::create($bannerData);

        // banner logo
        $file = public_path('logo/banner_image.png');
        $customimagename  = time() . 'banner_image.' . pathinfo($file, PATHINFO_EXTENSION);

        // Move the file to the desired location
        Storage::putFileAs(config('constants.SETTING_IMAGE_URL'), new \Illuminate\Http\File($file), $customimagename);

        $setting = Setting::where('option_name', 'banner_image')->first();

        if ($setting && $setting->option_value != '') {
            $oldImagePath = public_path(config('constants.SETTING_IMAGE_URL') . $setting->option_value);
            
            // Check if old image exists and delete it
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
        }

        // Update the option value in the database
        $setting = Setting::updateOrcreate(
                    ['option_name'=>'banner_image'],
                    ['option_name'=>'banner_image','option_value'=>$customimagename]
                );
    }
}
