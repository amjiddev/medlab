<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display laboratory settings.
     */
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        // Default ON for existing installations.
        $settings['report_header_enabled'] =
            $settings['report_header_enabled'] ?? '1';

        return view('settings.index', compact('settings'));
    }

    /**
     * Save laboratory settings and logo.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'lab_name' => ['required', 'string', 'max:255'],
            'lab_address' => ['nullable', 'string', 'max:1000'],
            'lab_phone' => ['nullable', 'string', 'max:30'],
            'lab_email' => ['nullable', 'email', 'max:255'],
            'report_header' => ['nullable', 'string', 'max:2000'],
            'report_footer' => ['nullable', 'string', 'max:2000'],
            'authorized_signature' => ['nullable', 'string', 'max:255'],

            'report_header_enabled' => ['nullable', 'boolean'],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Logo ko normal settings data se alag rakhein.
        unset($data['logo']);

        // Toggle ki value ko hamesha 1 ya 0 mein save karein.
        $data['report_header_enabled'] =
            $request->boolean('report_header_enabled') ? '1' : '0';

        // Save all text and toggle settings.
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        // Upload new logo, if selected.
        if ($request->hasFile('logo')) {

            $oldLogo = Setting::where('key', 'lab_logo')->value('value');

            $newLogoPath = $request->file('logo')
                ->store('lab-logos', 'public');

            Setting::updateOrCreate(
                ['key' => 'lab_logo'],
                ['value' => $newLogoPath]
            );

            // Delete previous logo only from our logo folder.
            if (
                $oldLogo &&
                str_starts_with($oldLogo, 'lab-logos/') &&
                Storage::disk('public')->exists($oldLogo)
            ) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Laboratory settings updated successfully.');
    }
}
