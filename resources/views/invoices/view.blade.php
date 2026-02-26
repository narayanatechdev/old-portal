@extends('layouts.afterlogin')

@section('content')
<div class="container">
    <div class="row">
        <!-- Invoice Container (Left Side - PDF Style) -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4" id="invoice-printable">
                    <!-- Header with Logo and Document Controls -->
                    <div class="justify-content-between align-items-center mb-4">
                       
                        {{-- <div class="logo-section">
                            <img src="{{ asset('img/iaamonline.png') }}" alt="IAAM Logo" class="logo-img me-2">
                            <h3 class="mb-0">International Association of Advanced Materials</h3>
                        </div> --}}
                      
                        <div class="document-controls">
                            <a href="{{ route('registration.invoice', $registration->id) }}" class="btn btn-sm mx-2 btn-outline-secondary">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                            </a>
                            <a href="{{ route('registration.invoice', $registration->id) }}"
                            class="btn btn-sm btn-primary ms-2">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                           
                            
                        </div>
                    </div>
                    <div style="background:#fff;">
                        <div id="pdf-viewer" class="pdf-viewer">
                            <div id="pdf-loading" class="pdf-loading">
        <span class="pdf-spinner" aria-hidden="true"></span>
        <div class="pdf-loading-text">
            <div class="pdf-loading-title">Rendering invoice…</div>
            <div class="pdf-loading-subtitle">This can take a few seconds.</div>
        </div>
    </div>
                            <div id="pdf-error" class="text-danger small d-none" style="padding:12px;"></div>
                            <a id="pdf-fallback" class="d-none" href="{{ route('registration.invoice', $registration->id) }}" target="_blank" rel="noopener">Open PDF</a>
                        </div>
                    </div>
{{-- <embed src="{{ route('registration.invoice', [$registration->id, 'type' => 'view']) }}#toolbar=0&navpanes=0"
                        type="application/pdf"
                        width="100%"
                        height="900px"> --}}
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
    /* PDF Viewer */
    .pdf-loading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        margin: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8fafc, #eef2f7);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        color: #475569;
        font-size: 13px;
    }

    .pdf-loading-title {
        font-weight: 600;
        color: #0f172a;
        line-height: 1.2;
    }

    .pdf-loading-subtitle {
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
    }

    .pdf-spinner {
        display: inline-block;
        width: 18px;
        height: 18px;
        border: 2px solid rgba(13,110,253,0.2);
        border-top-color: #0d6efd;
        border-radius: 50%;
        animation: pdfspin 0.8s linear infinite;
        flex: 0 0 18px;
    }

    @keyframes pdfspin {
        to { transform: rotate(360deg); }
    }

    /* PDF Viewer */
    .pdf-viewer canvas {
        display: block;
        width: 100%;
        height: auto;
        margin-bottom: 12px;
        background: #fff;
    }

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

<script src="{{ asset('vendor/pdfjs/pdf.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // PDF.js rendering (self-hosted)
        const pdfViewer = document.getElementById('pdf-viewer');
        if (pdfViewer && window.pdfjsLib) {
            const pdfUrl = "{{ route('registration.invoice', [$registration->id, 'type' => 'view']) }}";
            const loadingEl = document.getElementById('pdf-loading');
            const errorEl = document.getElementById('pdf-error');
            const fallbackLink = document.getElementById('pdf-fallback');

            pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('vendor/pdfjs/pdf.worker.min.js') }}";

            const renderPdf = async () => {
                try {
                    const res = await fetch(pdfUrl, { credentials: 'same-origin' });
                    if (!res.ok) throw new Error('Unable to load PDF');
                    const data = await res.arrayBuffer();
                    const pdf = await pdfjsLib.getDocument({ data }).promise;

                    if (loadingEl) loadingEl.remove();

                    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                        const page = await pdf.getPage(pageNum);
                        const viewport = page.getViewport({ scale: 1 });
                        const containerWidth = pdfViewer.clientWidth || viewport.width;
                        const scale = Math.min(1.5, containerWidth / viewport.width);
                        const scaledViewport = page.getViewport({ scale });

                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        const outputScale = window.devicePixelRatio || 1;

                        canvas.width = Math.floor(scaledViewport.width * outputScale);
                        canvas.height = Math.floor(scaledViewport.height * outputScale);
                        canvas.style.width = `${scaledViewport.width}px`;
                        canvas.style.height = `${scaledViewport.height}px`;
                        canvas.className = 'pdf-page';

                        const renderContext = {
                            canvasContext: context,
                            viewport: scaledViewport,
                            transform: outputScale !== 1 ? [outputScale, 0, 0, outputScale, 0, 0] : null,
                        };

                        await page.render(renderContext).promise;
                        pdfViewer.appendChild(canvas);
                    }
                } catch (err) {
                    if (loadingEl) loadingEl.remove();
                    if (errorEl) {
                        errorEl.textContent = err.message || 'PDF failed to load.';
                        errorEl.classList.remove('d-none');
                    }
                    if (fallbackLink) fallbackLink.classList.remove('d-none');
                }
            };

            renderPdf();
        }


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