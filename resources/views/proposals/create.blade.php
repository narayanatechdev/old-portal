<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IAAM Session/Symposium Proposal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header {
            border-bottom: 2px solid black;
            padding: 10px 20px;
            display: flex;
            align-items: center;
        }
        .header img {
            height: 100px;
            margin-right: 20px;
        }
        .header .header-text {
            flex-grow: 1;
        }
        .header .header-text h3 {
            font-size: 1.5rem;
            margin: 0;
            color: #1D3E9B;
        }
        .header .header-text p {
            margin: 0;
        }
        .header .header-text a {
            color: #1D3E9B;
            text-decoration: none;
        }
        .header .header-text a:hover {
            text-decoration: underline;
        }
        .proposal-title {
            font-weight: bold;
            font-size: 1.25rem;
            text-align: center;
            margin: 10px 0 20px;
            padding: 10px 0;
            background-color: #f8f9fa;
        }
        .form-label {
            font-weight: bold;
        }
        
    .form-container {
        border: 1px solid #ddd; /* Light gray border */
        border-radius: 10px; /* Rounded corners */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        padding: 20px; /* Internal spacing */
        background-color: #ffffff; /* White background for contrast */
    }

    </style>
</head>
<body>
    
    <!-- Form -->
    <div class="container my-5">
        <div class="form-container">
            <div class="header">
                <img src="https://iaamonline.org/image/setting/1704818354IAAM-Logo-SVG.svg" alt="IAAM Logo">
                <div class="header-text">
                    <h3>International Association of Advanced Materials</h3>
                    <p>A non-profit research organization, Org. nr. 802503-6784</p>
                    <p>Gammalkilsvägen 18, Ulrika 590 53, Sweden</p>
                    <p>
                        Web: <a href="https://www.iaamonline.org" target="_blank">www.iaamonline.org</a> | 
                        Email: <a href="mailto:communication@iaamonline.org">communication@iaamonline.org</a>
                    </p>
                </div>
            </div>
        <h2 class="text-center my-4">Proposal for Organising Event/Session/Symposium</h2>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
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
        <form action="/proposal" method="POST">
            @csrf
        
            <!-- Conference Selection -->
            <div class="mb-4">
                <label for="conference" class="form-label">Select Event Category</label>
                <select class="form-select @error('conference') is-invalid @enderror" id="conference" name="conference" required>
                    <option value="">Choose a conference...</option>
                    <option value="Advanced Materials Congress" {{ old('conference') == 'Advanced Materials Congress' ? 'selected' : '' }}>Advanced Materials Congress</option>
                    <option value="European Conclave" {{ old('conference') == 'European Conclave' ? 'selected' : '' }}>European Conclave</option>
                </select>
                @error('conference')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Mode of Organization -->
            <div class="mb-4">
                <label class="form-label">Mode of Organization</label>
                <div class="form-check">
                    <input class="form-check-input @error('mode') is-invalid @enderror" type="radio" name="mode" id="physical" value="Physical/Onsite" {{ old('mode') == 'Physical/Onsite' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="physical">Physical/Onsite</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input @error('mode') is-invalid @enderror" type="radio" name="mode" id="online" value="Online/Virtual" {{ old('mode') == 'Online/Virtual' ? 'checked' : '' }}>
                    <label class="form-check-label" for="online">Online/Virtual</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input @error('mode') is-invalid @enderror" type="radio" name="mode" id="hybrid" value="Hybrid" {{ old('mode') == 'Hybrid' ? 'checked' : '' }}>
                    <label class="form-check-label" for="hybrid">Hybrid (Online, Onsite, On-demand)</label>
                </div>
                @error('mode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Session Details -->
            <div class="mb-4">
                <label for="session_title" class="form-label">Proposed Title of the Event/Session/Symposium (100 characters max.)</label>
                <input type="text" class="form-control @error('session_title') is-invalid @enderror" id="session_title" name="session_title" value="{{ old('session_title') }}" maxlength="100" required>
                @error('session_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small id="titleCounter" class="text-muted">0/100 characters</small>
            </div>
        
            <div class="mb-4">
                <label for="introduction" class="form-label">Introduction (200 characters max.)</label>
                <textarea class="form-control @error('introduction') is-invalid @enderror" id="introduction" name="introduction" rows="2" maxlength="200" required>{{ old('introduction') }}</textarea>
                @error('introduction')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small id="introCounter" class="text-muted">0/200 characters</small>
            </div>
        
            <div class="mb-4">
                <label for="scope" class="form-label">Scope (2500 characters max.)</label>
                <textarea class="form-control @error('scope') is-invalid @enderror" id="scope" name="scope" rows="5" maxlength="2500" required>{{ old('scope') }}</textarea>
                @error('scope')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small id="scopeCounter" class="text-muted">0/2500 characters</small>
            </div>
        
            <!-- Principal Organizer -->
            <div class="mb-4">
                <label class="form-label">Principal Organizer</label>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <select class="form-select @error('title') is-invalid @enderror" name="title" required>
                            <option value="">Select Title</option>
                            <option value="Mr." {{ old('title') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                            <option value="Ms." {{ old('title') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                            <option value="Dr." {{ old('title') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                            <option value="Prof." {{ old('title') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                        </select>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control @error('affiliation') is-invalid @enderror" name="affiliation" placeholder="Affiliation" value="{{ old('affiliation') }}" required>
                        @error('affiliation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" placeholder="Address" value="{{ old('address') }}" required>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control @error('country') is-invalid @enderror" name="country" placeholder="Country" value="{{ old('country') }}" required>
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="email" class="form-control @error('alt_email') is-invalid @enderror" name="alt_email" placeholder="Alternative Email Address" value="{{ old('alt_email') }}">
                        @error('alt_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        
            <!-- Co-organizers -->
            <div class="mb-4">
                <label class="form-label">Co-Organizers (Maximum 4)</label>
                <div id="co-organizers-container">
                    @for($i = 0; $i < 4; $i++)
                    <div class="co-organizer mb-4" id="co-organizer-{{$i+1}}">
                        <label class="form-label">Co-Organizer {{$i+1}}</label>
                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-4 mb-3">
                                <select class="form-select @error('co_organizers.'.$i.'.title') is-invalid @enderror" name="co_organizers[{{$i}}][title]">
                                    <option value="">Select Title</option>
                                    <option value="Mr." {{ old('co_organizers.'.$i.'.title') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                                    <option value="Ms." {{ old('co_organizers.'.$i.'.title') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                                    <option value="Dr." {{ old('co_organizers.'.$i.'.title') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                                    <option value="Prof." {{ old('co_organizers.'.$i.'.title') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                                </select>
                                @error('co_organizers.'.$i.'.title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- First Name -->
                            <div class="col-md-4 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.first_name') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][first_name]" 
                                    placeholder="First Name" 
                                    value="{{ old('co_organizers.'.$i.'.first_name') }}">
                                @error('co_organizers.'.$i.'.first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div class="col-md-4 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.last_name') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][last_name]" 
                                    placeholder="Last Name" 
                                    value="{{ old('co_organizers.'.$i.'.last_name') }}">
                                @error('co_organizers.'.$i.'.last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Affiliation -->
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.affiliation') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][affiliation]" 
                                    placeholder="Affiliation" 
                                    value="{{ old('co_organizers.'.$i.'.affiliation') }}">
                                @error('co_organizers.'.$i.'.affiliation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.address') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][address]" 
                                    placeholder="Address" 
                                    value="{{ old('co_organizers.'.$i.'.address') }}">
                                @error('co_organizers.'.$i.'.address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Country -->
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.country') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][country]" 
                                    placeholder="Country" 
                                    value="{{ old('co_organizers.'.$i.'.country') }}">
                                @error('co_organizers.'.$i.'.country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control @error('co_organizers.'.$i.'.phone') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][phone]" 
                                    placeholder="Phone Number" 
                                    value="{{ old('co_organizers.'.$i.'.phone') }}">
                                @error('co_organizers.'.$i.'.phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control @error('co_organizers.'.$i.'.email') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][email]" 
                                    placeholder="Email Address" 
                                    value="{{ old('co_organizers.'.$i.'.email') }}">
                                @error('co_organizers.'.$i.'.email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Alternative Email -->
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control @error('co_organizers.'.$i.'.alt_email') is-invalid @enderror" 
                                    name="co_organizers[{{$i}}][alt_email]" 
                                    placeholder="Alternative Email Address" 
                                    value="{{ old('co_organizers.'.$i.'.alt_email') }}">
                                @error('co_organizers.'.$i.'.alt_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <!-- Delete Button -->
                        <button type="button" class="btn btn-danger btn-sm delete-co-organizer" data-id="{{$i+1}}">Delete</button>
                    </div>
                    @endfor
                </div>
                
                <!-- Button to Add More Co-Organizers -->
                <button type="button" id="add-co-organizer" class="btn btn-outline-primary">Add Co-Organizer</button>
            </div>
        
            <!-- Other Fields -->
            <div class="mb-4">
                <label for="speakers" class="form-label">Tentative List of Speakers</label>
                <textarea class="form-control @error('speakers') is-invalid @enderror" id="speakers" name="speakers" rows="4" required>{{ old('speakers') }}</textarea>
                @error('speakers')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-4">
                <label for="committee_members" class="form-label">Tentative List of Scientific Committee Members</label>
                <textarea class="form-control @error('committee_members') is-invalid @enderror" id="committee_members" name="committee_members" rows="5" required>{{ old('committee_members') }}</textarea>
                @error('committee_members')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-4">
                <label for="sponsors" class="form-label">Tentative List of Major Sponsors</label>
                <textarea class="form-control @error('sponsors') is-invalid @enderror" id="sponsors" name="sponsors" rows="5">{{ old('sponsors') }}</textarea>
                @error('sponsors')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-4">
                <label for="expected_attendees" class="form-label">Expected Number of Speakers, Presenters, and Delegates</label>
                <input type="number" class="form-control @error('expected_attendees') is-invalid @enderror" id="expected_attendees" name="expected_attendees" value="{{ old('expected_attendees') }}" required>
                @error('expected_attendees')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Proposed Date and Place -->
            <div class="mb-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="proposed_date" class="form-label">Proposed Date</label>
                        <input type="date" class="form-control @error('proposed_date') is-invalid @enderror" id="proposed_date" name="proposed_date" value="{{ old('proposed_date') }}" required>
                        @error('proposed_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="proposed_place" class="form-label">Proposed Place</label>
                        <input type="text" class="form-control @error('proposed_place') is-invalid @enderror" id="proposed_place" name="proposed_place" value="{{ old('proposed_place') }}" required>
                        @error('proposed_place')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        
            <!-- CAPTCHA Section -->
            <div class="col-md-12 my-3 mb-4">
                <div class="input-group">
                    <img src="{{ captcha_src() }}" alt="captcha" id="captchaImage" class="img-fluid rounded" style="max-height: 50px;">
                    <input type="text" id="captcha" name="captcha" class="form-control @error('captcha') is-invalid @enderror" placeholder="Enter the captcha" required style="max-width: 220px;">
                    <button class="btn btn-outline-secondary refresh-icon-btn" type="button" id="refreshCaptcha">&#x21bb;</button>
                </div>
                @error('captcha')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100" style="background-color: #1D3E9B">Submit Proposal</button>
        </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let coOrganizerCount = 0;
    const maxCoOrganizers = 4;
    const container = document.getElementById('co-organizers-container');
    const template = document.getElementById('co-organizer-template');
    const addButton = document.getElementById('add-co-organizer');

    // Add Co-organizer
    addButton.addEventListener('click', function() {
        if (coOrganizerCount >= maxCoOrganizers) {
            alert('Maximum of 4 co-organizers allowed');
            return;
        }

        const newCoOrganizer = template.content.cloneNode(true);
        const index = coOrganizerCount++;
        
        // Replace template index with actual index
        newCoOrganizer.innerHTML = newCoOrganizer.innerHTML.replace(/@{index}/g, index);
        
        container.appendChild(newCoOrganizer);
        updateAddButtonState();
    });

    // Delete Co-organizer
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-co-organizer')) {
            e.target.closest('.co-organizer').remove();
            coOrganizerCount--;
            updateAddButtonState();
        }
    });

    function updateAddButtonState() {
        addButton.disabled = coOrganizerCount >= maxCoOrganizers;
    }

    // Character counter functions
    const textAreas = document.querySelectorAll('textarea[maxlength]');
    textAreas.forEach(textarea => {
        const counter = document.getElementById(textarea.id + 'Counter');
        if (counter) {
            textarea.addEventListener('input', function() {
                counter.textContent = `${this.value.length}/${this.maxLength} characters`;
            });
        }
    });
});
</script>
<script>
    // Refresh CAPTCHA logic
    document.getElementById('refreshCaptcha').addEventListener('click', function () {
        const captchaImage = document.getElementById('captchaImage');
        captchaImage.src = '{{ captcha_src() }}' + '?' + Math.random();
    });
</script>
</body>
</html>
