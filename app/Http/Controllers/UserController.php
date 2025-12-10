<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => 'required|email',
                'role'   => 'required|in:admin,user',
            ]);

            $user = User::findOrFail($id);

            $user->name   = $validated['name'];
            $user->email  = $validated['email'];
            $user->role   = $validated['role'];
            $user->save();

            return redirect()->route('user.index')->with('success', 'User updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('user.index')->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }
}
