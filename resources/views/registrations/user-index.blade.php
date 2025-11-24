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
    .step { display: none; }
    .step.active { display: block; }

    .btn-next {
        background-color: #0a2540 !important;
        color: #fff !important;
    }

    /* Summary */
    .summary-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    /* Center top cards like screenshot */
    .top-card {
        width: 100%;
        max-width: 650px;
        margin: auto;
    }
</style>

<div class="container py-5">

    <h4 class="text-center fw-semibold mb-1">IAAM Conference Registration</h4>
    <p class="text-center text-muted mb-4">Complete your registration in 5 simple steps</p>

    <!-- ===============================
               STEPPER
    =============================== -->
    <div class="d-flex justify-content-center align-items-center gap-3 mb-5">

        <div class="text-center">
            <div class="step-circle" data-step="1">1</div>
            <small class="text-muted d-block mt-1">Personal<br>Information</small>
        </div>

        <div class="step-line" data-line="1"></div>

        <div class="text-center">
            <div class="step-circle" data-step="2">2</div>
            <small class="text-muted d-block mt-1">Organization<br>& Invoice Details</small>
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
            <small class="text-muted d-block mt-1">Review<br>& Payment</small>
        </div>

    </div>


    <!-- ===============================
             FORM + SUMMARY
     =============================== -->
    <div class="row">

        <!-- LEFT FORM -->
        <div class="col-lg-8">

            <div class="card shadow-sm top-card mb-4">
                <div class="card-body p-4">

                    <form method="POST" action="{{ route('user.congress.store') }}" id="regForm">
                        @csrf

                        <!-- STEP 1 -->
                        <div class="step" id="step1">
                            <h5 class="fw-semibold mb-3 text-center">Participant Information</h5>

                            <div class="mb-3">
                                <label class="form-label">Name of the Congress/Event</label>
                                <input type="text" name="event_name" class="form-control summary-event">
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

                            <button type="button" class="btn btn-next w-100 py-2 next-btn mt-3">Next</button>
                        </div>


                        <!-- STEP 2 -->
                        <div class="step" id="step2">
                            <h5 class="fw-semibold mb-3 text-center">Organization & Invoice Details</h5>

                            <div class="mb-3">
                                <label class="form-label">Organization</label>
                                <input type="text" name="organization" class="form-control summary-org">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control summary-designation">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary px-4 prev-btn">Previous</button>
                                <button type="button" class="btn btn-next px-4 next-btn">Next</button>
                            </div>
                        </div>


                        <!-- STEP 3 -->
                        <div class="step" id="step3">
                            <h5 class="fw-semibold mb-3 text-center">Congress Registration</h5>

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
                                <button type="button" class="btn btn-secondary px-4 prev-btn">Previous</button>
                                <button type="button" class="btn btn-next px-4 next-btn">Next</button>
                            </div>
                        </div>


                        <!-- STEP 4 -->
                        <div class="step" id="step4">
                            <h5 class="fw-semibold mb-3 text-center">Accommodation</h5>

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
                                <button type="button" class="btn btn-secondary px-4 prev-btn">Previous</button>
                                <button type="button" class="btn btn-next px-4 next-btn">Next</button>
                            </div>
                        </div>


                        <!-- STEP 5 -->
                        <div class="step" id="step5">
                            <h5 class="fw-semibold mb-3 text-center">Review & Payment</h5>

                            <p class="text-muted text-center">Please review your details before submitting.</p>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary px-4 prev-btn">Previous</button>
                                <button type="submit" class="btn btn-success px-4">Submit</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>


        <!-- RIGHT SUMMARY CARD -->
        <div class="col-lg-4">
            <div id="summaryCard" class="summary-box d-none" style="position: sticky; top: 20px;">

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
                        <strong>Total:</strong>
                        <span class="float-end fw-semibold summary-total-txt">—</span>
                    </li>

                </ul>

            </div>
        </div>

    </div>
</div>


<!-- ===============================
            SCRIPT
================================ -->
<script>
let currentStep = 1;

function showStep(step) {
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
    document.querySelector(`#step${step}`).classList.add('active');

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
    document.querySelector('.summary-name-txt').innerText = (fn + " " + ln).trim() || '—';

    document.querySelector('.summary-gender-txt').innerText =
        document.querySelector('.summary-gender').value || '—';

    document.querySelector('.summary-org-txt').innerText =
        document.querySelector('.summary-org').value || '—';

    document.querySelector('.summary-regtype-txt').innerText =
        document.querySelector('.summary-regtype').value || '—';

    let price = parseFloat(document.querySelector('.summary-price').value) || 0;
    document.querySelector('.summary-price-txt').innerText = price;

    let accPrice = parseFloat(document.querySelector('.summary-accprice').value) || 0;
    document.querySelector('.summary-acctype-txt').innerText =
        document.querySelector('.summary-acctype').value || '—';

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
