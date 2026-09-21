<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingMasterSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['key' => 'salary_month_start_day', 'value' => '26'],
            ['key' => 'attendance_backdate_limit_days', 'value' => '2'],
            ['key' => 'company_name', 'value' => 'Adithya Security Services'],
            ['key' => 'app_date_format', 'value' => 'd M Y'],
            ['key' => 'app_time_format', 'value' => 'h:i A'],
            ['key' => 'app_date_time_format', 'value' => 'd M Y h:i A'],
        ];

        foreach ($rows as $row) {
            Setting::firstOrCreate(
                ['key' => $row['key']],
                ['value' => $row['value']]
            );
        }

        // Always keep display formats user-friendly (overrides legacy Y-m-d seeds)
        Setting::setValue('app_date_format', 'd M Y');
        Setting::setValue('app_time_format', 'h:i A');
        Setting::setValue('app_date_time_format', 'd M Y h:i A');
    }
}
