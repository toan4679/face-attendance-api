<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        return Notification::with('user')->get();
    }

    public function store(Request $r)
    {
        $r->validate(['user_id' => 'required', 'title' => 'required']);
        $n = Notification::create($r->all());
        return response()->json($n, 201);
    }

    public function update(Request $r, $id)
    {
        $n = Notification::findOrFail($id);
        $n->update($r->all());
        return response()->json($n);
    }

    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();
        return response()->json(['message' => 'Xóa thông báo']);
    }
}
