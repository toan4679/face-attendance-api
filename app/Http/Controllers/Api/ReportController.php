<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;

class ReportController extends Controller
{
    public function attendanceSummary()
    {
        $summary = AttendanceRecord::with('student', 'session.class')
            ->get()
            ->groupBy('student_id')
            ->map(function ($records) {
                $total = $records->count();
                $present = $records->where('status', 'Present')->count();
                return [
                    'student' => $records->first()->student->full_name ?? '',
                    'present' => $present,
                    'total' => $total,
                    'percent' => round($present / max($total, 1) * 100, 1)
                ];
            });
        return response()->json($summary);
    }
}
