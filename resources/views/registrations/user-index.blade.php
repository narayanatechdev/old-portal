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
    .step-circle.completed { background: #143f60; border-color: #143f60; color: #fff; }
    .step-circle.completed .number { display: none; }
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
    .step-line.active { background: #143f60; }

    .reg-card {
        border-radius: 12px;
        overflow: visible;
    }
    .reg-card .card-body { padding: 36px; }

    #summaryCard { border-radius: 12px; }

    .helper-note {
        background: #eef6fb;
        padding: 14px 16px;
        border-radius: 8px;
        color: #355066;
        margin-bottom: 18px;
    }

    .form-control, .form-select {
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
        color:#fff;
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

    .reg-row input[type="radio"] { display: none; }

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

    .reg-box strong { font-weight: 600; }

    .reg-row:hover .reg-box { border-color: #143f60; }

    .reg-row input[type="radio"]:checked + .reg-box {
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

    .option-box:hover { border-color: #0a2540; }

    .option-box input[type="radio"]:checked + label {
        font-weight: 600;
        color: #0a2540;
    }

    #step-3 label{
     margin:0;
     font-weight:400;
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

    #dinner .option-box{
      background: #f3f3f3;
      border: #999 1px solid;
    }

    #accompanyContainer .card {
    border-radius: 12px;
    background: #f0f7ff;
    padding: 16px;
   }

   #accompanySummary{
    border-radius: 10px;
    border: 1px solid #eee;
    padding: 1rem;
    margin: 0.5rem;
   }

   #accompanySummary h6 {
    border-bottom: 1px solid #eee;
    padding: 0 0 0.5rem 0;
   }

   .summary-section{
    border-radius: 10px;
    border: 1px solid #eee;
    padding: 1rem;
    margin: 0.5rem;
   }

   .summary-section h6 {
    border-bottom: 1px solid #eee;
    padding: 0 0 0.5rem 0;
   }

   /* Review Page Layout */
.review-section-title {
    font-size: 20px;
    font-weight: 700;
    color: #143f60;
}

.review-box {
    background: #f3f8fd;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #d9e4f1;
}

.review-label {
    color: #4e647b;
    font-weight: 600;
    margin-right: 5px;
}

.review-row {
    display: flex;
    justify-content: space-between;
    padding: 4px 0;
    font-size: 15px;
}

.review-row strong {
    font-weight: 600;
}

.review-divider {
    border-top: 1px solid #d9e4f1;
    margin: 12px 0;
}

.edit-step-btn {
    font-size: 13px;
    margin-left: 10px;
    color: #1c73b8;
    cursor: pointer;
    float: right;
    text-decoration: none;
}

.total-amount-text {
    font-size: 26px !important;
    font-weight: 700 !important;
    color: #143f60;
}
 
#pageLoader{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(255,255,255,0.85);
    z-index:9999;
    align-items:center;
    justify-content:center;"
}

.swal-small {
    width: 360px !important;
    padding: 1.25rem !important;
    font-size: 0.9rem;
}

.swal-small .swal2-title {
    font-size: 1.1rem;
}

.swal-small .swal2-html-container {
    font-size: 0.9rem;
}

.swal-small .swal2-confirm {
    padding: 6px 16px;
    font-size: 0.85rem;
}

.required-star {
    color: #dc3545; /* Bootstrap danger */
    margin-left: 4px;
    font-weight: 600;
}



@media (max-width: 991px) {
    .step-item { min-width: 90px; width: 90px; }
    .stepper .step-wrapper { gap: 6px; }
    .step-line { width: 40px; }
}
</style>
<div class="container py-5">
    <div id="pageLoader" class="d-none text-center mt-4">
    <div class="spinner-border text-primary"></div>
    <p>Please wait, saving your registration...</p>
   </div>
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
                    <form id="registrationForm" action="{{ route('user.congress.store') }}" method="POST">
                        @csrf

                        <!-- STEP 1 -->
                        <div class="step-pane" id="step-1">
                            <h3 class="mb-3" style="color:#143f60;">Participant Information</h3>

                            <div class="helper-note">
                                <small>Please enter all information in English without special characters.</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Congress Name">Congress Name <span class="text-danger">*</span></label>
                                    <select name="event_id" id="event_id" class="form-control" data-required="1">
                                        <option value="">Please Select Congress Name</option>
                                        @foreach($events as $event)
                                        <option value="{{ $event->id }}" 
                                            {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="First Name">First Name <span class="text-danger">*</span></label>
                                    <input class="form-control summary-first" name="first_name" placeholder="Enter first name" value="{{$user->first_name}}" data-required="1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Last Name">Last Name <span class="text-danger">*</span></label>
                                    <input class="form-control summary-last" name="last_name" placeholder="Enter last name" value="{{$user->last_name}}" data-required="1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Gender">Gender <span class="text-danger">*</span></label>
                                    @php
                                        $gender = strtolower(trim(old('gender', $user->gender)));
                                    @endphp

                                    <select class="form-select summary-gender" name="gender" data-required="1">
                                        <option value="">Select gender</option>
                                        <option value="Male" {{ $gender === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $gender === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ $gender === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Date of Birth">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control summary-dob" name="dob" placeholder="Date of Birth" value="{{$user->date_of_birth}}" data-required="1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Nationality">Nationality <span class="text-danger">*</span></label>
                                    <select class="form-select summary-nationality" name="nationality" data-required="1">
                                        <option value="">Select nationality</option>
                                        {{-- <option>India</option>
                                        <option>United Kingdom</option>
                                        <option>United States</option> --}}
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }} class="text-capitalize">
                                               {{ ucwords(strtolower($country->name)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="Meal Option">Meal Option <span class="text-danger">*</span></label>
                                    <select class="form-select summary-meal" name="meal_option" data-required="1">
                                        <option value="">Select meal preference</option>
                                        <option value="Vegetarian">Vegetarian</option>
                                        <option value="Vegan">Vegan</option>
                                        <option value="Fish">Fish</option>
                                        <option value="Chicken">Chicken</option>
                                        <option value="Red Meat">Red Meat</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="Dietary Requirements (Optional)">Dietary Requirements (Optional)</label>
                                    <textarea class="form-control summary-dietary" name="dietary" rows="2" placeholder="Please specify any dietary restrictions or allergies"></textarea>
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
                                    <label class="form-label small fw-semibold" for="Organization / Institution Name">Organization / Institution Name <span class="text-danger">*</span></label>
                                    <input class="form-control summary-org" name="organization" placeholder="Enter organization name" data-required="1" value="{{$user->affiliation}}">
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
                                    <label class="form-label small fw-semibold">Notes for Invoice / Affiliation Line </label>
                                    <textarea class="form-control summary-notes" name="invoice_notes" rows="3" placeholder="Enter any additional notes for your invoice or affiliation details"></textarea>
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
                                            <input type="radio" name="registration_type" id="type1" checked value="Academic Participant">
                                            <label for="type1">Academic Participant</label>
                                        </div>
                                        <span class="price-text">€950</span>
                                    </div>

                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="registration_type" id="type2" value="IAAM Member">
                                            <label for="type2">IAAM Member</label>
                                        </div>
                                        <span class="price-text">€850</span>
                                    </div>

                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="registration_type" id="type3" value="Student Participant">
                                            <label for="type3">Student Participant</label>
                                        </div>
                                        <span class="price-text">€750</span>
                                    </div>

                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="registration_type" id="type4" value="Company Participant">
                                            <label for="type4">Company Participant</label>
                                        </div>
                                        <span class="price-text">€1100</span>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="color:#143f60;">Accommodation Selection</h4>
                                <div class="registration-type-wrapper">

                                    <label class="form-label fw-semibold mb-2">Select Accommodation Category</label>

                                    <div class="option-box none">
                                        <div class="radio-wrap">
                                            <input type="radio" name="accommodation_type" id="accommodationType3" data-category="Family Accommodation" class="accommodation-category" value="Family Accommodation">
                                            <label for="accommodationType3">Family Accommodation</label>
                                        </div>
                                    </div>

                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="accommodation_type" id="accommodationType1" data-category="Shared Room (With same gender)" class="accommodation-category" value="Shared Room (With same gender)">
                                            <label for="accommodationType1">Shared Room (With same gender)</label>
                                        </div>
                                    </div>

                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="accommodation_type" id="accommodationType2" data-category="Single Room" class="accommodation-category" value="Single Room" checked>
                                            <label for="accommodationType2">Single Room</label>
                                        </div>
                                    </div>
                                </div>   

                                <label class="form-label fw-semibold mb-2 mt-3">Choose one Accommodation Type (selected accommodation type)</label>

                                <div id="shared" class="registration-type-wrapper">
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType1" value="Economy Room">
                                            <label for="chooseaccommodationType1">Economy Room</label>
                                        </div>
                                        <span class="price-text">€100/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType2" value="Inside Room">
                                            <label for="chooseaccommodationType2">Inside Room</label>
                                        </div>
                                        <span class="price-text">€150/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType3" value="Seaside Room">
                                            <label for="chooseaccommodationType3">Seaside Room</label>
                                        </div>
                                        <span class="price-text">€250/night</span>
                                    </div>
                                </div>

                                <div id="single" class="registration-type-wrapper">
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType4" value="Economy Room">
                                            <label for="chooseaccommodationType4">Economy Room</label>
                                        </div>
                                        <span class="price-text">€250/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType5" value="Inside Room">
                                            <label for="chooseaccommodationType5">Inside Room</label>
                                        </div>
                                        <span class="price-text">€350/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType6" value="Seaside Room">
                                            <label for="chooseaccommodationType6">Seaside Room</label>
                                        </div>
                                        <span class="price-text">€450/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType7" value="Premium Room">
                                            <label for="chooseaccommodationType7">Premium Room</label>
                                        </div>
                                        <span class="price-text">€550/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType8" value="Suite">
                                            <label for="chooseaccommodationType8">Suite</label>
                                        </div>
                                        <span class="price-text">€550/night</span>
                                    </div>
                                </div>

                                 <div id="family" class="registration-type-wrapper">
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType9" value="Economy Room">
                                            <label for="chooseaccommodationType9">Economy Room</label>
                                        </div>
                                        <span class="price-text">€400/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType10" value="Inside Room">
                                            <label for="chooseaccommodationType10">Inside Room</label>
                                        </div>
                                        <span class="price-text">€450/night</span>
                                    </div>
                                    <div class="option-box">
                                        <div class="radio-wrap">
                                            <input type="radio" name="choose_accommodation_type" id="chooseaccommodationType11" value="Seaside Room">
                                            <label for="chooseaccommodationType11">Seaside Room</label>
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
                                        <input type="checkbox" name="participant_tour[]" class="tour-check" value="Sightseeing Tour - Helsinki" data-price="75" id="tour1">
                                        <label for="tour1">Sightseeing Tour - Helsinki</label>
                                    </div>
                                    <span class="price-text">€75</span>
                                </div>

                                <div class="option-box d-flex justify-content-between align-items-center">
                                    <div class="radio-wrap">
                                        <input type="checkbox" name="participant_tour[]" class="tour-check" value="Sightseeing Tour – Stockholm" data-price="75" id="tour2">
                                        <label for="tour2">Sightseeing Tour - Stockholm</label>
                                    </div>
                                    <span class="price-text">€75</span>
                                </div>
                               </div>
                              <!-- Accompanying Persons -->
                            <div class="registration-type-wrapper mt-4">
                                <div style="flex-direction: row;justify-content: space-between;display:flex;">
                                    <label class="form-label fw-semibold mb-2">Will you have accompanying persons? (Max 3)</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="accompanyToggle">
                                        <label class="form-check-label" for="accompanyToggle">Yes</label>
                                    </div>
                            </div>

                            <div id="accompanyContainer" class="mt-3 d-none">
                                <!-- Accompanying Person 1 -->
                                <div class="card p-3 mb-3 accompany-card" style="border-radius:10px; background:#f8fbff;">
                                    <h6 class="fw-semibold mb-3">Accompanying Person 1 Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="accompany_first_name_1" class="form-control accompany-field" placeholder="First Name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="accompany_last_name_1" class="form-control accompany-field" placeholder="Last Name">
                                        </div>
                                        <div class="col-md-6">
                                            <select name="accompany_gender_1" class="form-select accompany-field">
                                                <option value="">Select Gender</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                                <option>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="date" name="accompany_dob_1" class="form-control accompany-field" placeholder="Date of Birth">
                                        </div>
                                        <div class="col-md-6">
                                            <select name="accompany_nationality_1" class="form-select accompany-field">
                                                <option value="">Select Nationality</option>
                                                {{-- <option>India</option>
                                                <option>United Kingdom</option>
                                                <option>United States</option> --}}
                                                @foreach($countries as $country)
                                                        <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                           {{ ucwords(strtolower($country->name)) }}
                                                        </option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="accompany_meal_1" class="form-select accompany-field">
                                                <option value="">Meal Preference</option>
                                                <option value="Vegetarian">Vegetarian</option>
                                                <option value="Vegan">Vegan</option>
                                                <option value="Fish">Fish</option>
                                                <option value="Chicken">Chicken</option>
                                                <option value="Red Meat">Red Meat</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="accompany_dietary_1" class="form-control" rows="2" placeholder="Dietary Requirements (Optional)"></textarea>
                                        </div>
                                        <div id="dinner" class="registration-type-wrapper">
                                            <div class="option-box pe-none">
                                                <div class="radio-wrap">
                                                    <input type="checkbox" name="accompany_dinner_1" id="accompany_choosedinner1" checked readonly>
                                                    <label for="accompany_choosedinner">Dinner (Mandatory)</label>
                                                </div>
                                                <span class="price-text">€75/night</span>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold mb-3 text-dark">Optional Add-ons</h6>
                                        <div class="option-box d-flex justify-content-between align-items-center">
                                            <div class="radio-wrap">
                                                <input type="checkbox" class="tour-check" value="Sightseeing Tour - Helsinki" data-price="75" id="tour1" name="accompany_tour1_1">
                                                <label for="tour1">Sightseeing Tour - Helsinki</label>
                                            </div>
                                            <span class="price-text">€75</span>
                                        </div>

                                        <div class="option-box d-flex justify-content-between align-items-center">
                                            <div class="radio-wrap">
                                                <input type="checkbox" class="tour-check" value="Sightseeing Tour - Stockholm" data-price="75" id="tour2" name="accompany_tour2_1">
                                                <label for="tour2">Sightseeing Tour - Stockholm</label>
                                            </div>
                                            <span class="price-text">€75</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" id="addAccompanyBtn" class="btn btn-outline-primary">+ Add Another Accompanying Person</button>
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

                            <!-- HOTEL OPTIONS -->
                            <div class="mb-4">

                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-building fs-4"></i>
                                    <h5 class="ms-2 mb-0">Hotel Options</h5>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input prepost-opt" type="checkbox"
                                        id="nightBefore" data-label="Hotel Before" data-price="150" name="hotelBefore">
                                    <label class="form-check-label" for="nightBefore">
                                        Night Before the Event (€150)
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input prepost-opt" type="checkbox"
                                        id="nightAfter" data-label="Hotel After" data-price="150" name="hotelAfter">
                                    <label class="form-check-label" for="nightAfter">
                                        Night After the Event (€150)
                                    </label>
                                </div>

                                <div class="alert alert-light py-2 small border">
                                    <strong>Note:</strong> Hotel accommodation includes breakfast and
                                    transportation to the Congress Venue.
                                </div>
                            </div>

                            <!-- AIRPORT TRANSFERS -->
                            <div class="mb-4">

                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-airplane fs-4"></i>
                                    <h5 class="ms-2 mb-0">Airport Transfers</h5>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input prepost-opt" type="checkbox"
                                        id="airportToHotel" data-label="Airport to Hotel" data-price="40" name="airportToHotel">
                                    <label class="form-check-label" for="airportToHotel">
                                        From Airport to Hotel (€40)
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input prepost-opt" type="checkbox"
                                        id="hotelToAirport" data-label="Hotel to Airport" data-price="40" name="hotelToAirport">
                                    <label class="form-check-label" for="hotelToAirport">
                                        From Hotel to Airport (€40)
                                    </label>
                                </div>

                                <div class="alert alert-light py-2 small border">
                                    <strong>Note:</strong> Private transfers are available from Arlanda Airport (ARN).
                                    Transfer time is approximately 45 minutes.
                                </div>
                            </div>

                            <!-- NEXT/PREV BUTTONS -->
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="3">Back</button>
                                <button type="button" class="btn btn-next next-btn" data-next="5">Next</button>
                            </div>

                        </div>

                        <!-- STEP 5 -->
                       
                         <div class="step-pane d-none" id="step-5">
                            <h3 class="review-section-title mb-2">Review & Confirmation</h3>
                            <p class="text-muted">Please review all information before proceeding to payment</p>

                            <div class="review-box mb-4">

                                <!-- STEP 1 -->
                                <h5 class="fw-bold mb-2">
                                    Participant Details
                                    <button class="btn btn-link btn-sm edit-step-btn" data-step="1">✏️ Edit</button>
                                </h5>

                                <div><span class="review-label">Congress Name:</span> <span class="review-congress">—</span></div>
                                <div><span class="review-label">Name:</span> <span class="review-name">—</span></div>
                                <div><span class="review-label">Gender:</span> <span class="review-gender">—</span></div>
                                <div><span class="review-label">Date of Birth:</span> <span class="review-dob">—</span></div>
                                <div><span class="review-label">Nationality:</span> <span class="review-nationality">—</span></div>
                                <div><span class="review-label">Meal Option:</span> <span class="review-meal">—</span></div>
                                <div><span class="review-label">Dietary Requirements (Optional):</span> <span class="review-dietary">—</span></div>
                                <div class="review-divider"></div>

                                <!-- STEP 2 -->
                                <h5 class="fw-bold mb-2">
                                    Organization & Invoice Details
                                    <button class="btn btn-link btn-sm edit-step-btn" data-step="2">✏️ Edit</button>
                                </h5>

                                <div class="review-org-details">No organization details provided</div>

                                <div class="review-divider"></div>

                                <!-- STEP 3 -->
                                <h5 class="fw-bold mb-2">
                                    Registration Summary
                                    <button class="btn btn-link btn-sm edit-step-btn" data-step="3">✏️ Edit</button>
                                </h5>

                                <div class="review-row"><span>Registration</span> <strong class="review-reg">€0</strong></div>
                                <div class="review-row"><span>Dinner (Mandatory)</span> <strong class="review-dinner">€0</strong></div>
                                <div class="review-row"><span>Accommodation</span> <strong class="review-accommodation">€0</strong></div>
                                <div class="review-row"><span>Airport Transfers</span> <strong class="review-airport">€0</strong></div>

                                <div id="review-tours-list"></div>

                                <div class="review-divider"></div>

                                <!-- STEP 4 -->
                                <h5 class="fw-bold mb-2">
                                    Accompanying Persons
                                    <button class="btn btn-link btn-sm edit-step-btn" data-step="3">✏️ Edit</button>
                                </h5>

                                <div id="review-accompanying-list"></div>

                                <div class="review-divider"></div>
                                
                                <h5 class="fw-bold mb-2">
                                    Pre & Post Conference Bookings
                                    <button class="btn btn-link btn-sm edit-step-btn" data-step="4">✏️ Edit</button>
                                </h5>

                                <div id="review-prepost-list"></div>

                                <div class="review-divider"></div>

                                <!-- STEP 5 -->
                                <div class="review-row"><span>Sub Total</span> <strong class="review-subtotal">€0</strong></div>
                                <div class="review-row"><span>Administrative & Processing Fee (8%)</span> <strong class="review-adminfee">€0</strong></div>

                                <div class="review-divider"></div>

                                <div class="review-row">
                                    <span class="fw-bold">Total Amount</span>
                                    <strong class="review-grandtotal total-amount-text">€0</strong>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-prev prev-btn" data-prev="4">Back</button>
                                <button type="button" class="btn btn-primary" id="finalSubmitBtn">Proceed to Payment</button>
                            </div>

                        </div>
                            <input type="hidden" name="reg_price" class="summary-price-input">
                            <input type="hidden" name="accommodation_price" class="summary-acc-input">
                            <input type="hidden" name="dinner_price" class="summary-dinner-input">
                            <input type="hidden" name="tour_price" class="summary-tour-input">
                            <input type="hidden" name="accompanying_price" class="summary-accompany-input">
                            <input type="hidden" name="sub_total" class="summary-subtotal-input">
                            <input type="hidden" name="total_price" class="summary-total-input">
                    </form>
                </div>
            </div>
        </div>
        
  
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
                        <span>Registration Price</span>
                        <strong class="summary-price-txt">€0</strong>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Accommodation</span>
                        <strong class="summary-acctype-txt">—</strong>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Accommodation Price (2 Nights)</span>
                        <strong class="summary-accprice-txt">€0 </strong>
                    </li>
                     <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Dinner (Mandatory) (2 Nights)</span>
                        <strong class="summary-dinnertotal-txt">€150</strong>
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

                    <div id="accompanySummary"></div>

                    <div class="summary-section">
                        <strong>Pre & Post Conference Bookings</strong><br>
                        <div class="summary-accommodation"></div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Sub Total</span>
                        <strong class="summary-subtotal-txt">€0</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Administrative & Processing Fee (8%)</span>
                        <strong class="summary-adminfee-txt">€0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <strong class="summary-total-txt">€0</strong>
                    </div>
                </ul>

            </div>
        </div>
    </div>

</div>
<script>
    (function () {

   document.querySelectorAll('.edit-step-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();   // Stop form submission
        e.stopPropagation();  // Stop bubbling
        const s = Number(this.dataset.step);

        // Jump without refresh
        updateStepper(s);
         window.scrollTo({ top: 0, behavior: "smooth" });
    });
});


   const prepostOptions = document.querySelectorAll(".prepost-opt");
  const summaryBox = document.querySelector(".registration-summary"); // main container
 const summaryAccommodation = document.querySelector(".summary-accommodation"); // inside summary

function updatePrePostSummary() {
    let html = "";
    let total = 0;

    prepostOptions.forEach(opt => {
        if (opt.checked) {
            let label = opt.dataset.label;
            let price = parseInt(opt.dataset.price);

            html += `${label} (€${price})<br>`;
            total += price;
        }
    });

    summaryAccommodation.innerHTML = html ? html : "";
    updateSummary();
}

prepostOptions.forEach(opt => {
    opt.addEventListener("change", updatePrePostSummary);
});

    const totalSteps = 5;
    let current = 1;

    const circles = Array.from(document.querySelectorAll('.step-circle'));
    const lines = Array.from(document.querySelectorAll('.step-line'));
    const labels = Array.from(document.querySelectorAll('.step-label'));

    function clamp(n, min, max){ return Math.max(min, Math.min(max, n)); }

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
            if (idx < step) l.classList.add('active'); else l.classList.remove('active');
        });

        labels.forEach(lbl => {
            lbl.classList.remove('active');
            const forStep = Number(lbl.getAttribute('data-label-for'));
            if (forStep === step) lbl.classList.add('active');
        });

        for (let i = 1; i <= totalSteps; i++) {
            const pane = document.getElementById('step-' + i);
            if (!pane) continue;
            if (i === step) pane.classList.remove('d-none'); else pane.classList.add('d-none');
        }

        const summaryCard = document.getElementById('summaryCard');
        if (step >= 3) summaryCard.classList.remove('d-none'); else summaryCard.classList.add('d-none');

        updateSummary();
        updateAccommodationCategory();

        // ⭐ THIS IS THE KEY FIX
        if (step === 3) {
            updateAccommodationVisibility();
        }
    }

    // Stepper controls
    // document.addEventListener('click', function(e){
    //     if (e.target.matches('.next-btn') || e.target.closest('.next-btn')) {
    //         const btn = e.target.closest('.next-btn');
    //         const next = btn.getAttribute('data-next');
    //         current = next ? Number(next) : clamp(current + 1, 1, totalSteps);
    //         updateStepper(current);
    //     }

    //     if (e.target.matches('.prev-btn') || e.target.closest('.prev-btn')) {
    //         const btn = e.target.closest('.prev-btn');
    //         const prev = btn.getAttribute('data-prev');
    //         current = prev ? Number(prev) : clamp(current - 1, 1, totalSteps);
    //         updateStepper(current);
    //     }
    // });
    document.addEventListener('click', function (e) {

    /* ===============================
       NEXT BUTTON (WITH VALIDATION)
    =============================== */
    if (e.target.closest('.next-btn')) {

        const btn = e.target.closest('.next-btn');
        const currentStep = Number(btn.dataset.step || current);
        const stepContainer = document.getElementById(`step-${currentStep}`);

        // 🔒 Validate current step
        if (!validateSection(stepContainer)) {
            Swal.fire({
                icon: 'warning',
                title: 'Required Fields Missing',
                text: 'Please complete all required fields before continuing.',
                customClass: {
                    popup: 'swal-small'
                },
                confirmButtonColor: '#0d6efd'
            });
            return;
        }

        const next = btn.getAttribute('data-next');
            current = next ? Number(next) : clamp(current + 1, 1, totalSteps);
            updateStepper(current);
            return;
        }

        /* ===============================
        PREVIOUS BUTTON (NO VALIDATION)
        =============================== */
        if (e.target.closest('.prev-btn')) {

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
    document.querySelectorAll('input[name="registration_type"]').forEach(r => r.addEventListener('change', updateSummary));

    // --- Tours change ---
    document.querySelectorAll('#optional-add-ons input[type="checkbox"]').forEach(c => c.addEventListener('change', updateSummary));


const accCatFamily  = document.getElementById("accommodationType3");
const accCatShared  = document.getElementById("accommodationType1");
const accCatSingle  = document.getElementById("accommodationType2");
const accompanyToggle = document.getElementById('accompanyToggle');
// Helper → returns the parent .option-box
function getOptionBox(input) {
    return input.closest(".option-box");
}

function updateAccommodationCategory() {

    const boxFamily = getOptionBox(accCatFamily);
    const boxShared = getOptionBox(accCatShared);
    const boxSingle = getOptionBox(accCatSingle);

    if (accompanyToggle.checked) {

        // SHOW ONLY FAMILY
        boxFamily.style.display = "block";
        boxShared.style.display = "none";
        boxSingle.style.display = "none";

        // AUTO-SELECT FAMILY
        accCatFamily.checked = true;
        accCatShared.checked = false;
        accCatSingle.checked = false;

    } else {

        // SHOW ALLßßß
        boxFamily.style.display = "none";
        boxShared.style.display = "block";
        boxSingle.style.display = "block";

        // If none selected → default to Shared
        if (!accCatFamily.checked && !accCatShared.checked && !accCatSingle.checked) {
            accCatShared.checked = true;
        }
    }
}



const sharedDiv = document.getElementById('shared');
const singleDiv = document.getElementById('single');
const familyDiv = document.getElementById('family');

const accShared = document.getElementById('accommodationType1');
const accSingle = document.getElementById('accommodationType2');
const accFamily = document.getElementById('accommodationType3');



function updateAccommodationVisibility() {

    // CASE 1 — Accompanying Persons ON → FAMILY ONLY
    if (accompanyToggle.checked) {

        // Select Family accommodation
        accFamily.checked = true;

        // Hide shared and single
        accShared.checked = false;
        accSingle.checked = false;

        sharedDiv.style.display = 'none';
        singleDiv.style.display = 'none';

        // Show only family accommodation options
        familyDiv.style.display = 'block';

        // Auto-select first Family option
        const familyOptions = familyDiv.querySelectorAll('input[name="choose_accommodation_type"]');
        if (familyOptions.length > 0) {
            familyOptions.forEach((opt, idx) => opt.checked = idx === 0);
        }

        updateSummary();
        return;
    }

    // CASE 2 — Accompanying OFF → normal accommodation logic

    // Hide Family section and uncheck Family radio
    familyDiv.style.display = 'none';
    accFamily.checked = false;

    // accSingle.checked = true;

    // Show Shared or Single depending on radio selection
    sharedDiv.style.display = accShared.checked ? 'block' : 'none';
    singleDiv.style.display = accSingle.checked ? 'block' : 'none';

    // If nothing selected → default to Shared
    if (!accShared.checked && !accSingle.checked) {
        accShared.checked = true;
        sharedDiv.style.display = 'block';
        singleDiv.style.display = 'none';
    }

    // Auto-select option inside visible section
    let visibleOptions = [];

    if (accShared.checked) {
        visibleOptions = sharedDiv.querySelectorAll('input[name="choose_accommodation_type"]');
    } else if (accSingle.checked) {
        visibleOptions = singleDiv.querySelectorAll('input[name="choose_accommodation_type"]');
    }

    visibleOptions.forEach((opt, idx) => opt.checked = idx === 0);

    updateSummary();
}

// Listeners
accShared.addEventListener('change', updateAccommodationVisibility);
accSingle.addEventListener('change', updateAccommodationVisibility);
accFamily.addEventListener('change', updateAccommodationVisibility);

accompanyToggle.addEventListener("change", updateAccommodationVisibility);
accompanyToggle.addEventListener("change", updateAccommodationCategory);

// Accommodation type change
document.querySelectorAll('input[name="choose_accommodation_type"]').forEach(r => {
    r.addEventListener('change', updateSummary);
});

// Initial setup (STEP 3 first time)
sharedDiv.style.display = 'none';
singleDiv.style.display = 'none';
familyDiv.style.display = 'none';

updateStepper(current);

})();
let accompanyCount = 1;
const accompanyToggle = document.getElementById('accompanyToggle');
const accompanyContainer = document.getElementById('accompanyContainer');
const addAccompanyBtn = document.getElementById('addAccompanyBtn');



document.getElementById("accompanyToggle").addEventListener("change", function () {

    accompanyContainer.classList.toggle('d-none', !accompanyToggle.checked);

    const section = document.getElementById("accompanyContainer");
    const familyDiv = document.getElementById('family'); //
    const accFamily = document.getElementById('accommodationType3');

    toggleAccompanyRequired(this.checked);

    if (this.checked) {
        syncMainToursToFirstAccompany();
        section.style.display = "block";
         addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));
         document.querySelectorAll('.tour-check').forEach(chk => {
            chk.addEventListener('change', () => {
                addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));
            });
        });
        familyDiv.style.display = accFamily.checked ? 'block' : 'none';
        // Auto-select first visible family accommodation
        const familyOptions = familyDiv.querySelectorAll('input[name="choose_accommodation_type"]');
        familyOptions.forEach((opt, idx) => opt.checked = idx === 0);
        updateSummary();
    } else {
        section.style.display = "none";
        accompanyingPersons = []; // Reset persons
       
        familyDiv.style.display = 'none';
        addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));
        addAccompanyingPersonSummary([]);
         updateSummary();
    }

});


