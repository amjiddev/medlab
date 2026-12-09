<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomePageSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('home-page-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'home_hero_title' => ['nullable', 'string', 'max:255'],
            'home_hero_description' => ['nullable', 'string', 'max:2000'],
            'home_hero_button_visible' => ['nullable', 'boolean'],
            'home_hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'home_about_title' => ['nullable', 'string', 'max:255'],
            'home_about_description' => ['nullable', 'string', 'max:3000'],
            'home_about_visible' => ['nullable', 'boolean'],
            'home_about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'home_tests_title' => ['nullable', 'string', 'max:255'],
            'home_tests_description' => ['nullable', 'string', 'max:2000'],
            'home_tests_visible' => ['nullable', 'boolean'],

            'home_contact_title' => ['nullable', 'string', 'max:255'],
            'home_contact_description' => ['nullable', 'string', 'max:2000'],
            'home_contact_visible' => ['nullable', 'boolean'],

            'home_footer_description' => ['nullable', 'string', 'max:2000'],
            'home_footer_visible' => ['nullable', 'boolean'],
        ]);

        $oldValues = [];

        $keys = [
            'home_hero_title',
            'home_hero_description',
            'home_hero_button_visible',
            'home_about_title',
            'home_about_description',
            'home_about_visible',
            'home_tests_title',
            'home_tests_description',
            'home_tests_visible',
            'home_contact_title',
            'home_contact_description',
            'home_contact_visible',
            'home_footer_description',
            'home_footer_visible',
        ];

        DB::transaction(function () use (
            $request,
            $validated,
            $keys,
            &$oldValues
        ) {
            foreach ($keys as $key) {
                $oldValues[$key] = Setting::where('key', $key)->value('value');

                $value = $validated[$key] ?? (
                    str_ends_with($key, '_visible') ? '0' : ''
                );

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $value]
                );
            }

            foreach (['home_hero_image', 'home_about_image'] as $imageField) {
                if ($request->hasFile($imageField)) {
                    $oldPath = Setting::where('key', $imageField)->value('value');

                    $newPath = $request->file($imageField)
                        ->store('home-page', 'public');

                    Setting::updateOrCreate(
                        ['key' => $imageField],
                        ['value' => $newPath]
                    );

                    if (
                        $oldPath &&
                        str_starts_with($oldPath, 'home-page/') &&
                        Storage::disk('public')->exists($oldPath)
                    ) {
                        Storage::disk('public')->delete($oldPath);
                    }

                    $oldValues[$imageField] = $oldPath;
                }
            }

            ActivityLogger::log(
                'updated',
                'Home Page Settings',
                'Public home page content and display settings updated.',
                $oldValues,
                $validated
            );
        });

        return redirect()
            ->route('home-page-settings.index')
            ->with('success', 'Home page settings updated successfully.');
    }
}
