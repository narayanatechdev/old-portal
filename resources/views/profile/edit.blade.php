@extends('layouts.afterlogin')
@section('content')
    <title>User Profile</title>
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
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-section {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .form-section h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: #2b5978;
            outline: none;
        }

        .btn {
            background-color: #2b5978;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #1d3d52;
        }

        /* Three-column layout */
        .profile-layout {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        .profile-column-1 {
            grid-column: 1;
        }

        .profile-column-2 {
            grid-column: 2;
        }

        .profile-column-3 {
            grid-column: 3;
        }

        .profile-avatar {
            text-align: center;
            margin-bottom: 20px;
        }

        .avatar-container {
            border: 1px solid #ddd;
            width: 200px;
            height: 250px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            text-align: center;
        }

        .profile-section {
            margin-bottom: 25px;
        }

        .profile-section h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .numbered-list {
            list-style-type: none;
            padding-left: 20px;
            margin: 0;
        }

        .numbered-list li {
            margin-bottom: 10px;
        }

        .compact-form .form-group {
            margin-bottom: 10px;
        }

        .compact-form label {
            font-size: 13px;
            margin-bottom: 3px;
        }

        .compact-form input,
        .compact-form select,
        .compact-form textarea {
            padding: 6px;
            font-size: 13px;
        }

        textarea {
            resize: vertical;
            min-height: 60px;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .profile-layout {
                grid-template-columns: 1fr 1fr;
            }

            .profile-column-3 {
                grid-column: 1 / span 2;
                grid-row: 2;
            }
        }

        @media (max-width: 768px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }

            .profile-column-1,
            .profile-column-2,
            .profile-column-3 {
                grid-column: 1;
            }

            .profile-column-2 {
                grid-row: 2;
            }

            .profile-column-3 {
                grid-row: 3;
            }
        }
    </style>
    <div class="container">
        <div class="header">
            <h1>Your Profile</h1>
        </div>

        <!-- Status Message -->
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Error Summary -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There were some problems with your input.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                class="compact-form">
                @csrf

                <div class="profile-layout">
                    <!-- Left Column -->
                    <div class="profile-column-1">
                        <div class="profile-section">
                            <h2>Personal Information</h2>
                            <ol class="numbered-list">
                                <li>
                                    <div class="form-group">
                                        <label for="title">Title</label>
                                        <input type="text" id="title" name="title"
                                            value="{{ old('title', $user->title ?? '') }}"
                                            class="@error('title') is-invalid @enderror">
                                        @error('title')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="first_name">First name</label>
                                        <input type="text" id="first_name" name="first_name"
                                            value="{{ old('first_name', $user->first_name ?? '') }}"
                                            class="@error('first_name') is-invalid @enderror">
                                        @error('first_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="last_name">Last Name</label>
                                        <input type="text" id="last_name" name="last_name"
                                            value="{{ old('last_name', $user->last_name ?? '') }}"
                                            class="@error('last_name') is-invalid @enderror">
                                        @error('last_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select id="gender" name="gender" class="@error('gender') is-invalid @enderror">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender', $user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender', $user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender', $user->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                            <option value="prefer_not_to_say" {{ old('gender', $user->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                        </select>
                                        @error('gender')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" id="email" name="email"
                                            value="{{ old('email', $user->email ?? '') }}"
                                            class="@error('email') is-invalid @enderror">
                                        @error('email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="phone">Phone number</label>
                                        <input type="text" id="phone" name="phone"
                                            value="{{ old('phone', $user->phone ?? '') }}"
                                            class="@error('phone') is-invalid @enderror">
                                        @error('phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="alt_email">Alternative Email Address</label>
                                        <input type="email" id="alt_email" name="alt_email"
                                            value="{{ old('alt_email', $user->alt_email ?? '') }}"
                                            class="@error('alt_email') is-invalid @enderror">
                                        @error('alt_email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="affiliation">Affiliation</label>
                                        <input type="text" id="affiliation" name="affiliation"
                                            value="{{ old('affiliation', $user->affiliation ?? '') }}"
                                            class="@error('affiliation') is-invalid @enderror">
                                        @error('affiliation')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="country">Country</label>
                                        <input type="text" id="country" name="country"
                                            value="{{ old('country', $user->country ?? '') }}"
                                            class="@error('country') is-invalid @enderror">
                                        @error('country')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="dietary">Dietary requirements</label>
                                        <textarea id="dietary" name="dietary" rows="2"
                                            class="@error('dietary') is-invalid @enderror">{{ old('dietary', $user->dietary ?? '') }}</textarea>
                                        @error('dietary')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="accessibility">Accessibility requirements</label>
                                        <textarea id="accessibility" name="accessibility" rows="2"
                                            class="@error('accessibility') is-invalid @enderror">{{ old('accessibility', $user->accessibility ?? '') }}</textarea>
                                        @error('accessibility')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- Middle Column -->
                    <div class="profile-column-2">
                        <div class="profile-section">
                            <h2>Academic Information</h2>
                            <div class="form-group">
                                <label for="current_position">Current Position</label>
                                <input type="text" id="current_position" name="current_position"
                                    value="{{ old('current_position', $user->current_position ?? '') }}"
                                    class="@error('current_position') is-invalid @enderror">
                                @error('current_position')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="academic_affiliation">Affiliation</label>
                                <input type="text" id="academic_affiliation" name="academic_affiliation"
                                    value="{{ old('academic_affiliation', $user->academic_affiliation ?? '') }}"
                                    class="@error('academic_affiliation') is-invalid @enderror">
                                @error('academic_affiliation')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" value="{{ old('city', $user->city ?? '') }}"
                                    class="@error('city') is-invalid @enderror">
                                @error('city')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="academic_country">Country</label>
                                <input type="text" id="academic_country" name="academic_country"
                                    value="{{ old('academic_country', $user->academic_country ?? '') }}"
                                    class="@error('academic_country') is-invalid @enderror">
                                @error('academic_country')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="highest_qualification">Highest qualification</label>
                                <input type="text" id="highest_qualification" name="highest_qualification"
                                    value="{{ old('highest_qualification', $user->highest_qualification ?? '') }}"
                                    class="@error('highest_qualification') is-invalid @enderror">
                                @error('highest_qualification')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website"
                                    value="{{ old('website', $user->website ?? '') }}"
                                    class="@error('website') is-invalid @enderror">
                                @error('website')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="orcid">ORCID</label>
                                <input type="text" id="orcid" name="orcid" value="{{ old('orcid', $user->orcid ?? '') }}"
                                    class="@error('orcid') is-invalid @enderror">
                                @error('orcid')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="researcher_id">ResearcherID</label>
                                <input type="text" id="researcher_id" name="researcher_id"
                                    value="{{ old('researcher_id', $user->researcher_id ?? '') }}"
                                    class="@error('researcher_id') is-invalid @enderror">
                                @error('researcher_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="scopus_id">Scopus ID</label>
                                <input type="text" id="scopus_id" name="scopus_id"
                                    value="{{ old('scopus_id', $user->scopus_id ?? '') }}"
                                    class="@error('scopus_id') is-invalid @enderror">
                                @error('scopus_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="google_scholar">Google Scholar URL</label>
                                <input type="text" id="google_scholar" name="google_scholar"
                                    value="{{ old('google_scholar', $user->google_scholar ?? '') }}"
                                    class="@error('google_scholar') is-invalid @enderror">
                                @error('google_scholar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="h_index">H-index</label>
                                <input type="text" id="h_index" name="h_index"
                                    value="{{ old('h_index', $user->h_index ?? '') }}"
                                    class="@error('h_index') is-invalid @enderror">
                                @error('h_index')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="publications">Number of Publications</label>
                                <input type="number" id="publications" name="publications"
                                    value="{{ old('publications', $user->publications ?? '') }}"
                                    class="@error('publications') is-invalid @enderror">
                                @error('publications')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="profile-section">
                            <div class="form-group">
                                <label for="research_interest">Research Interest</label>
                                <textarea id="research_interest" name="research_interest" rows="3"
                                    class="@error('research_interest') is-invalid @enderror">{{ old('research_interest', $user->research_interest ?? '') }}</textarea>
                                @error('research_interest')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="achievements">Achievements</label>
                                <textarea id="achievements" name="achievements" rows="3"
                                    placeholder="List of professional achievements, honors, patents"
                                    class="@error('achievements') is-invalid @enderror">{{ old('achievements', $user->achievements ?? '') }}</textarea>
                                @error('achievements')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="key_publications">Five Key Publications</label>
                                <textarea id="key_publications" name="key_publications" rows="3"
                                    placeholder="List five key publications"
                                    class="@error('key_publications') is-invalid @enderror">{{ old('key_publications', $user->key_publications ?? '') }}</textarea>
                                @error('key_publications')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="profile-column-3">
                        <div class="profile-avatar">
                            <div class="avatar-container">
                                @if(isset($user->avatar) && !empty($user->avatar))
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile Avatar"
                                        style="max-width: 100%; max-height: 180px; padding: 1rem">
                                @else
                                    <div>Avatar image</div>
                                @endif
                                <input type="file" id="avatar" name="avatar" accept="image/*" style="display: none;"
                                    class="@error('avatar') is-invalid @enderror">
                                <button type="button" class="btn" style="margin-top: 10px;">
                                    {{ isset($user->avatar) && !empty($user->avatar) ? 'Change Image' : 'Upload Image' }}
                                </button>
                                @error('avatar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="profile-section">
                            <h2>Emergency Contact</h2>
                            <ol class="numbered-list">
                                <li>
                                    <div class="form-group">
                                        <label for="emergency_name">Name</label>
                                        <input type="text" id="emergency_name" name="emergency_name"
                                            value="{{ old('emergency_name', $user->emergency_name ?? '') }}"
                                            class="@error('emergency_name') is-invalid @enderror">
                                        @error('emergency_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="emergency_relation">Relation</label>
                                        <input type="text" id="emergency_relation" name="emergency_relation"
                                            value="{{ old('emergency_relation', $user->emergency_relation ?? '') }}"
                                            class="@error('emergency_relation') is-invalid @enderror">
                                        @error('emergency_relation')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="emergency_email">Email Id</label>
                                        <input type="email" id="emergency_email" name="emergency_email"
                                            value="{{ old('emergency_email', $user->emergency_email ?? '') }}"
                                            class="@error('emergency_email') is-invalid @enderror">
                                        @error('emergency_email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="emergency_phone">Phone Number</label>
                                        <input type="text" id="emergency_phone" name="emergency_phone"
                                            value="{{ old('emergency_phone', $user->emergency_phone ?? '') }}"
                                            class="@error('emergency_phone') is-invalid @enderror">
                                        @error('emergency_phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                            </ol>
                        </div>

                        <div class="profile-section">
                            <h2>Postal Information</h2>
                            <ol class="numbered-list">
                                <li>
                                    <div class="form-group">
                                        <label for="permanent_address">Permanent Address</label>
                                        <textarea id="permanent_address" name="permanent_address" rows="2"
                                            class="@error('permanent_address') is-invalid @enderror">{{ old('permanent_address', $user->permanent_address ?? '') }}</textarea>
                                        @error('permanent_address')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="postal_code">Postal Code</label>
                                        <input type="text" id="postal_code" name="postal_code"
                                            value="{{ old('postal_code', $user->postal_code ?? '') }}"
                                            class="@error('postal_code') is-invalid @enderror">
                                        @error('postal_code')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                                <li>
                                    <div class="form-group">
                                        <label for="postal_country">Country</label>
                                        <input type="text" id="postal_country" name="postal_country"
                                            value="{{ old('postal_country', $user->postal_country ?? '') }}"
                                            class="@error('postal_country') is-invalid @enderror">
                                        @error('postal_country')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </li>
                            </ol>
                        </div>

                        <div class="form-group" style="text-align: center; margin-top: 20px;">
                            <button type="submit" class="btn">Save Profile</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const avatarInput = document.getElementById('avatar');
            const avatarContainer = document.querySelector('.avatar-container');
            const avatarImage = avatarContainer.querySelector('img');
            const uploadButton = avatarContainer.querySelector('button');

            // Function to handle file selection
            avatarInput.addEventListener('change', function (e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function (e) {
                        // Update the image preview
                        if (avatarImage) {
                            avatarImage.src = e.target.result;
                        } else {
                            // If no image element exists, create one
                            const newImage = document.createElement('img');
                            newImage.src = e.target.result;
                            newImage.alt = 'Profile Avatar';
                            newImage.style.maxWidth = '100%';
                            newImage.style.maxHeight = '180px';
                            newImage.style.padding = '1rem';
                            avatarContainer.insertBefore(newImage, uploadButton);
                        }

                        // Update the button text
                        uploadButton.textContent = 'Change Image';
                    };

                    reader.readAsDataURL(e.target.files[0]);
                }
            });

            // Trigger file input when the button is clicked
            uploadButton.addEventListener('click', function () {
                avatarInput.click();
            });
        });
    </script>
@endsection