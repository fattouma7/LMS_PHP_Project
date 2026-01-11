<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Support\Str;

class TeacherAssignmentController extends Controller
{
    public function index()
    {
        $teacherId = session('teacher')->tid;

        $courseIds = Course::where('tid', $teacherId)->pluck('cid');

        $assignments = Assignment::whereIn('cid', $courseIds)->get();

        return view('teacher.assignments', compact('assignments'));
    }

    public function store(Request $request)
{
    $request->validate([
        'cid' => 'required',
        'due_date' => 'required|date',
    ]);

    $lastAssignment = Assignment::orderBy('aid', 'desc')->first();

    if ($lastAssignment) {
        $number = (int) substr($lastAssignment->aid, 1) + 1;
    } else {
        $number = 1;
    }

    $aid = 'A' . str_pad($number, 3, '0', STR_PAD_LEFT);

    Assignment::create([
        'aid' => $aid,
        'cid' => $request->cid,
        'tid' => session('teacher')->tid,
        'due_date' => $request->due_date,
    ]);

    return back()->with('success', 'Assignment added successfully.');
}



    public function update(Request $request, $aid)
    {
        $request->validate([
            'due_date' => 'required|date',
        ]);

        $assignment = Assignment::findOrFail($aid);
        $assignment->update([
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Assignment updated successfully.');
    }

    public function destroy($aid)
    {
        $assignment = Assignment::findOrFail($aid);
        $assignment->delete();

        return back()->with('success', 'Assignment deleted successfully.');
    }
}
