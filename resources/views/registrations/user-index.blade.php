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
            width: 120px;
            /* gives space for label */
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
            border: 2px solid #e3edf7;
            /* pale border */
            color: #93a6bb;
            font-weight: 700;
            font-size: 18px;
            margin: 0 auto;
            position: relative;
            transition: all .22s ease;
        }

        .step-circle .number {
            display: inline-block;
        }

        .step-circle.completed {
            background: #143f60;
            border-color: #143f60;
            color: #fff;
        }

        .step-circle.completed .number {
            display: none;
        }

        .step-circle.completed::after {
            content: "✓";
            font-size: 18px;
            line-height: 1;
            color: #ffffff;
            position: absolute;
        }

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

        .step-line {
            height: 4px;
            width: 120px;
            background: #e6eef7;
            border-radius: 3px;
            margin-top: 26px;
            transition: background .22s ease;
        }

        .step-line.active {
            background: #143f60;
        }

        .reg-card {
            border-radius: 12px;
            overflow: visible;
        }

        .reg-card .card-body {
            padding: 36px;
        }

        #summaryCard {
            border-radius: 12px;
        }

        .helper-note {
            background: #eef6fb;
            padding: 14px 16px;
            border-radius: 8px;
            color: #355066;
            margin-bottom: 18px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            background: #f6f9fb;
            border: 1px solid #e9f0f6;
        }

        .btn-prev {
            background: transparent;
            border: 1px solid #e3edf7;
            color: #143f60;
            border-radius: 8px;
            padding: 8px 18px;
        }

        .next-btn {
            background-color: #0a2540;
            border-radius: 8px;
            color: #fff;
            padding-inline: 25px;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .registration-type-wrapper {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .reg-row {
            display: block;
            width: 100%;
            cursor: pointer;
        }

        .reg-row input[type="radio"] {
            display: none;
        }

        .reg-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f6f9fb;
            border: 1px solid #e3edf7;
            padding: 14px 16px;
            border-radius: 10px;
            transition: all .25s ease;
            font-size: 15px;
            color: #143f60;
        }

        .reg-box strong {
            font-weight: 600;
        }

        .reg-row:hover .reg-box {
            border-color: #143f60;
        }

        .reg-row input[type="radio"]:checked+.reg-box {
            border-color: #143f60;
            background: #eef6fb;
        }

        .option-box {
            border: 1px solid #e4e7ec;
            border-radius: 14px;
            padding: 0.5rem 1rem;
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

        .option-box input[type="radio"]:checked+label {
            font-weight: 600;
            color: #0a2540;
        }

        #step-3 label {
            margin: 0;
            font-weight: 400;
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
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .summary-card h5 {
            font-size: 22px;
            font-weight: 700;
            color: #0a2540;
            margin-bottom: 18px;
        }

        .next-btn {
            background-color: #0a2540 !important;
            color: #fff !important;
            padding: 10px 35px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            float: right;
        }

        #dinner .option-box {
            background: #f3f3f3;
            border: #999 1px solid;
        }

        #accompanyContainer .card {
            border-radius: 12px;
            background: #f0f7ff;
            padding: 16px;
        }


        @media (max-width: 991px) {
            .step-item {
                min-width: 90px;
                width: 90px;
            }

            .stepper .step-wrapper {
                gap: 6px;
            }

            .step-line {
                width: 40px;
            }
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
                    <small class="text-muted d-block mt-1 step-label" data-label-for="2">Organization &<br>Invoice
                        Details</small>
                </div>
                <div class="step-line" data-line="2"></div>

                <div class="step-item text-center">
                    <div class="step-circle" data-step="3"><span class="number">3</span></div>
                    <small class="text-muted d-block mt-1 step-label" data-label-for="3">Conference<br>Bookings</small>
                </div>
                <div class="step-line" data-line="3"></div>

                <div class="step-item text-center">
                    <div class="step-circle" data-step="4"><span class="number">4</span></div>
                    <small class="text-muted d-block mt-1 step-label" data-label-for="4">Pre & Post<br>Conference
                        Bookings</small>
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

                            <!-- STEP 1 -->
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
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id }}"
                                                    {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                                    {{ $event->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">First Name</label>
                                        <input class="form-control summary-first" name="first_name"
                                            placeholder="Enter first name" value="{{ $user->first_name }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Last Name</label>
                                        <input class="form-control summary-last" name="last_name"
                                            placeholder="Enter last name" value="{{ $user->last_name }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Gender</label>
                                        @php
                                            $gender = strtolower(trim(old('gender', $user->gender)));
                                        @endphp

                                        <select class="form-select summary-gender" name="gender">
                                            <option value="">Select gender</option>
                                            <option value="Male" {{ $gender === 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ $gender === 'female' ? 'selected' : '' }}>Female
                                            </option>
                                            <option value="Other" {{ $gender === 'other' ? 'selected' : '' }}>Other
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Date of Birth</label>
                                        <input type="date" class="form-control summary-dob" name="dob"
                                            placeholder="Date of Birth" value="{{ $user->date_of_birth }}">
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
                                        <textarea class="form-control summary-dietary" name="dietary" rows="2"
                                            placeholder="Please specify any dietary restrictions or allergies"></textarea>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="button" class="btn btn-next next-btn" data-next="2">Next</button>
                                </div>
                            </div>

                            <!-- STEP 2 -->
                            <div class="step-pane d-none" id="step-2">
                                <h3 class="mb-3" style="color:#143f60;">Organization & Invoice Details</h3>

                                <div class="helper-note">
                                    <small>Please enter all information in English without special characters.</small>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Organization / Institution Name</label>
                                        <input class="form-control summary-org" name="organization"
                                            placeholder="Enter organization name">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Department / Division
                                            (Optional)</label>
                                        <input class="form-control summary-dept" name="department"
                                            placeholder="Enter department">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Position / Title (Optional)</label>
                                        <input class="form-control summary-designation" name="designation"
                                            placeholder="Enter position">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">VAT Number (Optional)</label>
                                        <input class="form-control summary-vat" name="vat"
                                            placeholder="Enter VAT number">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Notes for Invoice / Affiliation
                                            Line</label>
                                        <textarea class="form-control summary-notes" name="invoice_notes" rows="3"
                                            placeholder="Enter any additional notes for your invoice or affiliation details"></textarea>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-between">
                                    <button type="button" class="btn btn-prev prev-btn" data-prev="1">Back</button>
                                    <button type="button" class="btn btn-next next-btn" data-next="3">Next</button>
                                </div>
                            </div>

                            <!-- STEP 3 -->
                            <div class="step-pane d-none" id="step-3">
                                <h3 class="mb-3" style="color:#143f60;">Conference Bookings</h3>
                                <div class="row g-3">
                                    <div class="registration-type-wrapper">
                                        <label class="form-label fw-semibold mb-2">Registration Type</label>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="registration_type" id="type1">
                                                <label for="type1">Academic Participant</label>
                                            </div>
                                            <span class="price-text">€950</span>
                                        </div>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="registration_type" id="type2" checked>
                                                <label for="type2">IAAM Member</label>
                                            </div>
                                            <span class="price-text">€850</span>
                                        </div>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="registration_type" id="type3">
                                                <label for="type3">Student Participant</label>
                                            </div>
                                            <span class="price-text">€750</span>
                                        </div>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="registration_type" id="type4">
                                                <label for="type4">Company Participant</label>
                                            </div>
                                            <span class="price-text">€1100</span>
                                        </div>
                                    </div>

                                    <h4 class="mb-3" style="color:#143f60;">Accommodation Selection</h4>
                                    <div class="registration-type-wrapper">

                                        <label class="form-label fw-semibold mb-2">Select Accommodation Category</label>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="accommodation_type" id="accommodationType1"
                                                    data-category="Shared Room (With same gender)"
                                                    class="accommodation-category">
                                                <label for="accommodationType1">Shared Room (With same gender)</label>
                                            </div>
                                        </div>

                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="accommodation_type" id="accommodationType2"
                                                    data-category="Single Room" class="accommodation-category">
                                                <label for="accommodationType2">Single Room</label>
                                            </div>
                                        </div>
                                    </div>

                                    <label class="form-label fw-semibold mb-2 mt-3">Choose one Accommodation Type (selected
                                        accommodation type)</label>

                                    <div id="shared" class="registration-type-wrapper">
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType1">
                                                <label for="chooseaccommodationType1">Economy Room</label>
                                            </div>
                                            <span class="price-text">€100/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType2">
                                                <label for="chooseaccommodationType2">Inside Room</label>
                                            </div>
                                            <span class="price-text">€150/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType3">
                                                <label for="chooseaccommodationType3">Seaside Room</label>
                                            </div>
                                            <span class="price-text">€250/night</span>
                                        </div>
                                    </div>

                                    <div id="single" class="registration-type-wrapper">
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType4">
                                                <label for="chooseaccommodationType4">Economy Room</label>
                                            </div>
                                            <span class="price-text">€250/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType5">
                                                <label for="chooseaccommodationType5">Inside Room</label>
                                            </div>
                                            <span class="price-text">€350/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType6">
                                                <label for="chooseaccommodationType6">Seaside Room</label>
                                            </div>
                                            <span class="price-text">€450/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType7">
                                                <label for="chooseaccommodationType7">Premium Room</label>
                                            </div>
                                            <span class="price-text">€550/night</span>
                                        </div>
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="radio" name="choose_accommodation_type"
                                                    id="chooseaccommodationType8">
                                                <label for="chooseaccommodationType8">Suite</label>
                                            </div>
                                            <span class="price-text">€550/night</span>
                                        </div>
                                    </div>
                                    <div id="dinner" class="registration-type-wrapper">
                                        <div class="option-box">
                                            <div class="radio-wrap">
                                                <input type="checkbox" name="choosedinner" id="choosedinner" checked>
                                                <label for="choosedinner">Dinner (Mandatory)</label>
                                            </div>
                                            <span class="price-text">€75/night</span>
                                        </div>
                                    </div>

                                    <div id="optional-add-ons" class="registration-type-wrapper mt-4">
                                        <h6 class="fw-bold mb-3 text-dark">Optional Add-ons</h6>

                                        <div class="option-box d-flex justify-content-between align-items-center">
                                            <div class="radio-wrap">
                                                <input type="checkbox" class="tour-check"
                                                    value="Sightseeing Tour - Helsinki" data-price="50" id="tour1">
                                                <label for="tour1">Sightseeing Tour - Helsinki</label>
                                            </div>
                                            <span class="price-text">€50</span>
                                        </div>

                                        <div class="option-box d-flex justify-content-between align-items-center">
                                            <div class="radio-wrap">
                                                <input type="checkbox" class="tour-check"
                                                    value="Sightseeing Tour – Stockholm" data-price="50" id="tour2">
                                                <label for="tour2">Sightseeing Tour – Stockholm</label>
                                            </div>
                                            <span class="price-text">€50</span>
                                        </div>
                                    </div>
                                    <!-- Accompanying Persons -->
                                    <div class="registration-type-wrapper mt-4">
                                        <label class="form-label fw-semibold mb-2">Will you have accompanying persons? (Max
                                            3)</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="accompanyToggle">
                                            <label class="form-check-label" for="accompanyToggle">Yes</label>
                                        </div>

                                        <div id="accompanyContainer" class="mt-3 d-none">
                                            <!-- Accompanying Person 1 -->
                                            <div class="card p-3 mb-3" style="border-radius:10px; background:#f8fbff;">
                                                <h6 class="fw-semibold mb-3">Accompanying Person 1 Details</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <input type="text" name="accompany_first_name_1"
                                                            class="form-control" placeholder="First Name">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" name="accompany_last_name_1"
                                                            class="form-control" placeholder="Last Name">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <select name="accompany_gender_1" class="form-select">
                                                            <option value="">Select Gender</option>
                                                            <option>Male</option>
                                                            <option>Female</option>
                                                            <option>Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="date" name="accompany_dob_1" class="form-control"
                                                            placeholder="Date of Birth">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <select name="accompany_nationality_1" class="form-select">
                                                            <option value="">Select Nationality</option>
                                                            <option>India</option>
                                                            <option>United Kingdom</option>
                                                            <option>United States</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <select name="accompany_meal_1" class="form-select">
                                                            <option value="">Meal Preference</option>
                                                            <option>Veg</option>
                                                            <option>Non-Veg</option>
                                                            <option>Vegan</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea name="accompany_dietary_1" class="form-control" rows="2"
                                                            placeholder="Dietary Requirements (Optional)"></textarea>
                                                    </div>
                                                    <div id="dinner" class="registration-type-wrapper">
                                                        <div class="option-box">
                                                            <div class="radio-wrap">
                                                                <input type="checkbox" name="accompany_choosedinner_1"
                                                                    id="accompany_choosedinner_1" checked>
                                                                <label for="choosedinner">Dinner (Mandatory)</label>
                                                            </div>
                                                            <span class="price-text">€75/night</span>
                                                        </div>
                                                    </div>
                                                    <div id="optional-add-ons" class="registration-type-wrapper mt-4">
                                                        <h6 class="fw-bold mb-3 text-dark">Optional Add-ons</h6>

                                                        <div
                                                            class="option-box d-flex justify-content-between align-items-center">
                                                            <div class="radio-wrap">
                                                                <input type="checkbox" class="tour-check"
                                                                    value="Sightseeing Tour - Helsinki" data-price="75"
                                                                    id="accompany1_tour_1">
                                                                <label for="tour1">Sightseeing Tour - Helsinki</label>
                                                            </div>
                                                            <span class="price-text">€75</span>
                                                        </div>

                                                        <div
                                                            class="option-box d-flex justify-content-between align-items-center">
                                                            <div class="radio-wrap">
                                                                <input type="checkbox" class="tour-check"
                                                                    value="Sightseeing Tour - Stockholm" data-price="75"
                                                                    id="accompany1_tour_2">
                                                                <label for="tour2">Sightseeing Tour – Stockholm</label>
                                                            </div>
                                                            <span class="price-text">€75</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="button" id="addAccompanyBtn"
                                                    class="btn btn-outline-primary">+ Add Another Accompanying
                                                    Person</button>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="mt-4 d-flex justify-content-between">
                                        <button type="button" class="btn btn-prev prev-btn" data-prev="2">Back</button>
                                        <button type="button" class="btn btn-next next-btn" data-next="4">Next</button>
                                    </div>
                                </div>

                                <!-- STEP 4 -->
                                <div class="step-pane d-none" id="step-4">
                                    <h3 class="mb-3" style="color:#143f60;">Pre & Post Conference Bookings</h3>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Accommodation Type</label>
                                            <select class="form-select summary-acctype" name="accommodation_type">
                                                <option value="">Select type</option>
                                                <option value="none">None</option>
                                                <option value="single">Single Room</option>
                                                <option value="double">Double Room</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Accommodation Price</label>
                                            <input class="form-control summary-accprice" name="accommodation_price"
                                                type="number" placeholder="0">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Extra notes</label>
                                            <textarea class="form-control summary-acccmt" name="accommodation_notes" rows="2"
                                                placeholder="Any notes regarding accommodation"></textarea>
                                        </div>
                                    </div>

                                    <div class="mt-4 d-flex justify-content-between">
                                        <button type="button" class="btn btn-prev prev-btn" data-prev="3">Back</button>
                                        <button type="button" class="btn btn-next next-btn" data-next="5">Next</button>
                                    </div>
                                </div>

                                <!-- STEP 5 -->
                                <div class="step-pane d-none" id="step-5">
                                    <h3 class="mb-3" style="color:#143f60;">Review & Confirmation</h3>

                                    <p class="text-muted">Please review your details below and click Submit to finalize
                                        your registration.</p>

                                    <div class="card p-3 mb-3" style="border-radius:10px; background:#f8fbff;">
                                        <div><strong>Participant:</strong> <span class="summary-inline-name">—</span></div>
                                        <div><strong>Registration:</strong> <span class="summary-inline-regtype">—</span>
                                        </div>
                                        <div><strong>Accommodation:</strong> <span class="summary-inline-acctype">—</span>
                                        </div>
                                        <div><strong>Total:</strong> <span class="summary-inline-total">—</span></div>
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
            <div class="col-lg-4">
                <div id="summaryCard" class="card shadow-sm d-none"
                    style="position:sticky; top:24px; border-radius:12px;">
                    <div class="card-body">

                        <h5 class="fw-semibold mb-3">Registration Summary</h5>

                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Event</span>
                                <strong class="summary-event-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Name</span>
                                <strong class="summary-name-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Gender</span>
                                <strong class="summary-gender-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Organization</span>
                                <strong class="summary-org-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Registration Type</span>
                                <strong class="summary-regtype-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Registration Price</span>
                                <strong class="summary-price-txt">€0</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Accommodation</span>
                                <strong class="summary-acctype-txt">—</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Accommodation Price</span>
                                <strong class="summary-accprice-txt">€0</strong>
                            </li>

                            <!-- Tours Section -->
                            <li class="list-group-item">
                                <span class="d-block mb-1">Tours</span>
                                <div class="summary-tours-list small"></div> <!-- dynamically added items -->
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                <span class="fw-semibold">Tours Total</span>
                                <strong class="summary-tourtotal-txt fw-semibold">€0</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                <span class="fw-semibold">Total</span>
                                <strong class="summary-total-txt fw-semibold">€0</strong>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>

        </div>
        <script>
            (function() {
                const totalSteps = 5;
                let current = 1;

                const circles = Array.from(document.querySelectorAll('.step-circle'));
                const lines = Array.from(document.querySelectorAll('.step-line'));
                const labels = Array.from(document.querySelectorAll('.step-label'));

                function clamp(n, min, max) {
                    return Math.max(min, Math.min(max, n));
                }

                function updateStepper(step) {
                    step = clamp(step, 1, totalSteps);

                    circles.forEach(c => {
                        const s = Number(c.getAttribute('data-step'));
                        c.classList.remove('active', 'completed');
                        if (s < step) c.classList.add('completed');
                        else if (s === step) c.classList.add('active');
                    });

                    lines.forEach(l => {
                        const idx = Number(l.getAttribute('data-line'));
                        if (idx < step) l.classList.add('active');
                        else l.classList.remove('active');
                    });

                    labels.forEach(lbl => {
                        lbl.classList.remove('active');
                        const forStep = Number(lbl.getAttribute('data-label-for'));
                        if (forStep === step) lbl.classList.add('active');
                    });

                    for (let i = 1; i <= totalSteps; i++) {
                        const pane = document.getElementById('step-' + i);
                        if (!pane) continue;
                        if (i === step) pane.classList.remove('d-none');
                        else pane.classList.add('d-none');
                    }

                    const summaryCard = document.getElementById('summaryCard');
                    if (step >= 3) summaryCard.classList.remove('d-none');
                    else summaryCard.classList.add('d-none');

                    updateSummary();
                }

                function updateSummary() {
                    // --- Registration ---
                    const selectedReg = document.querySelector('input[name="registration_type"]:checked');
                    let regName = '—';
                    let regPrice = 0;

                    if (selectedReg) {
                        const box = selectedReg.closest('.option-box');
                        regName = box.querySelector('label').innerText;
                        regPrice = parseFloat(box.querySelector('.price-text').innerText.replace('€', '')) || 0;
                    }

                    document.querySelector('.summary-regtype-txt').innerText = regName;
                    document.querySelector('.summary-price-txt').innerText = `€${regPrice}`;

                    // --- Accommodation ---
                    const selectedAcc = document.querySelector('input[name="choose_accommodation_type"]:checked');
                    let accName = '—';
                    let accPrice = 0;

                    if (selectedAcc) {
                        const box = selectedAcc.closest('.option-box');
                        accName = box.querySelector('label').innerText;
                        accPrice = parseFloat(box.querySelector('.price-text').innerText.replace('€', '')) || 0;
                    }

                    document.querySelector('.summary-acctype-txt').innerText = accName;
                    document.querySelector('.summary-accprice-txt').innerText = `€${accPrice}`;

                    // --- Tours ---
                    let tourTotal = 0;
                    let tourDetailsHTML = "";
                    document.querySelectorAll('#optional-add-ons input[type="checkbox"]').forEach(chk => {
                        if (chk.checked) {
                            const label = chk.labels[0].innerText;
                            const price = parseFloat(chk.closest('.option-box').querySelector('.price-text')
                                .innerText.replace('€', '')) || 0;
                            tourTotal += price;

                            tourDetailsHTML += `
                    <div class="d-flex justify-content-between">
                        <span>${label}</span>
                        <strong>€${price}</strong>
                    </div>
                `;
                        }
                    });
                    document.querySelector('.summary-tours-list').innerHTML = tourDetailsHTML;
                    document.querySelector('.summary-tourtotal-txt').innerText = `€${tourTotal}`;

                    // --- Final Total ---
                    const total = regPrice + accPrice + tourTotal;
                    document.querySelector('.summary-total-txt').innerText = `€${total}`;
                    document.querySelector('.summary-inline-total').innerText = `€${total}`;
                    document.querySelector('.summary-inline-acctype').innerText = accName;
                }

                // Stepper controls
                document.addEventListener('click', function(e) {
                    if (e.target.matches('.next-btn') || e.target.closest('.next-btn')) {
                        const btn = e.target.closest('.next-btn');
                        const next = btn.getAttribute('data-next');
                        current = next ? Number(next) : clamp(current + 1, 1, totalSteps);
                        updateStepper(current);
                    }

                    if (e.target.matches('.prev-btn') || e.target.closest('.prev-btn')) {
                        const btn = e.target.closest('.prev-btn');
                        const prev = btn.getAttribute('data-prev');
                        current = prev ? Number(prev) : clamp(current - 1, 1, totalSteps);
                        updateStepper(current);
                    }
                });

                circles.forEach(c => c.addEventListener('click', () => {
                    current = Number(c.getAttribute('data-step'));
                    updateStepper(current);
                }));

                // --- Registration type change ---
                document.querySelectorAll('input[name="registration_type"]').forEach(r => r.addEventListener('change',
                    updateSummary));

                // --- Tours change ---
                document.querySelectorAll('#optional-add-ons input[type="checkbox"]').forEach(c => c.addEventListener(
                    'change', updateSummary));

                // --- Accommodation visibility & auto-select ---
                const sharedDiv = document.getElementById('shared');
                const singleDiv = document.getElementById('single');
                const accShared = document.getElementById('accommodationType1');
                const accSingle = document.getElementById('accommodationType2');

                function updateAccommodationVisibility() {
                    sharedDiv.style.display = accShared.checked ? 'block' : 'none';
                    singleDiv.style.display = accSingle.checked ? 'block' : 'none';

                    // Auto-select first visible accommodation option
                    const visibleOptions = document.querySelectorAll(
                        (accShared.checked ? '#shared ' : '#single ') + 'input[name="choose_accommodation_type"]'
                    );

                    visibleOptions.forEach((opt, idx) => opt.checked = idx === 0);
                    updateSummary();
                }

                accShared.addEventListener('change', updateAccommodationVisibility);
                accSingle.addEventListener('change', updateAccommodationVisibility);

                // --- Accommodation type selection ---
                document.querySelectorAll('input[name="choose_accommodation_type"]').forEach(r => {
                    r.addEventListener('change', updateSummary);
                });

                // Initial setup
                sharedDiv.style.display = 'none';
                singleDiv.style.display = 'none';
                updateStepper(current);
            })();


            // const accompanyToggle = document.getElementById('accompanyToggle');
            // const accompanyContainer = document.getElementById('accompanyContainer');
            // const addAccompanyBtn = document.getElementById('addAccompanyBtn');
            // let accompanyCount = 1;

            // accompanyToggle.addEventListener('change', () => {
            //     accompanyContainer.classList.toggle('d-none', !accompanyToggle.checked);
            // });

            // addAccompanyBtn.addEventListener('click', () => {
            //     if (accompanyCount >= 3) return alert('Maximum 3 accompanying persons allowed.');

            //     accompanyCount++;
            //     const newPerson = document.createElement('div');
            //     newPerson.classList.add('card', 'p-3', 'mb-3');
            //     newPerson.style.borderRadius = '10px';
            //     newPerson.style.background = '#f8fbff';
            //     newPerson.innerHTML = `
    //         <h6 class="fw-semibold mb-3">Accompanying Person ${accompanyCount} Details</h6>
    //         <div class="row g-3">
    //             <div class="col-md-6"><input type="text" name="accompany_first_name_${accompanyCount}" class="form-control" placeholder="First Name"></div>
    //             <div class="col-md-6"><input type="text" name="accompany_last_name_${accompanyCount}" class="form-control" placeholder="Last Name"></div>
    //             <div class="col-md-6">
    //                 <select name="accompany_gender_${accompanyCount}" class="form-select">
    //                     <option value="">Select Gender</option>
    //                     <option>Male</option>
    //                     <option>Female</option>
    //                     <option>Other</option>
    //                 </select>
    //             </div>
    //             <div class="col-md-6"><input type="date" name="accompany_dob_${accompanyCount}" class="form-control" placeholder="Date of Birth"></div>
    //             <div class="col-md-6">
    //                 <select name="accompany_nationality_${accompanyCount}" class="form-select">
    //                     <option value="">Select Nationality</option>
    //                     <option>India</option>
    //                     <option>United Kingdom</option>
    //                     <option>United States</option>
    //                 </select>
    //             </div>
    //             <div class="col-md-6">
    //                 <select name="accompany_meal_${accompanyCount}" class="form-select">
    //                     <option value="">Meal Preference</option>
    //                     <option>Veg</option>
    //                     <option>Non-Veg</option>
    //                     <option>Vegan</option>
    //                 </select>
    //             </div>
    //             <div class="col-12">
    //                 <textarea name="accompany_dietary_${accompanyCount}" class="form-control" rows="2" placeholder="Dietary Requirements (Optional)"></textarea>
    //             </div>
    //         </div>
    //     `;
            //     addAccompanyBtn.before(newPerson);
            // });


            const accompanyToggle = document.getElementById('accompanyToggle');
            const accompanyContainer = document.getElementById('accompanyContainer');
            const addAccompanyBtn = document.getElementById('addAccompanyBtn');
            let accompanyCount = 1;

            accompanyToggle.addEventListener('change', () => {
                accompanyContainer.classList.toggle('d-none', !accompanyToggle.checked);
            });

            addAccompanyBtn.addEventListener('click', () => {
                if (accompanyCount >= 3) return alert('Maximum 3 accompanying persons allowed.');

                accompanyCount++;
                const newPerson = document.createElement('div');
                newPerson.classList.add('card', 'p-3', 'mb-3');
                newPerson.style.borderRadius = '10px';
                newPerson.style.background = '#f8fbff';
                newPerson.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Accompanying Person ${accompanyCount} Details</h6>
            <button type="button" class="btn btn-sm btn-danger removeAccompanyBtn">Remove</button>
        </div>
        <div class="row g-3">
            <div class="col-md-6"><input type="text" name="accompany_first_name_${accompanyCount}" class="form-control" placeholder="First Name"></div>
            <div class="col-md-6"><input type="text" name="accompany_last_name_${accompanyCount}" class="form-control" placeholder="Last Name"></div>
            <div class="col-md-6">
                <select name="accompany_gender_${accompanyCount}" class="form-select">
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col-md-6"><input type="date" name="accompany_dob_${accompanyCount}" class="form-control" placeholder="Date of Birth"></div>
            <div class="col-md-6">
                <select name="accompany_nationality_${accompanyCount}" class="form-select">
                    <option value="">Select Nationality</option>
                    <option>India</option>
                    <option>United Kingdom</option>
                    <option>United States</option>
                </select>
            </div>
            <div class="col-md-6">
                <select name="accompany_meal_${accompanyCount}" class="form-select">
                    <option value="">Meal Preference</option>
                    <option>Veg</option>
                    <option>Non-Veg</option>
                    <option>Vegan</option>
                </select>
            </div>
            <div class="col-12">
                <textarea name="accompany_dietary_${accompanyCount}" class="form-control" rows="2" placeholder="Dietary Requirements (Optional)"></textarea>
            </div>
        </div>
    `;
                addAccompanyBtn.before(newPerson);

                // Add remove functionality
                newPerson.querySelector('.removeAccompanyBtn').addEventListener('click', () => {
                    newPerson.remove();
                    accompanyCount--;
                    updateAccompanyLabels();
                });
            });

            // Optional: Update the headings after removal to keep numbering correct
            function updateAccompanyLabels() {
                const cards = accompanyContainer.querySelectorAll('.card');
                let count = 1;
                cards.forEach(card => {
                    const heading = card.querySelector('h6');
                    heading.textContent = `Accompanying Person ${count} Details`;
                    count++;
                });
            }
        </script>
        <!-- <script>
            (function() {
                const totalSteps = 5;
                let current = 1;

                const circles = Array.from(document.querySelectorAll('.step-circle'));
                const lines = Array.from(document.querySelectorAll('.step-line'));
                const labels = Array.from(document.querySelectorAll('.step-label'));

                const registrationTypeRadios = document.querySelectorAll('input[name="registration_type"]');
                const accommodationTypeRadios = document.querySelectorAll('input[name="accommodation_type"]');

                function clamp(n, min, max) {
                    return Math.max(min, Math.min(max, n));
                }

                function updateStepper(step) {
                    step = clamp(step, 1, totalSteps);

                    circles.forEach(c => {
                        const s = Number(c.getAttribute('data-step'));
                        c.classList.remove('active', 'completed');
                        if (s < step) c.classList.add('completed');
                        else if (s === step) c.classList.add('active');
                    });

                    lines.forEach(l => {
                        const idx = Number(l.getAttribute('data-line'));
                        if (idx < step) l.classList.add('active');
                        else l.classList.remove('active');
                    });

                    labels.forEach(lbl => {
                        lbl.classList.remove('active');
                        const forStep = Number(lbl.getAttribute('data-label-for'));
                        if (forStep === step) lbl.classList.add('active');
                    });

                    for (let i = 1; i <= totalSteps; i++) {
                        const pane = document.getElementById('step-' + i);
                        if (!pane) continue;
                        if (i === step) pane.classList.remove('d-none');
                        else pane.classList.add('d-none');
                    }

                    const summaryCard = document.getElementById('summaryCard');
                    if (step >= 3) summaryCard.classList.remove('d-none');
                    else summaryCard.classList.add('d-none');

                    updateSummary();
                }

                function formatMoney(v) {
                    if (v === null || v === undefined || isNaN(v)) return '0';
                    return Number(v).toLocaleString(undefined, {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 2
                    });
                }

                function updateSummary() {

                    const registrationPrice = parseFloat((document.querySelector('.summary-price-txt').innerText || "0")
                        .replace("€", ""));
                    const accommodationPrice = parseFloat((document.querySelector('.summary-accprice-txt').innerText || "0")
                        .replace("€", ""));

                    // Tours
                    let tourTotal = 0;
                    let tourDetailsHTML = "";

                    document.querySelectorAll('#optional-add-ons input[type="checkbox"]').forEach(chk => {
                        if (chk.checked) {
                            const label = chk.labels[0].innerText;
                            const price = chk.closest('.option-box').querySelector('.price-text').innerText.replace(
                                "€", "");
                            tourTotal += parseFloat(price.trim());

                            tourDetailsHTML += `
                        <div class="d-flex justify-content-between">
                            <span>${label}</span>
                            <strong>€${price}</strong>
                        </div>
                    `;
                        }
                    });

                    document.querySelector('.summary-tours-list').innerHTML = tourDetailsHTML;
                    document.querySelector('.summary-tourtotal-txt').innerText = `€${tourTotal}`;

                    // Final Total
                    const finalTotal = registrationPrice + accommodationPrice + tourTotal;
                    document.querySelector('.summary-total-txt').innerText = `€${finalTotal}`;
                }






                function newformatMoney(amount) {
                    return '€' + amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                }

                registrationTypeRadios.forEach(radio => {
                    radio.addEventListener('change', updateSummary);
                });

                accommodationTypeRadios.forEach(radio => {
                    radio.addEventListener('change', updateSummary);
                });

                updateStepper(current);

                document.addEventListener('click', function(e) {
                    if (e.target.matches('.next-btn') || e.target.closest('.next-btn')) {
                        const btn = e.target.closest('.next-btn');
                        const next = btn.getAttribute('data-next');
                        if (next) {
                            current = Number(next);
                        } else {
                            current = clamp(current + 1, 1, totalSteps);
                        }
                        updateStepper(current);
                    }

                    if (e.target.matches('.prev-btn') || e.target.closest('.prev-btn')) {
                        const btn = e.target.closest('.prev-btn');
                        const prev = btn.getAttribute('data-prev');
                        if (prev) current = Number(prev);
                        else current = clamp(current - 1, 1, totalSteps);
                        updateStepper(current);
                    }
                });

                circles.forEach(c => {
                    c.addEventListener('click', () => {
                        const s = Number(c.getAttribute('data-step'));
                        current = s;
                        updateStepper(current);
                    });
                });

                const watched = Array.from(document.querySelectorAll(
                    '.summary-event, .summary-first, .summary-last, .summary-gender, .summary-org, .summary-price, .summary-acctype, .summary-accprice, .summary-meal'
                    ));
                watched.forEach(w => w.addEventListener('input', updateSummary));
                watched.forEach(w => w.addEventListener('change', updateSummary));

                updateSummary();

                /* ======================================================
                   NEW LOGIC REQUESTED (ONLY ADDED – NOTHING MODIFIED)
                ====================================================== */

                // Hide both shared & single by default
                document.getElementById('shared').style.display = 'none';
                document.getElementById('single').style.display = 'none';

                const accShared = document.getElementById('accommodationType1');
                const accSingle = document.getElementById('accommodationType2');

                function updateAccommodationVisibility() {
                    if (accShared.checked) {
                        document.getElementById('shared').style.display = 'block';
                        document.getElementById('single').style.display = 'none';
                    } else if (accSingle.checked) {
                        document.getElementById('shared').style.display = 'none';
                        document.getElementById('single').style.display = 'block';
                    } else {
                        document.getElementById('shared').style.display = 'none';
                        document.getElementById('single').style.display = 'none';
                    }
                }

                accShared.addEventListener('change', updateAccommodationVisibility);
                accSingle.addEventListener('change', updateAccommodationVisibility);

                // Add selected accommodation type & price into summary
                const chooseAccRadios = document.querySelectorAll('input[name="choose_accommodation_type"]');

                chooseAccRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        const box = radio.closest('.option-box');
                        const accName = box.querySelector('label').innerText;
                        const accPrice = box.querySelector('.price-text').innerText;

                        document.querySelector('.summary-acctype-txt').innerText = accName;
                        document.querySelector('.summary-price-txt').innerText = accPrice;

                        const regPrice = document.querySelector('.summary-regtype-txt') ?
                            document.querySelector('.summary-regtype-txt').innerText :
                            '0';

                        const total = (parseFloat(accPrice.replace('€', '')) || 0) +
                            (parseFloat(document.querySelector('.summary-price-txt').innerText.replace('€',
                                '')) || 0);

                        document.querySelector('.summary-total-txt').innerText = '€' + total;
                        document.querySelector('.summary-inline-total').innerText = '€' + total;
                        document.querySelector('.summary-inline-acctype').innerText = accName;
                    });
                });

            })();
        </script> -->
    @endsection
