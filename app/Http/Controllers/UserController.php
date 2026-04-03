<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('add');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            // Admin can only create faculty or student — NOT another admin
            'role'     => 'required|in:faculty,student',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Redirect to the right tab based on role added
        return redirect('/home?tab=' . $request->role)->with('success', 'User added successfully!');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        // Admin cannot edit themselves
        if (auth()->id() == $id) return redirect('/home')->with('error', 'You cannot edit your own account here.');
        $user = User::findOrFail($id);
        return view('edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        if (auth()->id() == $id) abort(403);

        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:faculty,student',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/home?tab=' . $user->role)->with('success', 'User updated successfully!');
    }

    public function confirmDelete($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        if (auth()->id() == $id) return redirect('/home')->with('error', 'You cannot delete your own account!');
        $user = User::findOrFail($id);
        return view('delete', compact('user'));
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        if (auth()->id() == $id) return redirect('/home')->with('error', 'You cannot delete your own account!');
        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();
        return redirect('/home?tab=' . $role)->with('success', 'User deleted successfully!');
    }
}
