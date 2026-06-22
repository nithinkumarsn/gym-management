<?php

namespace App\Jobs;

use App\Events\MembershipExpiringSoon;
use App\Models\Membership;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ScanExpiringMemberships implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        // 7 days out & 1 day out
        foreach ([7, 1] as $daysOut) {
            Membership::where('status', 'active')
                ->whereDate('end_date', now()->addDays($daysOut)->toDateString())
                ->with('member')
                ->chunk(200, function ($chunk) use ($daysOut) {
                    foreach ($chunk as $m) {
                        SendWhatsAppMessage::dispatch(
                            $m->gym_id, $m->branch_id, $m->member->phone,
                            'membership_expiring',
                            ['name' => $m->member->first_name, 'days' => $daysOut, 'date' => $m->end_date->toDateString()],
                            'member', $m->member->id,
                        );
                    }
                });
        }

        // Already expired → mark + reengagement
        Membership::where('status', 'active')
            ->whereDate('end_date', '<', now()->toDateString())
            ->update(['status' => 'expired']);
    }
}
