@extends('layouts.afterlogin')

@section('content')
<div class="container py-5" style="margin-bottom: 20rem">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">Payment Successful</div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                        <h3>Thank You for Your Payment!</h3>
                    </div>
                    
                    <p class="mb-2">Invoice #{{ $registration->registernumber }}</p>
                    <p class="mb-4">Amount Paid: €{{ number_format($registration->total_price, 2) }}</p>
                    
                    {{-- <p>A receipt has been sent to your email address.</p> --}}
                    
                    {{-- <a href="{{ route('stripe.invoices.view', $registration->id) }}" class="btn btn-primary">
                        View Invoice
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection