@extends('layouts.afterlogin')

@section('content')
    <title>IAAM Nomination Form</title>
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

        .select-wrapper {
            position: relative;
        }

        .select-wrapper:after {
            content: "▼";
            font-size: 12px;
            color: #666;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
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
            background-color: #218838;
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
    </style>

    <div class="container">
        <div class="header">
            <h1>Nomination Form</h1>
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

            <form method="POST" action="{{ route('nomination.form.store') }}">
                @csrf

                <div class="form-section">
                    <h2>Personal Information</h2>

                    <div class="form-group">
                        <label>Title</label>
                        <select name="title" required>
                            <option value="">Select Title</option>
                            <option value="Mr" {{ (old('title') ?? $user->title) == 'Mr' ? 'selected' : '' }}>Mr.</option>
                            <option value="Ms" {{ (old('title') ?? $user->title) == 'Ms' ? 'selected' : '' }}>Ms.</option>
                            <option value="Dr" {{ (old('title') ?? $user->title) == 'Dr' ? 'selected' : '' }}>Dr.</option>
                            <option value="Prof" {{ (old('title') ?? $user->title) == 'Prof' ? 'selected' : '' }}>Prof.
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') ?? $user->first_name }}" required>
                    </div>

                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') ?? $user->last_name }}" required>
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') ?? $user->date_of_birth }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ (old('gender') ?? $user->gender) == 'Male' ? 'selected' : '' }}>Male
                            </option>
                            <option value="Female" {{ (old('gender') ?? $user->gender) == 'Female' ? 'selected' : '' }}>Female
                            </option>
                            <option value="Other" {{ (old('gender') ?? $user->gender) == 'Other' ? 'selected' : '' }}>Other
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Work Email</label>
                        <input type="email" name="work_email" value="{{ old('work_email') ?? $user->email }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alternative Email</label>
                        <input type="email" name="alternative_email"
                            value="{{ old('alternative_email') ?? $user->alternative_email }}">
                    </div>

                    <div class="form-group">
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
                    <div class="form-group">
                        <label>Country Code</label>
                        <input type="text" class="form-control" name="country_code" id="country_code" 
                            value="{{ old('country_code') ?? $user->country_code }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Work Phone</label>
                        <input type="tel" name="work_phone" value="{{ old('work_phone') ?? $user->work_phone }}">
                    </div>

                    <div class="form-group">
                        <label>Nomination Category</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <optgroup label="Advanced Materials Awards">
                                <option value="researcher-of-the-year">Researcher of the Year</option>
                                <option value="innovation-award">Innovation Award</option>
                                <option value="fellow">Advanced Materials Fellow</option>
                                <option value="scientist-award">Advanced Materials Scientist Award</option>
                                <option value="young-scientist-award">Advanced Materials Young Scientist Award</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Subject Area</label>
                        <select name="subject_area" required>
                            <option value="">Select Subject Area</option>
                            <option value="Biomaterials & Biodevices">Biomaterials & Biodevices</option>
                            <option value="Catalytic Materials">Catalytic Materials</option>
                            <option value="Composite & Ceramic Materials">Composite & Ceramic Materials</option>
                            <option value="Computational Materials & Modelling">Computational Materials & Modelling</option>
                            <option value="Electronic Magnetic & Optical Materials">Electronic Magnetic & Optical Materials
                            </option>
                            <option value="Energy Materials & Technology">Energy Materials & Technology</option>
                            <option value="Environmental & Green Materials">Environmental & Green Materials</option>
                            <option value="Functional Materials">Functional Materials</option>
                            <option value="Nanomaterials & Nanotechnology">Nanomaterials & Nanotechnology</option>
                            <option value="Polymer Science & Technology">Polymer Science & Technology</option>
                            <option value="Structural & Engineering Materials">Structural & Engineering Materials</option>
                            <option value="Sustainable Construction & Building Materials">Sustainable Construction &
                                Building Materials</option>
                            <option value="Thin Films Materials Surface & Interface">Thin Films Materials Surface &
                                Interface</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Other Subject Area</label>
                        <input type="text" name="other_subject_area" value="{{ old('other_subject_area') }}">
                    </div>
                </div>

                <div class="form-section">
                    <h2>Academic Information</h2>

                    <div class="form-group">
                        <label>Current Position</label>
                        <input type="text" name="current_position"
                            value="{{ old('current_position') ?? $user->current_position }}" required>
                    </div>

                    <div class="form-group">
                        <label>Affiliation</label>
                        <input type="text" name="affiliation"
                            value="{{ old('affiliation') ?? $user->academic_affiliation }}" required>
                    </div>

                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" value="{{ old('city') ?? $user->city }}" required>
                    </div>

                    <div class="form-group">
                        <label>Country of Affiliation</label>
                        <input type="text" name="country_of_affiliation"
                            value="{{ old('country_of_affiliation') ?? $user->academic_country }}" required>
                    </div>

                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="website" value="{{ old('website') ?? $user->website }}">
                    </div>

                    <div class="form-group">
                        <label>ORCID</label>
                        <input type="text" name="orcid" value="{{ old('orcid') ?? $user->orcid }}">
                    </div>

                    <div class="form-group">
                        <label>Researcher ID</label>
                        <input type="text" name="researcher_id" value="{{ old('researcher_id') ?? $user->researcher_id }}">
                    </div>

                    <div class="form-group">
                        <label>Scopus ID</label>
                        <input type="text" name="scopus_id" value="{{ old('scopus_id') ?? $user->scopus_id }}">
                    </div>

                    <div class="form-group">
                        <label>Google Scholar URL</label>
                        <input type="url" name="google_scholar"
                            value="{{ old('google_scholar') ?? $user->google_scholar }}">
                    </div>

                    <div class="form-group">
                        <label>H-Index</label>
                        <input type="number" name="h_index" value="{{ old('h_index') ?? $user->h_index }}">
                    </div>

                    <div class="form-group">
                        <label>Number of Publications</label>
                        <input type="number" name="publications_count" value="{{ old('publications_count') }}">
                    </div>

                    <div class="form-group">
                        <label>Research Interest</label>
                        <textarea name="research_interest"
                            maxlength="300">{{ old('research_interest') ?? $user->research_interest }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Research Summary</label>
                        <textarea name="research_summary" maxlength="300">{{ old('research_summary') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Achievements</label>
                        <textarea name="achievements"
                            maxlength="300">{{ old('achievements') ?? $user->achievements }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Key Publications</label>
                        <textarea name="publications"
                            maxlength="300">{{ old('publications') ?? $user->key_publications }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Motivation Letter</label>
                        <textarea name="motivation_letter" maxlength="300">{{ old('motivation_letter') }}</textarea>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-group">
                        <div style="display: flex; align-items: center;">
                            <input type="checkbox" name="terms" required style="margin-right: 10px;">
                            <label>
                                I agree to the Terms and Conditions and HEREBY CERTIFY that the information 
                                provided in this form is complete, true and correct to the best of my knowledge.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Nominator Information</h2>

                    <div class="form-group">
                        <label>Title</label>
                        <select name="nominator_title" required>
                            <option value="">Select Title</option>
                            <option value="Prof">Prof.</option>
                            <option value="Dr">Dr.</option>
                            <option value="Mr">Mr.</option>
                            <option value="Ms">Ms.</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="nominator_name" value="{{ old('nominator_name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Your Email</label>
                        <input type="email" name="nominator_email" value="{{ old('nominator_email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Your Affiliation</label>
                        <input type="text" name="nominator_affiliation" value="{{ old('nominator_affiliation') }}" required>
                    </div>
                </div>

                <div class="form-group" style="text-align: center; margin-top: 30px;">
                    <button type="submit" class="btn btn-submit">Submit Nomination</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleOtherInput() {
            const subjectAreaDropdown = document.getElementById('subject_area');
            const otherSubjectAreaContainer = document.getElementById('otherSubjectAreaContainer');
            const otherSubjectAreaInput = document.getElementById('other_subject_area');

            if (subjectAreaDropdown.value === 'Other') {
                otherSubjectAreaContainer.style.display = 'block';
                otherSubjectAreaInput.required = true;
            } else {
                otherSubjectAreaContainer.style.display = 'none';
                otherSubjectAreaInput.required = false;
                otherSubjectAreaInput.value = '';
            }
        }

        function countWords(textarea, countDisplayId) {
            const maxLength = 300;
            const words = textarea.value.trim().split(/\s+/);
            const wordCount = words.length === 1 && words[0] === '' ? 0 : words.length;
            const countDisplay = document.getElementById(countDisplayId);

            countDisplay.textContent = `${wordCount}/${maxLength} words`;

            if (textarea.value.length > maxLength) {
                textarea.value = textarea.value.slice(0, maxLength);
            }
        }

        // Trigger initial state on page load
        document.addEventListener('DOMContentLoaded', function () {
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