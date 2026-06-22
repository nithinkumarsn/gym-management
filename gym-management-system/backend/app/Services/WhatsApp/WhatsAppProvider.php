<?php

namespace App\Services\WhatsApp;

interface WhatsAppProvider
{
    /** Send a templated WhatsApp message. */
    public function sendTemplate(string $to, string $templateKey, array $vars, ?array $media = null): WhatsAppResult;

    /** Send a free-form text (only inside the 24h session window). */
    public function sendText(string $to, string $body): WhatsAppResult;

    /** Verify a provider webhook signature. */
    public function verifyWebhook(array $headers, string $rawBody): bool;

    /** Parse inbound webhook payload into a normalized structure. */
    public function parseInbound(array $payload): array;
}

final class WhatsAppResult
{
    public function __construct(
        public readonly string $providerMessageId,
        public readonly string $status,
        public readonly array $raw = [],
    ) {}
}
