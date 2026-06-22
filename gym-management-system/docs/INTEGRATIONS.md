# Integration Abstraction Layers

All third-party touchpoints sit behind **interfaces** registered in `AppServiceProvider`. Swap providers via `.env`.

## 1. WhatsApp Notifications

### Interface
```php
namespace App\Services\WhatsApp;

interface WhatsAppProvider {
    public function sendTemplate(string $to, string $templateKey, array $vars, ?array $media = null): WhatsAppResult;
    public function sendText(string $to, string $body): WhatsAppResult;
    public function verifyWebhook(array $headers, string $payload): bool;
    public function parseInbound(array $payload): InboundMessage;
}
```
- `WhatsAppResult` = `{ providerMessageId, status, raw }`
- All sends go through `App\Jobs\SendWhatsAppMessage` (queued, retryable, logged to `notifications_log`).

### Adapters shipped
- `MetaCloudProvider` (default; Graph API, free-tier 1k convos/mo)
- `TwilioProvider` (paid, instant onboarding)
- `MockProvider` (development; writes to log file)

`config/services.php`:
```php
'whatsapp' => [
    'driver' => env('WHATSAPP_DRIVER', 'mock'),
    'meta'   => [...],
    'twilio' => [...],
],
```

### Templates
Stored in `notification_templates` table, rendered via Blade-like syntax with member/membership/payment context. Approval status tracked for Meta (templates need pre-approval).

---

## 2. Biometric Devices

### Interface
```php
namespace App\Services\Biometric;

interface BiometricAdapter {
    public function fetchEvents(BiometricDevice $device, ?Carbon $since = null): array;  // returns BiometricEventDTO[]
    public function pushUser(BiometricDevice $device, Member $member): bool;
    public function removeUser(BiometricDevice $device, Member $member): bool;
    public function verifyWebhook(BiometricDevice $device, Request $request): bool;
    public function parseWebhookPayload(array $payload): array;
}
```

### Adapters
- `ZKTecoAdapter` (TCP via `rats/zkteco` lib, polling)
- `ESSLAdapter` (eSSL Etimetrack cloud webhooks)
- `MantraAdapter` (Mantra MFS-100 / cloud)
- `MockAdapter` (simulates events on a cron)

### Flow
```
Device → Webhook (or PollDevicesJob) → biometric_events row
   → IngestBiometricEvent job
   → match external_user_id → member → create Attendance row (or close open one)
   → fire AttendanceRecorded event
```

### Trade-off
- Real-time push (Meta-grade devices) → sub-second.
- Polling (legacy ZKTeco) → 5-minute granularity; UI shows "last sync N min ago".

---

## 3. AI Recommendations

### Interface
```php
namespace App\Services\AI;

interface AIProvider {
    public function complete(AIRequest $req): AIResponse;
    public function stream(AIRequest $req): \Generator;          // SSE chunks
    public function name(): string;
}
```
- `AIRequest` = `{ system, messages, jsonSchema?, maxTokens, temperature }`
- `AIResponse` = `{ content, jsonParsed?, tokensIn, tokensOut, raw }`

### Adapters
- `ClaudeSonnetProvider` (Claude Sonnet 4.5 — default)
- `OpenAIProvider` (GPT-5.2)
- `GeminiProvider` (Gemini 3 Flash)

`config/services.php`:
```php
'ai' => [
    'driver'  => env('AI_DRIVER', 'claude'),
    'api_key' => env('EMERGENT_LLM_KEY'),   // single key for OpenAI/Claude/Gemini via Emergent gateway
],
```

### Prompt Builders
- `WorkoutPlanPromptBuilder($member, $goal, $constraints)` → returns JSON-schema-constrained plan
- `DietPlanPromptBuilder($member, $macros)`
- `ReengagementMessagePromptBuilder($member, $context)`
- `UpsellRecommendationPromptBuilder($member, $packages)`

All outputs validated against a JSON schema before being persisted as drafts (trainer/manager reviews before sending).

### Cost Control
- Each request logged to `ai_recommendations` (tokens, model).
- Per-gym monthly cap (configurable in Settings).
- Rate-limit per user: 20/hour.
- Response cached by `(member_id, type, context-hash)` for 24h.

---

## 4. Payment Gateway (Phase 2+)
Stubbed interface for future Razorpay/Stripe integration:
```php
interface PaymentGateway {
    public function createOrder(Membership $m, float $amount): GatewayOrder;
    public function verifyWebhook(Request $r): bool;
    public function refund(Payment $p, float $amount): RefundResult;
}
```

---

## 5. Auditing & Observability
- All adapter calls wrapped with `Log::channel('integrations')->info(...)`.
- Failed jobs → `failed_jobs` + Slack alert via `LogsToSlack` listener.
- Horizon metrics exposed at `/horizon` (super_admin only).
