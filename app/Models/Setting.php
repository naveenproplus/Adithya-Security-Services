<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use LogsActivity;
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     *
     * @param string $key
     * @param mixed $value
     * @return Setting
     */
    public static function setValue(string $key, $value): Setting
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get the configured salary month start day (1–28).
     * e.g. 26 means the salary period runs 26th–25th of the next month.
     */
    public static function getSalaryMonthStartDay(): int
    {
        return (int) self::getValue('salary_month_start_day', 1);
    }

    /**
     * Get the attendance backdate limit in days that Agents are allowed to backdate entries.
     */
    public static function getAttendanceBackdateLimit(): int
    {
        return (int) self::getValue('attendance_backdate_limit_days', 2);
    }

    public static function getAppDateFormat(): string
    {
        return (string) self::getValue('app_date_format', 'd M Y');
    }

    public static function getAppTimeFormat(): string
    {
        return (string) self::getValue('app_time_format', 'h:i A');
    }

    public static function getAppDateTimeFormat(): string
    {
        return (string) self::getValue('app_date_time_format', 'd M Y h:i A');
    }
}
