<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'member_code' => $this->member_code,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'gender' => $this->gender,
            'dob' => $this->dob?->toDateString(),
            'joining_date' => $this->joining_date?->toDateString(),
            'status' => $this->status,
            'source' => $this->source,
            'photo_path' => $this->photo_path,
            'gym_id' => $this->gym_id,
            'branch_id' => $this->branch_id,
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'active_membership' => new MembershipResource($this->whenLoaded('activeMembership')),
            'memberships' => MembershipResource::collection($this->whenLoaded('memberships')),
            'created_at' => $this->created_at,
        ];
    }
}
