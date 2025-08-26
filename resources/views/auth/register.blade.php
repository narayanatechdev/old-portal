<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delegate Registration Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px 30px;
            margin-top: 20px;
        }
        .header-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .header-container .logo {
            max-width: 100px;
            height: auto;
            margin-right: 15px;
        }
        .header-text h1 {
            font-size: 24px;
            color: #1c3e9c;
            margin: 0;
        }
        .header-text h2 {
            font-size: 16px;
            color: black;
            margin: 0;
        }
        .accordion-button:not(.collapsed) {
            color: white;
            background-color: #1c3e9c;
        }
        .submit-btn {
            background-color: #1c3e9c;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            padding: 10px 30px;
        }
        .submit-btn:hover {
            background-color: #001b40;
            color: white;
        }
        .footer-menu {
            background-color: #f1f1f1;
            color: #333;
            text-align: center;
            padding: 10px 0;
            margin-top: 20px;
        }
        .footer-menu a {
            color: #1c3e9c;
            text-decoration: none;
            margin: 0 10px;
        }
        .footer-menu a:hover {
            text-decoration: underline;
        }
        .footer-text {
            text-align: center;
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }
        .form-floating .form-control:focus {
            border-color: #1c3e9c;
            box-shadow: 0 0 5px rgba(28, 62, 156, 0.5);
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
        .refresh-icon-btn {
            font-size: 1.5rem; 
            font-weight: bold; 
            color: #333; 
            padding: 0.25rem 0.75rem; 
        }

        .refresh-icon-btn:hover {
            color: #000; 
            background-color: #f8f9fa; 
        }

        .is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
    }

    .is-invalid~.invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.875rem;
    }

    .invalid-feedback {
        display: none;
    }

.accordion-button::after {
    display: none;
}

