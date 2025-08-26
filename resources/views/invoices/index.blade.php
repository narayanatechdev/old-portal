@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Invoices</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Invoices</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid h-100">
            <div class="row">
                <div class="col-12">
                    <div class="card h-100">
                        <div class="card-header">
                            @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                        </div>

                        <!-- Filter Form -->
                        <div class="card-body">
                            <form action="{{ route('stripe.invoices.search') }}" method="GET">
                                <div class="d-flex align-items-center">
                                    <label for="registernumber" class="me-2 mb-0">Register Number:</label>
                                    <div class="col-md-4 me-3">
                                        <input type="text" class="form-control" name="registernumber" 
                                            value="{{ request('registernumber') }}" id="registernumber" 
                                            placeholder="Enter Register Number">
                                    </div>
                                    
                                    <!-- Buttons -->
                                    <button type="submit" class="btn btn-primary mx-2">Filter</button>
                                    <a href="{{ route('stripe.invoices') }}" type="button" class="btn btn-secondary mx-2">Reset Filters</a>
                                    {{-- <a href="{{ route('internal.export') }}" type="button" class="btn btn-success">Download CSV</a> --}}
                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive h-100">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Event ID</th>
                                        <th>User ID</th>
                                        <th>Register Number</th>
                                        <th>Abstract Submission ID</th>
                                        <th>Registration Name</th>
                                        <th>Registration Price</th>
                                        <th>Accommodations Type</th>
                                        <th>Accommodation Price</th>
                                        <th>Dinner Price</th>
                                        <th>Tour Price</th>
                                        <th>Payment Mode Price</th>
                                        <th>Discount</th>
                                        <th>Currency Type</th>
                                        <th>Sub Total</th>
                                        <th>Total Price</th>
                                        <th>Send Invoice</th>
                                        <th>Send Invoice Date</th>
                                        <th>Due Date</th>
                                        <th>Send Receipt</th>
                                        <th>Send Receipt Date</th>
                                        <th>Status</th>
                                        <th>Cancel Reason</th>
                                        <th>Reminder Count</th>
                                        <th>Reminder Date</th>
                                        <th>Reminder Type</th>
                                        <th>Created At</th>
                                        <th style="min-width: 330px; width: 20%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $register)
                                    <tr>
                                        <td>{{ $register->id }}</td>
                                        <td>{{ $register->event_id }}</td>
                                        <td>{{ $register->user_id }}</td>
                                        <td>{{ $register->registernumber }}</td>
                                        <td>{{ $register->abstract_submission_id }}</td>
                                        <td>{{ $register->reg_name }}</td>
                                        <td>{{ $register->reg_price }}</td>
                                        <td>{{ $register->accommodations_type }}</td>
                                        <td>{{ $register->accommodation_price }}</td>
                                        <td>{{ $register->dinner_price }}</td>
                                        <td>{{ $register->tour_price }}</td>
                                        <td>{{ $register->mode_payment_price }}</td>
                                        <td>{{ $register->discount }}</td>
                                        <td>{{ $register->currency_type }}</td>
                                        <td>{{ $register->sub_total }}</td>
                                        <td>{{ $register->total_price }}</td>
                                        <td>{{ $register->sendinvoice }}</td>
                                        <td>{{ $register->sendinvoicedate }}</td>
                                        <td>{{ $register->duedate }}</td>
                                        <td>{{ $register->sendreceipt }}</td>
                                        <td>{{ $register->sendreceiptdate }}</td>
                                        <td>
                                            @if($register->status == 1)
                                                <span class="badge bg-success">Paid</span>
                                            @else
                                                <span class="badge bg-danger">Not Paid</span>
                                            @endif
                                        </td>
                                        <td>{{ $register->cancel_reason }}</td>
                                        <td>{{ $register->reminder_count }}</td>
                                        <td>{{ $register->reminder_date }}</td>
                                        <td>{{ $register->reminder_type }}</td>
                                        <td>{{ $register->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('stripe.invoices.view', $register->id) }}" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View / Pay Invoice
                                                </a>
                                                
                                                @if($register->status == 1)
                                                <a href="{{ route('registration.receipt', $register->id) }}" 
                                                   class="btn btn-success btn-sm ms-1">
                                                    <i class="fas fa-download"></i> Download Receipt
                                                </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $registrations->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection