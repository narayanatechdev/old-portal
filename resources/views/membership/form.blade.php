@extends('layouts.afterlogin')

@section('content')
    <title>IAAM Membership Form</title>
    <style>
        body {
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #2b5978;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .header h1 {
            margin-bottom: 5px;
            font-size: 22px;
        }

        .form-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .form-section {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .form-section h2 {
            color: #2b5978;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="tel"],
        input[type="number"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="date"]:focus,
        input[type="tel"]:focus,
        input[type="number"]:focus,
        input[type="url"]:focus,
        select:focus,
        textarea:focus {
            border-color: #2b5978;
            outline: none;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .word-count {
            display: block;
            text-align: right;
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .required:after {
            content: "*";
            color: #e74c3c;
            margin-left: 3px;
        }

        .checkbox-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .checkbox-container input[type="checkbox"] {
            margin-top: 5px;
            margin-right: 10px;
        }

        .btn-submit {
            background-color: #2b5978;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 18px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 25%;
        }

        .btn-submit:hover {
            background-color: #2b5978;
        }

        .invalid-feedback {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }

        .is-invalid {
            border-color: #e74c3c !important;
        }

        .security-code {
            background-color: #ffc107;
            color: #212529;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-md-4, .col-md-6, .col-md-12 {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
        }

        @media (min-width: 768px) {
            .col-md-4 {
                flex: 0 0 33.333333%;
                max-width: 33.333333%;
            }
            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }
            .col-md-12 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Membership Form</h1>
        </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('membership.form.store') }}">
                @csrf

                <!-- Personal Information Section -->
                <div class="form-section">
                    <h2>Personal Information</h2>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Title</label>
                            <select class="form-select" name="title" required>
                                <option value="" selected>Title</option>
                                <option value="Mr" {{ (old('title') ?? $user->title) == 'Mr' ? 'selected' : '' }}>Mr.</option>
                                <option value="Ms" {{ (old('title') ?? $user->title) == 'Ms' ? 'selected' : '' }}>Ms.</option>
                                <option value="Dr" {{ (old('title') ?? $user->title) == 'Dr' ? 'selected' : '' }}>Dr.</option>
                                <option value="Prof" {{ (old('title') ?? $user->title) == 'Prof' ? 'selected' : '' }}>Prof.</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="first_name" value="{{ old('first_name') ?? $user->first_name }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="{{ old('last_name') ?? $user->last_name }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Date of Birth</label>
                            <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') ?? $user->date_of_birth }}" required onchange="validateAge()">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Gender</label>
                            <select class="form-select" name="gender" required>
                                <option value="" selected>Gender</option>
                                <option value="Male" {{ (old('gender') ?? $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ (old('gender') ?? $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ (old('gender') ?? $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Work Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') ?? $user->email }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Alternative Email</label>
                            <input type="email" class="form-control" name="alternative_email" value="{{ old('alternative_email') ?? $user->alternative_email }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Country</label>
                            <select class="form-select" name="country" required>
                                <option value="" selected>Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" 
                                        {{ (old('country') ?? $user->country) == $country->id ? 'selected' : '' }}
                                        data-code="{{ $country->code }}">
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Country Code</label>
                            <input type="text" class="form-control" name="country_code" id="country_code" 
                                value="{{ old('country_code') ?? $user->country_code }}" readonly>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Work Phone</label>
                            <input type="tel" class="form-control" name="work_phone" value="{{ old('work_phone') ?? $user->work_phone }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Select Category of Membership</label>
                            <select class="form-select" name="category" required>
                                <option value="" selected>Select Category</option>
                                <optgroup label="Advanced Materials Awards">
                                    <option value="academic-member" {{ old('category') == 'academic-member' ? 'selected' : '' }}>Academic Member</option>
                                    <option value="associate-fellow-member" {{ old('category') == 'associate-fellow-member' ? 'selected' : '' }}>Associate Fellow Member</option>
                                    <option value="corporate-member" {{ old('category') == 'corporate-member' ? 'selected' : '' }}>Corporate Member</option>
                                    <option value="fellow-member" {{ old('category') == 'fellow-member' ? 'selected' : '' }}>Fellow Member</option>
                                    <option value="student-member" {{ old('category') == 'student-member' ? 'selected' : '' }}>Student Member</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Subject Area</label>
                            <select class="form-select" name="subject_area" onchange="toggleOtherInput()" required>
                                <option value="" selected>Select Subject Area</option>
                                <option value="Biomaterials & Biodevices" {{ old('subject_area') == 'Biomaterials & Biodevices' ? 'selected' : '' }}>Biomaterials & Biodevices</option>
                                <option value="Catalytic Materials" {{ old('subject_area') == 'Catalytic Materials' ? 'selected' : '' }}>Catalytic Materials</option>
                                <option value="Composite & Ceramic Materials" {{ old('subject_area') == 'Composite & Ceramic Materials' ? 'selected' : '' }}>Composite & Ceramic Materials</option>
                                <option value="Computational Materials & Modelling" {{ old('subject_area') == 'Computational Materials & Modelling' ? 'selected' : '' }}>Computational Materials & Modelling</option>
                                <option value="Electronic Magnetic & Optical Materials" {{ old('subject_area') == 'Electronic Magnetic & Optical Materials' ? 'selected' : '' }}>Electronic Magnetic & Optical Materials</option>
                                <option value="Energy Materials & Technology" {{ old('subject_area') == 'Energy Materials & Technology' ? 'selected' : '' }}>Energy Materials & Technology</option>
                                <option value="Environmental & Green Materials" {{ old('subject_area') == 'Environmental & Green Materials' ? 'selected' : '' }}>Environmental & Green Materials</option>
                                <option value="Functional Materials" {{ old('subject_area') == 'Functional Materials' ? 'selected' : '' }}>Functional Materials</option>
                                <option value="Nanomaterials & Nanotechnology" {{ old('subject_area') == 'Nanomaterials & Nanotechnology' ? 'selected' : '' }}>Nanomaterials & Nanotechnology</option>
                                <option value="Polymer Science & Technology" {{ old('subject_area') == 'Polymer Science & Technology' ? 'selected' : '' }}>Polymer Science & Technology</option>
                                <option value="Structural & Engineering Materials" {{ old('subject_area') == 'Structural & Engineering Materials' ? 'selected' : '' }}>Structural & Engineering Materials</option>
                                <option value="Sustainable Construction & Building Materials" {{ old('subject_area') == 'Sustainable Construction & Building Materials' ? 'selected' : '' }}>Sustainable Construction & Building Materials</option>
                                <option value="Thin Films Materials Surface & Interface" {{ old('subject_area') == 'Thin Films Materials Surface & Interface' ? 'selected' : '' }}>Thin Films Materials Surface & Interface</option>
                                <option value="Other" {{ old('subject_area') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row" id="otherSubjectAreaContainer" style="{{ old('subject_area') == 'Other' ? '' : 'display: none;' }}">
                        <div class="col-md-12 form-group">
                            <label>Other Subject Area</label>
                            <input type="text" class="form-control" name="other_subject_area" value="{{ old('other_subject_area') }}">
                        </div>
                    </div>
                </div>

                <!-- Academic Information Section -->
                <div class="form-section">
                    <h2>Academic Information</h2>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Current Position</label>
                            <input type="text" class="form-control" name="current_position" value="{{ old('current_position') ?? $user->current_position }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Affiliation</label>
                            <input type="text" class="form-control" name="academic_affiliation" value="{{ old('academic_affiliation') ?? $user->academic_affiliation }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>City</label>
                            <input type="text" class="form-control" name="city" value="{{ old('city') ?? $user->city }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Country of Affiliation</label>
                            <select class="form-select" name="academic_country" required>
                                <option value="" selected>Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ (old('academic_country') ?? $user->academic_country) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Website</label>
                            <input type="url" class="form-control" name="website" value="{{ old('website') ?? $user->website }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>ORCID</label>
                            <input type="text" class="form-control" name="orcid" value="{{ old('orcid') ?? $user->orcid }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Researcher ID</label>
                            <input type="text" class="form-control" name="researcher_id" value="{{ old('researcher_id') ?? $user->researcher_id }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Scopus ID</label>
                            <input type="text" class="form-control" name="scopus_id" value="{{ old('scopus_id') ?? $user->scopus_id }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Google Scholar URL</label>
                            <input type="url" class="form-control" name="google_scholar" value="{{ old('google_scholar') ?? $user->google_scholar }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>H-Index</label>
                            <input type="number" class="form-control" name="h_index" value="{{ old('h_index') ?? $user->h_index }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Number of Publications</label>
                            <input type="number" class="form-control" name="publications" value="{{ old('publications') ?? $user->publications }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Research Interest</label>
                            <textarea class="form-control" name="research_interest" rows="3" oninput="countWords(this, 'researchInterestCount')" maxlength="300">{{ old('research_interest') ?? $user->research_interest }}</textarea>
                            <small id="researchInterestCount" class="word-count">0/300 words</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Research Summary</label>
                            <textarea class="form-control" name="research_summary" rows="3" oninput="countWords(this, 'researchSummaryCount')" maxlength="300">{{ old('research_summary') }}</textarea>
                            <small id="researchSummaryCount" class="word-count">0/300 words</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Achievements</label>
                            <textarea class="form-control" name="achievements" rows="3" oninput="countWords(this, 'achievementsCount')" maxlength="300">{{ old('achievements') ?? $user->achievements }}</textarea>
                            <small id="achievementsCount" class="word-count">0/300 words</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Key Publications</label>
                            <textarea class="form-control" name="key_publications" rows="3" oninput="countWords(this, 'publicationsCount')" maxlength="300">{{ old('key_publications') ?? $user->key_publications }}</textarea>
                            <small id="publicationsCount" class="word-count">0/300 words</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Motivation Letter</label>
                            <textarea class="form-control" name="motivation_letter" rows="3" oninput="countWords(this, 'motivationLetterCount')" maxlength="300">{{ old('motivation_letter') }}</textarea>
                            <small id="motivationLetterCount" class="word-count">0/300 words</small>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="form-section">
                    <div class="form-group">
                        <div class="checkbox-container">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">
                                I agree to the <a href="#">Terms and Conditions</a> and HEREBY CERTIFY that the information 
                                provided in this form is complete, true and correct to the best of my knowledge.
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-submit">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleOtherInput() {
            const subjectAreaDropdown = document.querySelector('select[name="subject_area"]');
            const otherSubjectAreaContainer = document.getElementById('otherSubjectAreaContainer');
            
            if (subjectAreaDropdown.value === 'Other') {
                otherSubjectAreaContainer.style.display = 'block';
            } else {
                otherSubjectAreaContainer.style.display = 'none';
            }
        }

        function countWords(textarea, countId) {
            const words = textarea.value.trim().split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;
            document.getElementById(countId).innerText = `${wordCount}/300 words`;
            
            if (wordCount > 300) {
                textarea.value = words.slice(0, 300).join(' ');
                document.getElementById(countId).innerText = `300/300 words`;
            }
        }

        function validateAge() {
            const dobInput = document.querySelector('input[name="date_of_birth"]');
            const dobValue = dobInput.value;
            if (!dobValue) return;

            const dobDate = new Date(dobValue);
            const today = new Date();

            let age = today.getFullYear() - dobDate.getFullYear();
            const monthDiff = today.getMonth() - dobDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
                age--;
            }

            if (age < 18) {
                alert('Members should be at least 18 years old.');
                dobInput.value = '';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleOtherInput();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.querySelector('select[name="country"]');
            const countryCodeInput = document.getElementById('country_code');
            
            // Update country code when country changes
            countrySelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                countryCodeInput.value = selectedOption.dataset.code || '';
            });
            
            // Initialize country code if a country is already selected
            if (countrySelect.value) {
                const selectedOption = countrySelect.options[countrySelect.selectedIndex];
                countryCodeInput.value = selectedOption.dataset.code || '';
            }
        });
    </script>
@endsection