<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Label;
use Illuminate\Http\Request;

class LabelsController extends Controller
{
    public function index() {
        return response()->json(Label::all());
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $label = Label::create($data);
        return response()->json(['message' => 'Label created', 'label' => $label], 201);
    }

    public function update(Request $request, Label $label) {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $label->update($data);
        return response()->json(['message' => 'Label updated', 'label' => $label]);
    }

    public function destroy(Label $label) {
        $label->delete();
        return response()->json(['message' => 'Label deleted']);
    }
}
