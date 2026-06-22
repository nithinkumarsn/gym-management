<?php

namespace App\Services\AI;

use GuzzleHttp\Client;

/**
 * Claude Sonnet 4.5 provider, using Emergent gateway-compatible endpoint or direct Anthropic API.
 * Set EMERGENT_LLM_KEY (or ANTHROPIC_API_KEY) in env.
 */
class ClaudeSonnetProvider implements AIProvider
{
    public function __construct(
        private readonly Client $http,
        private readonly string $apiKey,
        private readonly string $model = 'claude-sonnet-4-5',
        private readonly string $baseUrl = 'https://api.anthropic.com/v1',
    ) {}

    public function name(): string { return 'claude-sonnet-4.5'; }

    public function complete(AIRequest $req): AIResponse
    {
        $resp = $this->http->post("{$this->baseUrl}/messages", [
            'headers' => [
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ],
            'json' => [
                'model' => $this->model,
                'max_tokens' => $req->maxTokens,
                'temperature' => $req->temperature,
                'system' => $req->system,
                'messages' => $req->messages,
            ],
        ]);
        $body = json_decode((string) $resp->getBody(), true);
        $content = $body['content'][0]['text'] ?? '';
        $parsed = null;
        if ($req->jsonSchema) {
            $parsed = json_decode($content, true);
        }
        return new AIResponse(
            content: $content,
            jsonParsed: $parsed,
            tokensIn: $body['usage']['input_tokens'] ?? 0,
            tokensOut: $body['usage']['output_tokens'] ?? 0,
            raw: $body,
        );
    }

    public function stream(AIRequest $req): \Generator
    {
        // Simplified: real impl would consume SSE chunks from Anthropic.
        $resp = $this->complete($req);
        foreach (str_split($resp->content, 64) as $chunk) {
            yield $chunk;
        }
    }
}
