<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --light: #f8f9fa;
            --dark: #343a40;
            --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
            min-height: 100vh;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-weight: 700;
            color: var(--dark);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: var(--secondary);
            font-size: 1.1rem;
        }

        .student-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: var(--transition);
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .student-info {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .student-avatar {
            width: 70px;
            height: 70px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            font-weight: 600;
            margin-right: 1.2rem;
        }

        .student-details h2 {
            font-size: 1.4rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .student-details p {
            color: var(--secondary);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 1rem;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid var(--secondary);
            pointer-events: none;
        }

        select {
            width: 100%;
            padding: 1rem 1.2rem;
            border-radius: 12px;
            border: 1px solid #e1e5eb;
            background-color: #f8f9fa;
            font-size: 1rem;
            appearance: none;
            transition: var(--transition);
            color: var(--dark);
        }

        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .status-indicator {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-left: 0.8rem;
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.15);
            color: #e0a800;
        }

        .status-approved {
            background-color: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }

        .status-rejected {
            background-color: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.25);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
            margin-top: 1.5rem;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--primary);
        }

        .back-link i {
            margin-right: 0.5rem;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.4s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
        }

        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        .notification i {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }

        .notification.success {
            border-left: 4px solid var(--success);
        }

        .notification.success i {
            color: var(--success);
        }

        @media (max-width: 576px) {
            body {
                padding: 1.5rem;
            }

            .student-card {
                padding: 1.5rem;
            }

            .header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Student</h1>
            <p>Update student status and information</p>
        </div>

        <div class="student-card">
            <div class="student-info">
                <div class="student-avatar">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div class="student-details">
                    <h2>{{ $student->name }}</h2>
                    <p>Student ID: #{{ $student->id }}</p>
                </div>
            </div>

            <form action="{{ route('admin.update', $student->id) }}" method="POST" id="editForm">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status">Status
                        @if($student->status == 'pending')
                            <span class="status-indicator status-pending">Pending</span>
                        @elseif($student->status == 'approved')
                            <span class="status-indicator status-approved">Approved</span>
                        @elseif($student->status == 'rejected')
                            <span class="status-indicator status-rejected">Rejected</span>
                        @endif
                    </label>
                    <div class="select-wrapper">
                        <select name="status" id="status">
                            <option value="pending" {{ $student->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $student->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $student->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        </div>

        <a href="{{ route('admin.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="notification success">
        <i class="fas fa-check-circle"></i>
        <span>Student status updated successfully!</span>
    </div>

    <script>
        // Form submission feedback
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Simulate form submission (in a real application, this would be an actual form submission)
            const notification = document.querySelector('.notification');
            notification.classList.add('show');

            // Hide notification after 3 seconds
            setTimeout(function() {
                notification.classList.remove('show');

                // Actually submit the form after the animation
                setTimeout(function() {
                    document.getElementById('editForm').submit();
                }, 400);
            }, 3000);
        });

        // Update status indicator when selection changes
        document.getElementById('status').addEventListener('change', function() {
            const statusIndicator = document.querySelector('.status-indicator');
            const statusValue = this.value;

            // Remove all status classes
            statusIndicator.classList.remove('status-pending', 'status-approved', 'status-rejected');

            // Add the appropriate class
            statusIndicator.classList.add('status-' + statusValue);

            // Update the text
            statusIndicator.textContent = statusValue.charAt(0).toUpperCase() + statusValue.slice(1);
        });
    </script>
</body>
</html>
