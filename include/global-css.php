<!-- bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>assets/css/bootstrap.css">

<!-- theme css -->
<style>
    :root {
        --deped-blue: #003087;
        --deped-gold: #FDB714;
        --deped-red: #CE1126;
        --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-2: linear-gradient(135deg, #003087 0%, #0066CC 100%);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        overflow-x: hidden;
    }

    .particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        background: var(--deped-gold);
        border-radius: 50%;
        opacity: 0.1;
        animation: float 20s infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) translateX(0) rotate(0deg);
        }

        25% {
            transform: translateY(-100px) translateX(50px) rotate(90deg);
        }

        50% {
            transform: translateY(-200px) translateX(-50px) rotate(180deg);
        }

        75% {
            transform: translateY(-100px) translateX(100px) rotate(270deg);
        }
    }

    .top-bar {
        background: rgba(0, 48, 135, 0.85);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 10px 0;
        font-size: 0.85rem;
        position: relative;
        overflow: hidden;
    }

    .top-bar::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }


    /* ========== NAVBAR BASE ========== */
    .left-menu {
        position: fixed;
        top: 20px;
        /* Gap from top */
        left: 0;
        right: 0;
        z-index: 1050;
        width: 100%;
        padding: 0 20px;
        /* Padding for container spacing */
    }

    .navbar {
        background: rgba(255, 255, 255, 0.85);
        /* Semi-transparent white */
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 20px;
        /* Rounded corners */
        padding: 0;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1050;
        max-width: 1400px;
        /* Optional: constrain max width */
        margin: 0 auto;
        /* Center the navbar */
    }

    .navbar.scrolled {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        border-radius: 20px;
    }


    /* ========== BRAND ========== */
    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: #333 !important;
        padding: 15px 0;
        letter-spacing: 0.5px;
        margin-left: 10px;
        /* Spacing from edge */
    }

    .brand-text {
        background: linear-gradient(135deg, var(--deped-blue) 0%, #0066CC 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ========== DESKTOP NAVIGATION ========== */
    .navbar-nav {
        gap: 5px;
        margin-right: 10px;
        /* Spacing from edge */
    }

    .nav-link {
        color: #333 !important;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 25px 16px !important;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-link:hover {
        color: var(--deped-blue) !important;
        background: rgba(0, 48, 135, 0.05);
        border-radius: 12px;
    }

    /* Dropdown Arrow Styling */
    .dropdown-toggle::after {
        margin-left: 6px;
        vertical-align: middle;
        border-top-width: 5px;
        border-right-width: 5px;
        border-left-width: 5px;
    }

    /* ========== DROPDOWN MENU ========== */
    .dropdown-menu {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        padding: 8px 0;
        margin-top: 8px;
        min-width: 220px;
    }

    .dropdown-item {
        padding: 10px 20px;
        font-size: 0.9rem;
        color: #333;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: var(--deped-blue);
        color: white;
        border-radius: 8px;
        margin: 0 8px;
    }

    /* ========== MOBILE STYLES ========== */
    .navbar-toggler {
        border: none;
        padding: 8px;
        background: var(--deped-blue);
        border-radius: 4px;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        width: 24px;
        height: 20px;
    }

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1030;
    }

    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* ========== MOBILE STYLES ========== */
    .navbar-toggler {
        border: none;
        padding: 8px;
        background: var(--deped-blue);
        border-radius: 8px;
        margin-right: 10px;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        width: 24px;
        height: 20px;
    }

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1030;
    }

    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* Mobile Menu Styles */
    @media (max-width: 1199px) {
        .left-menu {
            top: 15px;
            padding: 0 15px;
        }

        .navbar {
            border-radius: 16px;
        }

        .navbar-collapse {
            position: fixed;
            top: 0;
            left: -100%;
            width: 300px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 2px 0 32px rgba(0, 0, 0, 0.2);
            border-right: 1px solid rgba(255, 255, 255, 0.3);
            transition: left 0.3s ease;
            overflow-y: auto;
            z-index: 1040;
            padding: 20px 0;
        }

        .navbar-collapse.show {
            left: 0;
        }

        .navbar-nav {
            flex-direction: column;
            gap: 0;
            margin-right: 0;
        }

        .nav-link {
            padding: 15px 20px !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 0;
        }

        .dropdown-menu {
            position: static !important;
            transform: none !important;
            border: none;
            box-shadow: none;
            background: rgba(248, 249, 250, 0.8);
            backdrop-filter: none;
            margin: 0;
            padding: 0;
            border-radius: 0;
        }

        .dropdown-item {
            padding: 12px 20px 12px 40px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            margin: 0;
            border-radius: 0;
        }

        .dropdown-toggle::after {
            float: right;
            margin-top: 8px;
        }
    }


    /* Desktop - Center alignment */
    @media (min-width: 1200px) {
        .navbar .container {
            justify-content: space-between;
        }

        .navbar-nav {
            margin-left: auto;
            margin-right: 0;
        }

        .sidebar-overlay {
            display: none;
        }
    }

    /* Smooth scroll behavior adjustment for fixed header */
    html {
        scroll-padding-top: 130px;
    }

    /* Optional: Add subtle animation on scroll */
    @keyframes floatIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .navbar {
        animation: floatIn 0.6s ease-out;
    }

    /* Hero Section */
    .hero-section {
        background: var(--gradient-2);
        color: white;
        padding: clamp(60px, 10vh, 120px) 0;
        margin-top: 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 50%, rgba(253, 183, 20, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        animation: pulse 8s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-section h1 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 700;
        margin-bottom: 20px;
        animation: fadeInUp 1s ease;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .hero-section p {
        font-size: clamp(1rem, 2vw, 1.3rem);
        opacity: 0.95;
        animation: fadeInUp 1s ease 0.2s backwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }

    .shape1 {
        width: 300px;
        height: 300px;
        top: -100px;
        right: -100px;
        animation: float 15s infinite ease-in-out;
    }

    .shape2 {
        width: 200px;
        height: 200px;
        bottom: -50px;
        left: -50px;
        animation: float 12s infinite ease-in-out reverse;
    }

    .shape3 {
        width: 150px;
        height: 150px;
        top: 50%;
        left: 10%;
        animation: float 10s infinite ease-in-out;
    }

    .content-section {
        padding: clamp(40px, 8vh, 80px) 0;
        position: relative;
    }

    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        margin-bottom: 30px;
        overflow: hidden;
        background: white;
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(253, 183, 20, 0.1), transparent);
        transition: left 0.5s;
    }

    .card:hover::before {
        left: 100%;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        background: var(--gradient-2);
        color: white;
        font-weight: 600;
        border-radius: 20px 20px 0 0 !important;
        padding: 20px 25px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header i {
        font-size: 1.3rem;
    }

    .card-body {
        padding: 25px;
    }

    .news-item {
        transition: all 0.3s ease;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .news-item:hover {
        background: linear-gradient(135deg, rgba(0, 48, 135, 0.03) 0%, rgba(253, 183, 20, 0.03) 100%);
        transform: translateX(10px);
    }

    .footer {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: white;
        padding: 60px 0 20px 0;
        margin-top: 80px;
        position: relative;
        overflow: hidden;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--deped-blue), var(--deped-gold), var(--deped-blue));
    }

    .footer-links a {
        color: #ccc;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: var(--deped-gold);
        transform: translateX(10px);
    }

    .quick-links {
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
    }

    .quick-links::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--gradient-2);
    }

    .quick-links a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        font-weight: 500;
    }

    .quick-links a:hover {
        background: var(--gradient-2);
        color: white;
        border-left-color: var(--deped-gold);
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(0, 48, 135, 0.3);
    }

    .quick-links a i {
        font-size: 1.2rem;
    }

    .btn-deped {
        background: var(--gradient-2);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0, 48, 135, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-deped:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 30px rgba(0, 48, 135, 0.4);
        background: linear-gradient(135deg, #0066CC 0%, #003087 100%);
        color: white;
    }

    .announcement-banner {
        background: linear-gradient(135deg, var(--deped-gold) 0%, #ffcf40 100%);
        color: #333;
        padding: 18px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 4px 20px rgba(253, 183, 20, 0.3);
        position: relative;
        overflow: hidden;
    }

    .announcement-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }

    .announcement-banner i {
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    .social-icon {
        display: inline-flex;
        width: 45px;
        height: 45px;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        margin: 0 8px;
    }

    .social-icon:hover {
        background: var(--deped-gold);
        color: #1a1a1a;
        transform: translateY(-5px) rotate(360deg);
    }

    .parallax-layer {
        transition: transform 0.3s ease-out;
    }

    .reveal {
        opacity: 0;
        transform: translateY(50px);
        transition: all 0.6s ease;
    }

    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 1199px) {
        .nav-link {
            padding: 15px 20px !important;
        }

        .nav-link::after {
            display: none;
        }

        .hero-section h1 {
            font-size: 2.2rem;
        }

        .hero-section {
            padding: 80px 0;
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .animated-item {
        animation: slideIn 0.5s ease forwards;
    }
    
  /* Parallax Features Section */
.parallax-features-wrapper {
    position: relative;
    overflow: hidden;
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* Parallax Background Layer */
.parallax-bg-layer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 120%;
    z-index: 0;
    pointer-events: none;
    will-change: transform;
}

.parallax-bg-layer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 30%, rgba(0, 48, 135, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(253, 183, 20, 0.08) 0%, transparent 50%);
}

/* Floating shapes for parallax */
.parallax-shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.15;
    will-change: transform;
}

.parallax-shape-1 {
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, var(--deped-blue), #0066CC);
    top: -150px;
    right: -100px;
}

.parallax-shape-2 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, var(--deped-gold), #ffcf40);
    bottom: -100px;
    left: -80px;
}

