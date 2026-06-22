<?php

namespace App\Services\AI;

interface AIProvider
{
    public function complete(AIRequest $req): AIResponse;
    public function stream(AIRequest $req): \Generator;
    public function name(): string;
}

final class AIRequest
{
    public function __construct(
        public readonly string $system,
        public readonly array $messages,
        public readonly ?array $jsonSchema = null,
        public readonly int $maxTokens = 1500,
        public readonly float $temperature = 0.7,
    ) {}
}

final class AIResponse
{
    public function __construct(
        public readonly string $content,
        public readonly ?array $jsonParsed,
        public readonly int $tokensIn,
        public readonly int $tokensOut,
        public readonly array $raw = [],
    ) {}
}
