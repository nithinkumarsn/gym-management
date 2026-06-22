<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class AttendanceResource extends JsonResource {
    public function toArray($r): array {
        return [
            'id' => $this->id, 'member_id' => $this->member_id,
            'check_in_at' => $this->check_in_at, 'check_out_at' => $this->check_out_at,
            'duration_minutes' => $this->duration_minutes, 'source' => $this->source,
            'member' => new MemberResource($this->whenLoaded('member')),
        ];
    }
}
