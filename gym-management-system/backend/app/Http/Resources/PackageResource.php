<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class PackageResource extends JsonResource {
    public function toArray($r): array {
        return [
            'id' => $this->id, 'name' => $this->name, 'description' => $this->description,
            'duration_days' => $this->duration_days, 'price' => (float) $this->price,
            'currency' => $this->currency, 'tax_percent' => (float) $this->tax_percent,
            'features' => $this->features, 'category' => $this->category,
            'is_active' => $this->is_active, 'branch_id' => $this->branch_id,
        ];
    }
}
