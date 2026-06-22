<?php

namespace App\Providers;

use App\Services\AI\AIProvider;
use App\Services\AI\ClaudeSonnetProvider;
use App\Services\Biometric\BiometricAdapter;
use App\Services\Biometric\MockAdapter as BiometricMock;
use App\Services\WhatsApp\MetaCloudProvider;
use App\Services\WhatsApp\MockProvider as WaMock;
use App\Services\WhatsApp\WhatsAppProvider;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // WhatsApp
        $this->app->singleton(WhatsAppProvider::class, function () {
            return match (config('services.whatsapp.driver', 'mock')) {
                'meta' => new MetaCloudProvider(
                    new Client(['timeout' => 15]),
                    config('services.whatsapp.meta.phone_id'),
                    config('services.whatsapp.meta.token'),
                    config('services.whatsapp.meta.verify_token', ''),
                ),
                default => new WaMock,
            };
        });

        // AI
        $this->app->singleton(AIProvider::class, function () {
            return match (config('services.ai.driver', 'claude')) {
                default => new ClaudeSonnetProvider(
                    new Client(['timeout' => 60]),
                    (string) config('services.ai.api_key'),
                ),
            };
        });

        // Biometric
        $this->app->singleton(BiometricAdapter::class, function () {
            return match (config('services.biometric.driver', 'mock')) {
                default => new BiometricMock,
            };
        });
    }

    public function boot(): void {}
}
