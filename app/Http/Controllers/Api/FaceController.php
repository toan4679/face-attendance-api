<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FaceData;
use Illuminate\Http\Request;

class FaceController extends Controller
{
    public function index()
    {
        return FaceData::all();
    }

    public function store(Request $r)
    {
        $r->validate(['image_url' => 'required']);
        $face = FaceData::create($r->all());
        return response()->json($face, 201);
    }

    public function show($id)
    {
        return FaceData::findOrFail($id);
    }

    public function destroy($id)
    {
        FaceData::findOrFail($id)->delete();
        return response()->json(['message' => 'Đã xóa dữ liệu khuôn mặt']);
    }
}
