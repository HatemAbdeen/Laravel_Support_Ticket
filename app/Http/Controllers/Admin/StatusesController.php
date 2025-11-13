<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusesController extends Controller
{
    public function index() {
        return response()->json(Status::all());
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $status = Status::create($data);
        return response()->json(['message' => 'Status created', 'status' => $status], 200);
    }

    public function update(Request $request, Status $status) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $status->update($data);
        return response()->json(['message' => 'status updated', 'status' => $status]);
    }

    public function destroy(Status $status) {
        $status->delete();
        return response()->json(['message' => 'Status deleted']);
    }
}
