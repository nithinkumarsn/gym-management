<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Gym;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $r) {
        return response()->json(['success' => true, 'data' => Branch::with('manager')->paginate($r->integer('per_page', 15))]);
    }
    public function store(Request $r) {
        $data = $r->validate([
            'gym_id' => 'required|exists:gyms,id', 'name' => 'required|string|max:150',
            'code' => 'required|string|max:30', 'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string', 'city' => 'nullable|string', 'manager_user_id' => 'nullable|exists:users,id',
        ]);
        return response()->json(['success' => true, 'data' => Branch::create($data)], 201);
    }
    public function show(Branch $branch) { return response()->json(['success' => true, 'data' => $branch->load('manager')]); }
    public function update(Request $r, Branch $branch) { $branch->update($r->all()); return response()->json(['success' => true, 'data' => $branch]); }
    public function destroy(Branch $branch) { $branch->delete(); return response()->json(['success' => true]); }
}

class GymController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Gym::with('branches')->get()]); }
    public function store(Request $r) {
        $data = $r->validate([
            'name' => 'required|string|max:150', 'slug' => 'required|string|max:160|unique:gyms,slug',
            'currency' => 'nullable|string|size:3', 'timezone' => 'nullable|string|max:64',
        ]);
        return response()->json(['success' => true, 'data' => Gym::create($data)], 201);
    }
    public function show(Gym $gym) { return response()->json(['success' => true, 'data' => $gym->load('branches')]); }
    public function update(Request $r, Gym $gym) { $gym->update($r->all()); return response()->json(['success' => true, 'data' => $gym]); }
    public function destroy(Gym $gym) { $gym->delete(); return response()->json(['success' => true]); }
}
