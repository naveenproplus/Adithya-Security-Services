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
        ];

        foreach ($rows as $row) {
            Setting::firstOrCreate(
                ['key' => $row['key']],
                ['value' => $row['value']]
            );
        }
    }
}
