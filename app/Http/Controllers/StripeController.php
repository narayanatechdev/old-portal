<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Transaction;
use App\Models\Event;
use Illuminate\Http\Request;
use Stripe\StripeClient;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    protected $stripeGateways = [];

    public function __construct()
    {
        // Initialize both gateways
        $this->stripeGateways = [
            1 => new StripeClient(config('stripe.gateway1.secret_key')), // invoice_type 1 uses gateway1
            2 => new StripeClient(config('stripe.gateway2.secret_key')), // invoice_type 2 uses gateway2
        ];
    }

    /**
     * Get Stripe public key for client-side based on registration's event invoice_type
     */
    public function getPublicKey($register)
    {
        $registration = Registration::with('event')->findOrFail($register);
        $gateway = $this->determineGateway($registration);

        return response()->json([
            'publicKey' => config("stripe.gateway{$gateway}.public_key")
        ]);
    }

    /**
     * Search invoices by registration number
     */
    public function searchInvoice(Request $request)
    {
        $query = Registration::query();

        if ($request->filled('registernumber')) {
            $query->where('registernumber', $request->registernumber);
        }

        $registrations = $query->paginate(5);

        return view('invoices.index', compact('registrations'));
    }

    /**
     * List all invoices for authenticated user
     */
    public function invoices(Request $request)
    {

         $query = Registration::query()->latest();

        if ($request->filled('registernumber')) {
            $query->where('registernumber', 'like', '%' . $request->registernumber . '%');
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        return view('invoices.index', [
            'registrations' => $query->paginate(10)->withQueryString(),
            'events'        => Event::orderBy('name')->get()
        ]);

        // $registrations = Registration::where('user_id', auth()->id())
        //     ->with('user')
        //     ->paginate(5);

       // return view('invoices.index', compact('registrations'));
    }


    /**
     * View invoice details with payment options
     */
    public function viewInvoice($register)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($register);

        return view('invoices.view', compact('registration'));
    }

    /**
     * Create Stripe Checkout Session with automatic gateway selection
     */
    public function createCheckoutSession(Request $request, $register)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($register);

        // Determine gateway based on event's invoice_type
        $gateway = $this->determineGateway($registration);

        try {
            $productName = $registration->reg_name ?? 'Registration #' . $registration->registernumber;
            $productName = empty(trim($productName)) ? 'Registration #' . $registration->registernumber : $productName;

            $totalPrice = $registration->total_price;

            if ($totalPrice) {
                $session = $this->stripeGateways[$gateway]->checkout->sessions->create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => strtolower($registration->currency_type ?? 'eur'),
                            'product_data' => [
                                'name' => $productName,
                                'description' => 'Invoice #' . $registration->registernumber,
                            ],
                            'unit_amount_decimal' => number_format($totalPrice * 100, 0, '.', ''),
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => route('payment.success', ['register' => $register]) . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('payment.cancel', ['register' => $register]),
                    'customer_email' => $registration->user->email,
                    'metadata' => [
                        'invoice_id' => $registration->registernumber,
                        'user_id' => auth()->id(),
                        'registration_id' => $registration->id,
                        'gateway' => $gateway,
                    ],
                ]);

                $transactionData = [
                    'date' => now(),
                    'status' => 'PENDING',
                    'session_id' => $session->id,
                    'intent_id' => '',
                    'amount' => $totalPrice,
                    'currency' => $registration->currency_type ?? 'EUR',
                    'name' => $registration->user->name ?? 'User',
                    'invoice_id' => $registration->registernumber,
                    'email' => $registration->user->email,
                    'registration_id' => $registration->id,
                    'user_id' => auth()->id(),
                    'gateway' => $gateway,
                ];

                $transaction = Transaction::create($transactionData);

                activity()
                    ->performedOn($registration)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'session_id' => $session->id,
                        'amount' => $totalPrice,
                        'currency' => $registration->currency_type ?? 'EUR',
                        'invoice_id' => $registration->registernumber,
                        'gateway' => $gateway,
                    ])
                    ->log('Checkout session created');

                return response()->json(['id' => $session->id]);
            }

            return response()->json(['error' => 'Invalid amount'], 400);
        } catch (ApiErrorException $e) {
            Log::error("Stripe API Error (gateway{$gateway}): " . $e->getMessage());

            activity()
                ->performedOn($registration)
                ->causedBy(auth()->user())
                ->withProperties([
                    'error' => $e->getMessage(),
                    'invoice_id' => $registration->registernumber,
                    'gateway' => $gateway,
                ])
                ->log('Stripe API error during checkout');

            return response()->json([
                'error' => 'Payment processing failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle successful payment with gateway from metadata
     */
    public function paymentSuccess(Request $request, $register)
    {
        $sessionId = $request->query('session_id');
        $registration = Registration::with(['user', 'event'])->findOrFail($register);

        if ($sessionId) {
            try {
                // First we need to determine which gateway was used
                $transaction = Transaction::where('session_id', $sessionId)->first();
                $gateway = $transaction ? $transaction->gateway : $this->determineGateway($registration);

                $session = $this->stripeGateways[$gateway]->checkout->sessions->retrieve(
                    $sessionId,
                    ['expand' => ['payment_intent']]
                );

                if ($session->payment_status === 'paid') {
                    $registration->update(['status' => 1]);
                    Transaction::where('session_id', $sessionId)
                        ->update([
                            'status' => 'SUCCEEDED',
                            'payment_method' => $session->payment_method_types[0] ?? null,
                        ]);

                    activity()
                        ->performedOn($registration)
                        ->causedBy(auth()->user())
                        ->withProperties([
                            'session_id' => $sessionId,
                            'payment_status' => 'paid',
                            'invoice_id' => $registration->registernumber,
                            'gateway' => $gateway,
                        ])
                        ->log('Payment successful');
                }
            } catch (ApiErrorException $e) {
                Log::error("Stripe Session Retrieval Error (gateway{$gateway}): " . $e->getMessage());

                activity()
                    ->performedOn($registration)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'session_id' => $sessionId,
                        'error' => $e->getMessage(),
                        'gateway' => $gateway,
                    ])
                    ->log('Error retrieving payment session');
            }
        }

        return view('stripe.success', compact('registration', 'sessionId'));
    }

    /**
     * Handle cancelled payment
     */
    public function paymentCancel(Request $request, $register)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($register);

        activity()
            ->performedOn($registration)
            ->causedBy(auth()->user())
            ->withProperties([
                'invoice_id' => $registration->registernumber,
            ])
            ->log('Payment cancelled');

        return view('stripe.cancel', compact('registration'));
    }

    /**
     * Handle Stripe webhooks with gateway detection
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            // First try gateway1
            try {
                $event = \Stripe\Webhook::constructEvent(
                    $payload,
                    $sigHeader,
                    config('stripe.gateway1.webhook_secret')
                );
                $gateway = 1;
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                // If gateway1 fails, try gateway2
                $event = \Stripe\Webhook::constructEvent(
                    $payload,
                    $sigHeader,
                    config('stripe.gateway2.webhook_secret')
                );
                $gateway = 2;
            }

            activity()
                ->withProperties([
                    'event_type' => $event->type,
                    'event_id' => $event->id,
                    'gateway' => $gateway,
                ])
                ->log('Stripe webhook received');

            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handleCheckoutSession($event->data->object, $gateway);
                    break;

                case 'payment_intent.succeeded':
                case 'payment_intent.processing':
                case 'payment_intent.payment_failed':
                    $this->handlePaymentIntent($event->data->object, $gateway);
                    break;
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error: ' . $e->getMessage());

            activity()
                ->withProperties([
                    'error' => $e->getMessage()
                ])
                ->log('Stripe webhook error');

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    protected function handleCheckoutSession($session, $gateway)
    {
        if ($session->payment_status !== 'paid') {
            return;
        }

        $transaction = Transaction::where('session_id', $session->id)->first();

        if ($transaction) {
            $transaction->update([
                'status' => 'SUCCEEDED',
                'payment_method' => $session->payment_method_types[0] ?? null,
                'gateway' => $gateway,
            ]);

            if ($transaction->registration_id) {
                $registration = Registration::find($transaction->registration_id);
                $registration->update(['status' => 1]);

                activity()
                    ->performedOn($registration)
                    ->withProperties([
                        'session_id' => $session->id,
                        'transaction_id' => $transaction->id,
                        'payment_status' => 'SUCCEEDED',
                        'gateway' => $gateway,
                    ])
                    ->log('Checkout session completed successfully');
            }
        }
    }

    protected function handlePaymentIntent($paymentIntent, $gateway)
    {
        $statusMap = [
            'succeeded' => 'SUCCEEDED',
            'processing' => 'PROCESSING',
            'requires_payment_method' => 'FAILED'
        ];

        if (isset($statusMap[$paymentIntent->status])) {
            $transaction = Transaction::where('intent_id', $paymentIntent->id)->first();

            if ($transaction) {
                $transaction->update([
                    'status' => $statusMap[$paymentIntent->status],
                    'gateway' => $gateway,
                ]);

                activity()
                    ->performedOn($transaction)
                    ->withProperties([
                        'intent_id' => $paymentIntent->id,
                        'old_status' => $transaction->getOriginal('status'),
                        'new_status' => $statusMap[$paymentIntent->status],
                        'gateway' => $gateway,
                    ])
                    ->log('Payment intent status updated');
            }
        }
    }

    /**
     * Create Payment Intent with automatic gateway selection
     */
    public function createPaymentIntent(Request $request, $register)
    {
        try {
            $registration = Registration::with(['user', 'event'])->findOrFail($register);
            $data = $request->json()->all();

            // Determine gateway based on event's invoice_type
            $gateway = $this->determineGateway($registration);

            $name = !empty($data['name']) ? $data['name'] : 'Payment';
            $amount = !empty($data['amount']) && is_numeric($data['amount']) ? $data['amount'] : 0;

            if ($amount <= 0) {
                activity()
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'error' => 'Invalid amount provided',
                        'provided_amount' => $amount,
                        'gateway' => $gateway,
                    ])
                    ->log('Payment intent creation failed - invalid amount');

                return response()->json(['error' => 'Invalid amount provided'], 400);
            }

            $intent = $this->stripeGateways[$gateway]->paymentIntents->create([
                'amount' => (int)($amount * 100),
                'currency' => strtolower($data['currency'] ?? 'eur'),
                'automatic_payment_methods' => ['enabled' => true],
                'metadata' => [
                    'name' => $name,
                    'email' => $data['email'] ?? '',
                    'invoice_id' => $data['invoiceId'] ?? '',
                    'gateway' => $gateway,
                ],
            ]);

            $transaction = Transaction::create([
                'date' => now(),
                'status' => 'INITIALIZED',
                'intent_id' => $intent->id,
                'session_id' => null,
                'amount' => $amount,
                'currency' => $data['currency'] ?? 'EUR',
                'name' => $name,
                'invoice_id' => $data['invoiceId'] ?? '',
                'email' => $data['email'] ?? '',
                'gateway' => $gateway,
                'registration_id' => $registration->id,
                'user_id' => auth()->id(),
            ]);

            activity()
                ->performedOn($transaction)
                ->causedBy(auth()->user())
                ->withProperties([
                    'intent_id' => $intent->id,
                    'amount' => $amount,
                    'currency' => $data['currency'] ?? 'EUR',
                    'invoice_id' => $data['invoiceId'] ?? '',
                    'gateway' => $gateway,
                ])
                ->log('Payment intent created');

            return response()->json([
                'clientSecret' => $intent->client_secret,
                'intentId' => $intent->id,
            ]);
        } catch (ApiErrorException $e) {
            $gateway = $gateway ?? 'unknown';
            Log::error("Payment Intent Error (gateway{$gateway}): " . $e->getMessage());

            activity()
                ->causedBy(auth()->user())
                ->withProperties([
                    'error' => $e->getMessage(),
                    'data' => $request->json()->all(),
                    'gateway' => $gateway,
                ])
                ->log('Payment intent creation failed');

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Determine the gateway based on registration's event invoice_type
     */
    protected function determineGateway(Registration $registration)
    {
        // Default to gateway1 if event relation doesn't exist
        if (!$registration->event) {
            return 1;
        }

        // Use the event's invoice_type to determine gateway (1 or 2)
        return $registration->event->invoice_type == 2 ? 2 : 1;
    }

     public function details($id)
    {
        $registration = Registration::findOrFail($id);

        return view('invoices.partials.details', compact('registration'));
    }

    
}
