<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'current_password' => [
                'nullable',
                'required_with:new_password',
                'current_password',
            ],

            'new_password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Admin name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already in use.',

            'profile_image.image' => 'Please upload a valid image.',
            'profile_image.mimes' => 'Image must be JPG, JPEG, PNG or WEBP.',
            'profile_image.max' => 'Profile image must not exceed 2MB.',

            'current_password.required_with' => 'Current password is required to change your password.',
            'current_password.current_password' => 'Your current password is incorrect.',

            'new_password.min' => 'New password must contain at least 8 characters.',
            'new_password.confirmed' => 'New password confirmation does not match.',
        ]);

        // Update Admin Information
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Upload New Profile Image
        if ($request->hasFile('profile_image')) {

            // Delete Previous Profile Image
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $user->profile_image = $request->file('profile_image')
                ->store('profile-images', 'public');
        }

        // Update Password Only When New Password Is Provided
        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return redirect()
            ->route('dashboard')
            ->with('profile_success', 'Admin profile updated successfully.');
    }
}
