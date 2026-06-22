<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Member;
use App\Events\AttendanceRecorded;
use Carbon\Carbon;

class AttendanceService
{
    public function checkIn(Member $member, string $source = 'manual', ?int $deviceId = null): Attendance
    {
        // close any open check-in (same member, no check_out_at)
        $open = Attendance::where('member_id', $member->id)
            ->whereNull('check_out_at')
            ->latest('check_in_at')
            ->first();

        if ($open && $open->check_in_at->isToday()) {
            return $open;  // idempotent
        }

        $att = Attendance::create([
            'gym_id'              => $member->gym_id,
            'branch_id'           => $member->branch_id,
            'member_id'           => $member->id,
            'check_in_at'         => now(),
            'source'              => $source,
            'device_id'           => $deviceId,
            'recorded_by_user_id' => auth()->id(),
        ]);

        event(new AttendanceRecorded($att));
        return $att;
    }

    public function checkOut(Member $member): ?Attendance
    {
        $att = Attendance::where('member_id', $member->id)
            ->whereNull('check_out_at')
            ->latest('check_in_at')
            ->first();

        if (!$att) {
            return null;
        }

        $out = now();
        $att->update([
            'check_out_at' => $out,
            'duration_minutes' => $att->check_in_at->diffInMinutes($out),
        ]);
        return $att;
    }
}
