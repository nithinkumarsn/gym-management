<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Models\BiometricEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class IngestBiometricEvent implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public int $eventId) {}

    public function handle(): void
    {
        $event = BiometricEvent::with('device')->findOrFail($this->eventId);
        if ($event->processed_at) {
            return;
        }
        // Resolve external_user_id to member via device branch + a convention (e.g., member_code)
        $member = \App\Models\Member::where('branch_id', $event->device->branch_id)
            ->where('member_code', $event->external_user_id)
            ->first();

        if (!$member) {
            $event->update(['processed_at' => now()]);
            return;
        }

        $event->update(['matched_member_id' => $member->id]);

        $svc = app(\App\Services\AttendanceService::class);
        if ($event->event_type === 'check_out') {
            $svc->checkOut($member);
        } else {
            $svc->checkIn($member, 'biometric', $event->device_id);
        }
        $event->update(['processed_at' => now()]);
    }
}
