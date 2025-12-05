<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ChangePassController extends Controller
{
    public function CPassWord(): View
    {
        return view('admin.body.change_password');
    }

    public function UpdatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'oldpassword' => 'required',
            'password' => 'required|confirmed',
        ]);

        $user = Auth::user();

        if (Hash::check($request->oldpassword, $user->password)) {
            $user->password = Hash::make($request->password);
            $user->save();
            Auth::logout();

            return redirect()->route('login')->with('success', 'Password Changed Successfully');
        }

        return redirect()->back()->with('error', 'Current Password Is Invalid');
    }

    public function PUpdate(): ?View
    {
        $user = Auth::user();

        if ($user) {
            return view('admin.body.update_profile', compact('user'));
        }

        return null;
    }

    public function UpdateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
            ]);

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            return redirect()->back()->with('success', 'User Profile Updated Successfully');
        }

        return redirect()->back();
    }
}
