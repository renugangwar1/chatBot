<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/profiles'), $filename);

            // delete old photo if exists
            if ($user->profile_photo && file_exists(public_path('uploads/profiles/'.$user->profile_photo))) {
                unlink(public_path('uploads/profiles/'.$user->profile_photo));
            }

            $user->profile_photo = $filename;
            $user->save();
        }

        return back()->with('success', 'Profile photo updated successfully.');
    }
}
