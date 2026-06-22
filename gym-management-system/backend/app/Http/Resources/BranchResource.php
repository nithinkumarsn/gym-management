<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class BranchResource extends JsonResource {
    public function toArray($r): array {
        return ['id' => $this->id, 'gym_id' => $this->gym_id, 'name' => $this->name,
            'code' => $this->code, 'city' => $this->city, 'phone' => $this->phone, 'status' => $this->status];
    }
}
