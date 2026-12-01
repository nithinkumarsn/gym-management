<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Member;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $svc) {}

    public function store(Request $r)
    {
        $data = $r->validate(['member_id' => 'required|exists:members,id', 'source' => 'nullable|in:manual,biometric,qr,mobile']);
        $member = Member::findOrFail($data['member_id']);
        return new AttendanceResource($this->svc->checkIn($member, $data['source'] ?? 'manual'));
    }

    public function show(Attendance $attendance)
    {
        return new AttendanceResource($attendance->load('member'));
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return response()->json(['success' => true]);
    }

    public function index(Request $r)
    {
        $items = QueryBuilder::for(Attendance::class)
            ->allowedFilters(['member_id', 'branch_id', 'source'])
            ->allowedSorts(['check_in_at'])
            ->allowedIncludes(['member'])
            ->defaultSort('-check_in_at')
            ->paginate($r->integer('per_page', 15));
        return AttendanceResource::collection($items);
    }

    public function checkIn(Request $r)
    {
        $data = $r->validate(['member_id' => 'required|exists:members,id', 'source' => 'nullable|in:manual,biometric,qr,mobile']);
        $member = Member::findOrFail($data['member_id']);
        $att = $this->svc->checkIn($member, $data['source'] ?? 'manual');
        return new AttendanceResource($att);
    }

    public function checkOut(Request $r)
    {
        $data = $r->validate(['member_id' => 'required|exists:members,id']);
        $member = Member::findOrFail($data['member_id']);
        $att = $this->svc->checkOut($member);
        if (!$att) {
            return response()->json(['success' => false, 'message' => 'No open check-in'], 422);
        }
        return new AttendanceResource($att);
    }

    public function today(Request $r)
    {
        $items = Attendance::with('member')
            ->whereDate('check_in_at', today())
            ->latest('check_in_at')
            ->paginate(50);
        return AttendanceResource::collection($items);
    }
}
