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

    
    /* .btn-next {
        background: #143f60;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 8px 18px;
    } */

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

    /* Registration Type List */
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

/* ACTIVE STATE like your UI */
.reg-row input[type="radio"]:checked + .reg-box {
    border-color: #143f60;
    background: #eef6fb;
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

                        <!-- STEP 2 -->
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

                        <!-- STEP 3 -->
                        <div class="step-pane d-none" id="step-3">
                            <h3 class="mb-3" style="color:#143f60;">Conference Bookings</h3>



                            <div class="row g-3">
                                <div class="registration-type-wrapper">
                                  <label class="form-label fw-semibold mb-2">Registration Type</label>
                                <!-- Academic Participant -->
                                <label class="reg-row">
                                    <input type="radio" name="reg_type" value="academic" data-price="950"
                                    class="reg-radio summary-regtype">
                                    <div class="reg-box">
                                        <span>Academic Participant</span>
                                        <strong>€950</strong>
                                    </div>
                                </label>

                                <!-- IAAM Member -->
                                <label class="reg-row">
                                <input type="radio" name="reg_type" value="member" data-price="850"
                                class="reg-radio summary-regtype">
                                <div class="reg-box">
                                <span>IAAM Member</span>
                                <strong>€850</strong>
                                </div>
                                </label>

                                <!-- Student Participant -->
                                <label class="reg-row">
                                <input type="radio" name="reg_type" value="student" data-price="750"
                                class="reg-radio summary-regtype">
                                <div class="reg-box">
                                <span>Student Participant</span>
                                <strong>€750</strong>
                                </div>
                                </label>

                                <!-- Company Participant -->
                                <label class="reg-row">
                                <input type="radio" name="reg_type" value="company" data-price="1100"
                                class="reg-radio summary-regtype">
                                <div class="reg-box">
                                <span>Company Participant</span>
                                <strong>€1100</strong>
                                </div>
                                </label>

                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Registration Type</label>
                                    <select class="form-select summary-regtype" name="reg_type">
                                        <option value="">Select type</option>
                                        <option value="standard">Standard</option>
                                        <option value="student">Student</option>
                                        <option value="speaker">Speaker</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Price</label>
                                    <input class="form-control summary-price" name="price" type="number" placeholder="0">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Any special requests</label>
                                    <textarea class="form-control summary-special" name="special_requests" rows="2" placeholder="If you require anything special during the conference"></textarea>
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
                                    <input class="form-control summary-accprice" name="accommodation_price" type="number" placeholder="0">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Extra notes</label>
                                    <textarea class="form-control summary-acccmt" name="accommodation_notes" rows="2" placeholder="Any notes regarding accommodation"></textarea>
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

                            <p class="text-muted">Please review your details below and click Submit to finalize your registration.</p>

                            <!-- small summary in main column as well -->
                            <div class="card p-3 mb-3" style="border-radius:10px; background:#f8fbff;">
                                <div><strong>Participant:</strong> <span class="summary-inline-name">—</span></div>
                                <div><strong>Registration:</strong> <span class="summary-inline-regtype">—</span></div>
                                <div><strong>Accommodation:</strong> <span class="summary-inline-acctype">—</span></div>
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

        <!-- RIGHT SUMMARY -->
        <div class="col-lg-4">
            <div id="summaryCard" class="card shadow-sm d-none" style="position:sticky; top:24px; border-radius:12px;">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Summary</h5>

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
                            <span>Registration</span>
                            <strong class="summary-regtype-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Price</span>
                            <strong class="summary-price-txt">0</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Accommodation</span>
                            <strong class="summary-acctype-txt">—</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                            <span class="fw-semibold">Total</span>
                            <strong class="summary-total-txt fw-semibold">0</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        const totalSteps = 5;
        let current = 1;

        // selectors
        const circles = Array.from(document.querySelectorAll('.step-circle'));
        const lines = Array.from(document.querySelectorAll('.step-line'));
        const labels = Array.from(document.querySelectorAll('.step-label'));

        function clamp(n, min, max){ return Math.max(min, Math.min(max, n)); }

        function updateStepper(step) {
            step = clamp(step, 1, totalSteps);
            // update circles: completed / active / default
            circles.forEach(c => {
                const s = Number(c.getAttribute('data-step'));
                c.classList.remove('active','completed');
                if (s < step) c.classList.add('completed');
                else if (s === step) c.classList.add('active');
            });

            // update lines
            lines.forEach(l => {
                const idx = Number(l.getAttribute('data-line'));
                if (idx < step) l.classList.add('active'); else l.classList.remove('active');
            });

            // label colors
            labels.forEach(lbl => {
                lbl.classList.remove('active');
                const forStep = Number(lbl.getAttribute('data-label-for'));
                if (forStep === step) lbl.classList.add('active');
            });

            // show/hide panes
            for(let i=1;i<=totalSteps;i++){
                const pane = document.getElementById('step-'+i);
                if (!pane) continue;
                if (i === step) pane.classList.remove('d-none'); else pane.classList.add('d-none');
            }

            // summary card visible for steps 3,4,5
            const summaryCard = document.getElementById('summaryCard');
            if (step >= 3) summaryCard.classList.remove('d-none'); else summaryCard.classList.add('d-none');

            // update inline summary in step 5
            document.querySelectorAll('.summary-inline-name').forEach(el => el.innerText = composeName());
            document.querySelectorAll('.summary-inline-regtype').forEach(el => el.innerText = (document.querySelector('.summary-regtype')?.value || '—'));
            document.querySelectorAll('.summary-inline-acctype').forEach(el => el.innerText = (document.querySelector('.summary-acctype')?.value || '—'));
            document.querySelectorAll('.summary-inline-total').forEach(el => el.innerText = formatMoney(getTotal()));
        }

        function formatMoney(v){
            if (v === null || v === undefined || isNaN(v)) return '0';
            return Number(v).toLocaleString(undefined, {minimumFractionDigits:0, maximumFractionDigits:2});
        }

        function getTotal(){
            const price = parseFloat(document.querySelector('.summary-price')?.value) || 0;
            const acc = parseFloat(document.querySelector('.summary-accprice')?.value) || 0;
            return price + acc;
        }

        function composeName(){
            const fn = (document.querySelector('.summary-first')?.value || '').trim();
            const ln = (document.querySelector('.summary-last')?.value || '').trim();
            return (fn || ln) ? (fn + ' ' + ln).trim() : '—';
        }

        // initial render
        updateStepper(current);
        updateSummary();

        // Next / Prev handlers (delegated)
        document.addEventListener('click', function(e){
            if (e.target.matches('.next-btn') || e.target.closest('.next-btn')) {
                const btn = e.target.closest('.next-btn');
                const next = btn.getAttribute('data-next');
                if (next) {
                    current = Number(next);
                } else {
                    current = clamp(current+1, 1, totalSteps);
                }
                updateStepper(current);
                updateSummary();
            }

            if (e.target.matches('.prev-btn') || e.target.closest('.prev-btn')) {
                const btn = e.target.closest('.prev-btn');
                const prev = btn.getAttribute('data-prev');
                if (prev) current = Number(prev);
                else current = clamp(current-1, 1, totalSteps);
                updateStepper(current);
                updateSummary();
            }
        });

        // allow clicking circles to jump (optional)
        circles.forEach(c => {
            c.addEventListener('click', () => {
                const s = Number(c.getAttribute('data-step'));
                current = s;
                updateStepper(current);
            });
        });

        // update summary fields live
        const watched = Array.from(document.querySelectorAll('.summary-event, .summary-first, .summary-last, .summary-gender, .summary-org, .summary-price, .summary-acctype, .summary-accprice, .summary-meal'));
        watched.forEach(w => w.addEventListener('input', updateSummary));
        watched.forEach(w => w.addEventListener('change', updateSummary));

        function updateSummary(){
            document.querySelectorAll('.summary-event-txt').forEach(el => el.innerText = (document.querySelector('.summary-event')?.value || '—'));
            document.querySelectorAll('.summary-name-txt').forEach(el => el.innerText = composeName());
            document.querySelectorAll('.summary-gender-txt').forEach(el => el.innerText = (document.querySelector('.summary-gender')?.value || '—'));
            document.querySelectorAll('.summary-org-txt').forEach(el => el.innerText = (document.querySelector('.summary-org')?.value || '—'));
            const price = parseFloat(document.querySelector('.summary-price')?.value) || 0;
            document.querySelectorAll('.summary-price-txt').forEach(el => el.innerText = formatMoney(price));
            document.querySelectorAll('.summary-regtype-txt').forEach(el => el.innerText = (document.querySelector('.summary-regtype')?.value || '—'));
            document.querySelectorAll('.summary-acctype-txt').forEach(el => el.innerText = (document.querySelector('.summary-acctype')?.value || '—'));
            const acc = parseFloat(document.querySelector('.summary-accprice')?.value) || 0;
            const total = price + acc;
            document.querySelectorAll('.summary-total-txt').forEach(el => el.innerText = formatMoney(total));
            // inline summary for step 5
            document.querySelectorAll('.summary-inline-name').forEach(el => el.innerText = composeName());
            document.querySelectorAll('.summary-inline-total').forEach(el => el.innerText = formatMoney(total));
        }

        // keep stepper and summary synchronized when page first loads
        updateStepper(current);

        // prevent form submission default for testing (remove in production)
        // document.getElementById('regForm').addEventListener('submit', function(e){
        //     e.preventDefault();
        //     alert('Form submitted (demo)'); // remove or replace with real submit
        // });

    })();
