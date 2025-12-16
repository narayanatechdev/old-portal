<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnsubscribedController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\AwardsnominationController;
use App\Http\Controllers\PaymentReminderController;
use App\Http\Controllers\StripeWebhookController;

// Route::get('unsubscribe', [UnsubscribedController::class, 'store']);


Route::post('/unsubscribe', [UnsubscribedController::class, 'store']);
Route::post('/membership', [MembershipController::class, 'store']);
Route::post('/awardsnomination', [AwardsnominationController::class, 'store']);
Route::post('/send-payment-reminder', [PaymentReminderController::class, 'sendReminder']);
Route::post('/stripe/webhook',[StripeWebhookController::class, 'handle']);

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
