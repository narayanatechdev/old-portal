@extends('layouts.afterlogin')

@section('content')
<div class="container py-5" style="margin-bottom: 20rem">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">Payment Cancelled</div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-times-circle fa-5x text-danger mb-3"></i>
                        <h3>Payment Cancelled</h3>
                    </div>
                    
                    <p class="mb-2">Invoice #{{ $registration->registernumber }}</p>
                    <p class="mb-4">Amount: €{{ number_format($registration->total_price, 2) }}</p>
                    
                    <p>Your payment was not completed. You can try again if you wish.</p>
                    
                    <a href="{{ route('stripe.invoices.view', $registration->id) }}" class="btn btn-primary me-2">
                        Back to Invoice
                    </a>
                    {{-- <a href="{{ route('stripe.checkout', $registration->id) }}" class="btn btn-success">
                        Try Again
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection