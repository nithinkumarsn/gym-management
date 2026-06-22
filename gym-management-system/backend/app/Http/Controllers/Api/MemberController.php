<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MemberController extends Controller
{
    public function index(Request $r)
    {
        $this->authorize('viewAny', Member::class);

        $members = QueryBuilder::for(Member::class)
            ->allowedFilters([
                'status', 'branch_id', 'source',
                AllowedFilter::partial('first_name'),
                AllowedFilter::partial('phone'),
                AllowedFilter::partial('email'),
                AllowedFilter::callback('search', function ($q, $value) {
                    $q->where(function ($q) use ($value) {
                        $q->where('first_name', 'like', "%$value%")
                          ->orWhere('last_name', 'like', "%$value%")
                          ->orWhere('phone', 'like', "%$value%")
                          ->orWhere('email', 'like', "%$value%")
                          ->orWhere('member_code', 'like', "%$value%");
                    });
                }),
            ])
            ->allowedSorts(['created_at', 'first_name', 'joining_date', 'status'])
            ->allowedIncludes(['branch', 'activeMembership.package'])
            ->defaultSort('-created_at')
            ->paginate($r->integer('per_page', 15));

        return MemberResource::collection($members);
    }

    public function store(StoreMemberRequest $r)
    {
        $member = Member::create(array_merge($r->validated(), [
            'member_code' => $this->generateCode($r->user()->gym_id),
        ]));
        return new MemberResource($member);
    }

    public function show(Member $member)
    {
        $this->authorize('view', $member);
        return new MemberResource($member->load(['branch', 'memberships.package', 'activeMembership.package']));
    }

    public function update(UpdateMemberRequest $r, Member $member)
    {
        $member->update($r->validated());
        return new MemberResource($member);
    }

    public function destroy(Member $member)
    {
        $this->authorize('delete', $member);
        $member->delete();
        return response()->json(['success' => true]);
    }

    public function freeze(Member $member)
    {
        $member->update(['status' => 'frozen']);
        return new MemberResource($member);
    }

    private function generateCode(int $gymId): string
    {
        $seq = Member::withTrashed()->where('gym_id', $gymId)->count() + 1;
        return 'M' . str_pad((string) $gymId, 3, '0', STR_PAD_LEFT) . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
