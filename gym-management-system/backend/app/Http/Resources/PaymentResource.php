<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class PaymentResource extends JsonResource {
    public function toArray($r): array {
        return [
            'id' => $this->id, 'amount' => (float) $this->amount, 'method' => $this->method,
            'reference' => $this->reference, 'status' => $this->status,
            'paid_at' => $this->paid_at, 'member_id' => $this->member_id,
            'membership_id' => $this->membership_id, 'notes' => $this->notes,
        ];
    }
}
