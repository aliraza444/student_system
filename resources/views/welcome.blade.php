<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fazolyat University System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Navigation */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--dark);
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: var(--secondary);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(52, 152, 219, 0.7)),
                        url('https://source.unsplash.com/1600x900/?university,campus') no-repeat center center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero-content {
            z-index: 1;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1.2s ease;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--accent);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-primary:hover {
            background-color: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .btn-outline-light {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-light:hover {
            transform: translateY(-3px);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background-color: #f8f9fa;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-weight: 700;
            color: var(--primary);
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--accent);
        }

        .feature-box {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            transition: all 0.3s;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 20px;
        }

        /* Testimonials */
        .testimonials {
            padding: 100px 0;
            background: linear-gradient(to right, #2c3e50, #4ca1af);
            color: white;
        }

        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .testimonial-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        /* Footer */
        footer {
            background-color: var(--primary);
            color: white;
            padding: 60px 0 30px;
        }

        footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        footer h5:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--accent);
        }

        footer a {
            color: #bdc3c7;
            transition: all 0.3s;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
            padding-left: 5px;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: var(--accent);
            transform: translateY(-5px);
        }

        .carousel-inner h2,
        .carousel-inner h5 {
            color: var(--dark);
        }
         .carousel-inner img{
            opacity: 0.6;
         }
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>Fazolyat University
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admission.show') }}">Admissions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('status') }}">Check Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.login') }}">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center hero-content">
                    <h1>Welcome to Fazolyat University System</h1>
                    <p>Manage Students, Courses & Registrations with Ease and Precision</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('admission.show') }}" class="btn btn-primary">
                            <i class="fas fa-user-graduate me-2"></i>Register Student
                        </a>
                        <a href="#" class="btn btn-outline-light">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Our System</h2>
                <p>Streamlined solutions for modern educational institutions</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Student Management</h4>
                        <p>Efficiently manage student records, profiles, and academic progress with our intuitive system.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h4>Course Administration</h4>
                        <p>Create, manage, and track courses with ease. Update curriculum and monitor enrollment statistics.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Advanced Analytics</h4>
                        <p>Gain valuable insights with comprehensive reports and data visualization tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Carousel Section -->
    <div id="universityCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#universityCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#universityCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#universityCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrtJ-5gZYeAJGOJitMeJeuYa745fkQK4XoctLFABbwBsRtdIRoJ3Cj3jtpgnjpBkKIFFFx48aHp_0NJ2Llr6ApkyZyj-pXwfSKtwKGGEub2N8iqv53j7MMMSRdXR3LdisBH0-YMYw=s680-w680-h510-rw" class="d-block w-100" alt="Campus Life" style="height: 700px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Beautiful Campus Environment</h2>
                    <h5>Our campus provides the perfect atmosphere for learning and growth.</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://lh3.googleusercontent.com/p/AF1QipPrUsX1yzDFSUz6tlprIAKuiddbL_S6aLr80Dk=s680-w680-h510-rw" class="d-block w-100" alt="Modern Facilities" style="height: 700px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h2>State-of-the-Art Facilities</h2>
                    <h5>Equipped with modern technology to enhance the learning experience.</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://lh3.googleusercontent.com/gps-cs-s/AC9h4npxd5FVdRdiO3PLuZ5tUA5JAfk18vEsiB-Aa9QafY3jVVab5WI3Scw15cNHh5kbHk3KeARZ-_b7evS6_ajDbmTVVp60-ZL4Wb5uenFGXlDnpTt_LzgqmkdJ8KYA2FnmxsnJDItvcg=s680-w680-h510-rw" class="d-block w-100" alt="Graduation" style="height: 700px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Successful Graduates</h2>
                    <h5>Join our network of accomplished alumni making a difference worldwide.</h5>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#universityCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#universityCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What People Say</h2>
                <p>Hear from our administrators and students</p>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="User" class="testimonial-img">
                            <div>
                                <h5 class="mb-0">Sarah Johnson</h5>
                                <p class="mb-0">Registrar</p>
                            </div>
                        </div>
                        <p class="mb-0"><i class="fas fa-quote-left me-2"></i>This system has transformed how we manage student data. It's intuitive, efficient, and has reduced our administrative workload by 40%.<i class="fas fa-quote-right ms-2"></i></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="testimonial-img">
                            <div>
                                <h5 class="mb-0">Michael Chen</h5>
                                <p class="mb-0">IT Director</p>
                            </div>
                        </div>
                        <p class="mb-0"><i class="fas fa-quote-left me-2"></i>Implementation was seamless, and the support team was exceptional. The system integrates perfectly with our existing infrastructure.<i class="fas fa-quote-right ms-2"></i></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>Fazolyat University</h5>
                    <p>Providing quality education and innovative administrative solutions since 1995.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="/">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Programs</a></li>
                        <li><a href="{{ route('admission.show') }}">Admissions</a></li>
                        <li><a href="{{ route('status') }}">Check Status</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Programs</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Undergraduate</a></li>
                        <li><a href="#">Graduate</a></li>
                        <li><a href="#">Doctoral</a></li>
                        <li><a href="#">Certificate</a></li>
                        <li><a href="#">Online Learning</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Education St, Academic City</li>
                        <li><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope me-2"></i> info@fazolyat.edu</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center py-3">
                <p class="mb-0">&copy; 2025 Fazolyat University. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
