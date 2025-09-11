<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Status | Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .status-container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .status-header {
            background: var(--gradient);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
        }

        .status-header h1 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .status-header p {
            opacity: 0.9;
            margin-bottom: 0;
        }

        .status-body {
            padding: 2rem;
        }

        .status-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary);
        }

        .status-card h3 {
            color: var(--primary);
            margin-bottom: 1.2rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-row {
            display: flex;
            margin-bottom: 0.8rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-label {
            flex: 0 0 200px;
            font-weight: 600;
            color: #555;
        }

        .info-value {
            flex: 1;
        }

        .document-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.4rem 0.8rem;
            background: #f0f7ff;
            border-radius: 6px;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.2s;
        }

        .document-link:hover {
            background: #e2eeff;
            transform: translateY(-2px);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff8e6;
            color: #f59e0b;
        }

        .status-approved {
            background: #f0fdf4;
            color: #16a34a;
        }

        .status-rejected {
            background: #fef2f2;
            color: #dc2626;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }

        .btn-logout {
            background: linear-gradient(to right, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            color: white;
        }

        .btn-edit {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
            color: white;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .info-row {
                flex-direction: column;
                gap: 0.3rem;
            }

            .info-label {
                flex: 1;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="status-container">
        <div class="status-header">
            <h1><i class="fas fa-file-alt me-2"></i>Admission Status</h1>
            <p>View your application details and current status</p>
        </div>

        <div class="status-body">
            @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            @endif

            <div class="status-card">
                <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                <div class="info-row">
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $student->user->name ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">{{ $student->user->email ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone Number</div>
                    <div class="info-value">{{ $student->user->phone ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Profile Picture</div>
                    <div class="info-value">
                        @if ($student->profile_pic)
                            <img src="{{ Storage::url($student->profile_pic) }}" alt="Profile Picture" class="profile-img">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="status-card">
                <h3><i class="fas fa-graduation-cap"></i> Educational Information</h3>
                <div class="info-row">
                    <div class="info-label">Previous Degree</div>
                    <div class="info-value">{{ $student->previous_degree ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Institution</div>
                    <div class="info-value">{{ $student->institution ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Graduation Year</div>
                    <div class="info-value">{{ $student->graduation_year ?? 'N/A' }}</div>
                </div>
            </div>

            <div class="status-card">
                <h3><i class="fas fa-file-upload"></i> Uploaded Documents</h3>
                <div class="info-row">
                    <div class="info-label">CNIC Document</div>
                    <div class="info-value">
                        @if ($student->cnic_path)
                            <a href="{{ Storage::url($student->cnic_path) }}" target="_blank" class="document-link">
                                <i class="fas fa-external-link-alt"></i> View CNIC
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Degree Certificate</div>
                    <div class="info-value">
                        @if ($student->degree_path)
                            <a href="{{ Storage::url($student->degree_path) }}" target="_blank" class="document-link">
                                <i class="fas fa-external-link-alt"></i> View Degree Certificate
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="status-card">
                <h3><i class="fas fa-tasks"></i> Admission Status</h3>
                <div class="info-row">
                    <div class="info-label">Current Status</div>
                    <div class="info-value">
                        @if ($student->status === 'pending')
                            <span class="status-badge status-pending">
                                <i class="fas fa-clock"></i> Your admission is pending review
                            </span>
                        @elseif ($student->status === 'approved')
                            <span class="status-badge status-approved">
                                <i class="fas fa-check-circle"></i> Your admission has been approved!
                            </span>
                        @elseif ($student->status === 'rejected')
                            <span class="status-badge status-rejected">
                                <i class="fas fa-times-circle"></i> Your admission has been rejected
                            </span>
                        @else
                            <span class="text-muted">Status not available</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>

                <a href="{{ route('profile.edit') }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Application
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
