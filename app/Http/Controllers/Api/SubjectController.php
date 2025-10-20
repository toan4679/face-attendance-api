<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;



class SubjectController extends Controller
{

    public function index()
    {
        return Subject::all();
    }

    public function store(Request $r)
    {
        $r->validate([
            'subject_code' => 'required|unique:subjects',
            'subject_name' => 'required'
        ]);

        $s = Subject::create($r->all());
        return response()->json($s, 201);
    }

    public function show($id)
    {
        return Subject::with('classes')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $s = Subject::findOrFail($id);
        $s->update($r->all());
        return response()->json($s);
    }

    public function destroy($id)
    {
        Subject::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa môn học thành công']);
    }
}
