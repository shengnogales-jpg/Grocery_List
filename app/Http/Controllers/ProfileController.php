<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'address' => 'nullable|string|max:500',
            'gender'  => 'nullable|in:Male,Female,Prefer not to say',
            'phone'   => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'address' => $request->address,
            'gender'  => $request->gender,
            'phone'   => $request->phone,
        ]);

        return redirect()->route('profile.index')->with('toast_success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.index')->with('toast_success', 'Password changed successfully!');
    }

    public function uploadPicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $user = Auth::user();

        $filename = 'profile_' . $user->id . '_' . time() . '.' . $request->file('profile_picture')->extension();
        $request->file('profile_picture')->move(public_path('uploads/profiles'), $filename);

        // Delete old picture if not default
        if ($user->profile_picture && $user->profile_picture !== 'default.png') {
            $oldPath = public_path('uploads/profiles/' . $user->profile_picture);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $user->update(['profile_picture' => $filename]);

        return redirect()->route('profile.index')->with('toast_success', 'Profile picture updated!');
    }
}
