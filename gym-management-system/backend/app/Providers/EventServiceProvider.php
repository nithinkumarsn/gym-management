<?php

namespace App\Providers;

use App\Events\MembershipCreated;
use App\Events\PaymentReceived;
use App\Listeners\SendMembershipNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        MembershipCreated::class => [[SendMembershipNotifications::class, 'welcome']],
        PaymentReceived::class   => [[SendMembershipNotifications::class, 'receipt']],
    ];
}
