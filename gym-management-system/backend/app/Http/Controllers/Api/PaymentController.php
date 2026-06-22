<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\PaymentReceived;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $items = QueryBuilder::for(Payment::class)
            ->allowedFilters(['status', 'method', 'branch_id', 'member_id', 'membership_id'])
            ->allowedSorts(['paid_at', 'created_at', 'amount'])
            ->allowedIncludes(['member', 'membership'])
            ->defaultSort('-paid_at')
            ->paginate($r->integer('per_page', 15));
        return PaymentResource::collection($items);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'membership_id' => 'nullable|exists:memberships,id',
            'member_id'     => 'required|exists:members,id',
            'amount'        => 'required|numeric|min:0.01',
            'method'        => 'required|in:cash,upi,card,bank_transfer,online,wallet',
            'reference'     => 'nullable|string|max:120',
            'notes'         => 'nullable|string|max:1000',
        ]);
        $member = \App\Models\Member::findOrFail($data['member_id']);
        $payment = Payment::create(array_merge($data, [
            'gym_id' => $member->gym_id,
            'branch_id' => $member->branch_id,
            'status' => 'paid',
            'paid_at' => now(),
            'received_by_user_id' => auth()->id(),
        ]));
        event(new PaymentReceived($payment));
        return new PaymentResource($payment);
    }

    public function show(Payment $payment) { return new PaymentResource($payment->load('member', 'membership')); }

    public function refund(Request $r, Payment $payment)
    {
        abort_unless(auth()->user()->can('payments.refund'), 403);
        $payment->update(['status' => 'refunded', 'notes' => trim(($payment->notes ?? '') . "\nRefund: " . ($r->input('reason') ?? 'n/a'))]);
        return new PaymentResource($payment);
    }

    public function reports(Request $r)
    {
        $from = $r->date('from', now()->subDays(30));
        $to = $r->date('to', now());
        $groupBy = $r->input('group_by', 'day');
        $fmt = match ($groupBy) { 'week' => '%x-W%v', 'month' => '%Y-%m', default => '%Y-%m-%d' };

        $rows = Payment::selectRaw("DATE_FORMAT(paid_at, '$fmt') AS bucket, SUM(amount) AS total, COUNT(*) AS count")
            ->whereBetween('paid_at', [$from, $to])
            ->where('status', 'paid')
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        return response()->json(['success' => true, 'data' => $rows]);
    }
}
