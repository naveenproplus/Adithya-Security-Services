<?php

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Support\Facades\Storage;

function snakeCaseToTitleCase($string)
    {
        return ucwords(str_replace('_', ' ', $string));
    }

/**
 * @param $file_path
 * @return Application|string|UrlGenerator
 */
function generate_file_url($file_path): Application|string|UrlGenerator
{
    if ($file_path && Storage::disk('public')->exists($file_path)) {
        return url(Storage::url($file_path));
    }

    $extension = pathinfo($file_path, PATHINFO_EXTENSION) ?? 'png';

    $dummyFiles = [
        'jpg' => 'images/dummy.jpg',
        'jpeg' => 'images/dummy.jpg',
        'png' => 'images/dummy.png',
        'gif' => 'images/dummy.png',
        'pdf' => 'files/dummy.pdf',
        'doc' => 'files/dummy.doc',
        'docx' => 'files/dummy.docx',
        'xls' => 'files/dummy.xls',
        'xlsx' => 'files/dummy.xlsx',
        'txt' => 'files/dummy.txt',
        'mp4' => 'videos/dummy.mp4',
        'mp3' => 'audio/dummy.mp3',
    ];

    $dummyFile = $dummyFiles[$extension] ?? 'images/dummy.png';

    return false;
    // return url(Storage::url($dummyFile));
}

function EncryptDecrypt($action, $string){
    $output = false;$action=strtoupper($action);
    $encrypt_method = "AES-256-CBC";
    $secret_key = env('ENCRYPTION_KEY');
    $secret_iv = env('ENCRYPTION_IV');
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    if($action=='ENCRYPT'){
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = strrev(base64_encode($output));
    }
    elseif($action=='DECRYPT'){
        $output = openssl_decrypt(base64_decode(strrev($string)), $encrypt_method, $key, 0, $iv);;
    }
    return $output;
}

/**
 * Format a date using the app_date_format setting (default: d M Y).
 */
function format_date($value, ?string $fallback = '—'): string
{
    $carbon = parse_app_date($value);
    if (! $carbon) {
        return $fallback ?? '—';
    }

    return $carbon->timezone(config('app.timezone'))->format(\App\Models\Setting::getAppDateFormat());
}

/**
 * Format a time using the app_time_format setting (default: h:i A).
 */
function format_time($value, ?string $fallback = '—'): string
{
    $carbon = parse_app_date($value);
    if (! $carbon) {
        return $fallback ?? '—';
    }

    return $carbon->timezone(config('app.timezone'))->format(\App\Models\Setting::getAppTimeFormat());
}

/**
 * Format a date-time using the app_date_time_format setting (default: d M Y h:i A).
 */
function format_datetime($value, ?string $fallback = '—'): string
{
    $carbon = parse_app_date($value);
    if (! $carbon) {
        return $fallback ?? '—';
    }

    return $carbon->timezone(config('app.timezone'))->format(\App\Models\Setting::getAppDateTimeFormat());
}

/**
 * @param  mixed  $value
 */
function parse_app_date($value): ?\Carbon\Carbon
{
    if ($value === null || $value === '') {
        return null;
    }

    if ($value instanceof \Carbon\CarbonInterface) {
        return \Carbon\Carbon::instance($value);
    }

    if ($value instanceof \DateTimeInterface) {
        return \Carbon\Carbon::instance($value);
    }

    try {
        return \Carbon\Carbon::parse((string) $value);
    } catch (\Throwable) {
        return null;
    }
}

/**
 * Format a scalar for human-friendly display (formats ISO date strings).
 */
function format_display_value($value): string
{
    if ($value === null) {
        return 'null';
    }

    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }

    if (is_array($value)) {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    if (! is_string($value) && ! is_numeric($value)) {
        return (string) $value;
    }

    $string = (string) $value;

    // ISO-8601 / Laravel serialized Carbon (e.g. 2026-09-20T18:30:00.000000Z)
    if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $string)) {
        return format_datetime($string);
    }

    // Plain date Y-m-d
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $string)) {
        return format_date($string);
    }

    return $string;
}

/**
 * Recursively format date-like values inside arrays for display dumps.
 */
function format_display_array($data): array
{
    if (! is_array($data)) {
        return [];
    }

    $out = [];
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $out[$key] = format_display_array($value);
        } else {
            $out[$key] = format_display_value($value);
        }
    }

    return $out;
}
