<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['success' => true, 'data' => Branch::with('manager')->paginate($request->integer('per_page', 15))]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gym_id' => 'required|exists:gyms,id', 'name' => 'required|string|max:150',
            'code' => 'required|string|max:30', 'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string', 'city' => 'nullable|string', 'manager_user_id' => 'nullable|exists:users,id',
        ]);

        return response()->json(['success' => true, 'data' => Branch::create($data)], 201);
    }

    public function show(Branch $branch) { return response()->json(['success' => true, 'data' => $branch->load('manager')]); }
    public function update(Request $request, Branch $branch) { $branch->update($request->all()); return response()->json(['success' => true, 'data' => $branch]); }
    public function destroy(Branch $branch) { $branch->delete(); return response()->json(['success' => true]); }
}
