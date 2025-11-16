<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Curriculum Vitae') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-bg: #121212;
            --color-card: #1E1E1E;
            --color-text: #F0F0F0;
            --color-text-secondary: #A0A0A0;
            --color-accent: #00C0A3;
            --font-main: 'Inter', sans-serif;
        }

        body {
            background-color: var(--color-bg);
            color: var(--color-text);
            font-family: var(--font-main);
            padding-top: 70px; 
            overflow-x: hidden; 
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--color-text);
        }
        
        .section-title {
            font-weight: 900;
            font-size: 2.5rem;
            color: var(--color-text);
            margin-bottom: 2.5rem;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60%;
            height: 5px;
            background-color: var(--color-accent);
            position: absolute;
            bottom: -10px;
            left: 0;
        }

        .navbar {
            background-color: var(--color-card) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .navbar-brand {
            font-weight: 900;
            color: var(--color-accent) !important;
        }
        .nav-link {
            color: var(--color-text-secondary) !important;
            font-weight: 700;
        }
        .nav-link:hover {
            color: var(--color-text) !important;
        }
        .nav-link.active {
            color: var(--color-accent) !important;
        }

        .card {
            background-color: var(--color-card);
            border: 1px solid #333;
            color: var(--color-text);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #333;
        }
        .card-title {
            color: var(--color-accent);
            font-weight: 700;
        }
        .card-subtitle {
            color: var(--color-text-secondary);
        }
        .card-text {
            color: var(--color-text-secondary);
        }
        
        .badge.bg-secondary {
            background-color: #333 !important;
            color: var(--color-text-secondary);
        }
        .progress {
            height: 25px;
            background-color: var(--color-card);
        }
        .progress-bar {
            background-color: var(--color-accent);
            font-weight: 700;
        }

        .list-group-item {
            background-color: var(--color-card);
            border: 1px solid #333;
            color: var(--color-text);
        }
        
        .btn-primary {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            font-weight: 700;
            color: #121212;
        }
        .btn-primary:hover {
            opacity: 0.8;
            background-color: var(--color-accent);
            border-color: var(--color-accent);
        }
        .btn-outline-primary {
            border-color: var(--color-accent);
            color: var(--color-accent);
            font-weight: 700;
        }
        .btn-outline-primary:hover {
            background-color: var(--color-accent);
            color: #121212;
        }

        .contact-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .contact-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            position: relative;
            min-height: 60px;
        }

        .social-links {
            display: flex;
            gap: 0.8rem;
            position: absolute;
            right: calc(100% + 1rem);
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s ease-in-out;
            pointer-events: none;
        }

        .social-links.show {
            opacity: 1;
            transform: translateX(0);
            pointer-events: all;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
            color: var(--color-accent);
            background-color: var(--color-card);
            border: 2px solid var(--color-accent);
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            background-color: var(--color-accent);
            color: var(--color-bg);
            transform: scale(1.1);
        }

        #contact-trigger {
            position: relative;
            z-index: 10;
            transition: all 0.3s ease;
            min-width: 160px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        #contact-trigger:hover {
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .contact-buttons {
                flex-direction: column;
                gap: 1rem;
            }
            
            .social-links {
                position: static;
                transform: translateY(-20px);
                justify-content: center;
                margin-bottom: 1rem;
            }
            
            .social-links.show {
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav id="navbar-cv" class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <i class="bi bi-code-slash"></i> 
                <?= esc($profil['nama_lengkap'] ?? 'CV') ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto nav-pills">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/pengalaman') ?>">Pengalaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/pendidikan') ?>">Pendidikan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/keahlian') ?>">Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/portofolio') ?>">Portofolio</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">