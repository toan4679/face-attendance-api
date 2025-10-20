<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;


class LecturerController extends Controller
{

    public function index()
    {
        return Lecturer::with('user')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'lecturer_code' => 'required|unique:lecturers',
            'full_name' => 'required'
        ]);

        $lecturer = Lecturer::create($r->all());
        return response()->json($lecturer, 201);
    }

    public function show($id)
    {
        return Lecturer::with('user', 'classes')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $lecturer = Lecturer::findOrFail($id);
        $lecturer->update($r->all());
        return response()->json($lecturer);
    }

    public function destroy($id)
    {
        Lecturer::findOrFail($id)->delete();
        return response()->json(['message' => 'Đã xóa giảng viên']);
    }
}
