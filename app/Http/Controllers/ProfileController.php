<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ContactBook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function myProfileUpdate(ProfileUpdateRequest $request): RedirectResponse{
        $user = $request->user();
        $user->fill($request->only('email'));

        $contactBook = $user->contactBook;
        $contactBook->fill($request->only('first_name', 'last_name', 'email', 'phone_no', 'description', 'image'));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $oldImage = ContactBook::where('id', $contactBook->id)->first()->image;
        if ($contactBook->image !== null && $request->hasFile('image')) {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageName = $destinationPath . date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);

            if ($oldImage !== null && file_exists($oldImage)) {
                unlink($oldImage);
            }
            $contactBook->image = $imageName;
        }

        $contactBook->save();
        $user->save();

        return Redirect::route('profile.edit')->with('success', 'Profile updated successfully.');
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
