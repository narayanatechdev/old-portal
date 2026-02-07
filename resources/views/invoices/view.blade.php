@extends('layouts.afterlogin')

@section('content')
<div class="container">
    <div class="row">
        <!-- Invoice Container (Left Side - PDF Style) -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4" id="invoice-printable">
                    <!-- Header with Logo and Document Controls -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Logo and Organization Name -->
                        <div class="logo-section">
                            <img src="{{ asset('img/iaamonline.png') }}" alt="IAAM Logo" class="logo-img me-2">
                            <h3 class="mb-0">International Association of Advanced Materials</h3>
                        </div>
                        
                        <!-- Document Controls (Right-aligned) -->
                        <div class="document-controls">
                            <a href="{{ route('registration.invoice', $registration->id) }}" class="btn btn-sm mx-2 btn-outline-secondary">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                            </a>
                            <a href="{{ route('registration.invoice', $registration->id) }}"
                            class="btn btn-sm btn-primary ms-2">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                            {{-- <button class="btn btn-sm btn-primary ms-2" id="downloadPDF">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </button> --}}
                            
                        </div>
                    </div>
                    <iframe 
                        src="{{ route('registration.invoice', [$registration->id, 'type' => 'view']) }}"
                        width="100%"
                        height="900px"
                        style="border:none;">
                    </iframe>
                    
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- Invoice Number -->
                            <div class="mb-4">
                                <h5 class="mb-2">Invoice Number</h5>
                                <h4 class="mb-0 fw-bold">{{ $registration->registernumber ?? 'AMC-A4002' }}</h4>
                            </div>
                            
                            <!-- Bill To Section -->
                            <div class="mb-4">
                                <h5 class="mb-2 fw-bold">BILL TO</h5>
                                <p class="mb-1">{{ $registration->user->title }} {{ $registration->user->first_name }} {{ $registration->user->last_name }}</p>
                                <p class="mb-1">{{ $registration->user->affiliation }}</p>
                                <p class="mb-0">Email: {{ $registration->user->email}}</p>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Invoice Title -->
                            <div class="text-md-end mb-4">
                                <h2 class="fw-bold mb-1">Invoice</h2>
                                <p class="mb-0">Org. nr. Org. nr. 802503-6784</p>
                                <p class="mb-0">VAT nr. SE559167388301</p>
                            </div>
                            
                            <!-- Invoice Details Box -->
                            <div class="invoice-details-box">
                                <div class="row mb-2">
                                    <div class="col-5">Date:</div>
                                    <div class="col-7">{{ $registration->created_at ? date('d/m/Y', strtotime($registration->created_at)) : '17/09/2024' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-5">Invoice nr.</div>
                                    <div class="col-7">{{ $registration->registernumber ?? 'AMC-A4002' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-5">Due Date:</div>
                                    <div class="col-7">{{ $registration->duedate ? date('d/m/Y', strtotime($registration->duedate)) : '14/10/2024' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Invoice Items Table -->
                    <div class="invoice-items-table mt-4">
                        <div class="row invoice-item py-3">
                            <div class="col-8">{{ $registration->reg_name}}</div>
                            <div class="col-4 text-end">
                                {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                {{ number_format($registration->reg_price ?? 950, 2, '.', ',') }}
                            </div>
                        </div>
                    </div>
                     <div class="invoice-items-table mt-4">
                        <div class="row invoice-item py-3">
                            <div class="col-8">Accommodation : {{ $registration->accommodations_type }}</div>
                            <div class="col-4 text-end">
                                {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                {{ number_format($registration->accommodation_price ?? 950, 2, '.', ',') }}
                            </div>
                        </div>
                    </div>
                    
                    @if($registration->dinner_price > 0)
                        <div class="invoice-items-table mt-4">
                            <div class="row invoice-item py-3">
                                <div class="col-8">Conference Dinner</div>
                                <div class="col-4 text-end">
                                    {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                    {{ number_format($registration->dinner_price, 2, '.', ',') }}
                                </div>
                            </div>
                        </div>
                    @endif

                     @if($registration->tour_price > 0)
                        <div class="invoice-items-table mt-4">
                            <div class="row invoice-item py-3">
                                <div class="col-8">Sightseeing Tour</div>
                                <div class="col-4 text-end">
                                    {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                    {{ number_format($registration->tour_price, 2, '.', ',') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @php
                        $prepost = is_string($registration->prepost_details)
                            ? json_decode($registration->prepost_details, true)
                            : $registration->prepost_details;
                    @endphp

                    @if(!empty($prepost))
                        <div class="invoice-items-table mt-4 invoice-items-table mt-4 row invoice-item py-3">

                            <h5 class="mb-3">Pre &amp; Post Conference Bookings</h5>

                            {{-- Hotel Options --}}
                            @if(($prepost['hotel_before'] ?? false) || ($prepost['hotel_after'] ?? false))
                                <div class="mb-3">
                                    <strong>Hotel Options</strong>

                                    @if($prepost['hotel_before'] ?? false)
                                        <div class="row invoice-item py-2">
                                            <div class="col-8">Night Before the Event</div>
                                            <div class="col-4 text-end">€150.00</div>
                                        </div>
                                    @endif

                                    @if($prepost['hotel_after'] ?? false)
                                        <div class="row invoice-item py-2">
                                            <div class="col-8">Night After the Event</div>
                                            <div class="col-4 text-end">€150.00</div>
                                        </div>
                                    @endif

                                    <small class="text-muted">
                                        Note: Hotel accommodation includes breakfast and transportation to the Congress Venue.
                                    </small>
                                </div>
                            @endif

                            {{-- Airport Transfers --}}
                            @if(($prepost['airport_pickup'] ?? false) || ($prepost['airport_drop'] ?? false))
                                <div class="mb-3">
                                    <strong>Airport Transfers</strong>

                                    @if($prepost['airport_pickup'] ?? false)
                                        <div class="row invoice-item py-2">
                                            <div class="col-8">From Airport to Hotel</div>
                                            <div class="col-4 text-end">€40.00</div>
                                        </div>
                                    @endif

                                    @if($prepost['airport_drop'] ?? false)
                                        <div class="row invoice-item py-2">
                                            <div class="col-8">From Hotel to Airport</div>
                                            <div class="col-4 text-end">€40.00</div>
                                        </div>
                                    @endif

                                    <small class="text-muted">
                                        Note: Private transfers are available from Arlanda Airport (ARN). Transfer time is approximately 45 minutes.
                                    </small>
                                </div>
                            @endif
                        </div>
                    @endif

                    
                   
                    @php
                        $adminFee = round($registration->sub_total * 0.08, 2);
                    @endphp
                    <div class="total-payment-row mt-4">
                        <!-- Sub Total -->
                        <div class="row mb-2">
                            <div class="col-8 text-end">
                                <h6 class="mb-0">Sub Total</h6>
                            </div>
                            <div class="col-4 text-end">
                                {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                {{ number_format($registration->sub_total, 2, '.', ',') }}
                            </div>
                        </div>

                        <!-- Administrative Fee -->
                        <div class="row mb-2">
                            <div class="col-8 text-end">
                                <h6 class="mb-0">Administrative & Processing Fee (8%)</h6>
                            </div>
                            <div class="col-4 text-end">
                                {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                {{ number_format($adminFee, 2, '.', ',') }}
                            </div>
                        </div>
                    </div>


                    
                    <!-- Total Payment - MOVED ABOVE PAYMENT INSTRUCTIONS -->
                    <div class="total-payment-row mt-4">
                        <div class="row">
                            <div class="col-8 text-end">
                                <h5 class="mb-0">Total Payment</h5>
                            </div>
                            <div class="col-4 text-end">
                                <h5 class="mb-0 fw-bold">
                                    {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                                    {{ number_format($registration->total_price ?? 0, 2, '.', ',') }}
                                </h5>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Payment Instructions -->
                    <div class="payment-instructions mt-4">
                        <p>We accept payments through Wire transfer, Online payment by Credit & Debit card, Alipay etc. Please include the invoice number in your bank transfer and online payment message as applicable.</p>
                        <ul>
                            @if($registration->event->invoice_type == 1) <!-- VBRI -->
                                <li><strong>Wire Transfer Instructions:</strong> Bank Account Name: VBRI Sverige AB, VAT nr. SE556988378701, 
                                Bank Name: NORDEA BANK ABP, FILIAL I SVERIGE, Bank Address: Kungsgatan 20, 58102, Linkoping, Sweden, 
                                Account Number (IBAN): SE97 9500 0099 6026 0733 3628, Swift Code (BICkod): NDEASESS</li>
                            @else <!-- IAAM -->
                                <li><strong>Wire Transfer Instructions:</strong> Bank Account Name: International Association of Advanced Materials, 
                                Bank Name: Nordea Bank AB, Bank Address: Kungsgatan 20, 58102, Linkoping, Sweden, 
                                Account Number (IBAN): SE789500 0099604208192288, Swift Code (BICkod): NDEASESS</li>
                            @endif
                            <li><strong>Online Payment:</strong> The payment gateway weblink is https://gateway.iaamonline.org/. We accept online 
                            payment by Credit & Debit cards.</li>
                        </ul>
                    </div>
                    
                    <!-- Footer -->
                    <div class="footer-info text-center mt-5">
                        <p class="mb-1">This is a Computer-Generated Invoice.</p>
                        <p class="mb-3">If you have any questions about this invoice, please feel free contact us.</p>
                        
                        <p class="mb-1">International Association of Advanced Materials</p>
                        <p class="mb-1">Gammalkilsvägen 18, Ulrika 59053, Sweden</p>
                        <p class="mb-1">Tel: (+46) 1331-2424, E-mail: contact@iaamonline.org</p>
                        <p class="mb-0">Website: www.iaamonline.org</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Payment Section (Right Side) -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <!-- Payment Amount and Status -->
                    <h2 class="mb-1 fw-bold">
                        {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '€') }}
                        {{ number_format($registration->total_price ?? 0, 2, '.', ',') }}
                    </h2>
                    <p class="text-muted mb-2">due date: {{ $registration->duedate ? date('d F Y', strtotime($registration->duedate)) : '14 October 2024' }}</p>
                    
                    <div class="mb-3 status-indicator">
                        <span class="status-dot {{ $registration->status == 1 ? 'bg-success' : ($registration->status == 2 ? 'bg-danger' : 'bg-warning') }}"></span>
                        Status: {{ $registration->status == 1 ? 'Paid' : ($registration->status == 2 ? 'Cancelled' : ($registration->status == 3 ? 'Pending Verification' : 'Pending')) }}
                    </div>
                    
                    @if($registration->status == 0)
                        <!-- Payment Button -->
                        <button id="payNowButton" class="btn btn-success btn-lg py-2 mb-4 w-100">
                            <i class="fas fa-credit-card me-2"></i> Pay Now
                        </button>
                        
                        <!-- Loading Indicator (hidden by default) -->
                        <div id="paymentLoading" class="text-center mb-4" style="display: none;">
                            <p class="text-primary">Redirecting to payment gateway...</p>
                        </div>
                        
                        <!-- Payment Error (hidden by default) -->
                        <div id="paymentError" class="alert alert-danger mb-4" style="display: none;"></div>
                        
                        <script src="https://js.stripe.com/v3/"></script>

                        {{-- <script>
                        document.getElementById('payNowButton').addEventListener('click', function () {

                            const registerId = $registration->id;

                            fetch(`/stripe/checkout/${registerId}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document
                                        .querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content'),
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.id) {
                                    const stripe = Stripe("{{ config('stripe.public_key') }}");
                                    stripe.redirectToCheckout({ sessionId: data.id });
                                } else {
                                    alert('Unable to start payment');
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                alert('Payment error');
                            });
                        });
                        </script> --}}
                        <!-- Stripe.js Script -->
                       {{-- <script src="https://js.stripe.com/v3/"></script>

                        <script>
                        document.addEventListener('DOMContentLoaded', function () {

                            const payBtn = document.getElementById('payNowButton');

                            if (!payBtn) return;

                            payBtn.addEventListener('click', function () {

                                const button = this;
                                const loadingIndicator = document.getElementById('paymentLoading');
                                const errorDisplay = document.getElementById('paymentError');

                                button.style.display = 'none';
                                loadingIndicator.style.display = 'block';
                                errorDisplay.style.display = 'none';

                                fetch("{{ route('stripe.create-checkout-session', $registration->id) }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document
                                            .querySelector('meta[name="csrf-token"]')
                                            .getAttribute('content'),
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(res => res.json())
                                .then(data => {

                                    if (!data.id || !data.public_key) {
                                        throw new Error('Invalid Stripe response');
                                    }

                                    const stripe = Stripe(data.public_key);
                                    return stripe.redirectToCheckout({ sessionId: data.id });
                                })
                                .then(result => {
                                    if (result?.error) {
                                        throw new Error(result.error.message);
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                    errorDisplay.textContent = error.message || 'Payment failed';
                                    errorDisplay.style.display = 'block';

                                    button.style.display = 'block';
                                    loadingIndicator.style.display = 'none';
                                });
                            });

                        });
                        </script> --}}

                        <script src="https://js.stripe.com/v3/"></script>
<script>
document.getElementById('payNowButton').addEventListener('click', function () {

    const button = this;
    const loading = document.getElementById('paymentLoading');
    const errorBox = document.getElementById('paymentError');

    button.style.display = 'none';
    loading.style.display = 'block';
    errorBox.style.display = 'none';

    fetch("{{ route('stripe.create-checkout-session', $registration->id) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {

        /* ❌ ERROR FROM BACKEND */
        if (!data.id) {
            throw new Error(data.error || 'Invalid Stripe response');
        }

        const invoiceType = {{ $registration->event->invoice_type ?? 2 }};
        const publicKey = invoiceType === 1
            ? "{{ config('stripe.gateway1.public_key') }}"
            : "{{ config('stripe.gateway2.public_key') }}";

        const stripe = Stripe(publicKey);

        return stripe.redirectToCheckout({
            sessionId: data.id
        });
    })
    .then(result => {
        if (result && result.error) {
            throw new Error(result.error.message);
        }
    })
    .catch(err => {
        console.error(err);

        errorBox.innerText = err.message || 'Payment failed';
        errorBox.style.display = 'block';

        button.style.display = 'block';
        loading.style.display = 'none';
    });
});
</script>


                    @endif
                    
                    <!-- Invoice Details -->
                    <h4 class="mb-3">Invoice details</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <div>Invoice Number</div>
                        <div class="d-flex">
                            <span>{{ $registration->registernumber ?? 'AMC-A4002' }}</span>
                            <a href="#" class="ms-2 text-muted small copy-text" data-text="{{ $registration->registernumber ?? 'AMC-A4002' }}">Copy</a>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <div>Reference No</div>
                        <div class="d-flex">
                            <span>{{ $registration->ocr_number ?? 'N/A' }}</span>
                            <a href="#" class="ms-2 text-muted small copy-text" data-text="{{ $registration->ocr_number ?? 'N/A' }}">Copy</a>
                        </div>
                    </div>
                    
                    @if($registration->status ==0)
                        <!-- Manual Payment Form -->
                        <form id="bankTransferForm" method="POST" action="{{ url('/bank-transfer') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="registration_id" value="{{ $registration->id }}">

                            <div id="bankTransferSuccess" class="alert alert-success mb-3" style="display: none;"></div>
                            <div id="bankTransferError" class="alert alert-danger mb-3" style="display: none;"></div>
                            <div id="bankTransferLoading" class="text-center text-primary mb-3" style="display: none;">Uploading bank receipt...</div>

                            <div class="mb-3">
                                <label for="bankReceipt" class="form-label">Upload Bank Receipt</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="bankReceipt" name="bank_receipt" accept=".pdf,.jpg,.jpeg,.png" style="display: none;" required>
                                    <button type="button" class="btn btn-outline-secondary w-100 text-start" id="browseButton">
                                        <span id="file-selected">No file selected.</span>
                                    </button>
                                </div>
                                <div class="form-text">Accepted formats: PDF, JPG, PNG</div>
                            </div>

                            <div class="mb-4">
                                <label for="transferDate" class="form-label">Date of Transfer</label>
                                <input type="date" class="form-control" id="transferDate" name="transfer_date" placeholder="mm / dd / yyyy" required>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100" id="bankTransferSubmit">Paid Via Bank Transfer</button>
                        </form>
                    @endif
                    
                    <!-- Bank Details Display -->
                    <div class="mt-4 bank-details-box">
                        <h5 class="mb-3">Bank Details</h5>
                        @if($registration->event->invoice_type == 1) <!-- VBRI -->
                            <div class="mb-2">
                                <strong>Bank Account Name:</strong> VBRI Sverige AB, VAT nr. SE556988378701
                            </div>
                            <div class="mb-2">
                                <strong>Bank Name:</strong> Nordea Bank AB
                            </div>
                            <div class="mb-2">
                                <strong>Bank Address:</strong> Kungsgatan 20, 58102, Linkoping, Sweden
                            </div>
                            <div class="mb-2">
                                <strong>Account Number (IBAN):</strong> SE97 9500 0099 6026 0733 3628
                            </div>
                            <div>
                                <strong>Swift Code (BICkod):</strong> NDEASESS
                            </div>
                        @else <!-- IAAM -->
                            <div class="mb-2">
                                <strong>Bank Account Name:</strong> International Association of Advanced Materials
                            </div>
                            <div class="mb-2">
                                <strong>Bank Name:</strong> Nordea Bank AB
                            </div>
                            <div class="mb-2">
                                <strong>Bank Address:</strong> Kungsgatan 20, 58102, Linkoping, Sweden
                            </div>
                            <div class="mb-2">
                                <strong>Account Number (IBAN):</strong> SE789500 0099604208192288
                            </div>
                            <div>
                                <strong>Swift Code (BICkod):</strong> NDEASESS
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* General Styles */
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #333;
        background-color: #f8f9fa;
    }
    
    .card {
        border-radius: 8px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
    }
    
    /* Logo Section */
    .logo-section {
        display: flex;
        align-items: center;
    }
    
    .logo-img {
        max-height: 50px;
        width: auto;
    }
    
    .logo-section h3 {
        font-size: 1.25rem;
    }
    
    /* Invoice Header Styles */
    .document-controls {
        display: flex;
        justify-content: flex-end;
    }
    
    /* Invoice Details Box */
    .invoice-details-box {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 15px;
    }
    
    /* Invoice Items Table */
    .invoice-items-table {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        overflow: hidden;
        background-color: #f8f9fa;
    }
    
    .invoice-item {
        border-bottom: 1px solid #e9ecef;
        margin: 0;
    }
    
    .invoice-item:last-child {
        border-bottom: none;
    }
    
    /* Payment Instructions */
    .payment-instructions {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 15px;
    }
    
    .payment-instructions ul {
        padding-left: 20px;
        margin-bottom: 0;
    }
    
    .payment-instructions li {
        margin-bottom: 10px;
    }
    
    .payment-instructions li:last-child {
        margin-bottom: 0;
    }
    
    /* Total Payment Row */
    .total-payment-row {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 15px;
    }
    
    /* Footer Info */
    .footer-info {
        font-size: 0.9rem;
        color: #666;
    }
    
    /* Right Sidebar Styles */
    .status-indicator {
        display: flex;
        align-items: center;
    }
    
    .status-dot {
        height: 10px;
        width: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    
    .bg-warning {
        background-color: #ffc107;
    }
    
    .bg-success {
        background-color: #28a745;
    }
    
    .bg-danger {
        background-color: #dc3545;
    }
    
    /* Bank Details Box */
    .bank-details-box {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 15px;
    }
    
    /* Button Styles */
    .btn-success {
        background-color: #00A651;
        border-color: #00A651;
    }
    
    .btn-success:hover {
        background-color: #009048;
        border-color: #009048;
    }
    
    .btn-outline-secondary {
        color: #6c757d;
        border-color: #ced4da;
    }
    
    /* File Upload Button */
    #browseButton {
        height: 38px;
        text-align: left;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Copy Link */
    .copy-text {
        color: #6c757d;
        cursor: pointer;
        text-decoration: none;
    }
    
    .copy-text:hover {
        text-decoration: underline;
    }
    
    /* Print Styles */
    @media print {
        .document-controls, 
        .col-md-4 {
            display: none !important;
        }
        
        .col-md-8 {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .card-body {
            padding: 0 !important;
        }
    }
    
    /* Responsive adjustments for smaller screens */
    @media (max-width: 767.98px) {
        .logo-section {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .logo-img {
            margin-bottom: 10px;
        }
        
        .document-controls {
            margin-top: 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Copy text functionality
        const copyLinks = document.querySelectorAll('.copy-text');
        
        copyLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const textToCopy = this.getAttribute('data-text');
                
                navigator.clipboard.writeText(textToCopy).then(function() {
                    // Success feedback
                    const originalText = link.textContent;
                    link.textContent = 'Copied!';
                    
                    setTimeout(function() {
                        link.textContent = originalText;
                    }, 2000);
                });
            });
        });
        
        // File input styling
        const fileInput = document.getElementById('bankReceipt');
        const browseButton = document.getElementById('browseButton');
        const fileSelected = document.getElementById('file-selected');
        
        if (browseButton && fileInput) {
            browseButton.addEventListener('click', function() {
                fileInput.click();
            });
            
            fileInput.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    fileSelected.textContent = fileInput.files[0].name;
                } else {
                    fileSelected.textContent = 'No file selected.';
                }
            });
        }
        
        // Download PDF functionality - this is just a placeholder
        // In a real implementation, you would need a PDF generation library or API
        const downloadPdfButton = document.getElementById('downloadPDF');
        if (downloadPdfButton) {
            downloadPdfButton.addEventListener('click', function() {
                window.print(); // As a simple alternative, we'll just use print for now
            });
        }


        // Bank transfer AJAX submission
    const bankTransferForm = document.getElementById('bankTransferForm');
    if (bankTransferForm) {
        const submitButton = document.getElementById('bankTransferSubmit');
        const loading = document.getElementById('bankTransferLoading');
        const successBox = document.getElementById('bankTransferSuccess');
        const errorBox = document.getElementById('bankTransferError');

        const resetAlerts = () => {
            if (successBox) {
                successBox.style.display = 'none';
                successBox.textContent = '';
            }
            if (errorBox) {
                errorBox.style.display = 'none';
                errorBox.textContent = '';
            }
        };

        bankTransferForm.addEventListener('submit', function(e) {
            e.preventDefault();
            resetAlerts();

            const fileInputEl = document.getElementById('bankReceipt');
            const dateInputEl = document.getElementById('transferDate');

            if (!fileInputEl || !dateInputEl || !fileInputEl.files.length || !dateInputEl.value) {
                if (errorBox) {
                    errorBox.textContent = 'Please select a receipt file and transfer date.';
                    errorBox.style.display = 'block';
                }
                return;
            }

            if (submitButton) submitButton.disabled = true;
            if (loading) loading.style.display = 'block';

            const formData = new FormData(bankTransferForm);

            fetch(bankTransferForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async (res) => {
                const contentType = res.headers.get('content-type') || '';
                let data = null;

                if (contentType.includes('application/json')) {
                    data = await res.json();
                } else {
                    const text = await res.text();
                    data = { message: text };
                }

                if (!res.ok) {
                    const message = data?.message || data?.error || 'Unable to submit bank transfer.';
                    throw new Error(message);
                }

                return data;
            })
            .then((data) => {
                if (successBox) {
                    successBox.textContent = data?.message || 'Bank transfer submitted successfully.';
                    successBox.style.display = 'block';
                }

                bankTransferForm.reset();
                if (fileSelected) fileSelected.textContent = 'No file selected.';
            })
            .catch((err) => {
                if (errorBox) {
                    errorBox.textContent = err.message || 'Unable to submit bank transfer.';
                    errorBox.style.display = 'block';
                }
            })
            .finally(() => {
                if (submitButton) submitButton.disabled = false;
                if (loading) loading.style.display = 'none';
            });
        });
    }
});
</script>
@endsection