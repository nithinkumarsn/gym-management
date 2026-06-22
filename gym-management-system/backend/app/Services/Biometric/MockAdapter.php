<?php

namespace App\Services\Biometric;

use App\Models\BiometricDevice;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Generates synthetic check-ins for the most-recent active member; useful for local dev.
 */
class MockAdapter implements BiometricAdapter
{
    public function fetchEvents(BiometricDevice $device, ?Carbon $since = null): array
    {
        return [];
    }
    public function pushUser(BiometricDevice $device, Member $member): bool { return true; }
    public function removeUser(BiometricDevice $device, Member $member): bool { return true; }
    public function verifyWebhook(BiometricDevice $device, Request $request): bool { return true; }
    public function parseWebhookPayload(array $payload): array
    {
        return [new BiometricEventDTO(
            externalUserId: (string) ($payload['user_id'] ?? '0'),
            eventAt: isset($payload['ts']) ? Carbon::parse($payload['ts']) : now(),
            eventType: $payload['type'] ?? 'check_in',
            raw: $payload,
        )];
    }
}
