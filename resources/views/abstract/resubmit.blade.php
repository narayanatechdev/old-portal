<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission/Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <!-- <link rel="icon" href="https://www.iaamonline.org/image/setting/1586513802logoBlue.svg?v=2" /> -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32x32.png')}}">
    <style>
        body {
            background-color: #f8f9fa;
        }
      
        .section-header h2 {
            margin-bottom: 0;
        }
        .spinner-border {
            margin-bottom: 10px;
        }
        .please-wait {
            margin-top: 10px;
            font-size: 1.2rem;
        }
        .form-control:invalid {
            border-color: #dc3545;
        }
        .form-control:invalid:focus {
            box-shadow: 0 0 0 .25rem rgba(220, 53, 69, .25);
        }
        .form-check-input:invalid~.form-check-label {
            color: #dc3545;
        }
        .alert {
            margin-top: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .nav-tabs .nav-link.active {
            background-color: #007bff;
            color: #fff;
        }
        .card {
            border-radius: 0.5rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #007bff;
            color: #fff;
        }
        .card-body {
            padding: 20px;
        }
         /* Centering the logo */
         .logo-header {
            text-align: center;
            padding: 20px 0;
        }

        .logo-header img {
            max-width: 125px;
        }
    </style>
</head>

<body>
     <!-- Logo Section -->
     <header class="logo-header">
        <!-- <img src="https://iaamonline.org/image/setting/1704818354IAAM-Logo-SVG.svg" alt="IAAM Logo"> -->
        <img src="{{ asset('img/iaamonline.png') }}" alt="IAAM Logo"/>
    </header>
    <main id="main">
        <section style="padding: 0px;">
            <div id="spinner-div" class="pt-5">
                <div class="spinner-border text-primary" role="status">

                </div>
                <div class="please-wait"> Please wait, your abstract is being submitted...</div>
            </div>
            <div class="container mt-5">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a href="#info" role="tab" data-toggle="tab" class="nav-link active"> Abstract Submission </a>
                    </li>
                    <li class="nav-item">
                        <a href="#ratings" role="tab" data-toggle="tab" class="nav-link"> Registration </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" role="tabpanel" id="info">
                        <div class="section-header wow zoomIn"
                            style="visibility: visible; animation-name: zoomIn;padding:10px;">
                            <h2>Abstract Submission</h2>
                            <p class="text-center heading-para">All abstracts for presentations in the conference must
                                be
                                submitted online here in the prescribed <a
                                    href="{{asset('document/Advanced-Materials-Congress-Abstract-Template.docx')}}">format</a>.
                                E-mail
                                submissions will not be accepted.</p>
                        </div>
                        @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif
                        @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <div class="row">
                            <div class="col-md-12 m-auto">
                                <div class=" col-md-12" id="step1">
                                    <p><strong>Abstract Information</strong></p>
                                </div>
                                <form action="{{ route('abstract.storere') }}" method="POST" enctype="multipart/form-data"
                                    onsubmit="handleSubmit(event)">
                                    @csrf
                                    <input type="hidden" name="token" value="{{$token}}" />
                                    <div class="row mb-3">
                                         <div class="col-md-6">
                                            <label for="event" class="form-label">Event Category</label>
                                            <select class="form-control" id="parent_id" name="parent_id"
                                                onchange="fetchEvents()" required>
                                                <option value="">Please Select Event</option>
                                                @foreach($events as $event)
                                                <option value="{{ $event->id }}"
                                                    {{ old('parent_id') == $event->id ? 'selected' : '' }}>
                                                    {{ $event->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="event" class="form-label">Event Name</label>
                                            <select class="form-control" id="event_id" name="event_id"
                                                onchange="fetchTopics()" required>
                                                <option value="">Please Select Congress</option>
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        
                                        <div class="col-md-6">
                                            <label for="session" class="form-label">Event Topic</label>
                                            <select class="form-control" id="topic_id" name="topic_congress_id"
                                                onchange="fetchThemes()" required>
                                                <option value="0">Please Select Here</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="session" class="form-label">Event Session</label>
                                            <select class="form-control" id="theme_id" name="theme_id" required>
                                                <option value="0">Please Select</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mode_of_presentation" class="form-label">Mode of
                                                Presentation</label>
                                            <select class="form-control" id="mode_id" name="mode_id" required>
                                                <option value="">Please Select</option>
                                                @foreach($modes as $mode)
                                                <option value="{{ $mode->id }}"
                                                    {{ old('mode_id') == $mode->id ? 'selected' : '' }}>
                                                    {{ $mode->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="webpage" class="form-label">Webpage</label>
                                            <input type="url" class="form-control" id="webpage" name="webpage"
                                                placeholder='http://' value="{{ old('webpage') }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label for="abstract_title" class="form-label">Abstract Title</label>
                                            <input type="text" class="form-control" id="abstract_title"
                                                name="abstract_title" required value="{{ old('abstract_title') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">

                                    <div class="col-md-6">
                                            <label for="abstract_file" class="form-label">Upload Abstract (only doc/docx
                                                format)</label>
                                            <input type="file" class="form-control" id="abstract_file"
                                                name="abstract_file" accept=".doc,.docx" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="biography_file" class="form-label">Upload Biography (only
                                                doc/docx/pdf
                                                format)</label>
                                            <input type="file" class="form-control" id="biography_file"
                                                name="biography_file" accept=".doc,.docx,.pdf">
                                        </div>
                                        <div class="row mb-3">
                                             &nbsp;
                                        </div>
                                        <div class="col-md-6">
                                            <?php
                                                // Generate two random numbers for CAPTCHA
                                                $first_num = rand(10, 99);
                                                $second_num = rand(10, 99);
                                            ?>
                                            <input type="hidden" name="first_num" value="{{ $first_num }}">
                                            <input type="hidden" name="second_num" value="{{ $second_num }}">
                                            <label for="captcha-answer">What is {{ $first_num }} +
                                                {{ $second_num }}?<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="captcha-answer"
                                                name="captcha_answer" placeholder="Answer" required>
                                            @error('captcha_answer')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <input type="checkbox" name="accept_policy" id="accept_policy"
                                                class="form-check-input" required>
                                            <label for="accept_policy" class="form-check-label">I accept the <a
                                                    href="/page/conference-attendance-abstract-submission-policy" target="_blank"
                                                    class="admission-policy">Conference Attendance and Abstract Submission Policy</a></label>
                                            @error('accept_policy')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                        </div>
                                        <div class="col-md-6 text-center">
                                            <button type="submit" class="btn btn-primary"
                                                id="submit-button">Submit</button>
                                        </div>
                                        <div class="col-md-3">
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" role="tabpanel" id="ratings">

                        <div class="tab-pane" role="tabpanel" id="ratings">
                            <div class="section-header wow zoomIn"
                                style="visibility: visible; animation-name: zoomIn;padding:10px;">
                                <h2> Registration </h2>
                                <p class="text-center">To register for the conference, please complete the registration form below.</p>
                            </div>
                            <form action="{{ route('registration.store') }}" method="POST"
                                onsubmit="handleSubmit(event)">
                                @csrf
                                <input type="hidden" name="token" value="{{$token}}" />
                                <div class="row mb-3">
                                         <div class="col-md-6">
                                            <label for="event" class="form-label">Event Category</label>
                                            <select class="form-control" id="newparent_id" name="newparent_id"
                                                onchange="newfetchEvents()" required>
                                                <option value="">Please Select</option>
                                                @foreach($events as $event)
                                                <option value="{{ $event->id }}"
                                                    {{ old('parent_id') == $event->id ? 'selected' : '' }}>
                                                    {{ $event->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="event_registration" class="form-label">Event Name</label>
                                            <select class="form-control" id="event_registration" name="event_id" required>
                                                <option value="">Please Select Congress</option>
                                                @foreach($events as $event)
                                                <option value="{{ $event->id }}"
                                                    {{ old('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}
                                                    ({{$event->eventdate}})</option>
                                                @endforeach
                                        </select>
                                        </div>
                                    </div>
                                <div class="row mb-3">
                                   
                                    <div class="col-md-6">
                                        <?php
                                        // Generate two random numbers for CAPTCHA
                                        $first_num_reg = rand(10, 99);
                                        $second_num_reg = rand(10, 99);
                                    ?>
                                        <input type="hidden" name="first_num_reg" value="{{ $first_num_reg }}">
                                        <input type="hidden" name="second_num_reg" value="{{ $second_num_reg }}">
                                        <label for="captcha-answer-reg">What is {{ $first_num_reg }} +
                                            {{ $second_num_reg }}?<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="captcha-answer-reg"
                                            name="captcha_answer_reg" placeholder="Answer" required>
                                        @error('captcha_answer_reg')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <input type="checkbox" name="accept_policy_registration"
                                            id="accept_policy_registration" class="form-check-input" required>
                                        <label for="accept_policy_registration" class="form-check-label">I accept the <a
                                                href="/page/conference-registration-policy" target="_blank"
                                                class="admission-policy">Conference Registration Policy</a></label>
                                        @error('accept_policy_registration')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                    </div>
                                    <div class="col-md-6 text-center">
                                        <button type="submit" class="btn btn-primary"
                                            id="registration-submit-button">Register</button>
                                    </div>
                                    <div class="col-md-3">
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="container mt-5">
    <div class="footer-container">
        <div class="footer-links">
            <a href="https://www.iaamonline.org/" target="_blank">Home</a> · 
            <a href="https://www.iaamonline.org/about-iaam" target="_blank">About Us</a> · 
            <a href="https://www.iaamonline.org/privacy-policy" target="_blank">Privacy Policy</a> · 
            <a href="https://www.iaamonline.org/terms-conditions" target="_blank">Terms and Conditions</a> · 
            <a href="https://www.iaamonline.org/contact-us" target="_blank">Contact Us</a> · 
        </div>
    </div>
    <div class="footer-copyright">
        <p>Copyright © 2024 <a href="https://iaamonline.org/" target="_blank">International Association of Advanced Materials (IAAM)</a>. All rights reserved, including those for text and data mining, AI training, and similar technologies.</p>
    </div>
</footer>
    <script>
    function handleSubmit(event) {
        const submitButton = document.getElementById('submit-button');
        submitButton.disabled = true;
        $("#spinner-div").show();
    }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">

    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
        integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous">
    </script>
    <script>
        
         function newfetchEvents() {
        var eventId = $('#newparent_id').val();
        if (eventId) {
            $.ajax({
                url: "{{ route('get.events') }}",
                method: "POST",
                data: {
                    parent_id: eventId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    var $topicSelect = $('#event_registration');
                    $topicSelect.empty(); // Clear previous options
                    $topicSelect.append('<option value="">Please Select Congress</option>');
                    $.each(data, function(index, topic) {
                         $topicSelect.append('<option value="' + topic.id + '">' + topic.name + ' (' + topic.eventdate + ')</option>');
                    });
                }
            });
        } else {
            $('#event_id').empty().append('<option value="">Please Select Event</option>');
            $('#topic_id').empty().append('<option value="">Select a topic</option>');
            $('#theme_id').empty().append('<option value="">Select a session</option>');
        }
    }
        function fetchEvents() {
        var eventId = $('#parent_id').val();
        if (eventId) {
            $.ajax({
                url: "{{ route('get.events') }}",
                method: "POST",
                data: {
                    parent_id: eventId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    var $topicSelect = $('#event_id');
                    $topicSelect.empty(); // Clear previous options
                    $topicSelect.append('<option value="">Please Select Congress</option>');
                    $.each(data, function(index, topic) {
                         $topicSelect.append('<option value="' + topic.id + '">' + topic.name + ' (' + topic.eventdate + ')</option>');
                    });
                }
            });
        } else {
            $('#event_id').empty().append('<option value="">Please Select Event</option>');
            $('#topic_id').empty().append('<option value="">Select a topic</option>');
            $('#theme_id').empty().append('<option value="">Select a session</option>');
        }
    }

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
    </script>
</body>

</html>