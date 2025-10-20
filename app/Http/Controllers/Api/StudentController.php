<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Hiển thị danh sách sinh viên.
     */
    public function index()
    {
        $students = Student::with('user')->get();
        return response()->json($students);
    }

    /**
     * Tạo mới sinh viên.
     */
    public function store(Request $r)
    {
        $r->validate([
            'student_code' => 'required|unique:students',
            'full_name' => 'required',
        ]);

        $student = Student::create($r->all());
        return response()->json($student, 201);
    }

    /**
     * Xem chi tiết 1 sinh viên.
     */
    public function show($id)
    {
        $student = Student::with('user', 'attendanceRecords')->findOrFail($id);
        return response()->json($student);
    }

    /**
     * Cập nhật sinh viên.
     */
    public function update(Request $r, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($r->all());
        return response()->json($student);
    }

    /**
     * Xóa sinh viên.
     */
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa thành công']);
    }
}
