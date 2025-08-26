@extends('layouts.afterlogin')

@section('content')
    <title>IAAM Conference Registration</title>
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
    </style>

    <div class="container">
        <div class="header">
            <h1>Conference Registration Form</h1>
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

            <form method="POST" action="{{ route('user.congress.store') }}">
                @csrf
                <div class="form-section">
                    <h2>Congress Selection</h2>
                    <div class="form-group">
                        <label for="congress" class="required">Congress Name</label>
                        <div class="select-wrapper">
                            <select class="form-control" id="event_id" name="event_id" required>
                                <option value="">Select Congress</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}"
                                        {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Organization/Institution Information</h2>
                    
                    <div class="form-group">
                        <label for="organization_name" class="required">Organization/Institution Name</label>
                        <input type="text" name="organization_name" id="organization_name" value="{{ old('organization_name', $user->affiliation ?? '') }}" class="@error('organization_name') is-invalid @enderror" required>
                        @error('organization_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="vat_number">VAT - Nr</label>
                        <input type="text" name="vat_number" id="vat_number" value="{{ old('vat_number', $user->vat_number ?? '') }}" class="@error('vat_number') is-invalid @enderror">
                        @error('vat_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="checkbox-container" style="margin-top: 10px;">
                            <input type="checkbox" name="no_vat_number" id="no_vat_number" {{ old('no_vat_number', $user->no_vat_number ?? false) ? 'checked' : '' }}>
                            <label for="no_vat_number" style="display: inline;">No VAT number</label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Personal Information</h2>

                    <div class="form-group">
                        <label for="title" class="required">Title</label>
                        <select name="title" id="title" class="@error('title') is-invalid @enderror" required>
                            <option value="">Select Title</option>
                            <option value="Mr" {{ old('title', $user->title ?? '') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                            <option value="Ms" {{ old('title', $user->title ?? '') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                            <option value="Dr" {{ old('title', $user->title ?? '') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                            <option value="Prof" {{ old('title', $user->title ?? '') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                        </select>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="first_name" class="required">First Name</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" class="@error('first_name') is-invalid @enderror" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name', $user->middle_name ?? '') }}" class="@error('middle_name') is-invalid @enderror">
                        @error('middle_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="required">Last Name</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" class="@error('last_name') is-invalid @enderror" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender" class="required">Gender</label>
                        <select name="gender" id="gender" class="@error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender', $user->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $user->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', $user->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                            <option value="prefer_not_to_say" {{ old('gender', $user->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="required">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" class="@error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="work_phone">Work Phone</label>
                        <input type="tel" name="work_phone" id="work_phone" value="{{ old('work_phone', $user->work_phone ?? '') }}" class="@error('work_phone') is-invalid @enderror">
                        @error('work_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="required">Phone Number</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone ?? '') }}" class="@error('phone') is-invalid @enderror" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="alt_email">Alternative Email</label>
                        <input type="email" name="alternative_email" id="alternative_email" value="{{ old('alternative_email', $user->alternative_email ?? $user->alternative_email ?? '') }}" class="@error('alt_email') is-invalid @enderror">
                        @error('alt_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth ?? '') }}" class="@error('date_of_birth') is-invalid @enderror">
                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="country" class="required">Country</label>
                        <select name="country_id" id="country" class="form-select @error('country_id') is-invalid @enderror" required>
                            <option value="" disabled selected>Select your country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $user->country_id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="current_position" class="required">Current Position</label>
                        <input type="text" name="current_position" id="current_position" value="{{ old('current_position', $user->current_position ?? '') }}" class="@error('current_position') is-invalid @enderror" required>
                        @error('current_position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="academic_affiliation">Academic Affiliation</label>
                        <input type="text" name="academic_affiliation" id="academic_affiliation" value="{{ old('academic_affiliation', $user->academic_affiliation ?? '') }}" class="@error('academic_affiliation') is-invalid @enderror">
                        @error('academic_affiliation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $user->city ?? '') }}" class="@error('city') is-invalid @enderror">
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="highest_qualification">Highest Qualification</label>
                        <input type="text" name="highest_qualification" id="highest_qualification" value="{{ old('highest_qualification', $user->highest_qualification ?? '') }}" class="@error('highest_qualification') is-invalid @enderror">
                        @error('highest_qualification')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="website">Website</label>
                        <input type="url" name="website" id="website" value="{{ old('website', $user->website ?? '') }}" class="@error('website') is-invalid @enderror">
                        @error('website')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="orcid">ORCID</label>
                        <input type="text" name="orcid" id="orcid" value="{{ old('orcid', $user->orcid ?? '') }}" class="@error('orcid') is-invalid @enderror">
                        @error('orcid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="research_interest">Research Interest</label>
                        <textarea name="research_interest" id="research_interest" class="@error('research_interest') is-invalid @enderror">{{ old('research_interest', $user->research_interest ?? '') }}</textarea>
                        @error('research_interest')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h2>Emergency Contact</h2>
                    
                    <div class="form-group">
                        <label for="emergency_name">Emergency Contact Name</label>
                        <input type="text" name="emergency_name" id="emergency_name" value="{{ old('emergency_name', $user->emergency_name ?? '') }}" class="@error('emergency_name') is-invalid @enderror">
                        @error('emergency_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_relation">Relationship</label>
                        <input type="text" name="emergency_relation" id="emergency_relation" value="{{ old('emergency_relation', $user->emergency_relation ?? '') }}" class="@error('emergency_relation') is-invalid @enderror">
                        @error('emergency_relation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_email">Emergency Email</label>
                        <input type="email" name="emergency_email" id="emergency_email" value="{{ old('emergency_email', $user->emergency_email ?? '') }}" class="@error('emergency_email') is-invalid @enderror">
                        @error('emergency_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_phone">Emergency Phone</label>
                        <input type="tel" name="emergency_phone" id="emergency_phone" value="{{ old('emergency_phone', $user->emergency_phone ?? '') }}" class="@error('emergency_phone') is-invalid @enderror">
                        @error('emergency_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h2>Postal Information</h2>
                    
                    <div class="form-group">
                        <label for="permanent_address">Permanent Address</label>
                        <textarea name="permanent_address" id="permanent_address" class="@error('permanent_address') is-invalid @enderror">{{ old('permanent_address', $user->permanent_address ?? '') }}</textarea>
                        @error('permanent_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="postal_code">Postal Code</label>
                        <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->postal_code ?? '') }}" class="@error('postal_code') is-invalid @enderror">
                        @error('postal_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="postal_country">Postal Country</label>
                        <select name="postal_country" id="postal_country" class="@error('postal_country') is-invalid @enderror">
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->name }}" {{ old('postal_country', $user->postal_country ?? '') == $country->name ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('postal_country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h2>Registration Options</h2>
                    
                    <div class="form-group">
                        <label for="registration_type" class="required">Registration Type</label>
                        <select name="registration_type" id="registration_type" class="@error('registration_type') is-invalid @enderror" required>
                            <option value="">Select Registration Type</option>
                            <option value="academic" {{ old('registration_type', $user->registration_type ?? '') == 'academic' ? 'selected' : '' }}>Academic Registration</option>
                            <option value="industry" {{ old('registration_type', $user->registration_type ?? '') == 'industry' ? 'selected' : '' }}>Industry Registration</option>
                            <option value="student" {{ old('registration_type', $user->registration_type ?? '') == 'student' ? 'selected' : '' }}>Student Registration</option>
                            <option value="exhibitor" {{ old('registration_type', $user->registration_type ?? '') == 'exhibitor' ? 'selected' : '' }}>Exhibitor Registration</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="participation_type" class="required">Participation Type</label>
                        <select name="participation_type" id="participation_type" class="@error('participation_type') is-invalid @enderror" required>
                            <option value="">Select Participation Type</option>
                            <option value="in_person" {{ old('participation_type') == 'in_person' ? 'selected' : '' }}>In-Person</option>
                            <option value="virtual" {{ old('participation_type') == 'virtual' ? 'selected' : '' }}>Virtual</option>
                        </select>
                        @error('participation_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="submit_abstract" class="required">Do you plan to submit an abstract?</label>
                        <select name="submit_abstract" id="submit_abstract" class="@error('submit_abstract') is-invalid @enderror" required>
                            <option value="">Select Option</option>
                            <option value="1" {{ old('submit_abstract', $user->submit_abstract ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('submit_abstract', $user->submit_abstract ?? '') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                        @error('submit_abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" id="abstract_title_container" style="{{ old('submit_abstract', $user->submit_abstract ?? '') == 'yes' ? '' : 'display: none;' }}">
                        <label for="abstract_title">Tentative Abstract Title</label>
                        <input type="text" name="abstract_title" id="abstract_title" value="{{ old('abstract_title', $user->abstract_title ?? '') }}" class="@error('abstract_title') is-invalid @enderror">
                        @error('abstract_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h2>Additional Information</h2>
                    
                    <div class="form-group">
                        <label for="dietary">Dietary Requirements</label>
                        <textarea name="dietary" id="dietary" class="@error('dietary') is-invalid @enderror">{{ old('dietary', $user->dietary ?? '') }}</textarea>
                        @error('dietary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="accessibility">Accessibility Requirements</label>
                        <textarea name="accessibility" id="accessibility" class="@error('accessibility') is-invalid @enderror">{{ old('accessibility', $user->accessibility ?? '') }}</textarea>
                        @error('accessibility')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group" style="text-align: center; margin-top: 30px;">
                    <button type="submit" class="btn btn-submit">Register</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const abstractSubmissionSelect = document.getElementById('submit_abstract');
            const abstractTitleContainer = document.getElementById('abstract_title_container');
            
            abstractSubmissionSelect.addEventListener('change', function() {
                if (this.value === 'yes') {
                    abstractTitleContainer.style.display = 'block';
                } else {
                    abstractTitleContainer.style.display = 'none';
                }
            });
        });
    </script>
@endsection