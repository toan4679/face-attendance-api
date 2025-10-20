<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Http\Request;


class ClassController extends Controller
{

    public function index()
    {
        return ClassModel::with('subject', 'lecturer')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'class_name' => 'required|unique:classes',
            'subject_id' => 'required',
            'lecturer_id' => 'required'
        ]);

        $c = ClassModel::create($r->all());
        return response()->json($c, 201);
    }

    public function show($id)
    {
        return ClassModel::with('subject', 'lecturer', 'sessions')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $c = ClassModel::findOrFail($id);
        $c->update($r->all());
        return response()->json($c);
    }

    public function destroy($id)
    {
        ClassModel::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa lớp thành công']);
    }
}
