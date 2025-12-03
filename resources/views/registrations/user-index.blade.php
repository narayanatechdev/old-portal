@extends('layouts.afterlogin')

@section('content')
<style>
    .stepper {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .step {
        text-align: center;
        width: 100%;
        position: relative;
    }

    .step .circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #cbd5e0;
        margin: 0 auto;
        line-height: 35px;
        color: #000;
        font-weight: 600;
    }

    .step.active .circle,
    .step.completed .circle {
        background: #3b82f6;
        color: white;
    }

    .step-label {
        margin-top: 5px;
        font-size: 14px;
        font-weight: 600;
    }

    .line {
        height: 2px;
        background: #cbd5e0;
        position: absolute;
        top: 17px;
        width: 100%;
        left: -50%;
        z-index: -1;
    }

    .step.completed ~ .step .line {
        background: #3b82f6;
    }

    .step:first-child .line {
        display: none;
    }
</style>

<div class="container mt-4">

    {{-- Step Progress Bar --}}
    <div class="stepper">
        <div class="step active" id="step1Indicator">
            <div class="circle">1</div>
            <div class="step-label">Profile Info</div>
        </div>
        <div class="step" id="step2Indicator">
            <span class="line"></span>
            <div class="circle">2</div>
            <div class="step-label">Contact Details</div>
        </div>
        <div class="step" id="step3Indicator">
            <span class="line"></span>
            <div class="circle">3</div>
            <div class="step-label">Payment Info</div>
        </div>
    </div>

    {{-- FORM START --}}
    <form id="multiStepForm">
        {{-- STEP 1 --}}
        <div id="step1">
            <h4 class="mb-3">Profile Information</h4>
            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter Name" required>
            </div>
            <div class="mb-3">
                <label>Age</label>
                <input type="number" class="form-control" placeholder="Enter Age" required>
            </div>
            <button type="button" class="btn btn-primary float-end" onclick="nextStep(1)">Next</button>
        </div>

        {{-- STEP 2 --}}
        <div id="step2" style="display:none;">
            <h4 class="mb-3">Contact Details</h4>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Enter Email" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" class="form-control" placeholder="Enter Phone" required>
            </div>
            <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Back</button>
            <button type="button" class="btn btn-primary float-end" onclick="nextStep(2)">Next</button>
        </div>

        {{-- STEP 3 --}}
        <div id="step3" style="display:none;">
            <h4 class="mb-3">Payment Information</h4>
            <div class="mb-3">
                <label>Amount</label>
                <input type="text" class="form-control" placeholder="Enter Amount" required>
            </div>
            <div class="mb-3">
                <label>Payment Mode</label>
                <select class="form-select">
                    <option value="">Select</option>
                    <option value="online">Online</option>
                    <option value="cash">Cash</option>
                </select>
            </div>
            <button type="button" class="btn btn-secondary" onclick="prevStep(3)">Back</button>
            <button type="submit" class="btn btn-success float-end">Submit</button>
        </div>
    </form>
</div>

<script>
function nextStep(step) {
    document.getElementById("step" + step).style.display = "none";
    document.getElementById("step" + (step + 1)).style.display = "block";

    document.getElementById("step" + step + "Indicator").classList.add("completed");
    document.getElementById("step" + step + "Indicator").classList.remove("active");

    document.getElementById("step" + (step + 1) + "Indicator").classList.add("active");
}

function prevStep(step) {
    document.getElementById("step" + step).style.display = "none";
    document.getElementById("step" + (step - 1)).style.display = "block";

    document.getElementById("step" + step + "Indicator").classList.remove("active");
    document.getElementById("step" + (step - 1) + "Indicator").classList.add("active");
}
</script>

@endsection
