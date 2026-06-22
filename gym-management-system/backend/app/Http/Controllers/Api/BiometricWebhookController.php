<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\IngestBiometricEvent;
use App\Models\BiometricDevice;
use App\Models\BiometricEvent;
use App\Services\Biometric\BiometricAdapter;
use Illuminate\Http\Request;

class BiometricWebhookController extends Controller
{
    public function handle(Request $r, string $vendor, BiometricAdapter $adapter)
    {
        $deviceSerial = $r->input('serial') ?? $r->header('X-Device-Serial');
        $device = BiometricDevice::where('serial', $deviceSerial)->where('vendor', $vendor)->firstOrFail();

        if (!$adapter->verifyWebhook($device, $r)) {
            return response()->json(['ok' => false, 'reason' => 'signature'], 401);
        }

        foreach ($adapter->parseWebhookPayload($r->all()) as $dto) {
            $event = BiometricEvent::create([
                'device_id'        => $device->id,
                'external_user_id' => $dto->externalUserId,
                'event_at'         => $dto->eventAt,
                'event_type'       => $dto->eventType,
                'raw_payload'      => $dto->raw,
            ]);
            IngestBiometricEvent::dispatch($event->id);
        }

        return response()->json(['ok' => true]);
    }
}
