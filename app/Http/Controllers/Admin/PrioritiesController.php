<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Priority;
use Illuminate\Http\Request;

class PrioritiesController extends Controller
{
    public function index() {
        return response()->json(Priority::all());
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $pro = Priority::create($data);
        return response()->json(['message' => 'pro created', 'pro' => $pro], 201);
    }

    public function update(Request $request, Priority $pro) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $pro->update($data);
        return response()->json(['message' => 'pro updated', 'pro' => $pro]);
    }

    public function destroy(Priority $pro) {
        $pro->delete();
        return response()->json(['message' => 'pro deleted']);
    }
}
