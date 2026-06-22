<?php

namespace App\Services;

use App\Events\MembershipCreated;
use App\Events\PaymentReceived;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Package;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    public function create(array $data, ?float $initialPayment = null, ?string $method = null): Membership
    {
        return DB::transaction(function () use ($data, $initialPayment, $method) {
            $member = Member::findOrFail($data['member_id']);
            $package = Package::findOrFail($data['package_id']);

            $startDate = Carbon::parse($data['start_date'] ?? now());
            $endDate = (clone $startDate)->addDays($package->duration_days);

            $discount = (float) ($data['discount'] ?? 0);
            $price = (float) $package->price;
            $taxable = max(0, $price - $discount);
            $tax = round($taxable * ((float) $package->tax_percent) / 100, 2);
            $total = round($taxable + $tax, 2);

            $invoiceNumber = sprintf('INV-%s-%d-%s',
                now()->format('Ym'),
                $member->gym_id,
                str_pad((string) (Membership::withTrashed()->count() + 1), 6, '0', STR_PAD_LEFT)
            );

            $membership = Membership::create([
                'gym_id'           => $member->gym_id,
                'branch_id'        => $member->branch_id,
                'member_id'        => $member->id,
                'package_id'       => $package->id,
                'start_date'       => $startDate->toDateString(),
                'end_date'         => $endDate->toDateString(),
                'price'            => $price,
                'discount'         => $discount,
                'tax'              => $tax,
                'total'            => $total,
                'status'           => 'active',
                'sold_by_user_id'  => auth()->id(),
                'invoice_number'   => $invoiceNumber,
                'notes'            => $data['notes'] ?? null,
            ]);

            $member->update(['status' => 'active']);

            event(new MembershipCreated($membership));

            if ($initialPayment !== null && $initialPayment > 0) {
                $payment = Payment::create([
                    'gym_id'         => $membership->gym_id,
                    'branch_id'      => $membership->branch_id,
                    'membership_id'  => $membership->id,
                    'member_id'      => $member->id,
                    'amount'         => $initialPayment,
                    'method'         => $method ?? 'cash',
                    'status'         => 'paid',
                    'paid_at'        => now(),
                    'received_by_user_id' => auth()->id(),
                ]);
                event(new PaymentReceived($payment));
            }

            return $membership->fresh(['member', 'package', 'payments']);
        });
    }

    public function renew(Membership $membership, ?Carbon $startDate = null): Membership
    {
        $package = $membership->package;
        $start = $startDate ?? ($membership->end_date->isFuture() ? $membership->end_date : now());
        return $this->create([
            'member_id'   => $membership->member_id,
            'package_id'  => $package->id,
            'start_date'  => $start->toDateString(),
            'discount'    => 0,
            'notes'       => 'Renewed from #' . $membership->id,
        ]);
    }

    public function freeze(Membership $membership, int $days): Membership
    {
        $membership->update([
            'status' => 'frozen',
            'end_date' => $membership->end_date->copy()->addDays($days),
            'freeze_days_used' => $membership->freeze_days_used + $days,
        ]);
        return $membership;
    }

    public function unfreeze(Membership $membership): Membership
    {
        $membership->update(['status' => 'active']);
        return $membership;
    }

    public function cancel(Membership $membership, ?string $reason = null): Membership
    {
        $membership->update([
            'status' => 'cancelled',
            'notes'  => trim(($membership->notes ?? '') . "\nCancelled: " . ($reason ?? 'n/a')),
        ]);
        return $membership;
    }
}
