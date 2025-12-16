<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Webhook;
use App\Models\Transaction;
use App\Models\Registration;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        // Default secret (fallback)
        $secret1 = config('stripe.gateway1.webhook_secret');
        $secret2 = config('stripe.gateway2.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret1);
        } catch (\Exception $e) {
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $secret2);
            } catch (\Exception $e) {
                Log::error('Stripe Webhook Signature Failed');
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        }

        /* --------------------------------------------
           PAYMENT SUCCESS
        -------------------------------------------- */
        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            $transaction = Transaction::where('session_id', $session->id)->first();

            if ($transaction && $transaction->status !== 'PAID') {

                $transaction->update([
                    'status'         => 'PAID',
                    'intent_id'      => $session->payment_intent,
                    'payment_method' => $session->payment_method_types[0] ?? 'card',
                    'email'          => $session->customer_email,
                    'paid_at'        => now(), // ✅ PAYMENT DATE
                ]);

                // Registration update
                Registration::where('id', $transaction->registration_id)
                    ->update([
                        'status'     => 1,
                        'paid_at'    => now(), // optional
                    ]);
            }
        }


        return response()->json(['status' => 'success']);
    }
}