.parallax-shape-3 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, var(--deped-blue), var(--deped-gold));
    top: 40%;
    left: 10%;
}

.parallax-shape-4 {
    width: 180px;
    height: 180px;
    background: linear-gradient(135deg, var(--deped-gold), var(--deped-blue));
    top: 20%;
    right: 15%;
}

/* Features content layer */
.features-content-layer {
    position: relative;
    z-index: 2;
    will-change: transform;
}

/* Enhanced title animation */
.features-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--deped-blue);
    margin-bottom: 50px;
    text-align: center;
    position: relative;
    display: inline-block;
    width: 100%;
}

.features-title i {
    color: var(--deped-gold);
    margin-right: 15px;
}

/* Carousel parallax enhancements */
.carousel-parallax-container {
    position: relative;
    will-change: transform;
    transition: transform 0.1s ease-out;
}

.carousel {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    background: white;
    transform-style: preserve-3d;
}

.carousel-inner {
    border-radius: 20px;
}

.carousel-item {
    transition: transform 0.6s ease;
}

/* Enhanced carousel controls for parallax */
.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    background: rgba(0, 48, 135, 0.8);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    transition: all 0.3s ease;
    opacity: 0.8;
}

.carousel-control-prev {
    left: 20px;
}

.carousel-control-next {
    right: 20px;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: rgba(253, 183, 20, 0.9);
    transform: translateY(-50%) scale(1.1);
    opacity: 1;
}

