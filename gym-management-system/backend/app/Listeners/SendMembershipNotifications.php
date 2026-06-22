<?php

namespace App\Listeners;

use App\Events\MembershipCreated;
use App\Events\PaymentReceived;
use App\Jobs\SendWhatsAppMessage;

class SendMembershipNotifications
{
    public function welcome(MembershipCreated $event): void
    {
        $m = $event->membership->loadMissing('member');
        if (!$m->member?->phone) return;
        SendWhatsAppMessage::dispatch(
            $m->gym_id, $m->branch_id, $m->member->phone, 'membership_welcome',
            ['name' => $m->member->first_name, 'package' => $m->package->name ?? '', 'end' => $m->end_date->toDateString()],
            'member', $m->member_id,
        );
    }

    public function receipt(PaymentReceived $event): void
    {
        $p = $event->payment->loadMissing('member');
        if (!$p->member?->phone) return;
        SendWhatsAppMessage::dispatch(
            $p->gym_id, $p->branch_id, $p->member->phone, 'payment_receipt',
            ['name' => $p->member->first_name, 'amount' => $p->amount, 'method' => $p->method],
            'member', $p->member_id,
        );
    }
}