</script>

@endsection


@extends('layouts.afterlogin')

@section('content')
<style>
    /* Step Circle */
    .step-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e0e0e0;
        color: #555;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 18px;
        margin: auto;
        transition: 0.3s ease-in-out;
    }
    .step-circle.active {
        background: #0d6efd;
        color: #fff;
        transform: scale(1.08);
    }
    .step-circle.completed {
        background: #0d6efd;
        color: #fff;
    }

    /* Step Line */
    .step-line {
        width: 80px;
        height: 4px;
        background: #cfcfcf;
        margin-top: 22px;
        transition: background 0.3s ease;
    }
    .step-line.active {
        background: #0d6efd;
    }

    /* Step Content */
    .step-content { display: none; }
    .step-content.active { display: block; }

    /* Right Side Summary Panel */
    .summary-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
</style>
<div class="container py-5">

    <h4 class="text-center fw-semibold mb-1">IAAM Conference Registration</h4>
    <p class="text-center text-muted mb-4">Complete your registration in 5 simple steps</p>


    <!-- ===========================
            STEPPER
    ============================ -->
    <div class="d-flex justify-content-center gap-3 mb-4">

        <div class="text-center">
            <div class="step-circle" data-step="1">1</div>
            <small class="text-muted d-block mt-1">Personal<br>Information</small>
        </div>

        <div class="step-line" data-line="1"></div>

        <div class="text-center">
            <div class="step-circle" data-step="2">2</div>
            <small class="text-muted d-block mt-1">Organization</small>
        </div>

        <div class="step-line" data-line="2"></div>

        <div class="text-center">
            <div class="step-circle" data-step="3">3</div>
            <small class="text-muted d-block mt-1">Congress<br>Registration</small>
        </div>

        <div class="step-line" data-line="3"></div>

        <div class="text-center">
            <div class="step-circle" data-step="4">4</div>
            <small class="text-muted d-block mt-1">Accommodation</small>
        </div>

        <div class="step-line" data-line="4"></div>

        <div class="text-center">
            <div class="step-circle" data-step="5">5</div>
            <small class="text-muted d-block mt-1">Review & Payment</small>
        </div>

    </div>



    <!-- ===============================
             CARD + FORM + SUMMARY
     =============================== -->
    <div class="row">

        <!-- LEFT FORM -->
        <div class="col-lg-8">
            <div class="card shadow-sm" style="border-radius:10px;">
                <div class="card-body p-4">

                    <form method="POST" action="{{ route('user.congress.store') }}" id="regForm">
                        @csrf


                        <!-- STEP 1 -->
                        <div class="step" id="step1">
                            <h5 class="fw-semibold mb-3">Personal Information</h5>

                            <div class="mb-3">
                                <label class="form-label">Name of the Congress/Event</label>
                                <input type="text" name="event_name" placeholder="e.g., IAAM Annual Conference 2025" class="form-control summary-event">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control summary-first">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control summary-last">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select summary-gender">
                                        <option disabled selected>Select gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control summary-dob">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nationality</label>
                                    <input type="text" name="nationality" class="form-control summary-nationality" placeholder="Select nationality">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meal Option</label>
                                    <select name="meal_option" class="form-select summary-meal">
                                        <option disabled selected>Select meal preference</option>
                                        <option>Veg</option>
                                        <option>Non-Veg</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dietary Requirements (Optional)</label>
                                <textarea class="form-control summary-dietary" rows="2"></textarea>
                            </div>

                            <button type="button" class="btn btn-primary float-end next-btn mt-3">Next</button>
                        </div>




                        <!-- STEP 2 -->
                        <div class="step d-none" id="step2">
                            <h5 class="fw-semibold mb-3">Organization Details</h5>

                            <div class="mb-3">
                                <label class="form-label">Organization</label>
                                <input type="text" name="organization" class="form-control summary-org">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control summary-designation">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-btn">Previous</button>
                                <button type="button" class="btn btn-primary next-btn">Next</button>
                            </div>
                        </div>



                        <!-- STEP 3 -->
                        <div class="step d-none" id="step3">
                            <h5 class="fw-semibold mb-3">Congress Registration</h5>

                            <div class="mb-3">
                                <label class="form-label">Registration Type</label>
                                <select name="reg_type" class="form-select summary-regtype">
                                    <option disabled selected>Select type</option>
                                    <option>Standard</option>
                                    <option>Student</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" class="form-control summary-price">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-btn">Previous</button>
                                <button type="button" class="btn btn-primary next-btn">Next</button>
                            </div>
                        </div>



                        <!-- STEP 4 -->
                        <div class="step d-none" id="step4">
                            <h5 class="fw-semibold mb-3">Accommodation</h5>

                            <div class="mb-3">
                                <label class="form-label">Accommodation Type</label>
                                <select name="accommodation_type" class="form-select summary-acctype">
                                    <option disabled selected>Select type</option>
                                    <option>None</option>
                                    <option>Single Room</option>
                                    <option>Double Room</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Accommodation Price</label>
                                <input type="number" name="accommodation_price" class="form-control summary-accprice">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-btn">Previous</button>
                                <button type="button" class="btn btn-primary next-btn">Next</button>
                            </div>
                        </div>



                        <!-- STEP 5 -->
                        <div class="step d-none" id="step5">
                            <h5 class="fw-semibold mb-3">Review & Payment</h5>

                            <p class="text-muted">Please review your details and click submit.</p>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary prev-btn">Previous</button>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>



        <!-- RIGHT SUMMARY CARD -->
        <div class="col-lg-4">
            <div id="summaryCard" class="card shadow-sm p-3 d-none" style="border-radius:10px; position: sticky; top: 20px;">
                <h5 class="fw-semibold mb-3">Summary</h5>

                <ul class="list-group small">

                    <li class="list-group-item">
                        <strong>Event:</strong>
                        <span class="float-end summary-event-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Name:</strong>
                        <span class="float-end summary-name-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Gender:</strong>
                        <span class="float-end summary-gender-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Organization:</strong>
                        <span class="float-end summary-org-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Registration:</strong>
                        <span class="float-end summary-regtype-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Price:</strong>
                        <span class="float-end summary-price-txt">—</span>
                    </li>

                    <li class="list-group-item">
                        <strong>Accommodation:</strong>
                        <span class="float-end summary-acctype-txt">—</span>
                    </li>

                    <li class="list-group-item bg-light">
                        <strong>Total Amount:</strong>
                        <span class="float-end summary-total-txt fw-semibold">—</span>
                    </li>

                </ul>

            </div>
        </div>

    </div>




