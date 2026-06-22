<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Services\WhatsApp\WhatsAppProvider;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        public int $gymId,
        public ?int $branchId,
        public string $to,
        public string $templateKey,
        public array $vars,
        public string $recipientType,
        public int $recipientId,
    ) {}

    public function handle(WhatsAppProvider $provider): void
    {
        $log = NotificationLog::create([
            'gym_id'         => $this->gymId,
            'branch_id'      => $this->branchId,
            'channel'        => 'whatsapp',
            'recipient_type' => $this->recipientType,
            'recipient_id'   => $this->recipientId,
            'template_key'   => $this->templateKey,
            'payload'        => ['to' => $this->to, 'vars' => $this->vars],
            'provider'       => config('services.whatsapp.driver'),
            'status'         => 'queued',
        ]);

        try {
            $result = $provider->sendTemplate($this->to, $this->templateKey, $this->vars);
            $log->update([
                'provider_message_id' => $result->providerMessageId,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
