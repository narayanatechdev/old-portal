@extends('layouts.afterlogin')

@section('content')
    <title>IAAM Abstract Submission Form</title>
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
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 4px;
        }
        
        .header h1 {
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .form-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            min-height: 200px;
            resize: vertical;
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
        
        .author-container {
            background-color: #f9f9f9;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .author-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .author-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .author-fields {
                grid-template-columns: 1fr;
            }
        }
        
        .btn {
            background-color: #2b5978;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #1d3d52;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .btn-add {
            background-color: #2b5978;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-add:hover {
            background-color: #2b5978;
        }

        .btn-submit {
            background-color: #2b5978;
            padding: 12px 20px;
            font-size: 18px;
        }
        
        .btn-submit:hover {
            background-color: #2b5978;
        }
        
        .note {
            background-color: #f8f9fa;
            border-left: 4px solid #2b5978;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .toolbar {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-bottom: none;
            padding: 10px;
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
        }
        
        .toolbar button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #555;
            padding: 5px 10px;
            border-radius: 4px;
        }
        
        .toolbar button:hover {
            background-color: #f0f0f0;
        }
        
        .invalid-feedback {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .is-invalid {
            border-color: #e74c3c !important;
        }
        
        .affiliation-row {
            display: flex;
            gap: 10px;
        }
        
        .affiliation-row input {
            flex-grow: 1;
        }
        
        .biography-note {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
    </style>

    <div class="container">
        <div class="header">
            <h1>Abstract Submission - IAAM Conference</h1>
            <p>Submit your research abstract for review and consideration at our upcoming conferences.</p>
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
        
            <form id="abstract-form" method="POST" action="{{ route('user.abstract.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-section">
                    <h2>Congress Information</h2>
                    
                    <div class="form-group">
                        <label for="congress" class="required">Congress Name</label>
                        <div class="select-wrapper">
                            <select class="form-control" id="event_id" name="event_id" required onchange="fetchTopics()">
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

                    
                  

                 <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="session" class="form-label">Congress Topic</label>
                                            <select class="form-control" id="topic_id" name="topic_congress_id"
                                                onchange="fetchThemes()" required>
                                                <option value="0">Please Select Here</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="session" class="form-label">Congress Session</label>
                                            <select class="form-control" id="theme_id" name="theme_id" required>
                                                <option value="0">Please Select</option>
                                            </select>
                                        </div>
                                    </div>

    
                    <div class="form-group">
                        <label for="presentation_mode" class="required">Mode of Presentation</label>
                        <div class="select-wrapper">
                            <select class="form-control" id="mode_id" name="mode_id" required class="@error('mode_id') is-invalid @enderror">
                                                <option value="">Please Select</option>
                                                @foreach($modes as $mode)
                                                <option value="{{ $mode->id }}"
                                                    {{ old('mode_id') == $mode->id ? 'selected' : '' }}>
                                                    {{ $mode->title }}</option>
                                                @endforeach
                             </select>
                        </div>
                        @error('mode_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                </div>
                
                <div class="form-section">
                    <h2>Abstract Information</h2>
                    
                    <div class="form-group">
                        <label for="title" class="required">Title</label>
                        <input type="text" id="title" name="abstract_title" required maxlength="50" placeholder="Enter the full title of your abstract. Capitalize only the first letter of the first word." value="{{ old('abstract_title') }}" class="@error('title') is-invalid @enderror">
                        <span class="word-count">{{ old('abstract_title') ? strlen(old('abstract_title')) : '0' }}/50</span>
                        @error('abstract_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="abstract" class="required">Abstract</label>
                        <div class="note">
                            <p>Please enter your abstract (min 300 words max 500 words). Do not include the following in this field:</p>
                            <ul>
                                <li>Keywords</li>
                                <li>Authors & Affiliations</li>
                                <li>The heading "Abstract"</li>
                            </ul>
                        </div>
                        <div class="toolbar">
                            <button type="button" title="Bold"><strong>B</strong></button>
                            <button type="button" title="Italic"><em>I</em></button>
                            <button type="button" title="Underline"><u>U</u></button>
                            <button type="button" title="Subscript">X₂</button>
                            <button type="button" title="Superscript">X²</button>
                        </div>
                        <textarea id="abstract" name="abstract" required placeholder="Enter your abstract here..." class="@error('abstract') is-invalid @enderror">{{ old('abstract') }}</textarea>
                        <span class="word-count">{{ old('abstract') ? str_word_count(old('abstract')) : '0' }}/300</span>
                        @error('abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="keywords">Keywords (max 5)</label>
                        <input type="text" id="keyword1" name="keywords[0]" placeholder="Keyword 1" class="mb-2" value="{{ old('keywords.0') }}">
                        <input type="text" id="keyword2" name="keywords[1]" placeholder="Keyword 2" class="mb-2" value="{{ old('keywords.1') }}">
                        <input type="text" id="keyword3" name="keywords[2]" placeholder="Keyword 3" class="mb-2" value="{{ old('keywords.2') }}">
                        <input type="text" id="keyword4" name="keywords[3]" placeholder="Keyword 4" value="{{ old('keywords.3') }}">
                        <input type="text" id="keyword5" name="keywords[4]" placeholder="Keyword 5" value="{{ old('keywords.4') }}">
                        @error('keywords')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h2>Graphical Abstract</h2>
                    
                    <div class="note">
                        <p>Upload a graphical abstract to visually represent your research. This is optional.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="abstract_file">Graphical Abstract Image</label>
                        <input type="file" id="abstract_file" name="abstract_file" accept="image/*" class="form-control">
                        <small class="text-muted">Accepted formats: JPG, PNG, TIFF. Maximum file size: 10 MB.</small>
                        @error('abstract_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="note">
                        <p>Tips for creating an effective graphical abstract:</p>
                        <ul>
                            <li>Clearly illustrate the key findings of your research</li>
                            <li>Use high-resolution images</li>
                            <li>Include concise text and visual elements</li>
                            <li>Ensure all text is legible</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>Authors Information</h2>
                    
                    <div class="note">
                        <p>You MUST enter the names of ALL authors here - including yourself if you are an author - in the order in which you wish them to appear in the printed text. Names omitted here will NOT be printed in the author index or the final program.</p>
                        <p>Please enter names in the format: First/Given Name - John, Last/Family Name - Smith</p>
                        <p>Please include the email addresses for each author (do not use one email address for all authors). This will allow us to identify if authors are also co-authors on other pieces of work at the conference.</p>
                    </div>
                    
                    <div id="authors-container">
                        @if (old('authors') && count(old('authors')) > 0)
                            @foreach (old('authors') as $key => $author)
                                <div class="author-container" id="author-{{ $key + 1 }}">
                                    <div class="author-header">
                                        <h3>Author {{ $key + 1 }}</h3>
                                        @if ($key > 0)
                                            <button type="button" class="btn btn-secondary" onclick="removeAuthor({{ $key + 1 }})">Remove</button>
                                        @endif
                                    </div>
                                    
                                    <div class="author-fields">
                                        <div class="form-group">
                                            <label for="authors[{{ $key }}][first_name]" class="required">First Name</label>
                                            <input type="text" id="authors[{{ $key }}][first_name]" name="authors[{{ $key }}][first_name]" required value="{{ $author['first_name'] ?? '' }}" class="@error('authors.'.$key.'.first_name') is-invalid @enderror">
                                            @error('authors.'.$key.'.first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="authors[{{ $key }}][last_name]" class="required">Last Name</label>
                                            <input type="text" id="authors[{{ $key }}][last_name]" name="authors[{{ $key }}][last_name]" required value="{{ $author['last_name'] ?? '' }}" class="@error('authors.'.$key.'.last_name') is-invalid @enderror">
                                            @error('authors.'.$key.'.last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="authors[{{ $key }}][email]" class="required">Email</label>
                                            <input type="email" id="authors[{{ $key }}][email]" name="authors[{{ $key }}][email]" required value="{{ $author['email'] ?? '' }}" class="@error('authors.'.$key.'.email') is-invalid @enderror">
                                            @error('authors.'.$key.'.email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="authors[{{ $key }}][presenting]">Presenting Author</label>
                                            <div class="checkbox-container">
                                                <input type="radio" id="authors[{{ $key }}][presenting]" name="authors[{{ $key }}][presenting]" {{ isset($author['presenting']) ? 'checked' : '' }}>
                                                <label for="authors[{{ $key }}][presenting]">This author will present at the conference</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="authors[{{ $key }}][presenting]">Presenting Author</label>
                                        <div class="checkbox-container">
                                            <input type="radio" 
                                                id="authors_presenting_{{ $key }}" 
                                                name="presenting_author" 
                                                value="{{ $key }}" 
                                                {{ isset($author['presenting']) && $author['presenting'] ? 'checked' : '' }}>
                                            <label for="authors_presenting_{{ $key }}">This author will present at the conference</label>
                                        </div>
                                    </div>

                                 
                                    <div class="form-group presenting-photo" id="photo-container-{{ $key }}" 
                                        style="{{ isset($author['presenting']) && $author['presenting'] ? '' : 'display:none;' }}">
                                        <label for="authors[{{ $key }}][photo]">Upload Photo (Optional)</label>
                                        <input type="file" id="authors[{{ $key }}][photo]" name="authors[{{ $key }}][photo]" accept="image/*">
                                        
                                        @if(!empty($author['photo_url']))
                                            <p>Existing: <a href="{{ $author['photo_url'] }}" target="_blank">View Photo</a></p>
                                        @endif
                                    </div>

                                    <script>
                                        // toggle photo upload only for selected presenting author
                                        document.querySelectorAll('input[name="presenting_author"]').forEach(radio => {
                                            radio.addEventListener('change', function () {
                                                document.querySelectorAll('.presenting-photo').forEach(div => div.style.display = 'none');
                                                const selectedKey = this.value;
                                                const photoDiv = document.getElementById('photo-container-' + selectedKey);
                                                if (photoDiv) photoDiv.style.display = '';
                                            });
                                        });
                                    </script>
                                    
                                    @if (isset($author['affiliations']) && count($author['affiliations']) > 1)
                                        @foreach (array_slice($author['affiliations'], 1) as $affKey => $affiliation)
                                            <div class="form-group">
                                                <label for="authors[{{ $key }}][affiliations][{{ $affKey + 1 }}]">Affiliation {{ $affKey + 2 }}</label>
                                                <div class="affiliation-row">
                                                    <input type="text" id="authors[{{ $key }}][affiliations][{{ $affKey + 1 }}]" name="authors[{{ $key }}][affiliations][{{ $affKey + 1 }}]" placeholder="Institution/Organization, Department, City, Country" value="{{ $affiliation }}">
                                                    <button type="button" class="btn btn-secondary" onclick="this.parentElement.parentElement.remove()">Remove</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                    
                                    <button type="button" class="btn btn-add" onclick="addAffiliation({{ $key + 1 }})">+ Add Another Affiliation</button>
                                    
                                    <!-- Biography Field -->
                                    <div class="form-group">
                                        <label for="authors[{{ $key }}][biography]" class="required">Biography</label>
                                        <textarea id="authors[{{ $key }}][biography]" name="authors[{{ $key }}][biography]" required placeholder="Enter author biography (100-400 words)" class="@error('authors.'.$key.'.biography') is-invalid @enderror" oninput="updateWordCount(event, {{ $key }})">{{ $author['biography'] ?? '' }}</textarea>
                                        <!-- <span class="word-count">{{ old('authors.'.$key.'.biography') ? str_word_count(old('authors.'.$key.'.biography')) : '0' }}/400 (min 100 words)</span> -->
                                        <span id="word-count-{{ $key }}" class="word-count">{{ old('authors.'.$key.'.biography') ? str_word_count(old('authors.'.$key.'.biography')) : '0' }}/400 (min 100 words)</span>
                                        <p class="biography-note">For presenting authors, this biography will be used in conference materials. Please write in third person.</p>
                                        @error('authors.'.$key.'.biography')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="author-container" id="author-1">
                                <div class="author-header">
                                    <h3>Author 1</h3>
                                </div>
                                
                                <div class="author-fields">
                                    <div class="form-group">
                                        <label for="authors[0][first_name]" class="required">First Name</label>
                                        <input type="text" id="authors[0][first_name]" name="authors[0][first_name]" required class="@error('authors.0.first_name') is-invalid @enderror">
                                        @error('authors.0.first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="authors[0][last_name]" class="required">Last Name</label>
                                        <input type="text" id="authors[0][last_name]" name="authors[0][last_name]" required class="@error('authors.0.last_name') is-invalid @enderror">
                                        @error('authors.0.last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="authors[0][email]" class="required">Email</label>
                                        <input type="email" id="authors[0][email]" name="authors[0][email]" required class="@error('authors.0.email') is-invalid @enderror">
                                        @error('authors.0.email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="authors[0][presenting]">Presenting Author</label>
                                        <div class="checkbox-container">
                                            <input type="checkbox" id="authors[0][presenting]" name="authors[0][presenting]">
                                            <label for="authors[0][presenting]">This author will present at the conference</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="authors[0][affiliations][0]" class="required">Affiliation 1</label>
                                    <input type="text" id="authors[0][affiliations][0]" name="authors[0][affiliations][0]" required placeholder="Institution/Organization, Department, City, Country" class="@error('authors.0.affiliations.0') is-invalid @enderror">
                                    @error('authors.0.affiliations.0')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <button type="button" class="btn btn-add" onclick="addAffiliation(1)">+ Add Another Affiliation</button>
                                
                                <!-- Biography Field -->
                                <div class="form-group">
                                    <label for="authors[0][biography]" class="required">Biography</label>
                                    <textarea id="authors[0][biography]" name="authors[0][biography]" required placeholder="Enter author biography (100-400 words)" class="@error('authors.0.biography') is-invalid @enderror" oninput="updateWordCount(event,0)"></textarea>
                                     <span id="word-count-0" class="word-count">{{ old('authors.0.biography') ? str_word_count(old('authors.0.biography')) : '0' }}/400 (min 100 words)</span>
                                    <p class="biography-note">For presenting authors, this biography will be used in conference materials. Please write in third person.</p>
                                    @error('authors.0.biography')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <button type="button" class="btn btn-add" onclick="addAuthor()" style="margin-top: 20px;">+ Add Another Author</button>
                </div>
                
                <div class="form-section">
                    <h2>Agreements & Confirmations</h2>
                    
                    <div class="form-group">
                        <label for="author_approval" class="required">Author Approval</label>
                        <div class="checkbox-container">
                            <input type="checkbox" id="author_approval" name="author_approval" required {{ old('author_approval') ? 'checked' : '' }} class="@error('author_approval') is-invalid @enderror" value="1">
                            <label for="author_approval">I confirm that this submission has been approved by all authors. I have informed my co-authors that I am submitting their email address to IAAM and that IAAM may contact them to invite them to register for this event.</label>
                        </div>
                        @error('author_approval')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="copyright" class="required">Copyright</label>
                        <div class="checkbox-container">
                            <input type="checkbox" id="copyright" name="copyright" required {{ old('copyright') ? 'checked' : '' }} class="@error('copyright') is-invalid @enderror" value="1">
                            <label for="copyright">I confirm that I have copyright permission to use any images included within this submission, including the abstract and any subsequent paper, poster or presentation.</label>
                        </div>
                        @error('copyright')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="author_attend" class="required">Author Attendance</label>
                        <div class="checkbox-container">
                            <input type="checkbox" id="author_attend" name="author_attend" required {{ old('author_attend') ? 'checked' : '' }} class="@error('author_attend') is-invalid @enderror" value="1">
                            <label for="author_attend">I confirm that at least one author will register in full to attend and present the paper at the Conference.</label>
                        </div>
                        @error('author_attend')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="data_protection">Data Protection</label>
                        <div class="checkbox-container">
                            <input type="checkbox" id="data_protection" name="data_protection" {{ old('data_protection') ? 'checked' : '' }} value="1">
                            <label for="data_protection">IAAM may send you updates, offers and other information about relevant products, services and events. If you do not wish to receive such messages, please tick this box.</label>
                        </div>
                    </div>
                    
                    <div class="note">
                        <h4>Acknowledgement</h4>
                        <p>After you click 'Submit' you will receive an acknowledgement email with a reference number for the submission. Please note this email may sometimes get filtered to the spam/junk folder or be blocked entirely by your organization's firewall.</p>
                        <p>Automated acknowledgement emails will be sent for both incomplete as well as complete submissions. Please read the acknowledgement email carefully to check if any mandatory questions have been left unanswered. If this is the case, please log back into the submissions form and complete all mandatory fields.</p>
                    </div>
                </div>
                
                <div class="form-group" style="text-align: center; margin-top: 30px;">
                    <button type="submit" class="btn btn-submit">Submit Abstract</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>

            function fetchTopics() {
        var eventId = $('#event_id').val();
        if (eventId) {
            $.ajax({
                url: "{{ route('get.topics') }}",
                method: "POST",
                data: {
                    event_id: eventId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    var $topicSelect = $('#topic_id');
                    $topicSelect.empty(); // Clear previous options
                    $topicSelect.append('<option value="">Select a Topic</option>');
                    $.each(data, function(index, topic) {
                        $topicSelect.append('<option value="' + topic.id + '">' + topic.title +
                            '</option>');
                    });
                }
            });
        } else {
            $('#topic_id').empty().append('<option value="">Select a topic</option>');
            $('#theme_id').empty().append('<option value="">Select a session</option>');
        }
    }

    function fetchThemes() {
        var topicCongressId = $('#topic_id').val();
        if (topicCongressId) {
            $.ajax({
                url: "{{ route('get.themes') }}",
                method: "POST",
                data: {
                    topic_congress_id: topicCongressId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    var $themeSelect = $('#theme_id');
                    $themeSelect.empty(); // Clear previous options
                    $themeSelect.append('<option value="">Select a session</option>');
                    $.each(data, function(index, theme) {
                        $themeSelect.append('<option value="' + theme.id + '">' + theme.title +
                            '</option>');
                    });
                }
            });
        } else {
            $('#theme_id').empty().append('<option value="">Select a session</option>');
        }
    }
       
       function updateWordCount(event, key) {
            const textArea = event.target;
            const wordLimit = 400;

          

            textArea.addEventListener('input', function (e) {
                const words = this.value.trim().split(/\s+/).filter(Boolean);
                const wordCount = words.length;

                if (wordCount > wordLimit) {
                    // Prevent exceeding the limit by trimming the text
                    this.value = words.slice(0, wordLimit).join(" ");
                }

                // Update word count display
                this.nextElementSibling.textContent = `${Math.min(wordCount, wordLimit)}/400 (min 100 words)`;
                
                // Add or remove invalid class based on word count
                if (wordCount < 50 || wordCount > 400) {
                    textArea.classList.add('is-invalid');
                } else {
                    textArea.classList.remove('is-invalid');
                }
            });

            textArea.addEventListener('keydown', function (e) {
                const words = this.value.trim().split(/\s+/).filter(Boolean);
                if (words.length >= wordLimit && 
                    e.key.length === 1 && // Only block actual character input
                    !window.getSelection().toString() // Allow replacing selected text
                ) {
                    e.preventDefault();
                }
            });

            textArea.addEventListener('paste', function (e) {
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const currentWords = this.value.trim().split(/\s+/).filter(Boolean);
                const pasteWords = paste.trim().split(/\s+/).filter(Boolean);

                if (currentWords.length + pasteWords.length > wordLimit) {
                    e.preventDefault();
                    const allowedWords = wordLimit - currentWords.length;
                    this.value += " " + pasteWords.slice(0, allowedWords).join(" ");
                    this.nextElementSibling.textContent = `${Math.min(wordLimit, currentWords.length + allowedWords)}/400 (min 100 words)`;
                }
            });
        }

        function getWordCount(text) {
            return text.trim().split(/\s+/).filter(Boolean).length;
        }


        // Function to add another author
        function addAuthor() {
            const authorsContainer = document.getElementById('authors-container');
            const authorCount = authorsContainer.children.length + 1;
            
            const authorDiv = document.createElement('div');
            authorDiv.className = 'author-container';
            authorDiv.id = `author-${authorCount}`;
            
            authorDiv.innerHTML = `
                <div class="author-header">
                    <h3>Author ${authorCount}</h3>
                    <button type="button" class="btn btn-secondary" onclick="removeAuthor(${authorCount})">Remove</button>
                </div>
                
                <div class="author-fields">
                    <div class="form-group">
                        <label for="authors[${authorCount-1}][first_name]" class="required">First Name</label>
                        <input type="text" id="authors[${authorCount-1}][first_name]" name="authors[${authorCount-1}][first_name]" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="authors[${authorCount-1}][last_name]" class="required">Last Name</label>
                        <input type="text" id="authors[${authorCount-1}][last_name]" name="authors[${authorCount-1}][last_name]" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="authors[${authorCount-1}][email]" class="required">Email</label>
                        <input type="email" id="authors[${authorCount-1}][email]" name="authors[${authorCount-1}][email]" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="authors[${authorCount-1}][presenting]">Presenting Author</label>
                        <div class="checkbox-container">
                            <input type="checkbox" id="authors[${authorCount-1}][presenting]" name="authors[${authorCount-1}][presenting]">
                            <label for="authors[${authorCount-1}][presenting]">This author will present at the conference</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="authors[${authorCount-1}][affiliations][0]" class="required">Affiliation 1</label>
                    <input type="text" id="authors[${authorCount-1}][affiliations][0]" name="authors[${authorCount-1}][affiliations][0]" required placeholder="Institution/Organization, Department, City, Country">
                </div>
                
                <button type="button" class="btn btn-add" onclick="addAffiliation(${authorCount})">+ Add Another Affiliation</button>
                
                <div class="form-group">
                    <label for="authors[${authorCount-1}][biography]" class="required">Biography</label>
                    <textarea id="authors[${authorCount-1}][biography]" name="authors[${authorCount-1}][biography]" required placeholder="Enter author biography (100-400 words)" oninput="updateWordCount(event, ${authorCount-1})"></textarea>
                    <span id="word-count-${authorCount-1}" class="word-count">0/400 (min 100 words)</span>
                    <p class="biography-note">For presenting authors, this biography will be used in conference materials. Please write in third person.</p>
                </div>
            `;
            
            authorsContainer.appendChild(authorDiv);
        }
        
        // Function to remove an author
        function removeAuthor(authorId) {
            const authorDiv = document.getElementById(`author-${authorId}`);
            authorDiv.remove();
            
            // Renumber remaining authors
            const authorsContainer = document.getElementById('authors-container');
            const authorDivs = authorsContainer.getElementsByClassName('author-container');
            
            for (let i = 0; i < authorDivs.length; i++) {
                const currentId = i + 1;
                authorDivs[i].id = `author-${currentId}`;
                
                const header = authorDivs[i].getElementsByTagName('h3')[0];
                header.textContent = `Author ${currentId}`;
                
                if (currentId > 1) {
                    const removeButton = authorDivs[i].querySelector('.btn-secondary');
                    removeButton.setAttribute('onclick', `removeAuthor(${currentId})`);
                }
            }
        }
        
        // Function to add another affiliation
        function addAffiliation(authorId) {
            const authorDiv = document.getElementById(`author-${authorId}`);
            
            // Get current affiliation count by counting inputs for this author
            const existingAffiliations = authorDiv.querySelectorAll(`input[name^="authors[${authorId - 1}][affiliations]"]`);
            const newIndex = existingAffiliations.length;

            const formGroup = document.createElement('div');
            formGroup.className = 'form-group';

            formGroup.innerHTML = `
                <label for="authors[${authorId - 1}][affiliations][${newIndex}]">Affiliation ${newIndex + 1}</label>
                <div class="affiliation-row">
                    <input type="text" id="authors[${authorId - 1}][affiliations][${newIndex}]" name="authors[${authorId - 1}][affiliations][${newIndex}]" placeholder="Institution/Organization, Department, City, Country">
                    <button type="button" class="btn btn-secondary" onclick="this.parentElement.parentElement.remove()">Remove</button>
                </div>
            `;

            const addButton = authorDiv.querySelector('.btn-add');
            authorDiv.insertBefore(formGroup, addButton);
        }

        
        // Update word counts
        document.getElementById('title').addEventListener('input', function() {
            const count = this.value.length;
            this.nextElementSibling.textContent = `${count}/50`;
        });
        
        const textarea = document.getElementById('abstract');
        const wordLimit = 500;

        function getWordCount(text) {
            return text.trim().split(/\s+/).filter(Boolean).length;
        }

        textarea.addEventListener('input', function (e) {
            const words = this.value.trim().split(/\s+/).filter(Boolean);
            const wordCount = words.length;

            if (wordCount > wordLimit) {
                // Prevent exceeding the limit by trimming the text
                this.value = words.slice(0, wordLimit).join(" ");
            }

            this.nextElementSibling.textContent = `${Math.min(wordCount, wordLimit)}/300`;
        });

        textarea.addEventListener('keydown', function (e) {
            const words = this.value.trim().split(/\s+/).filter(Boolean);
            if (words.length >= wordLimit && 
                e.key.length === 1 && // Only block actual character input
                !window.getSelection().toString() // Allow replacing selected text
            ) {
                e.preventDefault();
            }
        });

        textarea.addEventListener('paste', function (e) {
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const currentWords = this.value.trim().split(/\s+/).filter(Boolean);
            const pasteWords = paste.trim().split(/\s+/).filter(Boolean);

            if (currentWords.length + pasteWords.length > wordLimit) {
                e.preventDefault();
                const allowedWords = wordLimit - currentWords.length;
                this.value += " " + pasteWords.slice(0, allowedWords).join(" ");
                this.nextElementSibling.textContent = `${wordLimit}/300`;
            }
        });

        
        // Form submission validation
       document.getElementById('abstract-form').addEventListener('submit', function(e) {
            // Validate biography lengths
            const biographyFields = document.querySelectorAll('textarea[name*="[biography]"]');
            let isValid = true;
            
            biographyFields.forEach(field => {
                const wordCount = field.value.trim().split(/\s+/).filter(Boolean).length;
                if (wordCount < 50 || wordCount > 400) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    if (!field.nextElementSibling.nextElementSibling.classList.contains('invalid-feedback')) {
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        errorDiv.textContent = 'Biography must be between 50 and 400 words.';
                        field.parentNode.insertBefore(errorDiv, field.nextElementSibling.nextSibling);
                    }
                } else {
                    field.classList.remove('is-invalid');
                    if (field.nextElementSibling.nextElementSibling.classList.contains('invalid-feedback')) {
                        field.nextElementSibling.nextElementSibling.remove();
                    }
                }
            });
    
        if (!isValid) {
            e.preventDefault();
            alert('Please ensure all biographies are between 50 and 400 words.');
        }
     });


        $(document).ready(function() {
            // Listen for change on the subject_area dropdown

            var subjectAreaId = $('#subject_area').val(); // Get the selected subject area
            if (subjectAreaId) {
                loadResearchFields(subjectAreaId);
            }

            $('#subject_area').change(function() {
                var subjectAreaId = $(this).val();
                loadResearchFields(subjectAreaId);
             });   

              function loadResearchFields(subjectAreaId) {
                   // alert(subjectAreaId);
                if (subjectAreaId) {
                    // Make an AJAX request to fetch the research fields for the selected subject area
                    $.ajax({
                        url: '/research-fields/' + subjectAreaId,  // Ensure this route is correct
                        type: 'GET',
                        success: function(data) {
                            // Clear the previous research field options
                            $('#research_field').empty();
                            $('#research_field').append('<option value="">Select Research Field</option>');

                            // Add the research fields to the dropdown
                            $.each(data, function(index, field) {
                                
                                $('#research_field').append('<option value="' + field.id + '">' + field.name + '</option>');
                            });

                            var selectedResearchField = '{{ old('research_field_id') }}'; // Get the old value
                            if (selectedResearchField) {
                                $('#research_field').val(selectedResearchField);
                                if (selectedResearchField) {
                                    document.getElementById('research_field').dispatchEvent(new Event('change'));
                                }
                            }
                        }
                    });
                } else {
                    // If no subject area is selected, reset the research field dropdown
                    $('#research_field').empty();
                    $('#research_field').append('<option value="">Select Research Field</option>');
                }
            }

            
        });


        document.getElementById('research_field').addEventListener('change', function() {
            const fieldId = this.value;
            if (fieldId) {
                fetch(`/research-directions/${fieldId}`)
                    .then(response => response.json())
                    .then(data => {
                        const directionsContainer = document.querySelector('#checkbox-container');
                        directionsContainer.innerHTML = ''; // Clear previous directions

                        // Get the old selected directions from the server-side (blade template)
                        const selectedDirections = @json(old('directions', [])); // Pass old values to JavaScript

                        // Add new directions as checkboxes
                        data.directions.forEach((direction, index) => {
                            const isChecked = selectedDirections.includes(direction.id.toString());
                            const checkboxHTML = `
                                <div class="checkbox-container">
                                    <input type="checkbox" id="direction${index + 1}" name="directions[]" value="${direction.id}" ${isChecked ? 'checked' : ''}>
                                    <label for="direction${index + 1}">${direction.name}</label>
                                </div>
                            `;
                            directionsContainer.innerHTML += checkboxHTML;
                        });
                    });
            }
        });

     window.addEventListener('load', function() {
        const fieldId = document.getElementById('research_field').value;
        if (fieldId) {
            document.getElementById('research_field').dispatchEvent(new Event('change'));
        }
    });


        
    </script>
@endsection