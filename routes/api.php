<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsWebhookController;

Route::post('/sms/twilio/callback', [SmsWebhookController::class, 'handle']);
