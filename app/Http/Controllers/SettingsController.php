<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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
            'password' => 'nullable|string|min:8|confirmed',
            'profession' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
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
        ];

        // Add bio (about me)
        if ($request->filled('about')) {
            $updateData['bio'] = $request->about;
        }

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Store additional profile fields in a JSON column or separate fields
        // For now, we'll update the role field with the role/specialization
        if ($request->filled('role')) {
            $updateData['role'] = $request->role;
        }

        // Store phone field with location (repurposing existing field)
        if ($request->filled('location')) {
            $updateData['phone'] = $request->location;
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
}