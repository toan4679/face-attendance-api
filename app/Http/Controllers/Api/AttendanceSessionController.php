<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use Illuminate\Http\Request;

class AttendanceSessionController extends Controller
{
    public function index()
    {
        return AttendanceSession::with('class', 'lecturer')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'class_id' => 'required',
            'lecturer_id' => 'required',
            'date' => 'required|date'
        ]);

        $session = AttendanceSession::create($r->all());
        return response()->json($session, 201);
    }

    public function show($id)
    {
        return AttendanceSession::with('class', 'lecturer', 'records')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $session = AttendanceSession::findOrFail($id);
        $session->update($r->all());
        return response()->json($session);
    }

    public function destroy($id)
    {
        AttendanceSession::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa buổi học thành công']);
    }
}
