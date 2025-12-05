<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function ShowUser(): View
    {
        $user = User::all();
        
        return view('admin.users.index', compact('user'));
    }

    public function AddUser(): View
    {
        return view('admin.users.create');
    }

    public function StoreUser(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8',
            'email' => 'required|email|unique:users',
            'usn' => 'required|string|max:255',
        ]);

        User::create([
            'name' => $request->usn,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('home.user')->with('success', 'User Added Successfully!');
    }

    public function EditUser(int $id): View
    {
        $user = User::findOrFail($id);
        
        return view('admin.users.edit', compact('user'));
    }

    public function UpdateUser(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8',
            'email' => 'required|email|unique:users,email,' . $id,
            'usn' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->usn,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('home.user')->with('success', 'User Updated Successfully!');
    }

    public function DeleteUser(int $id): RedirectResponse
    {
        User::findOrFail($id)->delete();

        return redirect()->route('home.user')->with('success', 'User Deleted Successfully!');
    }
}
