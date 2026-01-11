<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Material;

class TeacherCourseController extends Controller
{
    public function index()
    {
        $teacherId = session('teacher')->tid;
        $courses = Course::where('tid', $teacherId)->get();

        return view('teacher.courses', compact('courses'));
    }

    public function show($cid)
    {
        $course = Course::where('cid', $cid)->firstOrFail();
        $materials = $course->materials;

        return view('teacher.course-details', compact('course', 'materials'));
    }

    public function addMaterial(Request $request, $cid)
    {
        $request->validate([
            'title' => 'required|string|max:70'
        ]);

        Material::create([
            'mid' => 'M'.rand(1000,9999),
            'title' => $request->title,
            'cid' => $cid
        ]);

        return redirect()->route('teacher.course.details', $cid)->with('success', 'Lecture added successfully.');
    }

    public function editMaterial($mid)
    {
        $material = Material::findOrFail($mid);
        return view('teacher.material-edit', compact('material'));
    }

    public function updateMaterial(Request $request, $mid)
    {
        $request->validate([
            'title' => 'required|string|max:70'
        ]);

        $material = Material::findOrFail($mid);
        $material->title = $request->title;
        $material->save();

        return redirect()->route('teacher.course.details', $material->cid)
                         ->with('success', 'Lecture updated successfully.');
    }

    public function deleteMaterial($mid)
    {
        $material = Material::findOrFail($mid);
        $cid = $material->cid;
        $material->delete();

        return redirect()->route('teacher.course.details', $cid)
                         ->with('success', 'Lecture deleted successfully.');
    }
}
