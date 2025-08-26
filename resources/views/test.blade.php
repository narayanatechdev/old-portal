<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .form-title {
            color: #1c3e9c;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
        }
        .section-title {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1c3e9c;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1c3e9c;
            box-shadow: 0 0 0 0.2rem rgba(28, 62, 156, 0.25);
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .required::after {
            content: "*";
            color: red;
            margin-left: 4px;
        }
        .submit-btn {
            background-color: #1c3e9c;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .submit-btn:hover {
            background-color: #152f75;
            color: white;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="form-title">Membership Form</h1>
        
        <form>
            <!-- Personal Information Section -->
            <div class="mb-4">
                <h2 class="section-title">Personal Information</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Title</label>
                        <select class="form-select">
                            <option value="" selected disabled>Please Select Title</option>
                            <option value="Mr.">Mr.</option>
                            <option value="Ms.">Ms.</option>
                            <option value="Dr.">Dr.</option>
                            <option value="Prof.">Prof.</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Gender</label>
                        <select class="form-select">
                            <option value="" selected disabled>Please Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">First Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Last Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Work Email Address</label>
                        <input type="email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Date of Birth</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Category of Membership</label>
                        <select class="form-select">
                            <option value="" selected disabled>Select Value</option>
                            <option value="student">Student</option>
                            <option value="professional">Professional</option>
                            <option value="academic">Academic</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Subject Area</label>
                        <select class="form-select">
                            <option value="" selected disabled>Select Value</option>
                            <option value="science">Science</option>
                            <option value="engineering">Engineering</option>
                            <option value="technology">Technology</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Academic Information Section -->
            <div class="mb-4">
                <h2 class="section-title">Academic Information</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Current Position</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Affiliation</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">City</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Country</label>
                        <select class="form-select">
                            <option value="" selected disabled>Select Country</option>
                            <option value="us">United States</option>
                            <option value="uk">United Kingdom</option>
                            <option value="in">India</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
                </div>
            </div>

            <!-- Research Information Section -->
            <div class="mb-4">
                <h2 class="section-title">Research Information</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ORCID</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ResearcherID</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">H-Index</label>
                        <input type="number" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number of Publications</label>
                        <input type="number" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Research Interest</label>
                        <textarea class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Achievements</label>
                        <textarea class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Five Key Publications</label>
                        <textarea class="form-control"></textarea>
                    </div>
                </div>
            </div>

            <!-- Terms and Submit -->
            <div class="mb-4">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" class="text-decoration-none">Terms and Conditions</a> and hereby certify that the information provided in this form is complete, true and correct to the best of my knowledge.
                    </label>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Security Code</label>
                        <input type="text" class="form-control" placeholder="please enter security code">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="bg-warning px-3 py-2 rounded">52294b</div>
                        <button type="button" class="btn btn-link" title="Refresh Code">↻</button>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="submit-btn">Submit</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>