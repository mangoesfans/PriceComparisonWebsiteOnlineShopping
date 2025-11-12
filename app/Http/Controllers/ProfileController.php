<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('/MyAccount/profile');
    }

    public function edit()
    {
        $user = Auth::user();
        return view('/MyAccount/editProfile', compact('user'));
    }    

    public function update(Request $request)
    {
        // Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:Male,Female,Other',
            'birthday' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
        ]);

        // Update user data
        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->gender = $request->gender;
        $user->birthday = $request->birthday;
        $user->bio = $request->bio;
        
        $user->save();

        // Redirect with success message
        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    public function updateProfilePicture(Request $request)
    {
        try {
            $imageData = $request->input('image');
            
            // FIX THE TYPO: 'image/png' not 'images/png'
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            
            $image = base64_decode($imageData);

            // Use the Storage facade to save the file correctly
            $user = Auth::user();
            $filename = 'profile_pictures/profile_' . $user->id . '_' . time() . '.png';

            Storage::disk('public')->put($filename, $image);
            
            // Update the user's profile picture path in the database
            $user->profile_picture = $filename; // Just store the relative path
            $user->save();
            
            return response()->json([
                'success' => true,
                'path' => Storage::url($filename) // Return the public URL
            ]);
            
        } catch (\Exception $e) {
            // Log the error for better debugging
            \Log::error('Profile picture update failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'An unexpected error occurred.']);
        }
    }
}