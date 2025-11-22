@extends('layouts.afterlogin')
@section('content')
    <div class="text-center mb-12">
        <h3 class="mb-4">IAAM Conference Registration</h3>
        <p>Complete your registration in 5 simple steps</p>
    </div>
     <div id="progressBar" class="mb-12"></div>

 <script>
 <script src="https://unpkg.com/lucide@latest"></script>
// Initialize Application
$(document).ready(function() {
    // Load saved data
    //loadFromLocalStorage();
    currentStep = 1;
    showErrors = false;
    // Render initial state
    renderCurrentStep();
    
    // Add keyboard navigation
    $(document).on('keydown', function(e) {
        // ESC key to go back
        if (e.key === 'Escape' && currentStep > 1) {
            previousStep();
        }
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

// Step Rendering Functions

// Step 1: Personal Information
function renderStep1() {
    const data = getRegistrationData().personalInfo;
    
    const html = `
        <div class="card p-8 fade-in">
            <h2 class="text-[#2b5978] mb-6">Personal Information</h2>
            
            <div class="space-y-6">
                <!-- Congress Name -->
                <div class="space-y-2">
                    <label class="form-label">
                        Name of the Congress/Event
                    </label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="${data.congressName}"
                        onchange="updatePersonalInfo('congressName', this.value)"
                        placeholder="e.g., IAAM Annual Conference 2025"
                    />
                </div>
                
                <!-- Name -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="form-label">
                            First Name
                        </label>
                        <input 
                            type="text" 
                            class="form-input"
                            value="${data.firstName}"
                            onchange="updatePersonalInfo('firstName', this.value)"
                            placeholder="Enter first name"
                        />
                    </div>
                    <div class="space-y-2">
                        <label class="form-label">
                            Last Name
                        </label>
                        <input 
                            type="text" 
                            class="form-input"
                            value="${data.lastName}"
                            onchange="updatePersonalInfo('lastName', this.value)"
                            placeholder="Enter last name"
                        />
                    </div>
                </div>
                
                <!-- Gender and DOB -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="form-label">
                            Gender
                        </label>
                        <select 
                            class="form-select"
                            value="${data.gender}"
                            onchange="updatePersonalInfo('gender', this.value)"
                        >
                            <option value="">Select gender</option>
                            ${GENDERS.map(g => `<option value="${g.value}" ${data.gender === g.value ? 'selected' : ''}>${g.label}</option>`).join('')}
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label">Date of Birth</label>
                        <input 
                            type="date" 
                            class="form-input"
                            value="${data.dateOfBirth}"
                            max="${new Date().toISOString().split('T')[0]}"
                            min="1900-01-01"
                            onchange="updatePersonalInfo('dateOfBirth', this.value)"
                        />
                    </div>
                </div>
                
                <!-- Nationality and Meal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="form-label">
                            Nationality
                        </label>
                        <select 
                            class="form-select"
                            value="${data.nationality}"
                            onchange="updatePersonalInfo('nationality', this.value)"
                        >
                            <option value="">Select nationality</option>
                            ${NATIONALITIES.map(n => `<option value="${n.value}" ${data.nationality === n.value ? 'selected' : ''}>${n.label}</option>`).join('')}
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label">
                            Meal Option
                        </label>
                        <select 
                            class="form-select"
                            value="${data.mealOption}"
                            onchange="updatePersonalInfo('mealOption', this.value)"
                        >
                            <option value="">Select meal preference</option>
                            ${MEAL_OPTIONS.map(m => `<option value="${m.value}" ${data.mealOption === m.value ? 'selected' : ''}>${m.label}</option>`).join('')}
                        </select>
                    </div>
                </div>
                
                <!-- Dietary Requirements -->
                <div class="space-y-2">
                    <label class="form-label">Dietary Requirements (Optional)</label>
                    <textarea 
                        class="form-textarea"
                        rows="3"
                        onchange="updatePersonalInfo('dietaryRequirements', this.value)"
                        placeholder="Please specify any dietary restrictions or allergies"
                    >${data.dietaryRequirements}</textarea>
                </div>
            </div>
            
            <div class="flex justify-end mt-8">
                <button class="btn btn-primary px-8" onclick="nextStep()">
                    Next
                </button>
            </div>
        </div>
    `;
    
    $('#step1').html(html);
    lucide.createIcons();
}

// Step 2: Organization Information
function renderStep2() {
    const data = getRegistrationData().organizationInfo;
    
    const html = `
        <div class="card p-8 fade-in">
            <h2 class="text-[#2b5978] mb-6">Organization & Invoice Information</h2>
            
            <div class="space-y-6">
                <!-- Organization Name -->
                <div class="space-y-2">
                    <label class="form-label">Organization/Company Name</label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="${data.organizationName}"
                        onchange="updateOrganizationInfo('organizationName', this.value)"
                        placeholder="Enter organization name"
                    />
                </div>
                
                <!-- Department and Position -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="form-label">Department</label>
                        <input 
                            type="text" 
                            class="form-input"
                            value="${data.department}"
                            onchange="updateOrganizationInfo('department', this.value)"
                            placeholder="e.g., Research & Development"
                        />
                    </div>
                    <div class="space-y-2">
                        <label class="form-label">Position/Role</label>
                        <input 
                            type="text" 
                            class="form-input"
                            value="${data.position}"
                            onchange="updateOrganizationInfo('position', this.value)"
                            placeholder="e.g., Senior Researcher"
                        />
                    </div>
                </div>
                
                <!-- VAT Number -->
                <div class="space-y-2">
                    <label class="form-label">VAT Number (Optional)</label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="${data.vatNumber}"
                        onchange="updateOrganizationInfo('vatNumber', this.value)"
                        placeholder="Enter VAT number if applicable"
                    />
                </div>
                
                <!-- Invoice Notes -->
                <div class="space-y-2">
                    <label class="form-label">Invoice Notes/Purchase Order Number (Optional)</label>
                    <textarea 
                        class="form-textarea"
                        rows="3"
                        onchange="updateOrganizationInfo('invoiceNotes', this.value)"
                        placeholder="Add any special billing instructions or purchase order number"
                    >${data.invoiceNotes}</textarea>
                </div>
            </div>
            
            <div class="flex justify-between mt-8">
                <button class="btn btn-outline px-8" onclick="previousStep()">
                    Back
                </button>
                <button class="btn btn-primary px-8" onclick="nextStep()">
                    Next
                </button>
            </div>
        </div>
    `;
    
    $('#step2').html(html);
}

// Step 3: Congress Registration
function renderStep3() {
    const data = getRegistrationData().congressRegistration;
    
    let html = `<div class="card p-8 fade-in">
        <h2 class="text-[#2b5978] mb-6">Congress Registration</h2>
        <div class="space-y-8">`;
    
    // Registration Type
    html += `
        <div class="space-y-4">
            <h3 class="text-[#2b5978]">Registration Type</h3>
            <div class="space-y-3">
                ${['academic', 'member', 'student', 'company'].map(type => `
                    <div class="radio-option">
                        <input 
                            type="radio" 
                            name="registrationType" 
                            value="${type}"
                            ${data.registrationType === type ? 'checked' : ''}
                            onchange="updateCongressRegistration('registrationType', '${type}'); renderStep3();"
                        />
                        <label class="flex-1 cursor-pointer text-[#2b5978]">
                            ${REGISTRATION_TYPE_LABELS[type]}
                            <span class="ml-2 text-sm text-[#BFCAD6]">
                                (€${REGISTRATION_PRICES.registrationType[type]})
                            </span>
                        </label>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
    
    // Cabin Selection
    html += `
        <div class="space-y-4">
            <h3 class="text-[#0A2540]">Cabin Selection</h3>
            
            ${data.cabinCategory === 'family' && data.hasAccompanyingPerson && data.accompanyingPersons.length > 0 ? `
                <div class="alert alert-info">
                    <i data-lucide="info" class="alert-icon"></i>
                    <div class="text-[#0A2540]">
                        Family cabin with ${data.accompanyingPersons.length} accompanying ${data.accompanyingPersons.length === 1 ? 'person' : 'persons'}: €${REGISTRATION_PRICES.cabinAccompanyingSupplement[data.accompanyingPersons.length]} upgrade fee applies.
                    </div>
                </div>
            ` : ''}
            
            <div class="space-y-3">
                <label class="form-label">Select Cabin Category</label>
                ${data.hasAccompanyingPerson && data.accompanyingPersons.length > 0 ? `
                    <div class="p-4 border-2 border-[#2b5978] bg-[#E6EEF6]/50 rounded-lg">
                        <p class="text-[#2b5978]">
                            <strong>Family Cabin</strong> <span class="text-sm text-[#BFCAD6]">(Automatically selected for accompanying persons)</span>
                        </p>
                    </div>
                ` : `
                    <div class="space-y-3">
                        <div class="radio-option">
                            <input 
                                type="radio" 
                                name="cabinCategory" 
                                value="shared"
                                ${data.cabinCategory === 'shared' ? 'checked' : ''}
                                onchange="updateCongressRegistration('cabinCategory', 'shared'); renderStep3();"
                            />
                            <label class="flex-1 cursor-pointer text-[#2b5978]">
                                Shared Room (with same gender)
                            </label>
                        </div>
                        <div class="radio-option">
                            <input 
                                type="radio" 
                                name="cabinCategory" 
                                value="single"
                                ${data.cabinCategory === 'single' ? 'checked' : ''}
                                onchange="updateCongressRegistration('cabinCategory', 'single'); renderStep3();"
                            />
                            <label class="flex-1 cursor-pointer text-[#2b5978]">
                                Single Room
                            </label>
                        </div>
                    </div>
                `}
            </div>
    `;
    
    // Cabin Type Selection
    if (data.cabinCategory) {
        const category = data.cabinCategory;
        const cabinLabel = category === 'shared' ? 'Shared Room' : category === 'family' ? 'Family Cabin' : 'Single Room';
        const options = CABIN_OPTIONS[category] || [];
        
        html += `
            <div class="space-y-3 mt-6">
                <label class="form-label">Choose one Cabin Type (${cabinLabel})</label>
                <div class="space-y-3">
                    ${options.map(cabin => {
                        const price = REGISTRATION_PRICES.cabinType[category][cabin.id];
                        return `
                            <div class="radio-option">
                                <input 
                                    type="radio" 
                                    name="cabinType" 
                                    value="${cabin.id}"
                                    ${data.cabinType === cabin.id ? 'checked' : ''}
                                    onchange="updateCongressRegistration('cabinType', '${cabin.id}'); updateRegistrationSummary();"
                                />
                                <label class="flex-1 cursor-pointer text-[#0A2540] flex justify-between">
                                    <span>${cabin.name}</span>
                                    <span class="text-[#BFCAD6]">€${price} / night</span>
                                </label>
                            </div>
                        `;
                    }).join('')}
                </div>
            </div>
        `;
    }
    
    html += `</div>`;
    
    // Dinner (Mandatory)
    html += `
        <div class="space-y-4">
            <div class="checkbox-option disabled">
                <input type="checkbox" checked disabled />
                <label class="flex-1 text-[#0A2540]">
                    Dinner (Mandatory) – €${REGISTRATION_PRICES.addons.dinner}/night
                    <span class="ml-2 text-sm text-[#BFCAD6]">
                        (2 nights included)
                    </span>
                </label>
            </div>
        </div>
    `;
    
    // Add-ons
    html += `
        <div class="space-y-4">
            <h3 class="text-[#0A2540]">Optional Add-ons</h3>
            <div class="space-y-3">
                <div class="checkbox-option">
                    <input 
                        type="checkbox" 
                        ${data.helsinkiTour ? 'checked' : ''}
                        onchange="updateCongressRegistration('helsinkiTour', this.checked)"
                    />
                    <label class="flex-1 cursor-pointer text-[#0A2540]">
                        Sightseeing Tour – Helsinki
                        <span class="ml-2 text-sm text-[#BFCAD6]">
                            (€${REGISTRATION_PRICES.addons.helsinkiTour})
                        </span>
                    </label>
                </div>
                <div class="checkbox-option">
                    <input 
                        type="checkbox" 
                        ${data.stockholmTour ? 'checked' : ''}
                        onchange="updateCongressRegistration('stockholmTour', this.checked)"
                    />
                    <label class="flex-1 cursor-pointer text-[#0A2540]">
                        Sightseeing Tour – Stockholm
                        <span class="ml-2 text-sm text-[#BFCAD6]">
                            (€${REGISTRATION_PRICES.addons.stockholmTour})
                        </span>
                    </label>
                </div>
            </div>
        </div>
    `;
    
    // Accompanying Person
    html += `
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-[#E6EEF6] rounded-lg">
                <label class="text-[#0A2540]">
                    Will you have accompanying persons? (Max 3)
                </label>
                <label class="switch">
                    <input 
                        type="checkbox" 
                        ${data.hasAccompanyingPerson ? 'checked' : ''}
                        onchange="updateCongressRegistration('hasAccompanyingPerson', this.checked); renderStep3();"
                    />
                    <span class="switch-slider"></span>
                </label>
            </div>
    `;
    
    // Accompanying Persons Details
    if (data.hasAccompanyingPerson && data.accompanyingPersons.length > 0) {
        html += '<div class="space-y-4">';
        
        data.accompanyingPersons.forEach((person, index) => {
            html += renderAccompanyingPersonForm(person, index);
        });
        
        if (data.accompanyingPersons.length < 3) {
            html += `
                <button class="btn btn-outline w-full" onclick="addAccompanyingPerson(); renderStep3();">
                    <i data-lucide="plus" class="inline-block mr-2" style="width: 16px; height: 16px;"></i>
                    Add Another Accompanying Person (${data.accompanyingPersons.length}/3)
                </button>
            `;
        }
        
        html += '</div>';
    }
    
    html += '</div></div>';
    
    // Navigation
    html += `
        <div class="flex justify-between mt-8">
            <button class="btn btn-outline px-8" onclick="previousStep()">Back</button>
            <button class="btn btn-primary px-8" onclick="nextStep()">Next</button>
        </div>
    </div>`;
    
    $('#step3').html(html);
    lucide.createIcons();
}

function renderAccompanyingPersonForm(person, index) {
    return `
        <div class="border border-[#E6EEF6] rounded-lg p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="text-[#0A2540]">Accompanying Person ${index + 1} Details</h4>
                ${registrationData.congressRegistration.accompanyingPersons.length > 1 ? `
                    <button 
                        class="text-red-600 hover:text-red-700 text-sm"
                        onclick="removeAccompanyingPerson(${index}); renderStep3();"
                    >
                        <i data-lucide="x" class="inline-block mr-1" style="width: 16px; height: 16px;"></i>
                        Remove
                    </button>
                ` : ''}
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="form-label">First Name</label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="${person.firstName}"
                        onchange="updateAccompanyingPerson(${index}, 'firstName', this.value)"
                        placeholder="Enter first name"
                    />
                </div>
                <div class="space-y-2">
                    <label class="form-label">Last Name</label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="${person.lastName}"
                        onchange="updateAccompanyingPerson(${index}, 'lastName', this.value)"
                        placeholder="Enter last name"
                    />
                </div>
                <div class="space-y-2">
                    <label class="form-label">Gender</label>
                    <select 
                        class="form-select"
                        onchange="updateAccompanyingPerson(${index}, 'gender', this.value)"
                    >
                        <option value="">Select gender</option>
                        ${GENDERS.map(g => `<option value="${g.value}" ${person.gender === g.value ? 'selected' : ''}>${g.label}</option>`).join('')}
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="form-label">Date of Birth</label>
                    <input 
                        type="date" 
                        class="form-input"
                        value="${person.dateOfBirth}"
                        max="${new Date().toISOString().split('T')[0]}"
                        onchange="updateAccompanyingPerson(${index}, 'dateOfBirth', this.value)"
                    />
                </div>
                <div class="space-y-2">
                    <label class="form-label">Nationality</label>
                    <select 
                        class="form-select"
                        onchange="updateAccompanyingPerson(${index}, 'nationality', this.value)"
                    >
                        <option value="">Select nationality</option>
                        ${NATIONALITIES.map(n => `<option value="${n.value}" ${person.nationality === n.value ? 'selected' : ''}>${n.label}</option>`).join('')}
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="form-label">Meal Option</label>
                    <select 
                        class="form-select"
                        onchange="updateAccompanyingPerson(${index}, 'mealOption', this.value)"
                    >
                        <option value="">Select meal preference</option>
                        ${MEAL_OPTIONS.map(m => `<option value="${m.value}" ${person.mealOption === m.value ? 'selected' : ''}>${m.label}</option>`).join('')}
                    </select>
                </div>
                <div class="space-y-2 md:col-span-2">
                    <label class="form-label">Dietary Requirements (Optional)</label>
                    <textarea 
                        class="form-textarea"
                        rows="2"
                        onchange="updateAccompanyingPerson(${index}, 'dietaryRequirements', this.value)"
                        placeholder="Please specify any dietary restrictions or allergies"
                    >${person.dietaryRequirements}</textarea>
                </div>
            </div>
            
            <div class="space-y-3 mt-6 border-t border-[#E6EEF6] pt-6">
                <div class="checkbox-option disabled">
                    <input type="checkbox" checked disabled />
                    <label class="flex-1 text-[#0A2540]">
                        Dinner (Mandatory) – €${REGISTRATION_PRICES.accompanyingPerson.dinner}/night
                        <span class="ml-2 text-sm text-[#BFCAD6]">(2 nights included)</span>
                    </label>
                </div>
            </div>
            
            <div class="space-y-3 mt-4">
                <h4 class="text-[#0A2540]">Optional Add-ons</h4>
                <div class="space-y-3">
                    <div class="checkbox-option">
                        <input 
                            type="checkbox" 
                            ${person.helsinkiTour ? 'checked' : ''}
                            onchange="updateAccompanyingPerson(${index}, 'helsinkiTour', this.checked)"
                        />
                        <label class="flex-1 cursor-pointer text-[#0A2540]">
                            Sightseeing Tour – Helsinki
                            <span class="ml-2 text-[#BFCAD6]">(€${REGISTRATION_PRICES.accompanyingPerson.helsinkiTour})</span>
                        </label>
                    </div>
                    <div class="checkbox-option">
                        <input 
                            type="checkbox" 
                            ${person.stockholmTour ? 'checked' : ''}
                            onchange="updateAccompanyingPerson(${index}, 'stockholmTour', this.checked)"
                        />
                        <label class="flex-1 cursor-pointer text-[#0A2540]">
                            Sightseeing Tour – Stockholm
                            <span class="ml-2 text-[#BFCAD6]">(€${REGISTRATION_PRICES.accompanyingPerson.stockholmTour})</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Step 4: Accommodation
function renderStep4() {
    const data = getRegistrationData().accommodation;
    
    const html = `
        <div class="card p-8 fade-in">
            <h2 class="text-[#0A2540] mb-6">Pre & Post Travel Arrangements</h2>
            
            <div class="space-y-6">
                <!-- Hotel Accommodation -->
                <div class="space-y-4">
                    <h3 class="text-[#0A2540]">Hotel Accommodation</h3>
                    <div class="space-y-3">
                        <div class="checkbox-option">
                            <input 
                                type="checkbox" 
                                ${data.hotelBeforeEvent ? 'checked' : ''}
                                onchange="updateAccommodation('hotelBeforeEvent', this.checked)"
                            />
                            <label class="flex-1 cursor-pointer text-[#0A2540]">
                                Hotel Night Before Event
                                <span class="ml-2 text-sm text-[#BFCAD6]">
                                    (€${REGISTRATION_PRICES.hotel.beforeEvent})
                                </span>
                            </label>
                        </div>
                        <div class="checkbox-option">
                            <input 
                                type="checkbox" 
                                ${data.hotelAfterEvent ? 'checked' : ''}
                                onchange="updateAccommodation('hotelAfterEvent', this.checked)"
                            />
                            <label class="flex-1 cursor-pointer text-[#0A2540]">
                                Hotel Night After Event
                                <span class="ml-2 text-sm text-[#BFCAD6]">
                                    (€${REGISTRATION_PRICES.hotel.afterEvent})
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Airport Transfers -->
                <div class="space-y-4">
                    <h3 class="text-[#0A2540]">Airport Transfers</h3>
                    <div class="space-y-3">
                        <div class="checkbox-option">
                            <input 
                                type="checkbox" 
                                ${data.transferToPort ? 'checked' : ''}
                                onchange="updateAccommodation('transferToPort', this.checked)"
                            />
                            <label class="flex-1 cursor-pointer text-[#0A2540]">
                                Transfer from Airport to Hotel
                                <span class="ml-2 text-sm text-[#BFCAD6]">
                                    (€${REGISTRATION_PRICES.transfer.toPort})
                                </span>
                            </label>
                        </div>
                        <div class="checkbox-option">
                            <input 
                                type="checkbox" 
                                ${data.transferFromPort ? 'checked' : ''}
                                onchange="updateAccommodation('transferFromPort', this.checked)"
                            />
                            <label class="flex-1 cursor-pointer text-[#0A2540]">
                                Transfer from Hotel to Airport
                                <span class="ml-2 text-sm text-[#BFCAD6]">
                                    (€${REGISTRATION_PRICES.transfer.fromPort})
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-between mt-8">
                <button class="btn btn-outline px-8" onclick="previousStep()">
                    Back
                </button>
                <button class="btn btn-primary px-8" onclick="nextStep()">
                    Next
                </button>
            </div>
        </div>
    `;
    
    $('#step4').html(html);
}

// Step 5: Review & Payment
function renderStep5() {
    const data = getRegistrationData();
    const total = calculateTotal();
    
    let html = `
        <div class="card p-8 fade-in" style="max-width: 960px; margin: 0 auto;">
            <div style="margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #E6EEF6;">
                <h2 class="text-[#2b5978]" style="margin-bottom: 0.5rem;">Review & Confirmation</h2>
                <p style="font-size: 0.875rem; color: #6B7280;">
                    Please review all information before proceeding to payment
                </p>
            </div>
            
            <div class="space-y-6">
                <!-- Participant Details -->
                <div class="bg-[#E6EEF6] rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-[#2b5978] mb-4">Participant Details</h3>
                            <div class="space-y-2">
                                ${data.personalInfo.congressName ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Congress Name:</strong> ${data.personalInfo.congressName}</p>` : ''}
                                <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Name:</strong> ${data.personalInfo.firstName} ${data.personalInfo.lastName}</p>
                                <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Gender:</strong> ${data.personalInfo.gender || 'Not specified'}</p>
                                ${data.personalInfo.dateOfBirth ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Date of Birth:</strong> ${data.personalInfo.dateOfBirth}</p>` : ''}
                                <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Nationality:</strong> ${data.personalInfo.nationality || 'Not specified'}</p>
                                <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Meal Option:</strong> ${data.personalInfo.mealOption || 'Not specified'}</p>
                                ${data.personalInfo.dietaryRequirements ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Dietary Requirements:</strong> ${data.personalInfo.dietaryRequirements}</p>` : ''}
                            </div>
                        </div>
                        <button 
                            onclick="goToStep(1)" 
                            class="btn-ghost text-[#2b5978] p-2"
                            title="Edit Participant Details"
                        >
                            <i data-lucide="edit-2" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Organization & Invoice Details -->
                <div class="bg-[#E6EEF6] rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-[#2b5978] mb-4">Organization & Invoice Details</h3>
                            <div class="space-y-2">
                                ${data.organizationInfo.organizationName ? `
                                    <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Organization:</strong> ${data.organizationInfo.organizationName}</p>
                                    ${data.organizationInfo.department ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Department:</strong> ${data.organizationInfo.department}</p>` : ''}
                                    ${data.organizationInfo.position ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Position:</strong> ${data.organizationInfo.position}</p>` : ''}
                                    ${data.organizationInfo.vatNumber ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">VAT Number:</strong> ${data.organizationInfo.vatNumber}</p>` : ''}
                                    ${data.organizationInfo.invoiceNotes ? `<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Invoice Notes:</strong> ${data.organizationInfo.invoiceNotes}</p>` : ''}
                                ` : '<p class="text-sm" style="color: #9CA3AF;">No organization details provided</p>'}
                            </div>
                        </div>
                        <button 
                            onclick="goToStep(2)" 
                            class="btn-ghost text-[#2b5978] p-2"
                            title="Edit Organization Details"
                        >
                            <i data-lucide="edit-2" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Registration Summary -->
                <div class="bg-[#E6EEF6] rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-[#2b5978] mb-4">Registration Summary</h3>
                            <div class="space-y-2">
                                ${data.congressRegistration.registrationType ? `
                                    <p class="text-sm" style="color: #6B7280;">
                                        <strong style="color: #2b5978;">Type:</strong> ${REGISTRATION_TYPE_LABELS[data.congressRegistration.registrationType]} 
                                        (€${REGISTRATION_PRICES.registrationType[data.congressRegistration.registrationType]})
                                    </p>
                                ` : ''}
                                ${data.congressRegistration.cabinCategory ? `
                                    <p class="text-sm" style="color: #6B7280;">
                                        <strong style="color: #2b5978;">Cabin Category:</strong> ${data.congressRegistration.cabinCategory === 'shared' ? 'Shared Room' : data.congressRegistration.cabinCategory === 'family' ? 'Family Cabin' : 'Single Room'}
                                    </p>
                                ` : ''}
                                ${data.congressRegistration.cabinType ? `
                                    <p class="text-sm" style="color: #6B7280;">
                                        <strong style="color: #2b5978;">Cabin Type:</strong> ${data.congressRegistration.cabinType.charAt(0).toUpperCase() + data.congressRegistration.cabinType.slice(1)}
                                    </p>
                                ` : ''}
                                <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Dinner:</strong> Included (Mandatory, 2 nights)</p>
                                ${data.congressRegistration.helsinkiTour ? '<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Helsinki Tour:</strong> Included</p>' : ''}
                                ${data.congressRegistration.stockholmTour ? '<p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Stockholm Tour:</strong> Included</p>' : ''}
                                ${data.congressRegistration.accompanyingPersons.length > 0 ? `
                                    <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Accompanying Persons:</strong> ${data.congressRegistration.accompanyingPersons.length}</p>
                                ` : ''}
                                ${data.accommodation.hotelBeforeEvent || data.accommodation.hotelAfterEvent ? `
                                    <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Hotel Accommodation:</strong> 
                                        ${data.accommodation.hotelBeforeEvent ? 'Before Event' : ''}
                                        ${data.accommodation.hotelBeforeEvent && data.accommodation.hotelAfterEvent ? ' & ' : ''}
                                        ${data.accommodation.hotelAfterEvent ? 'After Event' : ''}
                                    </p>
                                ` : ''}
                                ${data.accommodation.transferToPort || data.accommodation.transferFromPort ? `
                                    <p class="text-sm" style="color: #6B7280;"><strong style="color: #2b5978;">Airport Transfers:</strong> 
                                        ${data.accommodation.transferToPort ? 'To Port' : ''}
                                        ${data.accommodation.transferToPort && data.accommodation.transferFromPort ? ' & ' : ''}
                                        ${data.accommodation.transferFromPort ? 'From Port' : ''}
                                    </p>
                                ` : ''}
                            </div>
                        </div>
                        <button 
                            onclick="goToStep(3)" 
                            class="btn-ghost text-[#2b5978] p-2"
                            title="Edit Registration Details"
                        >
                            <i data-lucide="edit-2" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Total Breakdown -->
                <div class="bg-[#E6EEF6]/30 rounded-lg p-6 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-[#2b5978]">Sub Total</span>
                        <span class="text-[#2b5978]">€${total}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-[#BFCAD6]">Administrative & Processing Fee (8%)</span>
                        <span class="text-[#BFCAD6]">€${Math.round(total * 0.08)}</span>
                    </div>
                    <div class="separator my-2"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#2b5978] text-xl">Total</span>
                        <span class="text-[#2b5978] text-2xl font-bold">€${total + Math.round(total * 0.08)}</span>
                    </div>
                    <p class="text-xs text-[#BFCAD6] mt-2">
                        The administrative & processing fee covers payment gateway charges, currency conversion, and manual processing of registration and invoice handling.
                    </p>
                </div>
                
                <!-- Promotional Code -->
                <div class="space-y-2">
                    <label class="form-label text-[#2b5978]">Promotional or Access Code</label>
                    <input 
                        type="text" 
                        class="form-control border-[#E6EEF6]" 
                        placeholder="Enter code here"
                        value="${data.paymentInfo.promotionalCode}"
                        onchange="updatePaymentInfo('promotionalCode', this.value)"
                    />
                    <p class="text-sm text-[#BFCAD6]">
                        Enter your Discount or Voucher Code provided by the Congress Team (if applicable)
                    </p>
                </div>
                
                <!-- Payment Options -->
                <div>
                    <h3 class="text-[#2b5978] mb-4">Payment Method</h3>
                    <div class="space-y-3">
                        <div class="radio-option">
                            <input 
                                type="radio" 
                                name="paymentMethod" 
                                value="credit-card"
                                ${data.paymentInfo.paymentMethod === 'credit-card' ? 'checked' : ''}
                                onchange="updatePaymentInfo('paymentMethod', 'credit-card'); renderStep5();"
                            />
                            <label class="flex-1 cursor-pointer text-[#2b5978]">
                                <i data-lucide="credit-card" class="inline-block mr-2" style="width: 16px; height: 16px;"></i>
                                Credit/Debit Card
                            </label>
                        </div>
                        <div class="radio-option">
                            <input 
                                type="radio" 
                                name="paymentMethod" 
                                value="bank-transfer"
                                ${data.paymentInfo.paymentMethod === 'bank-transfer' ? 'checked' : ''}
                                onchange="updatePaymentInfo('paymentMethod', 'bank-transfer'); renderStep5();"
                            />
                            <label class="flex-1 cursor-pointer text-[#2b5978]">
                                <i data-lucide="building" class="inline-block mr-2" style="width: 16px; height: 16px;"></i>
                                Bank Transfer (Invoice will be generated)
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Policy Acceptance -->
                <div class="checkbox-option border-2 border-[#E6EEF6] bg-[#E6EEF6]/20 p-4">
                    <input 
                        type="checkbox" 
                        id="acceptPolicy"
                        ${data.paymentInfo.acceptPolicy ? 'checked' : ''}
                        onchange="updatePaymentInfo('acceptPolicy', this.checked); renderStep5();"
                    />
                    <div class="flex-1">
                        <label for="acceptPolicy" class="cursor-pointer text-[#2b5978]">
                            I accept the Conference Registration Policy
                        </label>
                        <p class="text-xs text-[#BFCAD6] mt-1">
                            By checking this box, you agree to the terms and conditions of the conference registration
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-between mt-8">
                <button class="btn btn-outline px-8" onclick="previousStep()">
                    Back
                </button>
                <button 
                    class="btn btn-primary px-8" 
                    onclick="submitRegistration()"
                    ${!data.paymentInfo.acceptPolicy || !data.paymentInfo.paymentMethod ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}
                >
                    <i data-lucide="check" class="inline-block mr-2" style="width: 16px; height: 16px;"></i>
                    Proceed to Payment
                </button>
            </div>
        </div>
    `;
    
    $('#step5').html(html);
    lucide.createIcons();
}

// Data Management

const registrationData = {
    personalInfo: {
        congressName: '',
        firstName: '',
        lastName: '',
        gender: '',
        dateOfBirth: '',
        nationality: '',
        mealOption: '',
        dietaryRequirements: '',
    },
    organizationInfo: {
        organizationName: '',
        department: '',
        position: '',
        vatNumber: '',
        invoiceNotes: '',
    },
    congressRegistration: {
        registrationType: '',
        cabinCategory: '',
        cabinType: '',
        dinner: true, // Mandatory
        helsinkiTour: false,
        stockholmTour: false,
        hasAccompanyingPerson: false,
        accompanyingPersons: [],
    },
    accommodation: {
        hotelBeforeEvent: false,
        hotelAfterEvent: false,
        transferToPort: false,
        transferFromPort: false,
    },
    paymentInfo: {
        promotionalCode: '',
        acceptPolicy: false,
        paymentMethod: '',
    },
};

let currentStep = 1;
let showErrors = false;

// Data getter/setter functions
function getRegistrationData() {
    return registrationData;
}

function updatePersonalInfo(field, value) {
    registrationData.personalInfo[field] = value;
    saveToLocalStorage();
}

function updateOrganizationInfo(field, value) {
    registrationData.organizationInfo[field] = value;
    saveToLocalStorage();
}

function updateCongressRegistration(field, value) {
    registrationData.congressRegistration[field] = value;
    
    // Special logic for cabin category changes
    if (field === 'cabinCategory') {
        // If user has accompanying persons, force family cabin
        if ((value === 'shared' || value === 'single') && 
            registrationData.congressRegistration.hasAccompanyingPerson && 
            registrationData.congressRegistration.accompanyingPersons.length > 0) {
            registrationData.congressRegistration[field] = 'family';
        }
        registrationData.congressRegistration.cabinType = '';
    }
    
    // Handle accompanying person toggle
    if (field === 'hasAccompanyingPerson') {
        if (value === true) {
            // If switching from shared or single to family
            if (registrationData.congressRegistration.cabinCategory === 'shared' || 
                registrationData.congressRegistration.cabinCategory === 'single') {
                registrationData.congressRegistration.cabinCategory = 'family';
            }
            
            if (registrationData.congressRegistration.accompanyingPersons.length === 0) {
                addAccompanyingPerson();
            }
        } else {
            registrationData.congressRegistration.accompanyingPersons = [];
            if (registrationData.congressRegistration.cabinCategory === 'family') {
                registrationData.congressRegistration.cabinCategory = '';
            }
        }
    }
    
    saveToLocalStorage();
    updateRegistrationSummary();
}

function updateAccommodation(field, value) {
    registrationData.accommodation[field] = value;
    saveToLocalStorage();
    updateRegistrationSummary();
}

function updatePaymentInfo(field, value) {
    registrationData.paymentInfo[field] = value;
    saveToLocalStorage();
}

function addAccompanyingPerson() {
    if (registrationData.congressRegistration.accompanyingPersons.length < 3) {
        // Convert shared or single to family when adding accompanying person
        if (registrationData.congressRegistration.cabinCategory === 'shared' || 
            registrationData.congressRegistration.cabinCategory === 'single') {
            registrationData.congressRegistration.cabinCategory = 'family';
        }
        
        registrationData.congressRegistration.accompanyingPersons.push({
            firstName: '',
            lastName: '',
            gender: '',
            dateOfBirth: '',
            nationality: '',
            mealOption: '',
            dietaryRequirements: '',
            dinner: true,
            helsinkiTour: false,
            stockholmTour: false,
        });
        saveToLocalStorage();
    }
}

function removeAccompanyingPerson(index) {
    registrationData.congressRegistration.accompanyingPersons.splice(index, 1);
    saveToLocalStorage();
}

function updateAccompanyingPerson(index, field, value) {
    if (registrationData.congressRegistration.accompanyingPersons[index]) {
        registrationData.congressRegistration.accompanyingPersons[index][field] = value;
        saveToLocalStorage();
        updateRegistrationSummary();
    }
}

// Local storage functions
function saveToLocalStorage() {
    try {
        localStorage.setItem('iaamRegistration', JSON.stringify(registrationData));
    } catch (e) {
        console.error('Failed to save to localStorage:', e);
    }
}

function loadFromLocalStorage() {
    try {
        const saved = localStorage.getItem('iaamRegistration');
        if (saved) {
            const parsed = JSON.parse(saved);
            Object.assign(registrationData, parsed);
        }
    } catch (e) {
        console.error('Failed to load from localStorage:', e);
    }
}

// Initialize data from localStorage on page load
$(document).ready(function() {
    loadFromLocalStorage();
});


// Configuration and Constants

const REGISTRATION_PRICES = {
    registrationType: {
        academic: 950,
        member: 850,
        student: 750,
        company: 1100,
    },
    cabinType: {
        shared: {
            economy: 100,
            inside: 150,
            seaside: 250,
        },
        single: {
            economy: 250,
            inside: 350,
            seaside: 450,
            premium: 550,
            suite: 700,
        },
        family: {
            economy: 250,
            inside: 350,
            seaside: 450,
            premium: 550,
            suite: 700,
        },
    },
    familyCabinSupplement: 200,
    cabinAccompanyingSupplement: {
        1: 250,
        2: 300,
        3: 350,
    },
    addons: {
        dinner: 75,
        helsinkiTour: 50,
        stockholmTour: 50,
    },
    hotel: {
        beforeEvent: 150,
        afterEvent: 150,
    },
    transfer: {
        toPort: 40,
        fromPort: 40,
    },
    accompanyingPerson: {
        registration: 500,
        dinner: 75,
        helsinkiTour: 75,
        stockholmTour: 75,
    },
};

const REGISTRATION_TYPE_LABELS = {
    academic: 'Academic Participant',
    member: 'IAAM Member',
    student: 'Student Participant',
    company: 'Company Participant',
};

const CABIN_OPTIONS = {
    shared: [
        { id: 'economy', name: 'Economy Cabin', perNight: true },
        { id: 'inside', name: 'Inside Cabin', perNight: true },
        { id: 'seaside', name: 'Seaside Cabin', perNight: true },
    ],
    single: [
        { id: 'economy', name: 'Economy Cabin', perNight: true },
        { id: 'inside', name: 'Inside Cabin', perNight: true },
        { id: 'seaside', name: 'Seaside Cabin', perNight: true },
        { id: 'premium', name: 'Premium Cabin', perNight: true },
        { id: 'suite', name: 'Suite', perNight: true },
    ],
    family: [
        { id: 'economy', name: 'Economy Cabin', perNight: true },
        { id: 'inside', name: 'Inside Cabin', perNight: true },
        { id: 'seaside', name: 'Seaside Cabin', perNight: true },
        { id: 'premium', name: 'Premium Cabin', perNight: true },
        { id: 'suite', name: 'Suite', perNight: true },
    ],
};

const NATIONALITIES = [
    { value: 'sweden', label: 'Sweden' },
    { value: 'finland', label: 'Finland' },
    { value: 'norway', label: 'Norway' },
    { value: 'denmark', label: 'Denmark' },
    { value: 'germany', label: 'Germany' },
    { value: 'uk', label: 'United Kingdom' },
    { value: 'usa', label: 'United States' },
    { value: 'other', label: 'Other' },
];

const MEAL_OPTIONS = [
    { value: 'vegetarian', label: 'Vegetarian' },
    { value: 'chicken', label: 'Chicken' },
    { value: 'red-meat', label: 'Red Meat' },
];

const GENDERS = [
    { value: 'male', label: 'Male' },
    { value: 'female', label: 'Female' },
    { value: 'other', label: 'Other' },
    { value: 'prefer-not-to-say', label: 'Prefer not to say' },
];

const STEPS = [
    { number: 1, title: 'Personal Information' },
    { number: 2, title: 'Organization' },
    { number: 3, title: 'Congress Registration' },
    { number: 4, title: 'Accommodation' },
    { number: 5, title: 'Review & Payment' },
];

</script>
@endsection