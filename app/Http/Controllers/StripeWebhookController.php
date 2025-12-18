<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Stripe\Webhook;
// use App\Models\Transaction;
// use App\Models\Registration;
// use Illuminate\Support\Facades\Log;

// class StripeWebhookController extends Controller
// {
//     public function handle(Request $request)
//     {
//         $payload = $request->getContent();
//         $sigHeader = $request->header('Stripe-Signature');

//         // Default secret (fallback)
//         $secret1 = config('stripe.gateway1.webhook_secret');
//         $secret2 = config('stripe.gateway2.webhook_secret');

//         try {
//             $event = Webhook::constructEvent($payload, $sigHeader, $secret1);
//         } catch (\Exception $e) {
//             try {
//                 $event = Webhook::constructEvent($payload, $sigHeader, $secret2);
//             } catch (\Exception $e) {
//                 Log::error('Stripe Webhook Signature Failed');
//                 return response()->json(['error' => 'Invalid signature'], 400);
//             }
//         }

//         /* --------------------------------------------
//            PAYMENT SUCCESS
//         -------------------------------------------- */
//         if ($event->type === 'checkout.session.completed') {

//             $session = $event->data->object;

//             $transaction = Transaction::where('session_id', $session->id)->first();

//             if ($transaction && $transaction->status !== 'PAID') {

//                 $transaction->update([
//                     'status'         => 'PAID',
//                     'intent_id'      => $session->payment_intent,
//                     'payment_method' => $session->payment_method_types[0] ?? 'card',
//                     'email'          => $session->customer_email,
//                     'paid_at'        => now(), // ✅ PAYMENT DATE
//                 ]);

//                 // Registration update
//                 Registration::where('id', $transaction->registration_id)
//                     ->update([
//                         'status'     => 1,
//                         'paid_at'    => now(), // optional
//                     ]);
//             }
//         }


//         return response()->json(['status' => 'success']);
//     }
// }


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\Transaction;
use App\Models\Registration;
use App\Mail\PaymentSuccessMail;
use Illuminate\Support\Facades\Mail;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        // 🔑 Decide webhook secret (gateway 1 / 2)
        $webhookSecret1 = config('stripe.gateway1.webhook');
        $webhookSecret2 = config('stripe.gateway2.webhook');


        try {
            // Try verifying with gateway 1
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret1);
                $gateway = 1;
            } catch (SignatureVerificationException $e) {
                // Try gateway 2
                $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret2);
                $gateway = 2;
            }
        } catch (\Exception $e) {
            Log::error('Stripe Webhook signature failed', [
                'error' => $e->getMessage()
            ]);
            return response('Invalid signature', 400);
        }

        /* --------------------------------------------
            HANDLE EVENTS
        -------------------------------------------- */
        if ($event->type === 'payment_intent.succeeded') {
            $this->handlePaymentSuccess($event->data->object, $gateway);
        }

        return response()->json(['status' => 'ok']);
    }

    private function handlePaymentSuccess($paymentIntent, $gateway)
    {
        $sessionId = $paymentIntent->metadata->checkout_session_id ?? null;
        $registrationId = $paymentIntent->metadata->registration_id ?? null;

        if (!$registrationId) {
            Log::error('Registration ID missing in metadata');
            return;
        }

        $transaction = Transaction::where('registration_id', $registrationId)
            ->where('status', 'PENDING')
            ->latest()
            ->first();

        if (!$transaction) {
            Log::warning('Transaction not found or already paid', [
                'registration_id' => $registrationId
            ]);
            return;
        }

        /* --------------------------------------------
            UPDATE TRANSACTION
        -------------------------------------------- */
        $transaction->update([
            'status'        => 'PAID',
            'intent_id'     => $paymentIntent->id,
            'payment_method'=> $paymentIntent->payment_method,
            'paid_at'       => now(),   // 👈 IMPORTANT
        ]);

        /* --------------------------------------------
            UPDATE REGISTRATION
        -------------------------------------------- */
        $registration = Registration::find($registrationId);

        if ($registration) {
            $registration->update([
                'status' => 1, // PAID
            ]);
        }

        /* --------------------------------------------
            SEND EMAIL
        -------------------------------------------- */
        // try {
        //     Mail::to($registration->user->email)
        //         ->send(new PaymentSuccessMail($registration, $transaction));
        // } catch (\Exception $e) {
        //     Log::error('Payment email failed', [
        //         'error' => $e->getMessage()
        //     ]);
        // }

        Log::info('Payment completed successfully', [
            'registration_id' => $registrationId,
            'transaction_id'  => $transaction->id,
            'gateway'         => $gateway
        ]);
        Log::info('FULL INTENT', $paymentIntent->toArray());
    }
}