</div>


<!-- ================================
            SCRIPT
================================ -->
<script>
let currentStep = 1;

function showStep(step) {
    
    document.querySelectorAll('.step').forEach(s => s.classList.add('d-none'));
    document.querySelector(`#step${step}`).classList.remove('d-none');

    let circles = document.querySelectorAll('.step-circle');
    let lines = document.querySelectorAll('.step-line');

    circles.forEach((circle, index) => {
        let s = index + 1;
        if (s < step) {
            circle.classList.add('completed');
            circle.classList.remove('active');
        } else if (s === step) {
            circle.classList.add('active');
            circle.classList.remove('completed');
        } else {
            circle.classList.remove('active', 'completed');
        }
    });

    lines.forEach((line, index) => {
        if (index < step - 1) {
            line.classList.add('active');
        } else {
            line.classList.remove('active');
        }
    });

    if (step >= 3) {
        document.getElementById('summaryCard').classList.remove('d-none');
    } else {
        document.getElementById('summaryCard').classList.add('d-none');
    }

    updateSummary();
}


function updateSummary() {
    document.querySelector('.summary-event-txt').innerText =
        document.querySelector('.summary-event').value || '—';

    const fn = document.querySelector('.summary-first').value;
    const ln = document.querySelector('.summary-last').value;
    document.querySelector('.summary-name-txt').innerText = fn + " " + ln;

    document.querySelector('.summary-gender-txt').innerText =
        document.querySelector('.summary-gender').value;

    document.querySelector('.summary-org-txt').innerText =
        document.querySelector('.summary-org').value;

    document.querySelector('.summary-regtype-txt').innerText =
        document.querySelector('.summary-regtype').value;

    let price = parseFloat(document.querySelector('.summary-price').value) || 0;
    document.querySelector('.summary-price-txt').innerText = price;

    let accPrice = parseFloat(document.querySelector('.summary-accprice').value) || 0;
    document.querySelector('.summary-acctype-txt').innerText =
        document.querySelector('.summary-acctype').value;

    let total = price + accPrice;
    document.querySelector('.summary-total-txt').innerText = total || '—';
}

document.querySelectorAll('.next-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        currentStep++;
        showStep(currentStep);
    });
});

document.querySelectorAll('.prev-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        currentStep--;
        showStep(currentStep);
    });
});

document.querySelectorAll('input, select, textarea').forEach(field => {
    field.addEventListener('input', updateSummary);
});


showStep(1);
</script>

@endsection

