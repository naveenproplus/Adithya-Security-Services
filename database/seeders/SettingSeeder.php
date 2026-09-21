<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Setting::setValue('app_date_format', 'd M Y');
        Setting::setValue('app_time_format', 'h:i A');
        Setting::setValue('app_date_time_format', 'd M Y h:i A');
        Setting::setValue('app_logo', '');
        Setting::setValue('app_address', '');
        Setting::setValue('app_email', '');
        Setting::setValue('app_mobile', '');
        Setting::setValue('app_whatsapp', '');
        Setting::setValue('app_facebook', '');
        Setting::setValue('app_instagram', '');
        Setting::setValue('app_twitter', '');
        Setting::setValue('app_linkedin', '');
        Setting::setValue('is_backup', '1');
        }
}
