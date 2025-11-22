@extends('layouts.afterlogin')

@section('content')

<div class="container py-5">

    <h4 class="text-center fw-semibold mb-1">IAAM Conference Registration</h4>
    <p class="text-center text-muted mb-4">Complete your registration in 5 simple steps</p>

    <!-- TOP STEPPER -->
    <div class="d-flex justify-content-center gap-4 mb-5 align-items-center">

        <!-- Step 1 -->
        <div class="text-center">
            <div class="step-circle active" data-step="1">1</div>
            <small class="text-muted d-block mt-1">Personal<br>Information</small>
        </div>

        <div class="step-line"></div>

        <!-- Step 2 -->
        <div class="text-center">
            <div class="step-circle" data-step="2">2</div>
            <small class="text-muted d-block mt-1">Organization</small>
        </div>

        <div class="step-line"></div>

        <!-- Step 3 -->
        <div class="text-center">
            <div class="step-circle" data-step="3">3</div>
            <small class="text-muted d-block mt-1">Congress<br>Registration</small>
        </div>

        <div class="step-line"></div>

        <!-- Step 4 -->
        <div class="text-center">
            <div class="step-circle" data-step="4">4</div>
            <small class="text-muted d-block mt-1">Accommodation</small>
        </div>

        <div class="step-line"></div>

        <!-- Step 5 -->
        <div class="text-center">
            <div class="step-circle" data-step="5">5</div>
            <small class="text-muted d-block mt-1">Review & Payment</small>
        </div>

    </div>

    <!-- STEPPER CSS -->
    <style>
        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #c8d4e3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 600;
            color: #c8d4e3;
            background: transparent;
        }
        .step-circle.active {
            background: #143f60;
            border-color: #143f60;
            color: #fff;
        }
        .step-line {
            width: 70px;
            height: 2px;
            background: #dfe7f1;
        }
    </style>

    <!-- FORM CARD -->
    <div class="card shadow-sm" style="border-radius:10px;">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('user.congress.store') }}" id="regForm">
                @csrf

                <!-- STEP 1 -->
                <div class="step" id="step1">
                    <h5 class="fw-semibold mb-3">Personal Information</h5>

                    <div class="mb-3">
                        <label class="form-label">Name of the Congress/Event</label>
                        <input type="text" name="event_name" class="form-control" placeholder="e.g., IAAM Annual Conference 2025">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option selected disabled>Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nationality</label>
                            <input type="text" name="nationality" class="form-control" placeholder="Select nationality">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meal Option</label>
                            <select name="meal_option" class="form-select">
                                <option selected disabled>Select meal preference</option>
                                <option>Veg</option>
                                <option>Non-Veg</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dietary Requirements (Optional)</label>
                        <textarea name="dietary" class="form-control" rows="2" placeholder="Please specify any dietary restrictions or allergies"></textarea>
                    </div>

                    <button type="button" class="btn btn-primary float-end next-btn">Next</button>
                </div>

                <!-- STEP 2 -->
                <div class="step d-none" id="step2">
                    <h5 class="fw-semibold mb-3">Organization Details</h5>

                    <div class="mb-3">
                        <label class="form-label">Organization</label>
                        <input type="text" name="organization" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" name="designation" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary prev-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="step d-none" id="step3">
                    <h5 class="fw-semibold mb-3">Congress Registration</h5>

                    <div class="mb-3">
                        <label class="form-label">Registration Type</label>
                        <select name="reg_type" class="form-select">
                            <option selected disabled>Select type</option>
                            <option>Standard</option>
                            <option>Student</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary prev-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>

                <!-- STEP 4 -->
                <div class="step d-none" id="step4">
                    <h5 class="fw-semibold mb-3">Accommodation</h5>

                    <div class="mb-3">
                        <label class="form-label">Accommodation Type</label>
                        <select name="accommodation_type" class="form-select">
                            <option selected disabled>Select type</option>
                            <option>None</option>
                            <option>Single Room</option>
                            <option>Double Room</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Accommodation Price</label>
                        <input type="number" name="accommodation_price" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary prev-btn">Back</button>
                        <button type="button" class="btn btn-primary next-btn">Next</button>
                    </div>
                </div>

                <!-- STEP 5 -->
                <div class="step d-none" id="step5">
                    <h5 class="fw-semibold mb-3">Review & Payment</h5>

                    <p class="text-muted">Please review your details and click submit.</p>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary prev-btn">Back</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- JS FOR STEPS -->
<script>
let current = 1;

function showStep(step) {
    document.querySelectorAll('.step').forEach(s => s.classList.add('d-none'));
    document.querySelector(`#step${step}`).classList.remove('d-none');

    document.querySelectorAll('.step-circle').forEach(c => c.classList.remove('active'));
    document.querySelector(`.step-circle[data-step="${step}"]`).classList.add('active');
}

document.querySelectorAll('.next-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        current++;
        showStep(current);
    });
});

document.querySelectorAll('.prev-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        current--;
        showStep(current);
    });
});

showStep(1);
</script>

@endsection
