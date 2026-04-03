<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        // Load subjects with SEPARATE counts:
        // faculty_count = how many faculty are assigned this subject
        // student_count = how many students are enrolled in this subject
        $subjects = Subject::withCount([
            'users as faculty_count' => function ($query) {
                $query->where('role', 'faculty');
            },
            'users as student_count' => function ($query) {
                $query->where('role', 'student');
            },
        ])->orderBy('name')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('subjects.add');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $request->validate([
            'name' => 'required|string|max:255',
            'day'  => 'required|string|max:100',
            'time' => 'required|string|max:100',
            'room' => 'required|string|max:100',
        ]);
        Subject::create($request->only(['name', 'day', 'time', 'room']));
        return redirect('/subjects')->with('success', 'Subject added successfully!');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $subject = Subject::findOrFail($id);
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $subject = Subject::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'day'  => 'required|string|max:100',
            'time' => 'required|string|max:100',
            'room' => 'required|string|max:100',
        ]);
        $subject->update($request->only(['name', 'day', 'time', 'room']));
        return redirect('/subjects')->with('success', 'Subject updated successfully!');
    }

    public function confirmDelete($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $subject = Subject::findOrFail($id);
        return view('subjects.delete', compact('subject'));
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        Subject::findOrFail($id)->delete();
        return redirect('/subjects')->with('success', 'Subject deleted successfully!');
    }
}
