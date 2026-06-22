<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MembershipResource;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class MembershipController extends Controller
{
    public function __construct(private readonly MembershipService $svc) {}

    public function index(Request $r)
    {
        $items = QueryBuilder::for(Membership::class)
            ->allowedFilters(['status', 'branch_id', 'member_id', 'package_id'])
            ->allowedSorts(['start_date', 'end_date', 'created_at'])
            ->allowedIncludes(['member', 'package', 'payments'])
            ->defaultSort('-created_at')
            ->paginate($r->integer('per_page', 15));
        return MembershipResource::collection($items);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'member_id'   => 'required|exists:members,id',
            'package_id'  => 'required|exists:packages,id',
            'start_date'  => 'nullable|date',
            'discount'    => 'nullable|numeric|min:0',
            'notes'       => 'nullable|string|max:1000',
            'initial_payment' => 'nullable|numeric|min:0',
            'payment_method'  => 'nullable|in:cash,upi,card,bank_transfer,online,wallet',
        ]);
        $m = $this->svc->create($data, $data['initial_payment'] ?? null, $data['payment_method'] ?? null);
        return new MembershipResource($m);
    }

    public function show(Membership $membership)
    {
        return new MembershipResource($membership->load('member', 'package', 'payments'));
    }

    public function renew(Membership $membership)
    {
        return new MembershipResource($this->svc->renew($membership));
    }

    public function freeze(Request $r, Membership $membership)
    {
        $days = $r->validate(['days' => 'required|integer|min:1|max:90'])['days'];
        return new MembershipResource($this->svc->freeze($membership, $days));
    }

    public function cancel(Request $r, Membership $membership)
    {
        return new MembershipResource($this->svc->cancel($membership, $r->input('reason')));
    }

    public function expiring(Request $r)
    {
        $days = (int) $r->query('days', 7);
        $items = Membership::where('status', 'active')
            ->whereBetween('end_date', [now()->toDateString(), now()->addDays($days)->toDateString()])
            ->with('member', 'package')
            ->orderBy('end_date')
            ->paginate($r->integer('per_page', 15));
        return MembershipResource::collection($items);
    }
}
