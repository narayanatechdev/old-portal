@extends('layouts.afterlogin')

@section('content')
<style>
    /* ---------- Stepper ---------- */
    .stepper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 0 30px;
    }

    .stepper .step-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
    }

    .step-item {
        text-align: center;
        width: 120px; /* gives space for label */
        min-width: 120px;
    }

    .step-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #e3edf7; /* pale border */
        color: #93a6bb;
        font-weight: 700;
        font-size: 18px;
        margin: 0 auto;
        position: relative;
        transition: all .22s ease;
    }

    .step-circle .number { display: inline-block; }
    /* Completed circle shows check mark */
    .step-circle.completed { background: #143f60; border-color: #143f60; color: #fff; }
    .step-circle.completed .number { display: none; }
    .step-circle.completed::after {
        content: "✓";
        font-size: 18px;
        line-height: 1;
        color: #ffffff;
        position: absolute;
    }

    /* Active circle */
    .step-circle.active {
        background: #143f60;
        border-color: #143f60;
        color: #fff;
        transform: scale(1.05);
    }

    .step-label {
        font-size: 13px;
        margin-top: 8px;
        color: #9fb0c3;
        line-height: 1.15;
    }

    .step-label.active {
        color: #143f60;
        font-weight: 600;
    }

    /* line between steps */
    .step-line {
        height: 4px;
        width: 120px;
        background: #e6eef7;
        border-radius: 3px;
        margin-top: 26px; /* align with circle center */
        transition: background .22s ease;
    }
    .step-line.active { background: #143f60; }

    /* Card/form layout */
    .reg-card {
        border-radius: 12px;
        overflow: visible;
    }
    .reg-card .card-body { padding: 36px; }

    /* summary card */
    #summaryCard { border-radius: 12px; }

    /* small helper */
    .helper-note {
        background: #eef6fb;
        padding: 14px 16px;
        border-radius: 8px;
        color: #355066;
        margin-bottom: 18px;
    }

    /* form field muted style like image */
    .form-control, .form-select {
        border-radius: 8px;
        background: #f6f9fb;
        border: 1px solid #e9f0f6;
        /* padding: 10px 12px; */
    }

    .next-btn {
        background-color: #0a2540;
        border-radius: 8px;
        color:#fff;
        padding-inline: 25px;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    /* Registration Type List */
    .registration-type-wrapper {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .option-box {
        border: 1px solid #e4e7ec;
        border-radius: 14px;
        padding: 5px 22px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.2s ease;
        cursor: pointer;
    }

    .option-box:hover {
        border-color: #0a2540;
    }

    .option-box input[type="radio"]:checked + label {
        font-weight: 600;
        color: #0a2540;
    }

    .price-text {
        font-size: 17px;
        font-weight: 600;
        color: #667085;
    }

    .summary-card {
        border-radius: 18px;
        padding: 24px 28px;
        background: #fff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .summary-card h5 {
        font-size: 22px;
        font-weight: 700;
        color: #0a2540;
        margin-bottom: 18px;
    }

    /* responsive spacing */
    @media (max-width: 991px) {
        .step-item { min-width: 90px; width: 90px; }
        .stepper .step-wrapper { gap: 6px; }
        .step-line { width: 40px; }
    }
</style>

<div class="container py-5">

    <h4 class="text-center fw-semibold mb-1">IAAM Conference Registration</h4>
    <p class="text-center text-muted mb-4">Complete your registration in 5 simple steps</p>

    <!-- STEP BAR -->
    <div class="stepper">
        <div class="step-wrapper">
            <div class="step-item text-center">
                <div class="step-circle" data-step="1"><span class="number">1</span></div>
                <small class="text-muted d-block mt-1 step-label" data-label-for="1">Participant<br>Information</small>
            </div>
            <div class="step-line" data-line="1"></div>

            <div class="step-item text-center">
                <div class="step-circle" data-step="2"><span class="number">2</span></div>
                <small class="text-muted d-block mt-1 step-label" data-label-for="2">Organization &<br>Invoice Details</small>
            </div>
            <div class="step-line" data-line="2"></div>

            <div class="step-item text-center">
                <div class="step-circle" data-step="3"><span class="number">3</span></div>
                <small class="text-muted d-block mt-1 step-label" data-label-for="3">Conference<br>Bookings</small>
            </div>
            <div class="step-line" data-line="3"></div>

            <div class="step-item text-center">
                <div class="step-circle" data-step="4"><span class="number">4</span></div>
                <small class="text-muted d-block mt-1 step-label" data-label-for="4">Pre & Post<br>Conference Bookings</small>
            </div>
            <div class="step-line" data-line="4"></div>

            <div class="step-item text-center">
                <div class="step-circle" data-step="5"><span class="number">5</span></div>
                <small class="text-muted d-block mt-1 step-label" data-label-for="5">Review &<br>Confirmation</small>
            </div>
        </div>
    </div>

    <!-- FORM + SUMMARY -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card reg-card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('user.congress.store') }}" id="regForm">
                        @csrf

                        <!-- STEP 1: Participant Information -->
                        <div class="step-pane" id="step-1">
                            <h3 class="mb-3" style="color:#143f60;">Participant Information</h3>

                            <div class="helper-note">
                                <small>Please enter all information in English without special characters.</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Congress Name</label>
                                    <select name="event_id" id="event_id" class="form-control">
                                        <option value="">Please Select Congress Name</option>
                                        @foreach($events as $event)
                                        <option value="{{ $event->id }}" 
                                            {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">First Name</label>
                                    <input class="form-control summary-first" name="first_name" placeholder="Enter first name" value="{{$user->first_name}}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Last Name</label>
                                    <input class="form-control summary-last" name="last_name" placeholder="Enter last name" value="{{$user->last_name}}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gender</label>
                                    @php
                                        $gender = strtolower(trim(old('gender', $user->gender)));
                                    @endphp

                                    <select class="form-select summary-gender" name="gender">
                                        <option value="">Select gender</option>
                                        <option value="Male" {{ $gender === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $gender === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ $gender === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Date of Birth</label>
                                    <input type="date" class="form-control summary-dob" name="dob" placeholder="Date of Birth" value="{{$user->date_of_birth}}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nationality</label>
                                    <select class="form-select summary-nationality" name="nationality">
                                        <option value="">Select nationality</option>
                                        <option>India</option>
                                        <option>United Kingdom</option>
                                        <option>United States</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Meal Option</label>
                                    <select class="form-select summary-meal" name="meal_option">
                                        <option value="">Select meal preference</option>
                                        <option>Veg</option>
                                        <option>Non-Veg</option>
                                        <option>Vegan</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Dietary Requirements (Optional)</label>
                                    <textarea class="form-control summary-dietary" name="dietary" rows="2" placeholder="Please specify any dietary restrictions or allergies"></textarea>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <button type="button" class="btn btn-next next-btn" data-next="2">Next</button>
                            </div>
                        </div>

                        <!-- STEP 2: Organization & Invoice Details -->
                        <div class="step-pane d-none" id="step-2">
                            <h3 class="mb-3" style="color:#143f60;">Organization & Invoice Details</h3>

                            <div class="helper-note">
                                <small>Please enter all information in English without special characters.</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Organization / Institution Name</label>
                                    <input class="form-control summary-org" name="organization" placeholder="Enter organization name">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Department / Division (Optional)</label>
                                    <input class="form-control summary-dept" name="department" placeholder="Enter department">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Position / Title (Optional)</label>
                                    <input class="form-control summary-designation" name="designation" placeholder="Enter position">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">VAT Number (Optional)</label>
                                    <input class="form-control summary-vat" name="vat" placeholder="Enter VAT number">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Notes for Invoice / Affiliation Line</label>
                                    <textarea class="form-control summary-notes" name="invoice_notes" rows="3" placeholder="Enter any additional notes for your invoice or affiliation details"></textarea>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="1">Back</button>
                                <button type="button" class="btn btn-next next-btn" data-next="3">Next</button>
                            </div>
                        </div>

                        <!-- STEP 3: Conference Bookings -->
                        <div class="step-pane d-none" id="step-3">
                            <h3 class="mb-3" style="color:#143f60;">Conference Bookings</h3>
                            <div class="row g-3">
                                <div class="registration-type-wrapper">
                                    <label class="form-label fw-semibold mb-2">Registration Type</label>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="registration_type" id="type1" value="Company Participant">
                                            <label for="type1">Company Participant</label>
                                        </div>
                                        <span class="price-text">€1100</span>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="color:#143f60;">Accommodation Selection</h4>
                                <label class="form-label fw-semibold mb-2">Select Accommodation Category</label>
                                <div class="option-box">
                                    <div class="radio-wrap">
                                        <input type="radio" name="accommodation_type" id="accommodationType1" value="Shared Room">
                                        <label for="accommodationType1">Shared Room</label>
                                    </div>
                                    <span class="price-text">€100/night</span>
                                </div>

                                <div class="option-box">
                                    <div class="radio-wrap">
                                        <input type="radio" name="accommodation_type" id="accommodationType2" value="Single Room">
                                        <label for="accommodationType2">Single Room</label>
                                    </div>
                                    <span class="price-text">€150/night</span>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="2">Back</button>
                                <button type="button" class="btn btn-next next-btn" data-next="4">Next</button>
                            </div>
                        </div>

                        <!-- STEP 4: Pre & Post Conference Bookings -->
                        <div class="step-pane d-none" id="step-4">
                            <!-- Pre & Post Conference Fields (same as your provided code) -->
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="3">Back</button>
                                <button type="button" class="btn btn-next next-btn" data-next="5">Next</button>
                            </div>
                        </div>

                        <!-- STEP 5: Review & Confirmation -->
                        <div class="step-pane d-none" id="step-5">
                            <h3 class="mb-3" style="color:#143f60;">Review & Confirmation</h3>
                            <p class="text-muted">Please review your details below and click Submit to finalize your registration.</p>

                            <!-- Registration Summary Section -->
                            <div id="summaryCard" class="card shadow-sm" style="position:sticky; top:24px; border-radius:12px;">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">Registration Summary</h5>
                                    <!-- Summary content updated dynamically using JavaScript -->
                                    <div><strong>Registration Type</strong><br><span class="summary-regtype-txt">—</span></div>
                                    <div><strong>Accommodation Category</strong><br><span class="summary-acctype-txt">—</span></div>
                                    <div><strong>Accommodation Type</strong><br><span class="summary-accommodation-type-txt">—</span></div>
                                    <div><strong>Dinner (Mandatory)</strong><br><span class="summary-dinner-txt">—</span></div>
                                    <div><strong>Optional Add-ons</strong><br><span class="summary-addons-txt">—</span></div>

                                    <hr>

                                    <div><strong>Sub Total</strong><br><span class="summary-subtotal-txt">—</span></div>
                                    <div><strong>Administrative & Processing Fee (8%)</strong><br><span class="summary-fee-txt">—</span></div>

                                    <hr>

                                    <div><strong>Total</strong><br><span class="summary-total-txt">—</span></div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="4">Back</button>
                                <button type="submit" class="btn btn-next">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT SUMMARY -->
        <div class="col-lg-4">
            <div id="summaryCard" class="card shadow-sm d-none" style="position:sticky; top:24px; border-radius:12px;">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Registration Summary</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Registration Type</span>
                            <strong class="summary-regtype-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Accommodation Category</span>
                            <strong class="summary-acctype-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Accommodation Type</span>
                            <strong class="summary-accommodation-type-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Dinner</span>
                            <strong class="summary-dinner-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Optional Add-ons</span>
                            <strong class="summary-addons-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                            <span><strong>Total</strong></span>
                            <strong class="summary-total-txt">—</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const registrationTypeRadios = document.querySelectorAll('input[name="registration_type"]');
        const accommodationTypeRadios = document.querySelectorAll('input[name="accommodation_type"]');
        const dinnerCheckbox = document.querySelector('#dinner'); // Assuming a checkbox for dinner
        const addons = document.querySelectorAll('input[name="addons[]"]'); // Assuming checkboxes for add-ons

        // Add event listeners for changes in Registration Type, Accommodation Type, and Add-ons
        registrationTypeRadios.forEach(radio => radio.addEventListener('change', updateSummary));
        accommodationTypeRadios.forEach(radio => radio.addEventListener('change', updateSummary));
        dinnerCheckbox.addEventListener('change', updateSummary);
        addons.forEach(addon => addon.addEventListener('change', updateSummary));

        function formatMoney(v){
            if (v === null || v === undefined || isNaN(v)) return '0';
            return Number(v).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        function updateSummary() {
            // Get selected Registration Type
            const selectedRegType = Array.from(registrationTypeRadios).find(r => r.checked);
            const registrationName = selectedRegType ? selectedRegType.labels[0].innerText : '—';
            const registrationPrice = selectedRegType ? parseFloat(selectedRegType.nextElementSibling.innerText.replace('€', '').trim()) : 0;

            // Get selected Accommodation Type
            const selectedAccType = Array.from(accommodationTypeRadios).find(r => r.checked);
            const accommodationName = selectedAccType ? selectedAccType.labels[0].innerText : '—';
            const accommodationPrice = selectedAccType ? parseFloat(selectedAccType.nextElementSibling.innerText.replace('€', '').trim()) : 0;
            const numNights = 2; // Assuming 2 nights for accommodation
            const totalAccommodationPrice = accommodationPrice * numNights;

            // Get Dinner Price (if selected)
            const dinnerPricePerNight = 75; // Assuming dinner price is €75 per night
            const dinnerSelected = dinnerCheckbox.checked;
            const dinnerTotal = dinnerSelected ? dinnerPricePerNight * numNights : 0;

            // Get Optional Add-ons Price
            let totalAddonsPrice = 0;
            const selectedAddons = Array.from(addons).filter(addon => addon.checked);
            selectedAddons.forEach(addon => {
                totalAddonsPrice += parseFloat(addon.nextElementSibling.innerText.replace('€', '').trim());
            });

            // Calculate Subtotal
            const subtotal = registrationPrice + totalAccommodationPrice + dinnerTotal + totalAddonsPrice;

            // Administrative & Processing Fee (8%)
            const fee = subtotal * 0.08;

            // Total
            const total = subtotal + fee;

            // Update Summary
            document.querySelector('.summary-regtype-txt').innerText = registrationName;
            document.querySelector('.summary-price-txt').innerText = formatMoney(registrationPrice);
            document.querySelector('.summary-acctype-txt').innerText = accommodationName;
            document.querySelector('.summary-accprice-txt').innerText = formatMoney(totalAccommodationPrice);
            document.querySelector('.summary-dinner-txt').innerText = `€${dinnerPricePerNight} × ${numNights} nights = €${dinnerTotal}`;
            document.querySelector('.summary-addons-txt').innerText = selectedAddons.map(addon => addon.labels[0].innerText).join(", ") || '—';

            // Update total fields
            document.querySelector('.summary-subtotal-txt').innerText = formatMoney(subtotal);
            document.querySelector('.summary-fee-txt').innerText = formatMoney(fee);
            document.querySelector('.summary-total-txt').innerText = formatMoney(total);
        }

        // Initial update of summary when page loads
        updateSummary();
    })();
</script>
@endsection
