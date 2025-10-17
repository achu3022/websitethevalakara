<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Family Directory' ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Mallanna&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --golden-yellow: #ffd700;
            --maroon: #800000;
            --light-golden: #fff8dc;
            --dark-maroon: #660000;
            --primary-color: #ffd700;
            --secondary-color: #800000;
            --accent-color: #ffed4e;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #fff;
            color: #333;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);
            color: white;
            padding: 1rem 0;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: 50px 50px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translateX(-50px); }
            100% { transform: translateX(0); }
        }

        .logo-section {
            position: relative;
            z-index: 2;
        }

        .logo {
            font-family: 'Mallanna', serif;
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin: 0;
        }

        .logo-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        /* Banner Styles */
        .banner {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--dark-maroon) 100%);
            color: var(--golden-yellow);
            padding: 3rem 0;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .banner h1 {
            font-family: 'Mallanna', serif;
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 1rem;
        }

        .banner p {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        /* Navigation Styles */
        .navbar {
            background: var(--maroon);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        .navbar-brand {
            font-family: 'Mallanna', serif;
            font-weight: bold;
            color: var(--golden-yellow) !important;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 215, 0, 0.1);
            color: var(--golden-yellow) !important;
        }

        .navbar-nav .nav-link.active {
            background: var(--golden-yellow);
            color: var(--maroon) !important;
        }

        /* Language Toggle */
        .language-toggle {
            background: var(--golden-yellow);
            color: var(--maroon);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 1rem;
        }

        .language-toggle:hover {
            background: var(--accent-color);
            transform: translateY(-2px);
        }

        .language-toggle.active {
            background: var(--maroon);
            color: var(--golden-yellow);
        }

        /* Content Styles */
        .content-section {
            padding: 4rem 0;
        }

        .section-title {
            font-family: 'Mallanna', serif;
            color: var(--maroon);
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
        }

        /* Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: bold;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--golden-yellow) 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-outline-primary {
            border: 2px solid var(--golden-yellow);
            color: var(--maroon);
            background: transparent;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--golden-yellow);
            color: var(--maroon);
            transform: translateY(-2px);
        }

        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--dark-maroon) 100%);
            color: var(--golden-yellow);
            padding: 3rem 0 2rem;
            text-align: center;
        }

        .footer p {
            margin: 0;
            opacity: 0.8;
        }

        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .feature-title {
            font-family: 'Mallanna', serif;
            color: var(--maroon);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Contact Form */
        .contact-form {
            background: var(--light-golden);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .form-control, .form-select {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--golden-yellow);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }

        /* Directory Styles */
        .directory-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .directory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.15);
        }

        .member-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            font-weight: bold;
            margin-right: 1.5rem;
        }

        .member-info h4 {
            color: var(--maroon);
            margin-bottom: 0.5rem;
        }

        .member-contact {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .contact-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .contact-btn:hover {
            transform: scale(1.1);
        }

        .whatsapp-btn {
            background: #25d366;
            color: white;
        }

        .call-btn {
            background: #007bff;
            color: white;
        }

        .email-btn {
            background: var(--golden-yellow);
            color: var(--maroon);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .banner h1 {
                font-size: 2rem;
            }

            .logo {
                font-size: 2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .navbar-nav .nav-link {
                padding: 0.5rem 1rem;
            }
        }

        /* Animation */
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <?= $this->renderSection('styles') ?>
</head>
<body>
    <!-- Header with Logo -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="logo-section">
                        <h1 class="logo">കുടുംബ ഡയറക്ടറി</h1>
                        <p class="logo-subtitle">Family Directory</p>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="language-toggle-container">
                        <button class="language-toggle <?= session('lang') === 'ml' ? 'active' : '' ?>" onclick="switchLanguage('ml')">മലയാളം</button>
                        <button class="language-toggle <?= session('lang') !== 'ml' ? 'active' : '' ?>" onclick="switchLanguage('en')">English</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Banner -->
    <section class="banner">
        <div class="container">
            <h1><?= lang('Public/Home.title') ?></h1>
            <p><?= lang('Public/Home.subtitle') ?></p>
        </div>
    </section>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-home me-2"></i><?= lang('Public/Home.title') ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="/">
                            <i class="fas fa-home me-1"></i> <?= lang('Public/Home.home') ?? 'Home' ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('about') ? 'active' : '' ?>" href="/about">
                            <i class="fas fa-info-circle me-1"></i> <?= lang('Public/Home.about_us') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('directory') ? 'active' : '' ?>" href="/directory">
                            <i class="fas fa-address-book me-1"></i> <?= lang('Public/Home.directory') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('contact') ? 'active' : '' ?>" href="/contact">
                            <i class="fas fa-phone me-1"></i> <?= lang('Public/Home.contact') ?>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/login">
                            <i class="fas fa-sign-in-alt me-1"></i> <?= lang('Public/Home.login') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/register">
                            <i class="fas fa-user-plus me-1"></i> <?= lang('Public/Home.register') ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content-section">
        <div class="container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p><?= lang('Public/Home.footer_text') ?></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function switchLanguage(lang) {
            window.location.href = '/switch-language/' + lang;
        }

        // Add animation to elements when they come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe all cards and feature elements
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.card, .feature-card, .directory-card').forEach(el => {
                observer.observe(el);
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>