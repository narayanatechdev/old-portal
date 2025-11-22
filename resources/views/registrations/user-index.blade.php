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

<div class="container py-4">

    <!-- Step Indicators -->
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

    <!-- Main Form + Summary -->
    <div class="row">
        <div class="col-lg-8">

            <!-- STEP 1 -->
            <div id="step1" class="step-content active">
                <h4>Step 1: Personal Information</h4>
                <p>Form fields for personal info go here...</p>

                <button class="btn btn-primary mt-3" onclick="nextStep(2)">Next</button>
            </div>

            <!-- STEP 2 -->
            <div id="step2" class="step-content">
                <h4>Step 2: Organization</h4>
                <p>Form fields for organization go here...</p>

                <button class="btn btn-secondary mt-3" onclick="nextStep(1)">Back</button>
                <button class="btn btn-primary mt-3" onclick="nextStep(3)">Next</button>
            </div>

            <!-- STEP 3 -->
            <div id="step3" class="step-content">
                <h4>Step 3: Congress Registration</h4>
                <p>Registration options here...</p>

                <button class="btn btn-secondary mt-3" onclick="nextStep(2)">Back</button>
                <button class="btn btn-primary mt-3" onclick="nextStep(4)">Next</button>
            </div>

            <!-- STEP 4 -->
            <div id="step4" class="step-content">
                <h4>Step 4: Accommodation</h4>
                <p>Accommodation form here...</p>

                <button class="btn btn-secondary mt-3" onclick="nextStep(3)">Back</button>
                <button class="btn btn-primary mt-3" onclick="nextStep(5)">Next</button>
            </div>

            <!-- STEP 5 -->
            <div id="step5" class="step-content">
                <h4>Step 5: Review & Payment</h4>
                <p>Final summary & payment options...</p>

                <button class="btn btn-secondary mt-3" onclick="nextStep(4)">Back</button>
                <button class="btn btn-success mt-3">Submit</button>
            </div>

        </div>

        <!-- RIGHT SIDE SUMMARY PANEL -->
        <div class="col-lg-4">
            <div id="summaryPanel" class="summary-box d-none">
                <h5 class="mb-3">Summary</h5>
                <p><strong>Name:</strong> User Name</p>
                <p><strong>Email:</strong> user@example.com</p>
                <p><strong>Congress Fee:</strong> ₹4500</p>
                <p><strong>Accommodation:</strong> Deluxe Room</p>
                <hr>
                <h5>Total: ₹6500</h5>
            </div>
        </div>
    </div>

</div>

<script>
    function nextStep(step) {
        setStep(step);
    }

    function setStep(step) {

        /* Show only the selected step */
        document.querySelectorAll('.step-content').forEach(function (box) {
            box.classList.remove('active');
        });
        document.querySelector("#step" + step).classList.add("active");

        /* Activate circles */
        document.querySelectorAll(".step-circle").forEach(circle => {
            let num = circle.getAttribute("data-step");
            circle.classList.toggle("active", num <= step);
        });

        /* Activate lines */
        document.querySelectorAll(".step-line").forEach(line => {
            let num = line.getAttribute("data-line");
            line.classList.toggle("active", num < step);
        });

        /* Show summary panel only in Step 3 & Step 4 */
        if (step == 3 || step == 4) {
            document.getElementById("summaryPanel").classList.remove("d-none");
        } else {
            document.getElementById("summaryPanel").classList.add("d-none");
        }
    }
</script>

@endsection
