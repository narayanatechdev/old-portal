@extends('layouts.afterlogin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/registration.css') }}">
   <div class="container">
        <div class="header">
            <h1>IAAM Conference Registration System</h1>
            <p class="subtitle">International Conference 2025</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-step active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Participant Info</div>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Organization</div>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Conference Bookings</div>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="4">
                    <div class="step-number">4</div>
                    <div class="step-label">Arrangements</div>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="5">
                    <div class="step-number">5</div>
                    <div class="step-label">Review & Payment</div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="content-wrapper">
                <!-- Registration Form -->
                <form id="registrationForm" method="POST" action="{{ route('user.congress.store') }}">
                    @csrf

                    <!-- Step 1: Participant Information -->
                    <div class="step-content active" id="step1">
                        <div class="card">
                            <h2>Participant Information</h2>
                            
                            <div class="form-group">
                                <label for="title">Title *</label>
                                <select id="title" name="title" required>
                                    <option value="">Select Title</option>
                                    <option value="Prof.">Prof.</option>
                                    <option value="Dr.">Dr.</option>
                                    <option value="Mr.">Mr.</option>
                                    <option value="Ms.">Ms.</option>
                                    <option value="Mrs.">Mrs.</option>
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">First Name *</label>
                                    <input type="text" id="firstName" name="first_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName">Last Name *</label>
                                    <input type="text" id="lastName" name="last_name" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" required>
                                </div>
                                <div class="form-group">
                                    <label for="country">Country *</label>
                                    <select id="country" name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Germany">Germany</option>
                                        <option value="France">France</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="participantType">Participant Type *</label>
                                <select id="participantType" name="participant_type" required>
                                    <option value="">Select Type</option>
                                    <option value="academic">Academic/Researcher</option>
                                    <option value="industry">Industry Professional</option>
                                    <option value="student">Student</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Organization & Invoice Details -->
                    <div class="step-content" id="step2">
                        <div class="card">
                            <h2>Organization & Invoice Details</h2>
                            
                            <div class="form-group">
                                <label for="organization">Organization Name *</label>
                                <input type="text" id="organization" name="organization" required>
                            </div>

                            <div class="form-group">
                                <label for="position">Position/Job Title *</label>
                                <input type="text" id="position" name="position" required>
                            </div>

                            <div class="form-group">
                                <label for="address">Billing Address *</label>
                                <textarea id="address" name="address" rows="3" required></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" id="city" name="city" required>
                                </div>
                                <div class="form-group">
                                    <label for="postalCode">Postal Code *</label>
                                    <input type="text" id="postalCode" name="postal_code" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="vatNumber">VAT/Tax Number (Optional)</label>
                                <input type="text" id="vatNumber" name="vat_number">
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Conference Bookings -->
                    <div class="step-content" id="step3">
                        <div class="card">
                            <h2>Conference Bookings</h2>
                            
                            <div class="form-group">
                                <label for="registrationType">Registration Type *</label>
                                <select id="registrationType" name="registration_type" required>
                                    <option value="">Select Registration Type</option>
                                    <option value="full" data-price="500">Full Conference (€500)</option>
                                    <option value="virtual" data-price="200">Virtual Attendance (€200)</option>
                                    <option value="student" data-price="300">Student Rate (€300)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>
                                    <input type="checkbox" id="workshopAttendance" name="workshop_attendance" value="1">
                                    Workshop Attendance (+€100)
                                </label>
                            </div>

                            <div class="form-group">
                                <label for="accommodationType">Accommodation Category *</label>
                                <select id="accommodationType" name="accommodation_type" required>
                                    <option value="">Select Accommodation</option>
                                    <option value="single" data-price="150">Single Room (€150/night)</option>
                                    <option value="shared" data-price="100">Shared Room (€100/night)</option>
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="checkIn">Check-in Date *</label>
                                    <input type="date" id="checkIn" name="check_in" required>
                                </div>
                                <div class="form-group">
                                    <label for="checkOut">Check-out Date *</label>
                                    <input type="date" id="checkOut" name="check_out" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="accompaniyingPersons">Number of Accompanying Persons</label>
                                <input type="number" id="accompaniyingPersons" name="accompanying_persons" min="0" max="5" value="0">
                                <small>Family Room upgrade: €50/night per person</small>
                            </div>

                            <div class="form-group">
                                <h3>Conference Add-ons</h3>
                                <div class="checkbox-group">
                                    <label>
                                        <input type="checkbox" name="addons[]" value="gala" data-price="80">
                                        Gala Dinner (+€80)
                                    </label>
                                    <label>
                                        <input type="checkbox" name="addons[]" value="tour" data-price="50">
                                        City Tour (+€50)
                                    </label>
                                    <label>
                                        <input type="checkbox" name="addons[]" value="proceedings" data-price="30">
                                        Conference Proceedings (+€30)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Pre & Post Conference Arrangements -->
                    <div class="step-content" id="step4">
                        <div class="card">
                            <h2>Pre & Post Conference Arrangements</h2>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" id="airportTransfer" name="airport_transfer" value="1">
                                    Airport Transfer Service (+€40)
                                </label>
                            </div>

                            <div class="form-group">
                                <label for="dietaryRequirements">Dietary Requirements</label>
                                <textarea id="dietaryRequirements" name="dietary_requirements" rows="3" placeholder="Please specify any dietary restrictions or allergies"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="specialRequests">Special Requests or Accessibility Needs</label>
                                <textarea id="specialRequests" name="special_requests" rows="3" placeholder="Any special requirements or accessibility needs"></textarea>
                            </div>

                            <div class="form-group">
                                <h3>Pre-Conference Workshop</h3>
                                <label>
                                    <input type="checkbox" id="preWorkshop" name="pre_workshop" value="1">
                                    Attend Pre-Conference Workshop (+€120)
                                </label>
                            </div>

                            <div class="form-group">
                                <h3>Post-Conference Tour</h3>
                                <label>
                                    <input type="checkbox" id="postTour" name="post_tour" value="1">
                                    Join Post-Conference Regional Tour (+€200)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5: Review & Payment -->
                    <div class="step-content" id="step5">
                        <div class="card">
                            <h2>Review & Confirm Registration</h2>
                            
                            <div class="review-section">
                                <h3>Participant Details</h3>
                                <div class="review-item">
                                    <span class="review-label">Name:</span>
                                    <span class="review-value" id="reviewName">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Email:</span>
                                    <span class="review-value" id="reviewEmail">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Phone:</span>
                                    <span class="review-value" id="reviewPhone">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Country:</span>
                                    <span class="review-value" id="reviewCountry">-</span>
                                </div>
                            </div>

                            <div class="review-section">
                                <h3>Organization Details</h3>
                                <div class="review-item">
                                    <span class="review-label">Organization:</span>
                                    <span class="review-value" id="reviewOrganization">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Position:</span>
                                    <span class="review-value" id="reviewPosition">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Address:</span>
                                    <span class="review-value" id="reviewAddress">-</span>
                                </div>
                            </div>

                            <div class="review-section">
                                <h3>Registration Summary</h3>
                                <div class="review-item">
                                    <span class="review-label">Registration Type:</span>
                                    <span class="review-value" id="reviewRegType">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Accommodation:</span>
                                    <span class="review-value" id="reviewAccommodation">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Add-ons:</span>
                                    <span class="review-value" id="reviewAddons">None</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="promoCode">Promotional Code (Optional)</label>
                                <div class="promo-code-group">
                                    <input type="text" id="promoCode" name="promo_code" placeholder="Enter promo code">
                                    <button type="button" class="btn-apply" id="applyPromoBtn">Apply</button>
                                </div>
                                <small id="promoMessage" class="promo-message"></small>
                            </div>

                            <div class="total-summary">
                                <div class="summary-row">
                                    <span>Subtotal:</span>
                                    <span id="reviewSubtotal">€0.00</span>
                                </div>
                                <div class="summary-row">
                                    <span>Admin & Processing Fee (8%)*:</span>
                                    <span id="reviewAdminFee">€0.00</span>
                                </div>
                                <div class="summary-row discount-row" id="discountRow" style="display: none;">
                                    <span>Discount:</span>
                                    <span id="reviewDiscount">-€0.00</span>
                                </div>
                                <div class="summary-row total-row">
                                    <span>Total Amount:</span>
                                    <span id="reviewTotal">€0.00</span>
                                </div>
                                <p class="fee-note">* Administrative & Processing Fee covers payment gateway charges, currency conversion, and manual processing costs.</p>
                            </div>

                            <div class="form-group">
                                <label class="policy-acceptance">
                                    <input type="checkbox" id="policyAcceptance" name="policy_acceptance" required>
                                    I accept the <a href="#" target="_blank">Terms and Conditions</a> and <a href="#" target="_blank">Privacy Policy</a> *
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="button-container">
                        <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">Previous</button>
                        <button type="button" class="btn btn-primary" id="nextBtn">Next</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">Proceed to Payment</button>
                    </div>
                </form>
            </div>

            <!-- Registration Summary Sidebar -->
            <div class="sidebar" id="registrationSummary" style="display: none;">
                <div class="sidebar-card">
                    <h3>Registration Summary</h3>
                    
                    <div class="summary-item" id="summaryRegType" style="display: none;">
                        <div class="summary-label">Registration</div>
                        <div class="summary-details">
                            <span class="summary-name" id="summaryRegTypeName">-</span>
                            <span class="summary-price" id="summaryRegTypePrice">€0.00</span>
                        </div>
                    </div>

                    <div class="summary-item" id="summaryWorkshop" style="display: none;">
                        <div class="summary-label">Workshop</div>
                        <div class="summary-details">
                            <span class="summary-name">Workshop Attendance</span>
                            <span class="summary-price">€100.00</span>
                        </div>
                    </div>

                    <div class="summary-item" id="summaryAccommodation" style="display: none;">
                        <div class="summary-label">Accommodation</div>
                        <div class="summary-details">
                            <span class="summary-name" id="summaryAccommodationName">-</span>
                            <span class="summary-price" id="summaryAccommodationPrice">€0.00</span>
                        </div>
                    </div>

                    <div class="summary-item" id="summaryFamilyRoom" style="display: none;">
                        <div class="summary-label">Family Room</div>
                        <div class="summary-details">
                            <span class="summary-name" id="summaryFamilyRoomName">-</span>
                            <span class="summary-price" id="summaryFamilyRoomPrice">€0.00</span>
                        </div>
                    </div>

                    <div id="summaryAddonsContainer"></div>

                    <div class="summary-divider"></div>

                    <div class="summary-total">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span id="summarySubtotal">€0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Admin Fee (8%):</span>
                            <span id="summaryAdminFee">€0.00</span>
                        </div>
                        <div class="summary-row discount-row" id="summaryDiscountRow" style="display: none;">
                            <span>Discount:</span>
                            <span id="summaryDiscount">-€0.00</span>
                        </div>
                        <div class="summary-row total-amount">
                            <span>Total:</span>
                            <span id="summaryTotal">€0.00</span>
                        </div>
                    </div>

                    <p class="summary-note">* 8% Administrative & Processing Fee included</p>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/registration.js') }}"></script>
@endsection
