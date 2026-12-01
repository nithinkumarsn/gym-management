<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Gym::with('branches')->get()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150', 'slug' => 'required|string|max:160|unique:gyms,slug',
            'currency' => 'nullable|string|size:3', 'timezone' => 'nullable|string|max:64',
        ]);

        return response()->json(['success' => true, 'data' => Gym::create($data)], 201);
    }

    public function show(Gym $gym) { return response()->json(['success' => true, 'data' => $gym->load('branches')]); }
    public function update(Request $request, Gym $gym) { $gym->update($request->all()); return response()->json(['success' => true, 'data' => $gym]); }
    public function destroy(Gym $gym) { $gym->delete(); return response()->json(['success' => true]); }
}
