<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');

        // Lấy danh sách sinh viên + môn học (quan hệ courses)
        $students = Student::with('courses')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('name', 'like', "%$keyword%");
            })
            ->paginate(10);

        return view('students.index', compact('students', 'keyword'));
    }

    public function studentsWithCourseCount()
    {
        $students = Student::withCount('courses')->get();

       return view('students.course_count', compact('students'));
    }
}
