<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;

class UserSubjectController extends Controller
{
    /**
     * Show subjects assigned to a specific user.
     * Admin & Faculty only.
     */
    public function show($id)
    {
        $authUser = auth()->user();

        if ($authUser->role === 'student') abort(403);

        $user             = User::findOrFail($id);
        $assignedSubjects = $user->subjects()->orderBy('name')->get();

        return view('user_subjects', compact('user', 'assignedSubjects'));
    }

    /**
     * Show assign subject form.
     * - Admin: assigns to Faculty only
     * - Faculty: assigns to Students only, from their own subjects
     */
    public function create($id)
    {
        $authUser = auth()->user();

        if ($authUser->role === 'student') abort(403);

        $user = User::findOrFail($id);

        // Admin can only assign to faculty
        if ($authUser->role === 'admin' && $user->role !== 'faculty') {
            return redirect('/home')->with('error', 'Admin can only assign subjects to faculty members.');
        }

        // Faculty can only assign to students
        if ($authUser->role === 'faculty' && $user->role !== 'student') {
            return redirect('/home')->with('error', 'Faculty can only assign subjects to students.');
        }

        // Admin: show all subjects not yet assigned to this faculty
        if ($authUser->role === 'admin') {
            $assignedIds       = $user->subjects()->pluck('subjects.id');
            $availableSubjects = Subject::whereNotIn('id', $assignedIds)->orderBy('name')->get();
        }

        // Faculty: show only THEIR OWN subjects not yet assigned to this student
        if ($authUser->role === 'faculty') {
            $mySubjectIds      = $authUser->subjects()->pluck('subjects.id');
            $assignedIds       = $user->subjects()->pluck('subjects.id');
            $availableSubjects = Subject::whereIn('id', $mySubjectIds)
                                        ->whereNotIn('id', $assignedIds)
                                        ->orderBy('name')
                                        ->get();
        }

        return view('add_user_subject', compact('user', 'availableSubjects'));
    }

    /**
     * Assign a subject to a user.
     */
    public function store(Request $request, $id)
    {
        $authUser = auth()->user();

        if ($authUser->role === 'student') abort(403);

        $request->validate(['subject_id' => 'required|exists:subjects,id']);

        $user      = User::findOrFail($id);
        $subjectId = $request->subject_id;

        // Admin can only assign to faculty
        if ($authUser->role === 'admin' && $user->role !== 'faculty') abort(403);

        // Faculty can only assign to students
        if ($authUser->role === 'faculty' && $user->role !== 'student') abort(403);

        // Faculty can only assign subjects they own
        if ($authUser->role === 'faculty') {
            $mySubjectIds = $authUser->subjects()->pluck('subjects.id')->toArray();
            if (!in_array($subjectId, $mySubjectIds)) abort(403, 'You can only assign your own subjects.');
        }

        // Prevent duplicates
        if ($user->subjects()->where('subjects.id', $subjectId)->exists()) {
            return redirect("/user_subjects/{$id}")->with('error', 'Subject already assigned!');
        }

        $user->subjects()->attach($subjectId);

        return redirect("/user_subjects/{$id}")->with('success', 'Subject assigned successfully!');
    }

    /**
     * Remove a subject from a user.
     */
    public function destroy($userId, $subjectId)
    {
        $authUser = auth()->user();

        if ($authUser->role === 'student') abort(403);

        // Faculty can only remove subjects they own
        if ($authUser->role === 'faculty') {
            $mySubjectIds = $authUser->subjects()->pluck('subjects.id')->toArray();
            if (!in_array($subjectId, $mySubjectIds)) abort(403);
        }

        User::findOrFail($userId)->subjects()->detach($subjectId);

        return redirect("/user_subjects/{$userId}")->with('success', 'Subject removed successfully!');
    }

    /**
     * My Subjects — for all roles.
     */
    public function mySubjects()
    {
        $user     = auth()->user();
        $subjects = $user->subjects()->orderBy('name')->get();
        return view('my_subjects', compact('user', 'subjects'));
    }
}
