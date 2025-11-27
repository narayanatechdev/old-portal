// IAAM Conference Registration System - JavaScript

document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 5;
    let registrationData = {
        subtotal: 0,
        adminFee: 0,
        discount: 0,
        total: 0,
        promoCode: null
    };

    // Promotional codes
    const promoCodes = {
        'EARLY2025': { discount: 10, type: 'percentage' },
        'STUDENT50': { discount: 50, type: 'fixed' },
        'VIP20': { discount: 20, type: 'percentage' }
    };

    // Initialize
    init();

    function init() {
        setupEventListeners();
        updateProgressBar();
        updateNavigationButtons();
    }

    function setupEventListeners() {
        // Navigation buttons
        document.getElementById('nextBtn').addEventListener('click', nextStep);
        document.getElementById('prevBtn').addEventListener('click', prevStep);
        document.getElementById('submitBtn').addEventListener('click', handleSubmit);

        // Form inputs that affect calculation
        document.getElementById('registrationType').addEventListener('change', calculateTotal);
        document.getElementById('workshopAttendance').addEventListener('change', calculateTotal);
        document.getElementById('accommodationType').addEventListener('change', calculateTotal);
        document.getElementById('checkIn').addEventListener('change', calculateTotal);
        document.getElementById('checkOut').addEventListener('change', calculateTotal);
        document.getElementById('accompaniyingPersons').addEventListener('change', handleAccompanyingPersons);
        document.getElementById('airportTransfer').addEventListener('change', calculateTotal);
        document.getElementById('preWorkshop').addEventListener('change', calculateTotal);
        document.getElementById('postTour').addEventListener('change', calculateTotal);

        // Add-ons checkboxes
        const addonCheckboxes = document.querySelectorAll('input[name="addons[]"]');
        addonCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', calculateTotal);
        });

        // Promo code
        document.getElementById('applyPromoBtn').addEventListener('click', applyPromoCode);
    }

    function nextStep() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                // Hide current step
                document.getElementById('step' + currentStep).classList.remove('active');
                
                // Update step progress
                document.querySelector(`[data-step="${currentStep}"]`).classList.add('completed');
                
                currentStep++;
                
                // Show next step
                document.getElementById('step' + currentStep).classList.add('active');
                document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');
                
                // Update progress lines
                updateProgressBar();
                updateNavigationButtons();
                
                // Show sidebar from step 3
                if (currentStep >= 3) {
                    document.getElementById('registrationSummary').style.display = 'block';
                    calculateTotal();
                }

                // Update review on step 5
                if (currentStep === 5) {
                    updateReviewSection();
                }

                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            // Hide current step
            document.getElementById('step' + currentStep).classList.remove('active');
            document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');
            
            currentStep--;
            
            // Show previous step
            document.getElementById('step' + currentStep).classList.add('active');
            
            updateProgressBar();
            updateNavigationButtons();

            // Hide sidebar before step 3
            if (currentStep < 3) {
                document.getElementById('registrationSummary').style.display = 'none';
            }

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function updateProgressBar() {
        const progressSteps = document.querySelectorAll('.progress-step');
        const progressLines = document.querySelectorAll('.progress-line');

        progressSteps.forEach((step, index) => {
            if (index + 1 < currentStep) {
                step.classList.add('completed');
            } else if (index + 1 === currentStep) {
                step.classList.add('active');
            } else {
                step.classList.remove('active', 'completed');
            }
        });

        progressLines.forEach((line, index) => {
            if (index + 1 < currentStep) {
                line.classList.add('completed');
            } else {
                line.classList.remove('completed');
            }
        });
    }

    function updateNavigationButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        // Previous button
        if (currentStep === 1) {
            prevBtn.style.display = 'none';
        } else {
            prevBtn.style.display = 'inline-block';
        }

        // Next and Submit buttons
        if (currentStep === totalSteps) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
        }
    }

    function validateStep(step) {
        const stepElement = document.getElementById('step' + step);
        const requiredFields = stepElement.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value || (field.type === 'checkbox' && !field.checked && field.hasAttribute('required'))) {
                field.style.borderColor = '#dc3545';
                isValid = false;
            } else {
                field.style.borderColor = '#E6EEF6';
            }
        });

        if (!isValid) {
            alert('Please fill in all required fields.');
        }

        return isValid;
    }

    function handleAccompanyingPersons() {
        const accompaniyingPersons = parseInt(document.getElementById('accompaniyingPersons').value) || 0;
        const accommodationSelect = document.getElementById('accommodationType');
        
        if (accompaniyingPersons > 0) {
            // Store original selection if not already stored
            if (!accommodationSelect.dataset.originalValue) {
                accommodationSelect.dataset.originalValue = accommodationSelect.value;
            }
            
            // Check if Family Room option exists
            let familyRoomOption = Array.from(accommodationSelect.options).find(opt => opt.value === 'family');
            
            if (!familyRoomOption) {
                // Add Family Room option
                familyRoomOption = new Option('Family Room (Auto-selected)', 'family');
                familyRoomOption.setAttribute('data-price', '150');
                accommodationSelect.add(familyRoomOption);
            }
            
            // Auto-select Family Room
            accommodationSelect.value = 'family';
            accommodationSelect.disabled = true;
        } else {
            // Remove Family Room option and restore original selection
            const familyRoomOption = Array.from(accommodationSelect.options).find(opt => opt.value === 'family');
            if (familyRoomOption) {
                familyRoomOption.remove();
            }
            
            if (accommodationSelect.dataset.originalValue) {
                accommodationSelect.value = accommodationSelect.dataset.originalValue;
                delete accommodationSelect.dataset.originalValue;
            }
            
            accommodationSelect.disabled = false;
        }
        
        calculateTotal();
    }

    function calculateTotal() {
        let subtotal = 0;
        let items = [];

        // Registration Type
        const regType = document.getElementById('registrationType');
        const regTypePrice = parseFloat(regType.selectedOptions[0]?.dataset.price || 0);
        if (regTypePrice > 0) {
            subtotal += regTypePrice;
            updateSummaryItem('summaryRegType', regType.options[regType.selectedIndex].text, regTypePrice);
        }

        // Workshop
        const workshop = document.getElementById('workshopAttendance');
        if (workshop.checked) {
            subtotal += 100;
            document.getElementById('summaryWorkshop').style.display = 'block';
        } else {
            document.getElementById('summaryWorkshop').style.display = 'none';
        }

        // Accommodation
        const accommodation = document.getElementById('accommodationType');
        const checkIn = new Date(document.getElementById('checkIn').value);
        const checkOut = new Date(document.getElementById('checkOut').value);
        const accompaniyingPersons = parseInt(document.getElementById('accompaniyingPersons').value) || 0;
        
        if (accommodation.value && checkIn && checkOut && checkOut > checkIn) {
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const basePrice = parseFloat(accommodation.selectedOptions[0]?.dataset.price || 0);
            const accommodationTotal = basePrice * nights;
            
            if (accompaniyingPersons > 0) {
                // Show base accommodation
                subtotal += accommodationTotal;
                updateSummaryItem('summaryAccommodation', `${accommodation.options[accommodation.selectedIndex].text} × ${nights} nights`, accommodationTotal);
                
                // Show Family Room upgrade
                const familyRoomUpgrade = accompaniyingPersons * 50 * nights;
                subtotal += familyRoomUpgrade;
                updateSummaryItem('summaryFamilyRoom', `Family Room (${accompaniyingPersons} person${accompaniyingPersons > 1 ? 's' : ''} × ${nights} nights)`, familyRoomUpgrade);
                document.getElementById('summaryFamilyRoom').style.display = 'block';
            } else {
                subtotal += accommodationTotal;
                updateSummaryItem('summaryAccommodation', `${accommodation.options[accommodation.selectedIndex].text} × ${nights} nights`, accommodationTotal);
                document.getElementById('summaryFamilyRoom').style.display = 'none';
            }
        } else {
            document.getElementById('summaryAccommodation').style.display = 'none';
            document.getElementById('summaryFamilyRoom').style.display = 'none';
        }

        // Add-ons
        const addonsContainer = document.getElementById('summaryAddonsContainer');
        addonsContainer.innerHTML = '';
        
        const addonCheckboxes = document.querySelectorAll('input[name="addons[]"]:checked');
        addonCheckboxes.forEach(checkbox => {
            const price = parseFloat(checkbox.dataset.price);
            subtotal += price;
            
            const addonItem = document.createElement('div');
            addonItem.className = 'summary-item';
            addonItem.innerHTML = `
                <div class="summary-label">Add-on</div>
                <div class="summary-details">
                    <span class="summary-name">${checkbox.parentElement.textContent.split('(')[0].trim()}</span>
                    <span class="summary-price">€${price.toFixed(2)}</span>
                </div>
            `;
            addonsContainer.appendChild(addonItem);
        });

        // Airport Transfer
        if (document.getElementById('airportTransfer').checked) {
            subtotal += 40;
            const addonItem = document.createElement('div');
            addonItem.className = 'summary-item';
            addonItem.innerHTML = `
                <div class="summary-label">Transfer</div>
                <div class="summary-details">
                    <span class="summary-name">Airport Transfer</span>
                    <span class="summary-price">€40.00</span>
                </div>
            `;
            addonsContainer.appendChild(addonItem);
        }

        // Pre Workshop
        if (document.getElementById('preWorkshop').checked) {
            subtotal += 120;
            const addonItem = document.createElement('div');
            addonItem.className = 'summary-item';
            addonItem.innerHTML = `
                <div class="summary-label">Workshop</div>
                <div class="summary-details">
                    <span class="summary-name">Pre-Conference Workshop</span>
                    <span class="summary-price">€120.00</span>
                </div>
            `;
            addonsContainer.appendChild(addonItem);
        }

        // Post Tour
        if (document.getElementById('postTour').checked) {
            subtotal += 200;
            const addonItem = document.createElement('div');
            addonItem.className = 'summary-item';
            addonItem.innerHTML = `
                <div class="summary-label">Tour</div>
                <div class="summary-details">
                    <span class="summary-name">Post-Conference Tour</span>
                    <span class="summary-price">€200.00</span>
                </div>
            `;
            addonsContainer.appendChild(addonItem);
        }

        // Calculate admin fee (8%)
        const adminFee = subtotal * 0.08;

        // Apply discount
        let discount = 0;
        if (registrationData.promoCode) {
            const promo = promoCodes[registrationData.promoCode];
            if (promo.type === 'percentage') {
                discount = subtotal * (promo.discount / 100);
            } else {
                discount = promo.discount;
            }
        }

        // Calculate total
        const total = subtotal + adminFee - discount;

        // Store in registration data
        registrationData.subtotal = subtotal;
        registrationData.adminFee = adminFee;
        registrationData.discount = discount;
        registrationData.total = total;

        // Update sidebar summary
        document.getElementById('summarySubtotal').textContent = `€${subtotal.toFixed(2)}`;
        document.getElementById('summaryAdminFee').textContent = `€${adminFee.toFixed(2)}`;
        document.getElementById('summaryTotal').textContent = `€${total.toFixed(2)}`;

        if (discount > 0) {
            document.getElementById('summaryDiscountRow').style.display = 'flex';
            document.getElementById('summaryDiscount').textContent = `-€${discount.toFixed(2)}`;
        } else {
            document.getElementById('summaryDiscountRow').style.display = 'none';
        }

        // Update review section if on step 5
        if (currentStep === 5) {
            document.getElementById('reviewSubtotal').textContent = `€${subtotal.toFixed(2)}`;
            document.getElementById('reviewAdminFee').textContent = `€${adminFee.toFixed(2)}`;
            document.getElementById('reviewTotal').textContent = `€${total.toFixed(2)}`;
            
            if (discount > 0) {
                document.getElementById('discountRow').style.display = 'flex';
                document.getElementById('reviewDiscount').textContent = `-€${discount.toFixed(2)}`;
            } else {
                document.getElementById('discountRow').style.display = 'none';
            }
        }
    }

    function updateSummaryItem(itemId, name, price) {
        const item = document.getElementById(itemId);
        if (item) {
            item.style.display = 'block';
            const nameElement = item.querySelector('.summary-name');
            const priceElement = item.querySelector('.summary-price');
            if (nameElement) nameElement.textContent = name;
            if (priceElement) priceElement.textContent = `€${price.toFixed(2)}`;
        }
    }

    function updateReviewSection() {
        // Participant Details
        const title = document.getElementById('title').value;
        const firstName = document.getElementById('firstName').value;
        const lastName = document.getElementById('lastName').value;
        document.getElementById('reviewName').textContent = `${title} ${firstName} ${lastName}`;
        document.getElementById('reviewEmail').textContent = document.getElementById('email').value;
        document.getElementById('reviewPhone').textContent = document.getElementById('phone').value;
        document.getElementById('reviewCountry').textContent = document.getElementById('country').options[document.getElementById('country').selectedIndex].text;

        // Organization Details
        document.getElementById('reviewOrganization').textContent = document.getElementById('organization').value;
        document.getElementById('reviewPosition').textContent = document.getElementById('position').value;
        
        const address = document.getElementById('address').value;
        const city = document.getElementById('city').value;
        const postalCode = document.getElementById('postalCode').value;
        const country = document.getElementById('country').options[document.getElementById('country').selectedIndex].text;
        document.getElementById('reviewAddress').textContent = `${address}, ${city}, ${postalCode}, ${country}`;

        // Registration Summary
        const regType = document.getElementById('registrationType');
        document.getElementById('reviewRegType').textContent = regType.options[regType.selectedIndex].text;

        const accommodation = document.getElementById('accommodationType');
        const checkIn = document.getElementById('checkIn').value;
        const checkOut = document.getElementById('checkOut').value;
        const accompaniyingPersons = parseInt(document.getElementById('accompaniyingPersons').value) || 0;
        
        let accommodationText = accommodation.options[accommodation.selectedIndex].text;
        if (checkIn && checkOut) {
            accommodationText += ` (${checkIn} to ${checkOut})`;
        }
        if (accompaniyingPersons > 0) {
            accommodationText += ` + Family Room for ${accompaniyingPersons} person${accompaniyingPersons > 1 ? 's' : ''}`;
        }
        document.getElementById('reviewAccommodation').textContent = accommodationText;

        // Add-ons
        let addonsText = [];
        if (document.getElementById('workshopAttendance').checked) {
            addonsText.push('Workshop Attendance');
        }
        document.querySelectorAll('input[name="addons[]"]:checked').forEach(checkbox => {
            addonsText.push(checkbox.parentElement.textContent.split('(')[0].trim());
        });
        if (document.getElementById('airportTransfer').checked) {
            addonsText.push('Airport Transfer');
        }
        if (document.getElementById('preWorkshop').checked) {
            addonsText.push('Pre-Conference Workshop');
        }
        if (document.getElementById('postTour').checked) {
            addonsText.push('Post-Conference Tour');
        }
        
        document.getElementById('reviewAddons').textContent = addonsText.length > 0 ? addonsText.join(', ') : 'None';

        // Recalculate totals
        calculateTotal();
    }

    function applyPromoCode() {
        const promoInput = document.getElementById('promoCode');
        const promoMessage = document.getElementById('promoMessage');
        const code = promoInput.value.trim().toUpperCase();

        if (!code) {
            promoMessage.textContent = 'Please enter a promo code';
            promoMessage.className = 'promo-message error';
            return;
        }

        if (promoCodes[code]) {
            registrationData.promoCode = code;
            const promo = promoCodes[code];
            const discountText = promo.type === 'percentage' ? `${promo.discount}%` : `€${promo.discount}`;
            promoMessage.textContent = `✓ Promo code applied! ${discountText} discount`;
            promoMessage.className = 'promo-message success';
            promoInput.disabled = true;
            document.getElementById('applyPromoBtn').textContent = 'Applied';
            document.getElementById('applyPromoBtn').disabled = true;
            calculateTotal();
        } else {
            promoMessage.textContent = '✗ Invalid promo code';
            promoMessage.className = 'promo-message error';
            registrationData.promoCode = null;
            calculateTotal();
        }
    }

    function handleSubmit(e) {
        e.preventDefault();

        // Check policy acceptance
        const policyAcceptance = document.getElementById('policyAcceptance');
        if (!policyAcceptance.checked) {
            alert('Please accept the Terms and Conditions and Privacy Policy to proceed.');
            policyAcceptance.focus();
            return;
        }

        // Submit the form
        document.getElementById('registrationForm').submit();
    }
});
