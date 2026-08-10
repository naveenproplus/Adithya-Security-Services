<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AppUpdate extends Model
{
    use LogsActivity;

    protected $fillable = [
        'image',
        'title',
        'description',
        'version',
        'android_link',
        'ios_link',
        'submit_text',
        'ignore_text',
        'force_update',
        'update_to',
    ];

    protected $casts = [
        'force_update' => 'boolean',
    ];

    /**
     * Get the singleton app update configuration (create defaults if missing).
     */
    public static function current(): self
    {
        $existing = self::query()->first();

        if ($existing) {
            return $existing;
        }

        return self::query()->create([
            'title' => 'Update Available',
            'description' => 'Please update to the latest version of the app.',
            'version' => '1.0.0',
            'submit_text' => 'Install',
            'ignore_text' => 'Skip',
            'force_update' => false,
            'update_to' => 'both',
        ]);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }
}
