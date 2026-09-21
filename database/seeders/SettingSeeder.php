<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Demo default application settings.
     */
    public function run(): void
    {
        $defaults = [
            'company_name' => 'Adithya Security Services',
            'salary_month_start_day' => '26',
            'attendance_backdate_limit_days' => '2',
            'app_date_format' => 'd M Y',
            'app_time_format' => 'h:i A',
            'app_date_time_format' => 'd M Y h:i A',
            'app_logo' => '',
            'app_address' => 'Coimbatore, Tamil Nadu, India',
            'app_email' => 'info@adithyasecurity.com',
            'app_mobile' => '9000000000',
            'app_whatsapp' => '9000000000',
            'app_facebook' => 'https://facebook.com/adithyasecurity',
            'app_instagram' => 'https://instagram.com/adithyasecurity',
            'app_twitter' => '',
            'app_linkedin' => '',
            'is_backup' => '1',
        ];

        foreach ($defaults as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
