<?php

namespace App\Services\Biometric;

use App\Models\BiometricDevice;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

interface BiometricAdapter
{
    /** Fetch events from device since timestamp; returns array of BiometricEventDTO. */
    public function fetchEvents(BiometricDevice $device, ?Carbon $since = null): array;

    public function pushUser(BiometricDevice $device, Member $member): bool;
    public function removeUser(BiometricDevice $device, Member $member): bool;

    public function verifyWebhook(BiometricDevice $device, Request $request): bool;
    public function parseWebhookPayload(array $payload): array;  // array of DTOs
}

final class BiometricEventDTO
{
    public function __construct(
        public readonly string $externalUserId,
        public readonly Carbon $eventAt,
        public readonly string $eventType,   // check_in|check_out|unknown
        public readonly array $raw = [],
    ) {}
}
