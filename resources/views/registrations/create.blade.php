@extends('layouts.afterlogin')

@section('content')
<style>
    .form-label {
        font-weight: bold;
    }

    .form-label.required::after {
        content: "*";
        color: red;
        margin-left: 0.2rem;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Registration</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('abstracts.index') }}">Registrations</a></li>
                        <li class="breadcrumb-item active">Create Registration</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <form action="{{ route('registrations.save') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <input type="hidden" name="id" value="{{$registrations->id}}"/>
                                    <label for="event_id" class="form-label">Event</label>
                                    <select class="form-control" id="event_id" name="event_id" disabled>
                                        <option value="" disabled>Select Event</option>
                                        @foreach($events as $event)
                                            <option value="{{ $event->id }}" {{ $event->id == $registrations->event_id ? 'selected' : '' }}>
                                                {{ $event->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- User ID -->
                               

                                <!-- Registration Number -->
                                <div class="mb-3">
                                    <label for="registernumber" class="form-label">Registration Number</label>
                                    <input type="text" class="form-control" id="registernumber" name="registernumber" value="{{$registrations->registernumber }}" readonly>
                                </div>

                                <!-- Registration Name -->
                                <div class="mb-3"> 
                                    <label for="reg_name" class="form-label required">Registration Name</label>
                                    <input type="text" class="form-control" id="reg_name" name="reg_name" value="{{$registrations->reg_name }}"  required>
                                </div>

                                <!-- Registration Price -->
                                <div class="mb-3">
                                    <label for="reg_price" class="form-label required">Registration Price</label>
                                    <input type="number" step="0.01" class="form-control" id="reg_price" name="reg_price" value="{{$registrations->reg_price }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="reg_price" class="form-label required">IAAM Fellow Admission Fee</label>
                                    <input type="number" step="0.01" class="form-control" id="fellow_price" name="fellow_price" value="{{$registrations->fellow_price }}">
                                </div>

                                <div class="mb-3">
                                    <label for="reg_price" class="form-label required">IAAM Postal Kit and Service Charge</label>
                                    <input type="number" step="0.01" class="form-control" id="kit_price" name="kit_price" value="{{$registrations->kit_price }}">
                                </div>

                                <div class="mb-3">
                                    <label for="reg_price" class="form-label required">IAAM Membership Fee</label>
                                    <input type="number" step="0.01" class="form-control" id="membership_price" name="membership_price" value="{{$registrations->membership_price }}">
                                </div>

                                <!-- Accommodations Type -->
                                <div class="mb-3">
                                    <label for="accommodations_type" class="form-label">Accommodations Type</label>
                                    <input type="text" class="form-control" id="accommodations_type" name="accommodations_type" value="{{ $registrations->accommodations_type }}">
                                </div>

                                <!-- Accommodation Price -->
                                <div class="mb-3">
                                    <label for="accommodation_price" class="form-label">Accommodation Price</label>
                                    <input type="number" step="0.01" class="form-control" id="accommodation_price" name="accommodation_price" value="{{ $registrations->accommodation_price }}">
                                </div>

                             


                                <!-- Dinner Price -->
                                <div class="mb-3">
                                    <label for="dinner_price" class="form-label">Dinner Price</label>
                                    <input type="number" step="0.01" class="form-control" id="dinner_price" name="dinner_price" value="{{ $registrations->dinner_price }}">
                                </div>

                                <!-- Tour Price -->
                                <div class="mb-3">
                                    <label for="tour_price" class="form-label">Tour Price</label>
                                    <input type="number" step="0.01" class="form-control" id="tour_price" name="tour_price" value="{{ $registrations->tour_price }}">
                                </div>

                                <!-- Mode of Payment Price -->
                                <div class="mb-3">
                                    <label for="discount_type" class="form-label required">Discount Type</label>
                                    <select class="form-control" id="discount_type" name="discount_type" required>
                                        <option value="1" {{ $registrations->discount_type == '1' ? 'selected' : '' }}>Flat Discount</option>
                                        <option value="2" {{ $registrations->discount_type  == '2' ? 'selected' : '' }}>(%) Percentage</option>
                                    </select>
                                </div>

                                <!-- Discount -->
                                <div class="mb-3">
                                    <label for="discount" class="form-label">Discount</label>
                                    <input type="number" step="0.01" class="form-control" id="discount" name="discount" value="{{ $registrations->discount }}">
                                </div>

                                <div class="mb-3">
                                    <label for="sub_total" class="form-label">Sub Total</label>
                                    <input type="number" step="0.01" class="form-control" id="sub_total" name="sub_total" value="{{ $registrations->sub_total }}">
                                </div>

                                <div class="mb-3">
                                    <label for="payment_type" class="form-label required">Payment Type</label>
                                    <select class="form-control" id="payment_type" name="payment_type" required>
                                        <option value="1" {{ $registrations->payment_type == '1' ? 'selected' : '' }}>Bank</option>
                                        <option value="2" {{ $registrations->payment_type  == '2' ? 'selected' : '' }}>online Credit Card</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="mode_payment_price" class="form-label required">Mode of Payment Price</label>
                                    <input type="number" step="0.01" class="form-control" id="mode_payment_price" name="mode_payment_price" value="{{ $registrations->mode_payment_price }}">
                                </div>

                                <!-- Total Price -->
                                <div class="mb-3">
                                    <label for="total_price" class="form-label required">Total Price</label>
                                    <input type="number" step="0.01" class="form-control" id="total_price" name="total_price" value="{{ $registrations->total_price }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="currency_type" class="form-label required">Currency Type</label>
                                    <select class="form-control" id="currency_type" name="currency_type" required>
                                        <option value="INR" {{ $registrations->currency_type == 'INR' ? 'selected' : '' }}>INR (Indian Rupee)</option>
                                        <option value="USD" {{ $registrations->currency_type  == 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                        <option value="EUR" {{ $registrations->currency_type  == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                        <option value="CNY" {{ $registrations->currency_type  == 'CNY' ? 'selected' : '' }}>CNY (Chinese Yuan)</option>
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function calculateSubtotal() {
            let regPrice = parseFloat(document.getElementById('reg_price').value) || 0;

            let fellowprice = parseFloat(document.getElementById('fellow_price').value) || 0;
            let kitprice = parseFloat(document.getElementById('kit_price').value) || 0;
            let membershipprice = parseFloat(document.getElementById('membership_price').value) || 0;

            let accommodationPrice = parseFloat(document.getElementById('accommodation_price').value) || 0;
            let dinnerPrice = parseFloat(document.getElementById('dinner_price').value) || 0;
            let tourPrice = parseFloat(document.getElementById('tour_price').value) || 0;
            let discountType = document.getElementById('discount_type').value;
            let discount = parseFloat(document.getElementById('discount').value) || 0;

            let subTotal = regPrice + fellowprice + kitprice + membershipprice + accommodationPrice + dinnerPrice + tourPrice;

            if (discountType == '1') { // Flat Discount
                subTotal -= discount;
            } else if (discountType == '2') { // Percentage Discount
                subTotal -= (subTotal * (discount / 100));
            }

            document.getElementById('sub_total').value = subTotal.toFixed(2);
            calculateTotal();
        }

        function calculateTotal() {
            let subTotal = parseFloat(document.getElementById('sub_total').value) || 0;
            let paymentType = document.getElementById('payment_type').value;
            let modePaymentPrice = 0;

            if (paymentType == '1') { // Bank
                modePaymentPrice = 25;
            } else if (paymentType == '2') { // Online Credit Card
                modePaymentPrice = subTotal * 0.08;
            }

            document.getElementById('mode_payment_price').value = modePaymentPrice.toFixed(2);
            let totalPrice = subTotal + modePaymentPrice;
            document.getElementById('total_price').value = totalPrice.toFixed(2);
        }

        document.getElementById('discount_type').addEventListener('change', calculateSubtotal);
        document.getElementById('discount').addEventListener('input', calculateSubtotal);
        document.getElementById('fellow_price').addEventListener('input', calculateSubtotal);
        document.getElementById('reg_price').addEventListener('input', calculateSubtotal);
        document.getElementById('fellow_price').addEventListener('input', calculateSubtotal);
        document.getElementById('kit_price').addEventListener('input', calculateSubtotal);
        document.getElementById('membership_price').addEventListener('input', calculateSubtotal);
        document.getElementById('accommodation_price').addEventListener('input', calculateSubtotal);
        document.getElementById('dinner_price').addEventListener('input', calculateSubtotal);
        document.getElementById('tour_price').addEventListener('input', calculateSubtotal);
        document.getElementById('payment_type').addEventListener('change', calculateTotal);
    });
</script>
@endsection
