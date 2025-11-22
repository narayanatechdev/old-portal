@extends('layouts.afterlogin')
@section('content')
    <div class="text-center mb-12">
        <h3 class="mb-4">IAAM Conference Registration</h3>
        <p>Complete your registration in 5 simple steps</p>
    </div>
     <div id="progressBar" class="mb-12"></div>

 <script>

// Initialize Application
$(document).ready(function() {
    // Load saved data
    loadFromLocalStorage();
    
    // Render initial state
    renderCurrentStep();
    
    // Add keyboard navigation
    $(document).on('keydown', function(e) {
        // ESC key to go back
        if (e.key === 'Escape' && currentStep > 1) {
            previousStep();
        }
    });
    
    // Auto-save on input changes
    $(document).on('change', 'input, select, textarea', function() {
        saveToLocalStorage();
    });
});

// Export functions to global scope for onclick handlers
// window.nextStep = nextStep;
// window.previousStep = previousStep;
// window.goToStep = goToStep;
// window.submitRegistration = submitRegistration;
// window.resetRegistration = resetRegistration;
// window.updatePersonalInfo = updatePersonalInfo;
// window.updateOrganizationInfo = updateOrganizationInfo;
// window.updateCongressRegistration = updateCongressRegistration;
// window.updateAccommodation = updateAccommodation;
// window.updateAccompanyingPerson = updateAccompanyingPerson;
// window.addAccompanyingPerson = addAccompanyingPerson;
// window.removeAccompanyingPerson = removeAccompanyingPerson;
// window.renderStep1 = renderStep1;
// window.renderStep2 = renderStep2;
// window.renderStep3 = renderStep3;
// window.renderStep4 = renderStep4;
// window.renderStep5 = renderStep5;
// Render Current Step
function renderCurrentStep() {
    // Hide all steps
    $('.step-content').addClass('hidden');
    
    // Show current step
    $(`#step${currentStep}`).removeClass('hidden');
    
    // Render the step
    switch(currentStep) {
        case 1:
            renderStep1();
            break;
        case 2:
            renderStep2();
            break;
        case 3:
            renderStep3();
            break;
        case 4:
            renderStep4();
            break;
        case 5:
            renderStep5();
            break;
    }
    
    // Update progress bar
    renderProgressBar();
    
    // Show/hide registration summary (hide on step 5)
    if (currentStep >= 3 && currentStep < 5) {
        $('#registrationSummary').removeClass('hidden');
        updateRegistrationSummary();
    } else {
        $('#registrationSummary').addClass('hidden');
    }
}
     // Progress Bar Component
function renderProgressBar() {
    let html = '<div class="max-w-4xl mx-auto">';
    html += '<div class="flex items-center justify-between">';
    
    STEPS.forEach((step, index) => {
        const isActive = currentStep === step.number;
        const isCompleted = currentStep > step.number;
        
        html += `
            <div class="flex items-center flex-1 progress-step ${isActive ? 'active' : ''} ${isCompleted ? 'completed' : ''}">
                <div class="flex flex-col items-center flex-1">
                    <div class="step-circle w-12 h-12 rounded-full flex items-center justify-center border-2 ${
                        isActive || isCompleted ? 'bg-[#2b5978] text-white border-[#2b5978]' : 'bg-white text-[#BFCAD6] border-[#E6EEF6]'
                    }">
                        ${step.number}
                    </div>
                    <div class="mt-2 text-sm text-center ${isActive ? 'text-[#2b5978] font-medium' : 'text-[#BFCAD6]'}">
                        ${step.title}
                    </div>
                </div>
                ${index < STEPS.length - 1 ? `
                    <div class="progress-line h-1 flex-1 mx-4 ${isCompleted ? 'bg-[#2b5978]' : 'bg-[#E6EEF6]'}" style="margin-top: -2rem;"></div>
                ` : ''}
            </div>
        `;
    });
    
    html += '</div></div>';
    $('#progressBar').html(html);
}



</script>
@endsection