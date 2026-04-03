<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $authUser = auth()->user();

        // Students go directly to their subjects
        if ($authUser->role === 'student') {
            return redirect('/my_subjects');
        }

        if ($authUser->role === 'faculty') {
            // Faculty sees ONLY students
            $users = User::where('role', 'student')
                         ->orderBy('name')
                         ->get();

            return view('home', compact('users'));
        }

        // Admin: exclude self, filter by tab
        $tab = $request->get('tab', 'faculty');

        $users = User::where('id', '!=', $authUser->id)
                     ->where('role', $tab)
                     ->orderBy('name')
                     ->get();

        $facultyCount = User::where('role', 'faculty')->count();
        $studentCount = User::where('role', 'student')->count();

        return view('home', compact('users', 'tab', 'facultyCount', 'studentCount'));
    }
}
