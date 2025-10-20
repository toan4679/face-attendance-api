<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use Illuminate\Http\Request;

class AttendanceRecordController extends Controller
{
    public function index()
    {
        return AttendanceRecord::with('student', 'session')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'session_id' => 'required',
            'student_id' => 'required',
        ]);

        $rec = AttendanceRecord::create($r->all());
        return response()->json($rec, 201);
    }

    public function update(Request $r, $id)
    {
        $rec = AttendanceRecord::findOrFail($id);
        $rec->update($r->all());
        return response()->json($rec);
    }

    public function destroy($id)
    {
        AttendanceRecord::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa bản ghi thành công']);
    }
}
