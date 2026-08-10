<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\AppUpdate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppUpdateController extends Controller
{
    /**
     * Public app update config for the agent mobile app.
     */
    public function show(Request $request): JsonResponse
    {
        $item = AppUpdate::current();
        $platform = strtolower((string) $request->query('platform', ''));

        $appliesToPlatform = match ($platform) {
            'android' => in_array($item->update_to, ['android', 'both'], true),
            'ios' => in_array($item->update_to, ['ios', 'both'], true),
            default => true,
        };

        $storeUrl = match ($platform) {
            'android' => $item->android_link,
            'ios' => $item->ios_link,
            default => $item->android_link ?: $item->ios_link,
        };

        return response()->json([
            'success' => true,
            'data' => [
                'image' => $item->image ? Storage::url($item->image) : null,
                'title' => $item->title,
                'description' => $item->description,
                'version' => $item->version,
                'force_update' => (bool) $item->force_update,
                'update_to' => $item->update_to,
                'applies_to_platform' => $appliesToPlatform,
                'store_url' => $storeUrl,
                'android_link' => $item->android_link,
                'ios_link' => $item->ios_link,
                'submit_text' => $item->submit_text,
                'ignore_text' => $item->ignore_text,
            ],
        ]);
    }
}
