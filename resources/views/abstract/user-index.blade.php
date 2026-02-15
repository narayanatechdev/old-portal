@extends('layouts.afterlogin')
{{-- <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script> --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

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
        .ck-editor__editable {
            min-height: 120px;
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
                                            <label for="session" class="form-label required">Congress Topic</label>
                                            <select class="form-control" id="topic_id" name="topic_congress_id"
                                                onchange="fetchThemes()" required>
                                                <option value="0">Please Select Here</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="session" class="form-label required">Congress Session</label>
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
    <!-- <input type="text" id="title" name="abstract_title" required maxlength="120" placeholder="Enter the full title of your abstract. Capitalize only the first letter of the first word." value="{{ old('abstract_title') }}" class="@error('title') is-invalid @enderror"> -->

                        <textarea id="abstract_title" name="abstract_title" required maxlength="120" 
    placeholder="Enter the full title of your abstract. Capitalize only the first letter of the first word."
    class="@error('abstract_title') is-invalid @enderror">{{ old('abstract_title') }}</textarea>


                        <span class="word-count">{{ old('abstract_title') ? strlen(old('abstract_title')) : '0' }}/120</span>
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
                       
                        <textarea id="abstract" name="abstract" required placeholder="Enter your abstract here..." class="@error('abstract') is-invalid @enderror">{{ old('abstract') }}</textarea>
                        <span class="word-count">{{ old('abstract') ? str_word_count(old('abstract')) : '0' }}/300</span>
                        @error('abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="keywords" class="required">Keywords (max 5)</label>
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
                    <h2 class="required">Acknowledgement</h2>
                     <textarea id="acknowledgement" name="acknowledgement" required placeholder="Enter your Acknowledgement" class="@error('acknowledgement') is-invalid @enderror">{{ old('acknowledgement') }}</textarea>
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
                
                <div class="container mt-4">
                <h4 class="mb-4 required">Authors</h4>

                <div id="authors-container">
                @php
                $oldAuthors = old('authors', [['first_name' => '', 'last_name' => '', 'email' => '', 'affiliations' => [''], 'biography' => '']]);
                @endphp

                @foreach ($oldAuthors as $index => $author)
                <div class="author-container border rounded p-3 mb-4" id="author-{{ $index }}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="required">Author {{ $index + 1 }}</h5>
                    @if ($index > 0)
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeAuthor({{ $index }})">Remove</button>
                    @endif
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>First Name</label>
                        <input type="text" name="authors[{{ $index }}][first_name]" value="{{ $author['first_name'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Last Name</label>
                        <input type="text" name="authors[{{ $index }}][last_name]" value="{{ $author['last_name'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" name="authors[{{ $index }}][email]" value="{{ $author['email'] }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Presenting Author</label><br>
                    <input type="radio" name="presenting_author" value="{{ $index }}" {{ old('presenting_author') == $index ? 'checked' : '' }}>
                    <span class="ms-2">Mark as Presenting Author</span>
                </div>

          
                <div class="mb-3">
                    <label>Upload Image</label>
                    <input type="file" name="authors[{{ $index }}][photo]" class="form-control" accept="image/*">
                </div>

                <div class="affiliations-section mb-3">
                    <label>Affiliations</label>
                    <div id="affiliations-{{ $index }}">
                        @foreach ($author['affiliations'] as $affIndex => $affiliation)
                            <div class="input-group mb-2">
                                <input type="text" name="authors[{{ $index }}][affiliations][]" value="{{ $affiliation }}" class="form-control" required>
                                @if ($affIndex > 0)
                                    <button type="button" class="btn btn-danger" onclick="this.parentNode.remove()">Remove</button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addAffiliation({{ $index }})">Add Affiliation</button>
                </div>

                <div class="mb-3">
                    <label>Biography (100–400 words)</label>
                    <textarea name="authors[{{ $index }}][biography]" class="form-control biography-text" rows="4" oninput="updateWordCount(event, {{ $index }})">{{ $author['biography'] }}</textarea>
                    <small id="bio-count-{{ $index }}">Word count: 0</small>
                </div>
                </div>
                @endforeach
                </div>

                    <button type="button" id="add-author-btn" class="btn btn-success">Add Author</button>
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

        document.addEventListener('DOMContentLoaded', function() {
            let authorIndex = {{ count($oldAuthors) - 1 }};

            // ✅ Add new author dynamically (with image field included)
            function addAuthor() {
                authorIndex++;
                const container = document.getElementById('authors-container');
                const authorHTML = `
                    <div class="author-container border rounded p-3 mb-4" id="author-${authorIndex}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Author ${authorIndex + 1}</h5>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeAuthor(${authorIndex})">Remove</button>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>First Name</label>
                                <input type="text" name="authors[${authorIndex}][first_name]" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label>Last Name</label>
                                <input type="text" name="authors[${authorIndex}][last_name]" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label>Email</label>
                                <input type="email" name="authors[${authorIndex}][email]" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Presenting Author</label><br>
                            <input type="radio" name="presenting_author" value="${authorIndex}">
                            <span class="ms-2">Mark as Presenting Author</span>
                        </div>

                        <div class="mb-3">
                            <label>Upload Image</label>
                            <input type="file" name="authors[${authorIndex}][photo]" class="form-control" accept="image/*">
                        </div>

                        <div class="affiliations-section mb-3">
                            <label>Affiliations</label>
                            <div id="affiliations-${authorIndex}">
                                <div class="input-group mb-2">
                                    <input type="text" name="authors[${authorIndex}][affiliations][]" class="form-control" required>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addAffiliation(${authorIndex})">Add Affiliation</button>
                        </div>

                        <div class="mb-3">
                            <label>Biography (100–400 words)</label>
                            <textarea name="authors[${authorIndex}][biography]" class="form-control biography-text" rows="4" oninput="updateWordCount(event, ${authorIndex})"></textarea>
                            <small id="bio-count-${authorIndex}">Word count: 0</small>
                        </div>
                    </div>`;

                container.insertAdjacentHTML('beforeend', authorHTML);
            }

            // Remove author
            window.removeAuthor = function(index) {
                const element = document.getElementById(`author-${index}`);
                if (element) element.remove();
            }

            // Add affiliation
            window.addAffiliation = function(index) {
                const affContainer = document.getElementById(`affiliations-${index}`);
                const affHTML = `
                    <div class="input-group mb-2">
                        <input type="text" name="authors[${index}][affiliations][]" class="form-control" required>
                        <button type="button" class="btn btn-danger" onclick="this.parentNode.remove()">Remove</button>
                    </div>`;
                affContainer.insertAdjacentHTML('beforeend', affHTML);
            }

            // Update biography word count
            window.updateWordCount = function(event, index) {
                const words = event.target.value.trim().split(/\s+/).filter(w => w.length > 0);
                document.getElementById(`bio-count-${index}`).textContent = `Word count: ${words.length}`;
            }

            // ✅ Attach event listener safely
            document.getElementById('add-author-btn').addEventListener('click', addAuthor);
        });
       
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
        
        // Update word counts
        document.getElementById('abstract_title').addEventListener('input', function() {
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


        // document.getElementById('research_field').addEventListener('change', function() {
        //     const fieldId = this.value;
        //     if (fieldId) {
        //         fetch(`/research-directions/${fieldId}`)
        //             .then(response => response.json())
        //             .then(data => {
        //                 const directionsContainer = document.querySelector('#checkbox-container');
        //                 directionsContainer.innerHTML = ''; // Clear previous directions

        //                 // Get the old selected directions from the server-side (blade template)
        //                 const selectedDirections = @json(old('directions', [])); // Pass old values to JavaScript

        //                 // Add new directions as checkboxes
        //                 data.directions.forEach((direction, index) => {
        //                     const isChecked = selectedDirections.includes(direction.id.toString());
        //                     const checkboxHTML = `
        //                         <div class="checkbox-container">
        //                             <input type="checkbox" id="direction${index + 1}" name="directions[]" value="${direction.id}" ${isChecked ? 'checked' : ''}>
        //                             <label for="direction${index + 1}">${direction.name}</label>
        //                         </div>
        //                     `;
        //                     directionsContainer.innerHTML += checkboxHTML;
        //                 });
        //             });
        //     }
        // });

    //  window.addEventListener('load', function() {
    //     const fieldId = document.getElementById('research_field').value;
    //     if (fieldId) {
    //         document.getElementById('research_field').dispatchEvent(new Event('change'));
    //     }
    // });


     
    // toggle photo upload only for selected presenting author
    document.querySelectorAll('input[name="presenting_author"]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.presenting-photo').forEach(div => div.style.display = 'none');
            const selectedKey = this.value;
            const photoDiv = document.getElementById('photo-container-' + selectedKey);
            if (photoDiv) photoDiv.style.display = '';
        });
    });
     
    //   CKEDITOR.replace('abstract_title', {
    //     toolbar: [
    //         { name: 'clipboard', items: ['Undo','Redo'] },
    //         { name: 'basicstyles', items: ['Bold','Italic','Underline','Strike','Superscript','Subscript'] },
    //         { name: 'paragraph', items: ['NumberedList','BulletedList','-','Outdent','Indent'] },
    //         { name: 'insert', items: ['Link','Unlink'] },
    //         { name: 'styles', items: ['Format'] },
    //         { name: 'tools', items: ['Maximize'] }
    //     ],
    //     removePlugins: 'elementspath',
    //     resize_enabled: false,
    //     height: 120
    // });

    ClassicEditor
    .create(document.querySelector('#abstract_title'), {
        toolbar: {
            items: [
                'undo','redo',
                '|',
                'bold','italic','underline','strikethrough',
                'superscript','subscript',
                '|',
                'numberedList','bulletedList',
                'outdent','indent',
                '|',
                'link',
                '|',
                'heading',
                '|',
                'fullscreen'
            ]
        },
        link: {
            defaultProtocol: 'https://'
        }
    })
    .then(editor => {
        console.log('Editor ready', editor);
    })
    .catch(error => {
        console.error(error);
    });

    //  CKEDITOR.replace('abstract', {
    //     toolbar: [
    //         { name: 'clipboard', items: ['Undo','Redo'] },
    //         { name: 'basicstyles', items: ['Bold','Italic','Underline','Strike','Superscript','Subscript'] },
    //         { name: 'paragraph', items: ['NumberedList','BulletedList','-','Outdent','Indent'] },
    //         { name: 'insert', items: ['Link','Unlink'] },
    //         { name: 'styles', items: ['Format'] },
    //         { name: 'tools', items: ['Maximize'] }
    //     ],
    //     removePlugins: 'elementspath',
    //     resize_enabled: false,
    //     height: 120
    // });

    ClassicEditor
        .create(document.querySelector('#abstract'), {
            toolbar: [
                'undo','redo',
                '|',
                'bold','italic','underline','strikethrough',
                'superscript','subscript',
                '|',
                'numberedList','bulletedList',
                'outdent','indent',
                '|',
                'link',
                '|',
                'heading'
            ],
            link: {
                defaultProtocol: 'https://'
            }
        })
        .catch(error => {
            console.error(error);
        });
    
    </script>
@endsection