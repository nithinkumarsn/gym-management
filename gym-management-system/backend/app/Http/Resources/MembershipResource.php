<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MembershipResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'member_id' => $this->member_id,
            'package_id' => $this->package_id,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'price' => (float) $this->price,
            'discount' => (float) $this->discount,
            'tax' => (float) $this->tax,
            'total' => (float) $this->total,
            'status' => $this->status,
            'freeze_days_used' => $this->freeze_days_used,
            'total_paid' => $this->whenLoaded('payments', fn () => $this->totalPaid()),
            'due_amount' => $this->whenLoaded('payments', fn () => $this->dueAmount()),
            'member' => new MemberResource($this->whenLoaded('member')),
            'package' => new PackageResource($this->whenLoaded('package')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
        ];
    }
}
