<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class PackageController extends Controller
{
    public function index(Request $r)
    {
        $items = QueryBuilder::for(Package::class)
            ->allowedFilters(['is_active', 'category', 'branch_id'])
            ->allowedSorts(['price', 'duration_days', 'name'])
            ->defaultSort('-is_active')
            ->paginate($r->integer('per_page', 15));
        return PackageResource::collection($items);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'duration_days' => 'required|integer|min:1|max:3650',
            'price' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'features' => 'nullable|array',
            'category' => 'required|in:gym,cardio,personal_training,group_class,combo',
            'branch_id' => 'nullable|exists:branches,id',
            'is_active' => 'boolean',
        ]);
        return new PackageResource(Package::create($data));
    }

    public function show(Package $package) { return new PackageResource($package); }

    public function update(Request $r, Package $package)
    {
        $data = $r->validate([
            'name' => 'sometimes|string|max:150',
            'description' => 'nullable|string',
            'duration_days' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric|min:0',
            'tax_percent' => 'nullable|numeric',
            'features' => 'nullable|array',
            'category' => 'sometimes|in:gym,cardio,personal_training,group_class,combo',
            'is_active' => 'boolean',
        ]);
        $package->update($data);
        return new PackageResource($package);
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return response()->json(['success' => true]);
    }
}