addAccompanyBtn.addEventListener('click', () => {

    // Count currently existing accompany cards
    let accompanyCount = document.querySelectorAll('.accompany-card').length;

    if (accompanyCount >= 3) return alert('Maximum 3 accompanying persons allowed.');

    const newIndex = accompanyCount + 1;

    const newPerson = document.createElement('div');
    newPerson.classList.add('card', 'p-3', 'mb-3', 'accompany-card');
    newPerson.style.borderRadius = '10px';
    newPerson.style.background = '#f8fbff';

    newPerson.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Accompanying Person ${newIndex} Details</h6>
            <button type="button" class="btn btn-sm btn-danger removeAccompanyBtn">Remove</button>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6"><input type="text" name="accompany_first_name_${newIndex}" class="form-control" placeholder="First Name"></div>
            <div class="col-md-6"><input type="text" name="accompany_last_name_${newIndex}" class="form-control" placeholder="Last Name"></div>
            <div class="col-md-6">
                <select name="accompany_gender_${newIndex}" class="form-select">
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col-md-6"><input type="date" name="accompany_dob_${newIndex}" class="form-control"></div>
            <div class="col-md-6">
                <select name="accompany_nationality_${newIndex}" class="form-select">
                    <option value="">Select Nationality</option>
                    <option>India</option>
                    <option>United Kingdom</option>
                    <option>United States</option>
                </select>
            </div>
            <div class="col-md-6">
                <select name="accompany_meal_${newIndex}" class="form-select">
                    <option value="">Meal Preference</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Vegan">Vegan</option>
                    <option value="Fish">Fish</option>
                    <option value="Chicken">Chicken</option>
                    <option value="Red Meat">Red Meat</option>
                </select>
            </div>
            <div class="col-12">
                <textarea name="accompany_dietary_${newIndex}" class="form-control" rows="2" placeholder="Dietary Requirements (Optional)"></textarea>
            </div>
        </div>

        <div class="option-box d-flex justify-content-between align-items-center mb-3 pe-none">
            <div class="radio-wrap">
                <input type="checkbox" name="accompany_dinner_${newIndex}" class="accompany-dinner" checked readonly>
                <label>Dinner (Mandatory)</label>
            </div>
            <span class="price-text">€75/night</span>
        </div>

        <h6 class="fw-bold mb-2 text-dark">Optional Add-ons</h6>

        <div class="option-box d-flex justify-content-between align-items-center mb-2">
            <div class="radio-wrap">
                <input type="checkbox" class="tour-check" name="accompany_tour1_${newIndex}" value="Helsinki" data-price="75">
                <label>Sightseeing Tour - Helsinki</label>
            </div>
            <span class="price-text">€75</span>
        </div>

        <div class="option-box d-flex justify-content-between align-items-center">
            <div class="radio-wrap">
                <input type="checkbox" class="tour-check" name="accompany_tour2_${newIndex}" value="Stockholm" data-price="75">
                <label>Sightseeing Tour - Stockholm</label>
            </div>
            <span class="price-text">€75</span>
        </div>
    `;

    addAccompanyBtn.before(newPerson);

    // Remove handler
    newPerson.querySelector('.removeAccompanyBtn').addEventListener('click', () => {
        newPerson.remove();
        updateAccompanyLabels();
         addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));
    });
    addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));

    newPerson.querySelectorAll('.tour-check').forEach(chk => {
        chk.addEventListener('change', () => {
            addAccompanyingPersonSummary(document.querySelectorAll('.accompany-card'));
        });
   });
});

// Re-index when removed
function updateAccompanyLabels() {
    const persons = document.querySelectorAll('.accompany-card');
    let index = 1;

    persons.forEach(card => {
        card.querySelector('.fw-semibold').textContent = `Accompanying Person ${index} Details`;

        // Update input names
        card.querySelectorAll('input, select, textarea').forEach(input => {
            input.name = input.name.replace(/[0-9]+$/, index);
        });

        index++;
    });
}

function addAccompanyingPersonSummary(persons){

    const registration =500;
    const container = document.getElementById("accompanySummary");
    container.innerHTML = ""; 

    if (persons.length > 0) {
        container.innerHTML += `<h6>Accompanying Persons (${persons.length})</h6>`;
    }

    persons.forEach((p, index) => {
         const dinnerPrice = getPersonDinnerPrice(p);
        const nights = parseInt(2) || 0;
        let dinnerTotal = dinnerPrice * nights;

         // Calculate Tour Total
        let tourTotal = 0;
        const tourChecks = p.querySelectorAll(".tour-check");
        tourChecks.forEach(tourChk => {
            if (tourChk.checked) {
                tourTotal += Number(tourChk.getAttribute("data-price")) || 0;
            }
        });

        //const tourPrice = p.tours ? parseFloat(p.tours) : 0;  // from checkbox
        let subtotal = registration + dinnerTotal + tourTotal;

        container.innerHTML += `
            <div class="mb-2 pb-2 border-bottom">
                Person ${index + 1} Registration: €${registration}<br>
                Dinner: €${dinnerPrice}/night × ${nights} = €${dinnerTotal}<br>
                Tours: €${tourTotal}<br>
                Subtotal: €${subtotal}
            </div>
        `;
    });
    updateSummary();
}

function getPersonDinnerPrice(card) {
    const priceText = card.querySelector(".price-text").innerText; // "€75/night"
    return parseFloat(priceText.replace(/[^0-9.]/g, "")); // returns 75
}

function updateTourPrice(index, checkbox) {
    persons[index].tours = checkbox.checked ? Number(checkbox.value) : 0;
    addAccompanyingPersonSummary(persons);
}

function updateSummary() {

    /* ----------------------------------------
       1) MAIN REGISTRATION
    -----------------------------------------*/
    const selectedReg = document.querySelector('input[name="registration_type"]:checked');
    let regName = '—';
    let regPrice = 0;

    if (selectedReg) {
        const box = selectedReg.closest('.option-box');
        regName = box.querySelector('label').innerText;
        regPrice = parseFloat(box.querySelector('.price-text').innerText.replace('€','')) || 0;
    }

    document.querySelector('.summary-regtype-txt').innerText = regName;
    document.querySelector('.summary-price-txt').innerText = `€${regPrice}`;


    /* ----------------------------------------
       2) ACCOMMODATION (Main Part of Step 3)
    -----------------------------------------*/
    const selectedAcc = document.querySelector('input[name="choose_accommodation_type"]:checked');
    let accName = '—';
    let accPrice = 0;

    if (selectedAcc) {
        const box = selectedAcc.closest('.option-box');
        accName = box.querySelector('label').innerText;
        accPrice = parseFloat(box.querySelector('.price-text').innerText.replace('€','')) || 0;
    }

    document.querySelector('.summary-acctype-txt').innerText = accName;
    //document.querySelector('.summary-accprice-txt').innerText = `€${accPrice}`;
     const quantity = 2;
    accPrice=accPrice * quantity
    document.querySelector('.summary-accprice-txt').innerText = `€${accPrice}`;


    /* ----------------------------------------
       3) OPTIONAL TOURS
    -----------------------------------------*/
    let tourTotal = 0;
    let tourDetailsHTML = "";

    document.querySelectorAll('#optional-add-ons input[type="checkbox"]').forEach(chk => {
        if (chk.checked) {
            const price = parseFloat(chk.closest('.option-box').querySelector('.price-text').innerText.replace('€','')) || 0;
            const label = chk.labels[0].innerText;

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
   




    /* ----------------------------------------
       4) ACCOMPANYING PERSONS
       (Reading subtotal from HTML lines)
    -----------------------------------------*/
    let accompanyTotal = 0;

    document.querySelectorAll('#accompanySummary div').forEach(div => {
        const match = div.innerHTML.match(/Subtotal:\s*€(\d+)/);
        if (match) accompanyTotal += parseFloat(match[1]);
    });



    /* ----------------------------------------
       5) PRE+POST Conference — Dinner
    -----------------------------------------*/
    let dinnerTotal = 0;

    const dinnerToggle = document.getElementById("dinnerToggle");
    const dinnerNights = parseInt(document.getElementById("dinnerNights")?.value || 0);

    if (dinnerToggle && dinnerToggle.checked) {
        dinnerTotal = 75 * dinnerNights;
    }



    /* ----------------------------------------
       6) PRE+POST — Hotel Before / After
    -----------------------------------------*/
    let prepostHotelTotal = 0;

    const hotelBefore = document.getElementById("hotelBefore");
    const hotelAfter  = document.getElementById("hotelAfter");

    if (hotelBefore && hotelBefore.checked) {
        prepostHotelTotal += parseFloat(hotelBefore.dataset.price || 0);
    }
    if (hotelAfter && hotelAfter.checked) {
        prepostHotelTotal += parseFloat(hotelAfter.dataset.price || 0);
    }



    /* ----------------------------------------
       7) PRE+POST — Airport Transfers
    -----------------------------------------*/
    let transferTotal = 0;

    const airportToHotel = document.getElementById("airportToHotel");
    const hotelToAirport = document.getElementById("hotelToAirport");

    if (airportToHotel && airportToHotel.checked) {
        transferTotal += parseFloat(airportToHotel.dataset.price || 0);
    }
    if (hotelToAirport && hotelToAirport.checked) {
        transferTotal += parseFloat(hotelToAirport.dataset.price || 0);
    }

    dinner=parseFloat(document.querySelector('.summary-dinnertotal-txt')?.innerText.replace('€','') || 0);

    /* ----------------------------------------
       8) FINAL TOTALS
    -----------------------------------------*/
    const subTotal =
        regPrice +
        accPrice +
        tourTotal +
        accompanyTotal +
        dinner+
        dinnerTotal +
        prepostHotelTotal +
        transferTotal;

        // Set values into hidden inputs
        $('.summary-price-input').val(regPrice);
        $('.summary-acc-input').val(accPrice);
        $('.summary-dinner-input').val(dinner);
        $('.summary-tour-input').val(tourTotal);
        $('.summary-subtotal-input').val(subTotal);
        $('.summary-accompany-input').val(accompanyTotal + dinnerTotal );

         console.table([
  ['regPrice', regPrice, typeof regPrice],
  ['accPrice', accPrice, typeof accPrice],
  ['tourTotal', tourTotal, typeof tourTotal],
  ['accompanyTotal', accompanyTotal, typeof accompanyTotal],
  ['dinner', dinner, typeof dinner],
  ['dinnerTotal', dinnerTotal, typeof dinnerTotal],
  ['prepostHotelTotal', prepostHotelTotal, typeof prepostHotelTotal],
  ['transferTotal', transferTotal, typeof transferTotal]
]);



        // If total price is same as subtotal (or add tax/fee if needed)
      
    document.querySelector('.summary-subtotal-txt').innerText = `€${subTotal}`;

    const adminFee = (subTotal * 0.08).toFixed(2);
    document.querySelector('.summary-adminfee-txt').innerText = `€${adminFee}`;

    const grandTotal = (subTotal + parseFloat(adminFee)).toFixed(2);
       $('.summary-total-input').val(grandTotal); 
    document.querySelector('.summary-total-txt').innerText = `€${grandTotal}`;
}

document.querySelectorAll('.btn-next').forEach(btn => {
    btn.addEventListener('click', function() {

        updateSummary();            
        updateReviewPage();         // NEW

    });
});

function updateReviewPage() {

    // STEP 1 – Participant
    // STEP 1 – Participant (SAFE VERSION)
    const firstnameField   = document.querySelector('input[name="first_name"]');
    const lastnameField    = document.querySelector('input[name="last_name"]');
    const genderField      = document.querySelector('select[name="gender"]');
    const dobField         = document.querySelector('input[name="dob"]');
    const nationalityField = document.querySelector('select[name="nationality"]');
    const mealField        = document.querySelector('select[name="meal_option"]');
    //const mealField        = document.querySelector('.review-meal').innerText = mealField?.value || '—';
    

    // FULL NAME
    const fullName =
        (firstnameField?.value || '') + ' ' + (lastnameField?.value || '');

    document.querySelector('.review-name').innerText = fullName.trim() || '—';
    document.querySelector('.review-gender').innerText = genderField?.value || '—';
    document.querySelector('.review-dob').innerText = dobField?.value || '—';
    document.querySelector('.review-nationality').innerText = nationalityField?.value || '—';
    document.querySelector('.review-meal').innerText = mealField?.value || '—';
    
    // Congress Name
    const eventSelect = document.querySelector('select[name="event_id"]');
    document.querySelector('.review-congress').innerText =
        eventSelect?.selectedOptions[0]?.text || '—';

    // Dietary Requirements
    const dietaryField = document.querySelector('textarea[name="dietary"]');
    document.querySelector('.review-dietary').innerText =
        dietaryField?.value.trim() || '—';

    // STEP 2 – Organization & Invoice Details
    const orgName      = document.querySelector('input[name="organization"]')?.value.trim() || '';
    const orgDept      = document.querySelector('input[name="department"]')?.value.trim() || '';
    const orgDesig     = document.querySelector('input[name="designation"]')?.value.trim() || '';
    const orgVAT       = document.querySelector('input[name="vat"]')?.value.trim() || '';
    const orgNotes     = document.querySelector('textarea[name="invoice_notes"]')?.value.trim() || '';

    let orgHTML = "";

    // Add fields ONLY if they have a value
    if (orgName)  orgHTML += `<div><span class="review-label">Organization:</span> ${orgName}</div>`;
    if (orgDept)  orgHTML += `<div><span class="review-label">Department:</span> ${orgDept}</div>`;
    if (orgDesig) orgHTML += `<div><span class="review-label">Position:</span> ${orgDesig}</div>`;
    if (orgVAT)   orgHTML += `<div><span class="review-label">VAT Number:</span> ${orgVAT}</div>`;
    if (orgNotes) orgHTML += `<div><span class="review-label">Invoice Notes:</span> ${orgNotes}</div>`;

    // If ALL empty → show default message
    if (orgHTML === "") {
        orgHTML = `<div>No organization details provided</div>`;
    }

    document.querySelector('.review-org-details').innerHTML = orgHTML;


    // STEP 3 – Registration
    document.querySelector('.review-reg').innerText = document.querySelector('.summary-price-txt').innerText;
    document.querySelector('.review-dinner').innerText = document.querySelector('.summary-dinnertotal-txt')?.innerText || '€0';
    document.querySelector('.review-accommodation').innerText = document.querySelector('.summary-accprice-txt').innerText;
    document.querySelector('.review-airport').innerText = document.querySelector('.summary-airporttotal-txt')?.innerText || '€0';

    // Tours list
    document.getElementById('review-tours-list').innerHTML =
        document.querySelector('.summary-tours-list').innerHTML;

    // STEP 4 – Accompanying Persons
    document.getElementById('review-accompanying-list').innerHTML =
        document.getElementById('accompanySummary').innerHTML;

    // STEP 5 – Totals
    document.querySelector('.review-subtotal').innerText = document.querySelector('.summary-subtotal-txt').innerText;
    document.querySelector('.review-adminfee').innerText = document.querySelector('.summary-adminfee-txt').innerText;
    document.querySelector('.review-grandtotal').innerText = document.querySelector('.summary-total-txt').innerText;

        /* ===============================
    PRE & POST BOOKINGS (STEP 4)
    =============================== */

    let prepostHTML = "";

    // Hotel Before
    const hotelBefore = document.getElementById("nightBefore");
    if (hotelBefore?.checked) {
        prepostHTML += `
            <div class="review-row">
                <span>Hotel Before</span>
                <strong>€${hotelBefore.dataset.price}</strong>
            </div>
        `;
    }

    // Hotel After
    const hotelAfter = document.getElementById("nightAfter");
    if (hotelAfter?.checked) {
        prepostHTML += `
            <div class="review-row">
                <span>Hotel After</span>
                <strong>€${hotelAfter.dataset.price}</strong>
            </div>
        `;
    }

    // Airport → Hotel
    const airportToHotel = document.getElementById("airportToHotel");
    if (airportToHotel?.checked) {
        prepostHTML += `
            <div class="review-row">
                <span>Airport to Hotel</span>
                <strong>€${airportToHotel.dataset.price}</strong>
            </div>
        `;
    }

    // Hotel → Airport
    const hotelToAirport = document.getElementById("hotelToAirport");
    if (hotelToAirport?.checked) {
        prepostHTML += `
            <div class="review-row">
                <span>Hotel to Airport</span>
                <strong>€${hotelToAirport.dataset.price}</strong>
            </div>
        `;
    }

    // If none selected
    if (prepostHTML === "") {
        prepostHTML = `<div class="text-muted">No pre/post bookings selected</div>`;
    }

    document.getElementById("review-prepost-list").innerHTML = prepostHTML;
}

document.getElementById('finalSubmitBtn').addEventListener('click', function () {

    const form = document.getElementById('registrationForm');
    if (!validateSection(form)) {
        Swal.fire({
            icon: 'error',
            title: 'Form Incomplete',
            text: 'Please complete all required fields before submitting.',
            customClass: {
                popup: 'swal-small'
            }
        });
        return;
    }
    const loader = document.getElementById('pageLoader');

    const formData = new FormData(form);

    loader.classList.remove('d-none');

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        // ✅ SUCCESS → redirect to invoice
        if (res.success) {
            window.location.href = res.invoice_url;
            return;
        }

        loader.classList.add('d-none');

        // ✅ ALREADY REGISTERED CASE
        if (res.type === 'already_registered') {
            Swal.fire({
                icon: 'warning',
                title: 'Already Registered',
                html: `
                    <p>You have already registered for this event.</p>
                    <p><strong>Registration Number:</strong><br>
                    <span class="badge bg-primary fs-6">${res.registernumber}</span></p>
                `,
                showCancelButton: true,
                confirmButtonText: 'Go to Manage Invoices',
                cancelButtonText: 'Close',
                confirmButtonColor: '#0d6efd',
                customClass: {
                    popup: 'swal-small'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = res.redirect_url;
                }
            });
            return;
        }

        // ❌ OTHER ERRORS
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: res.message || 'Something went wrong'
        });

    })
    .catch(err => {
        loader.classList.add('d-none');
        console.error(err);

        Swal.fire({
            icon: 'error',
            title: 'Server Error',
            text: 'Please try again later.'
        });
    });
});

function validateSection(container) {

    let valid = true;
    let firstError = null;

    container.querySelectorAll('[data-required="1"]').forEach(field => {

        field.classList.remove('is-invalid');

        // Checkbox / Radio
        if (field.type === 'checkbox' || field.type === 'radio') {
            const group = container.querySelectorAll(`input[name="${field.name}"]:checked`);
            if (group.length === 0) {
                valid = false;
                field.classList.add('is-invalid');
                firstError ??= field;
            }
            return;
        }

        // Normal input/select/textarea
        if (!field.value || field.value.trim() === '') {
            valid = false;
            field.classList.add('is-invalid');
            firstError ??= field;
        }
    });

    if (!valid && firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    return valid;
}


function syncMainToursToFirstAccompany() {

    // Main participant tours
    const mainTours = document.querySelectorAll(
        '#optional-add-ons .tour-check:checked'
    );

    // Accompanying Person 1 checkboxes
    const acc1Helsinki = document.querySelector(
        'input[name="accompany_tour1_1"]'
    );
    const acc1Stockholm = document.querySelector(
        'input[name="accompany_tour2_1"]'
    );

    if (!acc1Helsinki || !acc1Stockholm) return;

    // Reset first
    acc1Helsinki.checked = false;
    acc1Stockholm.checked = false;

    // Copy selections
    mainTours.forEach(tour => {

        if (tour.value.includes("Helsinki")) {
            acc1Helsinki.checked = true;
        }

        if (tour.value.includes("Stockholm")) {
            acc1Stockholm.checked = true;
        }
    });
}


function toggleAccompanyRequired(isRequired) {

    document.querySelectorAll('#accompanyContainer input, #accompanyContainer select, #accompanyContainer textarea')
        .forEach(field => {

            // Skip dinner & optional tours
            if (
                field.type === "checkbox" ||
                field.name?.includes("tour") ||
                field.name?.includes("dinner")
            ) return;

            if (isRequired) {
                field.setAttribute("data-required", "1");
            } else {
                field.removeAttribute("data-required");
                field.classList.remove("is-invalid");
            }
        });
}


</script>
@endsection
