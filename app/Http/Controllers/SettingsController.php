<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password as PasswordRule;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        return view('settings.settings', compact('user'));
    }

    /**
     * Handle settings update
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Build validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', PasswordRule::defaults()],
            'profession' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:13|max:120',
            'about' => 'nullable|string|max:1000',
            'expertise' => 'nullable|string|max:500',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->route('settings')
                ->withErrors($validator)
                ->withInput();
        }

        // Prepare update data
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'profession' => $request->input('profession'),
            'phone' => $request->input('location'),
            'age' => $request->input('age'),
            'bio' => $request->input('about'),
            'expertise' => $request->input('expertise'),
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        try {
            $user->update($updateData);

            return redirect()->route('settings')
                ->with('success', 'Settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('settings')
                ->with('error', 'Failed to update settings. Please try again.')
                ->withInput();
        }
    }

    /**
     * Handle profile update from profile page
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Build validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:13|max:120',
            'description' => 'nullable|string|max:1000',
            'expertise' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->route('profile.edit')
                ->withErrors($validator)
                ->withInput();
        }

        // Prepare update data
        $updateData = [
            'name' => $request->name,
            'profession' => $request->input('profession'),
            'phone' => $request->input('location'),
            'age' => $request->input('age'),
            'bio' => $request->input('description'),
            'expertise' => $request->input('expertise'),
        ];

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            
            // Store new profile picture
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $updateData['profile_picture'] = $path;
        }

        try {
            $user->update($updateData);

            return redirect()->route('profile')
                ->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('profile.edit')
                ->with('error', 'Failed to update profile. Please try again.')
                ->withInput();
        }
    }
}
