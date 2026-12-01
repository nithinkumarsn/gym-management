<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:local', function () {
    $this->info('Gym Management API is bootstrapped.');
})->purpose('Confirm the local application bootstrap');
