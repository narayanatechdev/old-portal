@extends('layouts.afterlogin')
@section('content')
    <div class="text-center mb-12">
        <h3 class="mb-4">IAAM Conference Registration</h3>
        <p>Complete your registration in 5 simple steps</p>
    </div>
     <div id="progressBar" class="mb-12"></div>
     
 <script>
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