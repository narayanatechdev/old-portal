<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Webhook;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoicePaidMail;
use Carbon\Carbon;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                config('stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response('Invalid signature', 400);
        }

        /* ---------------------------------------
            PAYMENT SUCCESS
        --------------------------------------- */
        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;
            $registrationId = $session->metadata->registration_id ?? null;

            if ($registrationId) {

                $registration = Registration::find($registrationId);

                if ($registration && $registration->status != 1) {

                    $registration->update([
                        'status' => 1, // PAID
                        'sendreceipt' => 1,
                        'sendreceiptdate' => Carbon::now(),
                    ]);

                    /* SEND EMAIL */
                    Mail::to($registration->email)
                        ->send(new InvoicePaidMail($registration));
                }
            }
        }

        return response('Webhook handled', 200);
    }
}
