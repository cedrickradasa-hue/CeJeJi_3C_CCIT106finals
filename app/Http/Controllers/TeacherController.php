<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class TeacherController extends Controller
{
    public function dashboard()
    {
        return view('teacher.dashboard');
    }

    // ✅ FIXED STUDENTS METHOD
   public function students(Request $request)
    {
        // 1. Initialize search (it will be null if empty)
        $search = $request->search; 

        $query = Student::query();

        // 2. Only filter IF there is a search term
        if ($search) {
            // Search ONLY by Student ID
            $query->where('student_id', 'like', "%$search%");
        }

        $students = $query->orderBy('name')->get();

        // Now $search always exists, so this won't crash
        return view('teacher.students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('teacher.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:students,student_id',
            'name' => 'required',
            'block' => 'required',
        ]);

        Student::create([
            'student_id' => $request->student_id,
            'name' => $request->name,
            'block' => $request->block,
            'password' => bcrypt($request->student_id),
            'attendance_status' => $request->attendance_status ?? 'Present',
            'attendance_date' => $request->attendance_date ?? now(),
        ]);

        return redirect()->route('teacher.students')->with('success', 'Student added! Default password is their ID.');
    }

    public function edit($id)
    {
        $student = Student::where('student_id', $id)->firstOrFail(); 
        return view('teacher.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::where('student_id', $id)->firstOrFail();

        $student->update([
            'name' => $request->name,
            'block' => $request->block,
        ]);

        return redirect()->route('teacher.students')->with('success', 'Student updated successfully.');
    }

    public function delete($id)
    {
        $student = Student::where('student_id', $id)->firstOrFail();
        $student->delete();

        return redirect()->route('teacher.students')->with('success', 'Student deleted successfully.');
    }

    public function attendanceMonitor()
    {
        $students = Student::all();
        return view('teacher.attendance', compact('students'));
    }

    public function updateAttendance(Request $request, $id)
    {
        $student = Student::where('student_id', $id)->firstOrFail();
        
        $student->update([
            'attendance_status' => $request->status,
            'attendance_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Attendance updated for ' . $student->name);
    }
}