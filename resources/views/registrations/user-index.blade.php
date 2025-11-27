@extends('layouts.afterlogin')

@section('content')
<style>
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border: 2px solid #C7D1DB;
        color: #C7D1DB;
        background-color: white;
    }
    .step-circle.active {
        background-color: #0a2540;
        color: #fff;
        border-color: #0a2540;
    }
    .step-circle.completed {
        background-color: #0a2540;
        color: #fff;
        border-color: #0a2540;
    }
    .step-line {
        width: 80px;
        height: 2px;
        background-color: #C7D1DB;
        margin-top: 19px;
    }
    .step-line.completed {
        background-color: #0a2540 !important;
    }

    .next-btn {
        background-color: #0a2540;
        color: white;
        border-radius: 6px;
        padding: 8px 35px;
        border: none;
    }
    .next-btn:hover {
        background-color: #041c31;
        color: white;
    }
    .summary-card {
        border-radius: 12px;
        border: 1px solid #e7e7e7;
        padding: 20px;
        background: #fff;
    }
</style>

<div class="container mt-4">

    <!-- ================= STEP INDICATORS ================= -->
    <div class="d-flex justify-content-center gap-4 mb-5">
        <div class="text-center">
            <div class="step-circle completed">1</div>
            <small class="text-muted d-block mt-2">Personal<br>Information</small>
        </div>

        <div class="step-line completed"></div>

        <div class="text-center">
            <div class="step-circle completed">2</div>
            <small class="text-muted d-block mt-2">Organization &<br>Invoice Details</small>
        </div>

        <div class="step-line"></div>

        <div class="text-center">
            <div class="step-circle active">3</div>
            <small class="text-muted d-block mt-2">Congress<br>Registration</small>
        </div>

        <div class="step-line"></div>

        <div class="text-center">
            <div class="step-circle">4</div>
            <small class="text-muted d-block mt-2">Accommodation</small>
        </div>

        <div class="step-line"></div>

        <div class="text-center">
            <div class="step-circle">5</div>
            <small class="text-muted d-block mt-2">Review & Payment</small>
        </div>
    </div>

    <!-- ================= MAIN CONTENT AREA ================= -->
    <div class="row">
        <!-- Left Content -->
        <div class="col-md-8">
            <h4 class="fw-bold mb-3">Conference Bookings</h4>

            <!-- Registration Type Card -->
            <div class="card p-4 mb-4">
                <h6 class="fw-bold">Registration Type</h6>
                <div class="mt-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="regType"> 
                        <label class="form-check-label">Academic Participant (€950)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="regType">
                        <label class="form-check-label">IAAM Member (€850)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="regType">
                        <label class="form-check-label">Student Participant (€750)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="regType">
                        <label class="form-check-label">Company Participant (€1100)</label>
                    </div>
                </div>
            </div>

            <!-- Accommodation -->
            <div class="card p-4 mb-4">
                <h6 class="fw-bold">Accommodation Selection</h6>
                <label class="small text-muted mt-2">Select Accommodation Category</label>
                <select class="form-select mt-1">
                    <option value="">Family Accommodation</option>
                </select>

                <div class="bg-light text-muted p-2 rounded mt-3 small">
                    Dinner (Mandatory) — €75/night &nbsp; (2 nights included)
                </div>
            </div>

            <!-- Add-ons -->
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-2">Optional Add-ons</h6>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">Sightseeing Tour – Helsinki (€50)</label>
                </div>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">Sightseeing Tour – Stockholm (€50)</label>
                </div>
            </div>

            <!-- Next Btn -->
            <div class="d-flex justify-content-end mt-3">
                <button class="next-btn" id="nextStepBtn">Next</button>
            </div>
        </div>

        <!-- Right Summary -->
        <div class="col-md-4">
            <div class="summary-card shadow-sm">
                <h6 class="fw-bold mb-3">Registration Summary</h6>
                <p class="mb-1 small">Registration Type</p>
                <p class="fw-semibold small">Company Participant - €1100</p>
                <hr>
                <p class="mb-1 small">Accommodation Category</p>
                <p class="fw-semibold small">Single Room</p>
                <p class="mb-1 small">Dinner (Mandatory)</p>
                <p class="fw-semibold small">€75/night × 2 nights = €150</p>
                <p class="mb-1 small">Optional Add-ons</p>
                <p class="fw-semibold small">Helsinki Tour (€50)</p>
                <p class="fw-semibold small">Stockholm Tour (€50)</p>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>€1674</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("nextStepBtn").addEventListener("click", function () {
    window.location.href = "{{ route('congress.accommodation') }}";
});
</script>

@endsection
