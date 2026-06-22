<?php

namespace App\Services\WhatsApp;

use GuzzleHttp\Client;

/**
 * Meta WhatsApp Cloud API adapter.
 * Requires META_WHATSAPP_PHONE_ID and META_WHATSAPP_TOKEN.
 * Templates must be pre-approved in the Meta Business Suite.
 */
class MetaCloudProvider implements WhatsAppProvider
{
    public function __construct(
        private readonly Client $http,
        private readonly string $phoneId,
        private readonly string $token,
        private readonly string $verifyToken,
    ) {}

    public function sendTemplate(string $to, string $templateKey, array $vars, ?array $media = null): WhatsAppResult
    {
        $components = [[
            'type' => 'body',
            'parameters' => array_map(fn ($v) => ['type' => 'text', 'text' => (string) $v], array_values($vars)),
        ]];

        $resp = $this->http->post("https://graph.facebook.com/v20.0/{$this->phoneId}/messages", [
            'headers' => ['Authorization' => "Bearer {$this->token}", 'Content-Type' => 'application/json'],
            'json' => [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => ['name' => $templateKey, 'language' => ['code' => 'en_US'], 'components' => $components],
            ],
        ]);
        $body = json_decode((string) $resp->getBody(), true);
        return new WhatsAppResult($body['messages'][0]['id'] ?? '', 'sent', $body);
    }

    public function sendText(string $to, string $body): WhatsAppResult
    {
        $resp = $this->http->post("https://graph.facebook.com/v20.0/{$this->phoneId}/messages", [
            'headers' => ['Authorization' => "Bearer {$this->token}"],
            'json' => ['messaging_product' => 'whatsapp', 'to' => $to, 'type' => 'text', 'text' => ['body' => $body]],
        ]);
        $payload = json_decode((string) $resp->getBody(), true);
        return new WhatsAppResult($payload['messages'][0]['id'] ?? '', 'sent', $payload);
    }

    public function verifyWebhook(array $headers, string $rawBody): bool
    {
        $signature = $headers['x-hub-signature-256'][0] ?? '';
        $expected  = 'sha256=' . hash_hmac('sha256', $rawBody, $this->token);
        return hash_equals($expected, $signature);
    }

    public function parseInbound(array $payload): array
    {
        $entry  = $payload['entry'][0]['changes'][0]['value'] ?? [];
        $msg    = $entry['messages'][0] ?? null;
        return [
            'from'      => $msg['from'] ?? null,
            'message_id'=> $msg['id'] ?? null,
            'text'      => $msg['text']['body'] ?? null,
            'received_at' => isset($msg['timestamp']) ? date('c', (int) $msg['timestamp']) : null,
            'raw'       => $payload,
        ];
    }
}
