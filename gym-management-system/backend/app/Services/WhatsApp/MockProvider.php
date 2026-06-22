<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Development-only provider: logs payloads, returns success.
 */
class MockProvider implements WhatsAppProvider
{
    public function sendTemplate(string $to, string $templateKey, array $vars, ?array $media = null): WhatsAppResult
    {
        Log::channel('integrations')->info('whatsapp.mock.template', compact('to', 'templateKey', 'vars', 'media'));
        return new WhatsAppResult('mock-' . Str::random(12), 'sent', ['mock' => true]);
    }

    public function sendText(string $to, string $body): WhatsAppResult
    {
        Log::channel('integrations')->info('whatsapp.mock.text', compact('to', 'body'));
        return new WhatsAppResult('mock-' . Str::random(12), 'sent');
    }

    public function verifyWebhook(array $headers, string $rawBody): bool { return true; }
    public function parseInbound(array $payload): array { return $payload; }
}
