<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppUpdateController extends Controller
{
    /**
     * Display the app update configuration form.
     */
    public function index()
    {
        $this->authorize('View App Update');

        $item = AppUpdate::current();

        return view('admin.app-update.index', compact('item'));
    }

    /**
     * Update the app update configuration.
     */
    public function update(Request $request)
    {
        $this->authorize('Edit App Update');

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'new_version' => 'required|string|max:50',
            'android_link' => 'nullable|string|max:500',
            'ios_link' => 'nullable|string|max:500',
            'submit_text' => 'required|string|max:100',
            'ignore_text' => 'required|string|max:100',
            'force_update' => 'required|in:0,1',
            'update_to' => 'required|in:android,ios,both',
        ]);

        try {
            $item = AppUpdate::current();

            $data = [
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'version' => $request->input('new_version'),
                'android_link' => $request->input('android_link'),
                'ios_link' => $request->input('ios_link'),
                'submit_text' => $request->input('submit_text'),
                'ignore_text' => $request->input('ignore_text'),
                'force_update' => (bool) $request->input('force_update'),
                'update_to' => $request->input('update_to'),
            ];

            if ($request->hasFile('image')) {
                if ($item->image && Storage::disk('public')->exists($item->image)) {
                    Storage::disk('public')->delete($item->image);
                }

                $data['image'] = $request->file('image')->store('app-updates', 'public');
            }

            $item->update($data);

            return redirect()->route('admin.app-update.index')
                ->with('success', 'App update settings saved successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to save app update: '.$e->getMessage());
        }
    }
}