/* Enhanced indicators */
.carousel-indicators [data-bs-target] {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    border: 2px solid white;
    transition: all 0.3s ease;
}

.carousel-indicators .active {
    background-color: var(--deped-gold);
    transform: scale(1.3);
}

/* Caption enhancements */
.carousel-caption {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 25px;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    width: 85%;
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: block !important; /* Force display on all screens */
}

.carousel-caption h5 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.carousel-caption p {
    font-size: 1.1rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

/* Floating animation for shapes */
@keyframes floatParallax {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    33% {
        transform: translateY(-30px) rotate(3deg);
    }
    66% {
        transform: translateY(-15px) rotate(-3deg);
    }
}

.parallax-shape-1 {
    animation: floatParallax 20s ease-in-out infinite;
}

.parallax-shape-2 {
    animation: floatParallax 15s ease-in-out infinite reverse;
}

.parallax-shape-3 {
    animation: floatParallax 18s ease-in-out infinite;
    animation-delay: -5s;
}

.parallax-shape-4 {
    animation: floatParallax 22s ease-in-out infinite;
    animation-delay: -10s;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .parallax-features-wrapper {
        padding: 60px 0;
    }
    
    .features-title {
        font-size: 1.8rem;
        margin-bottom: 30px;
    }
    
    .parallax-shape {
        opacity: 0.08;
    }
    
    .parallax-shape-1 {
        width: 250px;
        height: 250px;
    }
    
    .parallax-shape-2 {
        width: 200px;
        height: 200px;
    }
    
    .parallax-shape-3,
    .parallax-shape-4 {
        display: none;
    }
    
    .carousel-caption {
        display: block !important; /* Override Bootstrap's d-none d-md-block */
        width: 90%;
        padding: 15px 12px;
        bottom: 15px;
        border-radius: 10px;
    }
    
    .carousel-caption h5 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    
    .carousel-caption p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
    
    .carousel-control-prev,
    .carousel-control-next {
        width: 45px;
        height: 45px;
    }
    
    .carousel-control-prev {
        left: 10px;
    }
    
    .carousel-control-next {
        right: 10px;
    }
}

/* Extra small screens */
@media (max-width: 576px) {
    .carousel-caption {
        width: 95%;
        padding: 10px;
        bottom: 10px;
    }
    
    .carousel-caption h5 {
        font-size: 0.95rem;
    }
    
    .carousel-caption p {
        font-size: 0.75rem;
    }
}

</style>