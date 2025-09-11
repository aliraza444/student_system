<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
        }

        /* Enhanced Progress Bar Styles */
        .progress-container {
            padding: 25px 40px 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .progress-nav {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 10px;
        }

        .progress-nav::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            height: 5px;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.3);
            z-index: 1;
            border-radius: 5px;
        }

        .progress-nav::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            height: 5px;
            width: var(--progress-width, 0%);
            background-color: var(--success-color);
            z-index: 1;
            transition: var(--transition);
            border-radius: 5px;
        }

        .nav-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            cursor: pointer;
            transition: var(--transition);
        }

        .step-indicator {
            width: 45px;
            height: 45px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            border: 3px solid rgba(255, 255, 255, 0.3);
            transition: var(--transition);
            margin-bottom: 8px;
        }

        .step-label {
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            transition: var(--transition);
        }

        .nav-step.active .step-indicator {
            background-color: var(--success-color);
            border-color: white;
            transform: scale(1.1);
            box-shadow: 0 0 0 5px rgba(76, 201, 240, 0.3);
        }

        .nav-step.completed .step-indicator {
            background-color: var(--success-color);
            border-color: white;
        }

        .nav-step.completed .step-indicator i {
            display: block;
        }

        .nav-step.completed .step-indicator .step-number {
            display: none;
        }

        .step-indicator i {
            display: none;
            font-size: 18px;
        }

        /* Form Content Styles */
        .form-content {
            padding: 30px 40px;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.5s ease forwards;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #495057;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }

        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
            transform: translateY(-2px);
        }

        .error-message {
            font-size: 14px;
            margin-top: 5px;
        }

        #loading-indicator {
            font-size: 18px;
            color: var(--primary-color);
        }

        .spinner-border {
            width: 1.5rem;
            height: 1.5rem;
            margin-right: 10px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .progress-container {
                padding: 20px 20px 15px;
            }

            .step-indicator {
                width: 40px;
                height: 40px;
            }

            .step-label {
                font-size: 12px;
            }

            .form-content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .step-indicator {
                width: 35px;
                height: 35px;
            }

            .step-label {
                font-size: 11px;
            }

            .progress-nav::before,
            .progress-nav::after {
                height: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <!-- Enhanced Progress Navigation -->
            <div class="progress-container">
                <div class="progress-nav" id="progressNav">
                    <div class="nav-step completed" data-step="1">
                        <div class="step-indicator">
                            <span class="step-number">1</span>
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Personal Info</span>
                    </div>
                    <div class="nav-step active" data-step="2">
                        <div class="step-indicator">
                            <span class="step-number">2</span>
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Education</span>
                    </div>
                    <div class="nav-step" data-step="3">
                        <div class="step-indicator">
                            <span class="step-number">3</span>
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Documents</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="form-content">
               <form id="admissionForm" method="POST" action="{{ Auth::check() ? route('profile.update') : route('admission.post') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Step 1 -->
                    <div id="step-1" class="form-step active">
                        <h2><i class="fas fa-user me-2"></i>Personal Information</h2>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', Session::get('admission.name')) }}" required>
                            <div class="error-message text-danger" id="name-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('name', Session::get('admission.email')) }}" required>
                            <div class="error-message text-danger" id="email-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" pattern="03[0-4][0-9]{8}" maxlength="11" required title="Phone number must be exactly 11 digits starting with 03 followed by a digit from 0-4 (e.g., 03001234567)" placeholder="03001234567" value="{{ old('phone', Session::get('admission.phone')) }}">
                            <div class="error-message text-danger" id="phone-error"></div>
                        </div>
                        <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="At least 8 characters">
        <div class="error-message text-danger" id="password-error"></div>
    </div>
                    </div>

                    <!-- Step 2 -->
                    <div id="step-2" class="form-step">
                        <h2><i class="fas fa-graduation-cap me-2"></i>Educational Information</h2>
                        <div class="mb-3">
                            <label for="previous_degree" class="form-label">Previous Degree</label>
                            <input type="text" class="form-control" id="previous_degree" name="previous_degree" value="{{ old('previous_degree', Session::get('admission.previous_degree')) }}" required placeholder="e.g., Bachelor's in Computer Science">
                            <div class="error-message text-danger" id="previous_degree-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="institution" class="form-label">Institution Name</label>
                            <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution', Session::get('admission.institution')) }}" placeholder="e.g., University of Example">
                            <div class="error-message text-danger" id="institution-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="graduation_year" class="form-label">Graduation Year</label>
                            <input type="number" class="form-control" id="graduation_year" name="graduation_year" value="{{ old('graduation_year', Session::get('admission.graduation_year')) }}" min="1980" max="2030">
                            <div class="error-message text-danger" id="graduation_year-error"></div>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div id="step-3" class="form-step">
                        <h2><i class="fas fa-file-upload me-2"></i>Upload Documents</h2>
                        <div class="mb-3">
                            <label for="cnic" class="form-label">CNIC Picture</label>
                            <input type="file" class="form-control" id="cnic" name="cnic" accept="image/*,.pdf" required>
                            <div class="form-text">Upload a clear image or PDF of your CNIC</div>
                            <div class="error-message text-danger" id="cnic-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="degree" class="form-label">Past Degree (PDF or Image)</label>
                            <input type="file" class="form-control" id="degree" name="degree" accept="image/*,.pdf" required>
                            <div class="form-text">Upload your degree certificate</div>
                            <div class="error-message text-danger" id="degree-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Passport Size Photo</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                            <div class="form-text">Upload a recent passport size photograph</div>
                            <div class="error-message text-danger" id="photo-error"></div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-secondary" id="backBtn" style="display: none;">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </button>
                        <button type="button" class="btn btn-primary" id="nextBtn">
                            Next<i class="fas fa-arrow-right ms-2"></i>
                        </button>
                        <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                        </button>
                    </div>

                    <div id="loading-indicator" class="text-center mt-3" style="display: none;">
                        <div class="spinner-border text-primary" role="status"></div>
                        Submitting your application...
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('admissionForm');
            const formSteps = document.querySelectorAll('.form-step');
            const navSteps = document.querySelectorAll('.nav-step');
            const nextBtn = document.getElementById('nextBtn');
            const backBtn = document.getElementById('backBtn');
            const submitBtn = document.getElementById('submitBtn');
            const loadingIndicator = document.getElementById('loading-indicator');
            let currentStep = 1;

            // Initialize the form
            showStep(currentStep);
            updateProgressBar();

            nextBtn.addEventListener('click', function () {
                validateAndNext();
            });

            backBtn.addEventListener('click', function () {
                if (currentStep > 1) {
                    currentStep--;
                    showStep(currentStep);
                    updateProgressBar();
                }
            });

            // Allow clicking on progress steps to navigate
            navSteps.forEach(step => {
                step.addEventListener('click', function () {
                    const stepToMoveTo = parseInt(this.dataset.step);
                    if (stepToMoveTo < currentStep) {
                        currentStep = stepToMoveTo;
                        showStep(currentStep);
                        updateProgressBar();
                    }
                });
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                submitForm();
            });

            function showStep(step) {
                formSteps.forEach(s => s.classList.remove('active'));
                document.getElementById(`step-${step}`).classList.add('active');

                backBtn.style.display = step === 1 ? 'none' : 'inline-block';
                nextBtn.style.display = step === formSteps.length ? 'none' : 'inline-block';
                submitBtn.style.display = step === formSteps.length ? 'inline-block' : 'none';
            }

            function updateProgressBar() {
                // Update progress bar width
                const progressPercentage = ((currentStep - 1) / (formSteps.length - 1)) * 100;
                document.documentElement.style.setProperty('--progress-width', `${progressPercentage}%`);

                // Update step indicators
                navSteps.forEach((step, index) => {
                    if (index < currentStep - 1) {
                        step.classList.add('completed');
                        step.classList.remove('active');
                    } else if (index === currentStep - 1) {
                        step.classList.add('active');
                        step.classList.remove('completed');
                    } else {
                        step.classList.remove('active', 'completed');
                    }
                });
            }

            async function validateAndNext() {
                const formData = new FormData(form);
                formData.append('step', currentStep.toString());

                clearErrors();

                try {
                    const response = await fetch("{{ route('admission.post') }}", {
                        method: "POST",
                        body: formData,
                        headers: {
                            "Accept": "application/json"
                        }
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        if (result.errors) {
                            showErrors(result.errors);
                        }
                        return;
                    }

                    if (result.success) {
                        currentStep = result.nextStep || currentStep + 1;
                        showStep(currentStep);
                        updateProgressBar();
                    }
                } catch (error) {
                    console.error('Validation error:', error);
                    showErrors({ general: ['An error occurred. Please try again.'] });
                }
            }
async function validateAndNext() {
    const formData = new FormData(form);
    formData.append('step', currentStep.toString());

    clearErrors();

    try {
        const response = await fetch(form.action, { // Use form.action instead of hardcoding route
            method: "POST",
            body: formData,
            headers: {
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
            }
        });

        const result = await response.json();

        if (!response.ok) {
            console.error('Validation errors:', result.errors);
            if (result.errors) {
                showErrors(result.errors);
            } else {
                showErrors({ general: ['Server error. Please try again.'] });
            }
            return;
        }

        if (result.success) {
            currentStep = result.nextStep || currentStep + 1;
            showStep(currentStep);
            updateProgressBar();
        } else {
            console.error('Unexpected response:', result);
            showErrors({ general: ['Unexpected response from server.'] });
        }
    } catch (error) {
        console.error('Validation error:', error);
        showErrors({ general: ['An error occurred. Please try again.'] });
    }
}

async function submitForm() {
    const formData = new FormData(form);
    formData.append('step', '3');

    loadingIndicator.style.display = 'block';
    submitBtn.disabled = true;
    nextBtn.disabled = true;
    backBtn.disabled = true;

    try {
        const response = await fetch(form.action, { // Use form.action
            method: "POST",
            body: formData,
            headers: {
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
            }
        });

        const result = await response.json();

        if (response.ok && result.success) {
            window.location.href = result.redirect;
        } else {
            if (result.errors) {
                showErrors(result.errors);
            }
            console.error('Submission failed:', result);
        }
    } catch (error) {
        console.error('Submission error:', error);
        showErrors({ general: ['An error occurred during submission. Please try again.'] });
    } finally {
        loadingIndicator.style.display = 'none';
        submitBtn.disabled = false;
        nextBtn.disabled = false;
        backBtn.disabled = false;
    }
}

            function clearErrors() {
                document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            }

            function showErrors(errors) {
                for (const field in errors) {
                    const errorElement = document.getElementById(`${field}-error`);
                    if (errorElement) {
                        errorElement.textContent = errors[field][0];
                    } else if (field === 'general') {
                        alert(errors[field][0]);
                    }
                }
            }
        });
    </script>
</body>
</html>
