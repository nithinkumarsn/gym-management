<?php

namespace App\Events;

use App\Models\Membership;
use Illuminate\Foundation\Events\Dispatchable;

class MembershipCreated { use Dispatchable; public function __construct(public Membership $membership) {} }