.form-label.required::after {
    content: "*";
    color: red;
    margin-left: 0.2rem;
}


    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header-container">
            <a href="https://iaamonline.org/" target="_blank">
                <img src="{{ asset('img/iaamonline.png') }}" alt="IAAM Logo" class="logo">
            </a>
            <div class="header-text">
                <h1>Delegate Registration Portal-Testing</h1>
                <h2>Submit your abstract and register for our upcoming IAAM Conference.</h2>
            </div>
        </div>
        <div id="spinner-div" class="pt-5 text-center" style="display: none;">
                <div class="spinner-border text-primary" role="status"></div>
                <div class="please-wait"> Please wait, your registration is being submitted...</div>
            </div>


        <!-- Registration Form -->
        <form id="registration-form" method="POST" action="{{ route('register') }}">
            
            @csrf

            <div class="row g-4">
              <!-- Success Message -->
            @if (session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
                <!-- Title -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <select name="title" id="title" class="form-select @error('title') is-invalid @enderror" required>
                            <option value="" disabled selected>Please Select Title</option>
                            <option value="Mr." {{ old('title') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                            <option value="Ms." {{ old('title') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                            <option value="Dr." {{ old('title') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                            <option value="Prof." {{ old('title') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                        </select>
                        <label for="title">Title *</label>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- First Name -->
                <div class="col-md-3">
                    <div class="form-floating">
                        <input type="text" name="first_name" id="first_name" 
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name') }}" placeholder="First Name" required>
                        <label for="first_name">First Name *</label>
                        @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Last Name -->
                <div class="col-md-3">
                    <div class="form-floating">
                        <input type="text" name="last_name" id="last_name" 
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name') }}" placeholder="Last Name" required>
                        <label for="last_name">Last Name *</label>
                        @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Date of Birth -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="date" name="date_of_birth" id="date_of_birth" 
                               class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth') }}" 
                               max="{{ \Carbon\Carbon::now()->subYears(18)->format('Y-m-d') }}" required>
                        <label for="date_of_birth">Date of Birth *</label>
                        @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="" disabled selected>Please Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <label for="gender">Gender *</label>
                        @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" name="email" id="email" 
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="Email Address" required>
                        <label for="email">Email *</label>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                  <div class="col-md-6">
                    <div class="form-floating">
                            <input type="email" name="alternative_email" id="alternative_email" 
                                class="form-control"
                                value="{{ old('alternative_email') }}" placeholder="Email Address">
                            <label for="email">Alternative Email</label>
                    </div>
                </div>

                <!-- Affiliation -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="affiliation" id="affiliation" 
                               class="form-control @error('affiliation') is-invalid @enderror"
                               value="{{ old('affiliation') }}" placeholder="Affiliation" required>
                        <label for="affiliation">Affiliation *</label>
                        @error('affiliation')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Country -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <select name="country_id" id="country" class="form-select @error('country_id') is-invalid @enderror" required>
                            <option value="" disabled selected>Select your country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        <label for="country">Country *</label>
                        @error('country_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Country Code and Phone -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <div class="input-group">
                            <select name="country_code" id="country_code" class="form-select @error('country_code') is-invalid @enderror" required>
                                <option value="" disabled selected>Select your country code</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->code }}" {{ old('country_code') == $country->code ? 'selected' : '' }}>
                                        {{ $country->name }} ({{ $country->code }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="work_phone" id="work_phone" class="form-control @error('work_phone') is-invalid @enderror"
                                   value="{{ old('work_phone') }}" placeholder="Work Phone" required>
                        </div>
                        @error('work_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Data Protection -->
            <div class="accordion my-4" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <span class="accordion-icon"></span> <!-- This could be the arrow you don't need -->
                            Data Protection
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" 
                         data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            International Association of Advanced Materials (IAAM) may provide you with updates, offers, and information 
                            related to our products, services, and events. We will share your name and affiliation with other attendees. 
                            Additionally, your name, affiliation, and email address will be shared with the sponsors and exhibitors of 
                            the conference, as listed on the event website for the upcoming IAAM Conference.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div>
                <label>
                    <input type="checkbox" id="terms" name="terms" required>
                    I agree to the <a href="https://www.iaamonline.org/terms-conditions" target="_blank">Terms and Conditions.</a>
                </label>
                @error('terms')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>
                    <input type="checkbox" id="admissionsPolicy" name="accept_policy" required>
                    I agree to the <a href="https://register.iaamonline.org/page/conference-admissions-policy"
                      target="_blank">Conference Admissions Policy.</a>
                </label>
                @error('accept_policy')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

           
             <!-- CAPTCHA Input -->
    <div class="col-md-12 my-3">
        <?php
            // Generate two random numbers
            $first_num = rand(10, 99);
            $second_num = rand(10, 99);
        ?>
        <input type="hidden" name="first_num" value="{{ $first_num }}">
        <input type="hidden" name="second_num" value="{{ $second_num }}">
        <label for="captcha-answer" class="form-label required">What is {{ $first_num }} + {{ $second_num }}?</label>
        <div class="input-group">
            <input type="text" id="captcha-answer" name="captcha_answer" class="form-control" placeholder="Answer" required style="max-width: 220px;">
           
        </div>
        <div id="captcha-error" class="invalid-feedback" style="display: none;">Incorrect CAPTCHA answer. Please try again.</div>
    </div>


            <div class="text-center mt-4">
                <button type="submit" class="btn submit-btn px-5 py-3" id="submit-button">Submit</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <div class="footer-menu">
        <a href="https://iaamonline.org/" target="_blank">Home</a> ·
        <a href="https://iaamonline.org/about-iaam" target="_blank">About Us</a> ·
        <a href="https://www.iaamonline.org/privacy-policy" target="_blank">Privacy Policy</a> ·
        <a href="https://www.iaamonline.org/terms-conditions" target="_blank">Terms and Conditions</a> ·
        <a href="https://www.iaamonline.org/contact-us" target="_blank">Contact Us</a>
    </div>
    <div class="footer-text">
        Copyright &copy; 2024 International Association of Advanced Materials (IAAM). All rights reserved.
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <!-- <script>
        // Set the max attribute for the DOB input
        const dobInput = document.getElementById("dob");
        if (dobInput) {
            const today = new Date();
            const eighteenYearsAgo = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
            dobInput.setAttribute("max", eighteenYearsAgo.toISOString().split("T")[0]);
        }

        // Add spinner logic on form submit
        document.getElementById('registration-form').addEventListener('submit', function(event) {
            const submitButton = document.getElementById('submit-button');
            submitButton.disabled = true;
            document.getElementById('spinner-div').style.display = 'block';
        });
    </script>
    <script>
      // Refresh CAPTCHA logic
      document.getElementById('refreshCaptcha').addEventListener('click', function () {
          const captchaImage = document.getElementById('captchaImage');
          captchaImage.src = '{{ captcha_src() }}' + '?' + Math.random();
      });
  </script> -->
  <script>
    document.getElementById('registration-form').addEventListener('submit', function(event) {
    const form = event.target;
    const inputs = form.querySelectorAll('input[required], select[required]');
    let valid = true;

    // Reset previous validation state
    inputs.forEach(input => {
        input.classList.remove('is-invalid');
        const errorMessage = input.parentElement.querySelector('.invalid-feedback');
        if (errorMessage) {
            errorMessage.style.display = 'none'; // Hide previous error messages
        }
    });

    // Check for validation errors on other fields
    inputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            valid = false;
            const errorMessage = input.parentElement.querySelector('.invalid-feedback');
            if (errorMessage) {
                errorMessage.style.display = 'block'; // Show error message for invalid field
            }
        }
    });

    // CAPTCHA validation
    const captchaAnswer = document.getElementById('captcha-answer').value;
    const firstNum = parseInt(document.querySelector('[name="first_num"]').value);
    const secondNum = parseInt(document.querySelector('[name="second_num"]').value);
    const correctAnswer = firstNum + secondNum;

    // If the CAPTCHA answer is incorrect, prevent form submission
    if (parseInt(captchaAnswer) !== correctAnswer) {
        document.getElementById('captcha-answer').classList.add('is-invalid');
        document.getElementById('captcha-error').style.display = 'block'; // Show CAPTCHA error message
        valid = false;
    } else {
        document.getElementById('captcha-error').style.display = 'none'; // Hide CAPTCHA error message
    }

    // If everything is valid, show the loading spinner
    if (valid) {
        const submitButton = document.getElementById('submit-button');
        submitButton.disabled = true; // Disable the submit button to prevent duplicate submissions
        document.getElementById('spinner-div').style.display = 'block'; // Show the loading spinner
    } else {
        event.preventDefault();  // Prevent form submission if there's an error
        const submitButton = document.getElementById('submit-button');
        submitButton.disabled = false; // Re-enable the submit button if validation fails
    }
});

  </script>


  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (function(d,t) {
    var BASE_URL="https://chat.iaamonline.org";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.defer = true;
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: 's5Tuq8ec3bQckH8dDay84mL1',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
</script>
</body>
</html>
