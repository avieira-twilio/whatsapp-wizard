<?php

use Illuminate\Support\Facades\Route;

// Twilio template status webhook
Route::post('/webhooks/twilio', [\App\Http\Controllers\Webhooks\TwilioWebhookController::class, 'handle'])
    ->name('webhooks.twilio');

// Meta Embedded Signup — token exchange after JS SDK OAuth
Route::post('/meta/callback', [\App\Http\Controllers\MetaCallbackController::class, 'handle'])
    ->middleware('auth')
    ->name('meta.callback');
