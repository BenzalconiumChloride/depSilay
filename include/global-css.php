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
            0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); }
            25% { transform: translateY(-100px) translateX(50px) rotate(90deg); }
            50% { transform: translateY(-200px) translateX(-50px) rotate(180deg); }
            75% { transform: translateY(-100px) translateX(100px) rotate(270deg); }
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .navbar {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 8px 32px rgba(0, 48, 135, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 8px 40px rgba(0, 48, 135, 0.15);
        }

        .navbar-toggler {
            position: fixed;
            right: 20px;
            top: 20px;
            z-index: 1050;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 48, 135, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(0, 48, 135, 0.3);
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            transform: scale(1.1);
            background: rgba(0, 102, 204, 0.9);
            box-shadow: 0 12px 40px rgba(0, 48, 135, 0.4);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
            width: 24px;
            height: 24px;
        }

        .navbar-collapse {
            position: fixed;
            top: 0;
            left: -100%;
            width: 320px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 8px 0 32px rgba(0, 48, 135, 0.15);
            transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            padding: 80px 0 30px 0;
            z-index: 1040;
        }

        .navbar-collapse.show {
            left: 0;
        }

        .navbar-collapse::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 200px;
            background: rgba(0, 48, 135, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: -1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1030;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            padding: 15px 0;
            font-weight: 700;
            color: var(--deped-blue) !important;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
        }

        .brand-logo {
            width: 55px;
            height: 55px;
            margin-right: 15px;
            background: var(--gradient-2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,48,135,0.3);
            transition: all 0.3s ease;
        }

        .brand-logo:hover {
            transform: rotate(360deg);
            box-shadow: 0 6px 25px rgba(0,48,135,0.5);
        }

        .navbar-nav {
            margin-left: 0;
            padding: 20px;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            color: #333 !important;
            padding: 15px 20px !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 12px;
            margin-bottom: 5px;
        }

        .nav-link i {
            font-size: 1.3rem;
            transition: all 0.3s ease;
            min-width: 25px;
        }

        .nav-link:hover {
            color: white !important;
            background: var(--gradient-2);
            transform: translateX(10px);
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        .nav-link::after {
            display: none;
        }

        .dropdown-menu {
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: none;
            border-radius: 8px;
            margin-top: 5px;
            margin-left: 20px;
            padding: 10px 0;
            background: rgba(0, 48, 135, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            animation: none;
            position: static !important;
            transform: none !important;
            width: auto !important;
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
            color: #333;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 8px;
            margin: 0 5px;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background: var(--deped-blue);
            color: white;
            transform: translateX(8px);
        }

        .dropdown-item i {
            width: 20px;
            font-size: 1rem;
        }

        .sidebar-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            background: transparent;
            color: white;
            text-align: center;
        }

        .sidebar-header h6 {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        @media (min-width: 1200px) {
            .navbar-toggler {
                display: none;
            }

            .navbar-collapse {
                position: static;
                width: auto;
                height: auto;
                background: transparent;
                box-shadow: none;
                padding: 0;
                overflow: visible;
                left: 0;
                display: flex !important;
                flex-basis: auto;
                justify-content: center;
            }

            .navbar-collapse::before {
                display: none;
            }

            .navbar-nav {
                flex-direction: row;
                margin-left: 0;
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .nav-item {
                margin-bottom: 0;
            }

            .nav-link {
                padding: clamp(20px, 3vh, 25px) clamp(14px, 1.5vw, 18px) !important;
                border-radius: 0;
                margin-bottom: 0;
                white-space: nowrap;
                font-size: clamp(0.85rem, 1vw, 0.95rem);
            }

            .nav-link:hover {
                background: linear-gradient(180deg, transparent 0%, rgba(0,48,135,0.05) 100%);
                transform: translateX(0);
                color: var(--deped-blue) !important;
            }

            .nav-link:hover i {
                transform: translateY(-3px);
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                width: 0;
                height: 3px;
                background: var(--deped-gold);
                transition: all 0.3s ease;
                transform: translateX(-50%);
                box-shadow: 0 0 10px var(--deped-gold);
                display: block;
            }

            .nav-link:hover::after {
                width: 80%;
            }

            .dropdown-menu {
                position: absolute !important;
                margin-left: 0;
                margin-top: 0;
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(20px) saturate(180%);
                -webkit-backdrop-filter: blur(20px) saturate(180%);
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 8px 32px rgba(0, 48, 135, 0.15);
                animation: dropdownSlide 0.3s ease;
            }

            .dropdown-item {
                margin: 0 10px;
            }

            .dropdown-item:hover {
                background: var(--gradient-2);
                transform: translateX(5px);
            }

            .sidebar-header {
                display: none;
            }

            .sidebar-overlay {
                display: none;
            }

            .navbar .container {
                max-width: 100%;
                width: 100%;
                padding-left: 30px;
                padding-right: 30px;
            }
        }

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
                radial-gradient(circle at 20% 50%, rgba(253,183,20,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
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
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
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
            background: rgba(255,255,255,0.1);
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
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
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
            background: linear-gradient(90deg, transparent, rgba(253,183,20,0.1), transparent);
            transition: left 0.5s;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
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
            background: linear-gradient(135deg, rgba(0,48,135,0.03) 0%, rgba(253,183,20,0.03) 100%);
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
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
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
            box-shadow: 0 5px 20px rgba(0,48,135,0.3);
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
            box-shadow: 0 5px 20px rgba(0,48,135,0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-deped:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 30px rgba(0,48,135,0.4);
            background: linear-gradient(135deg, #0066CC 0%, #003087 100%);
            color: white;
        }

        .announcement-banner {
            background: linear-gradient(135deg, var(--deped-gold) 0%, #ffcf40 100%);
            color: #333;
            padding: 18px;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(253,183,20,0.3);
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        .announcement-banner i {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .social-icon {
            display: inline-flex;
            width: 45px;
            height: 45px;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.1);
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
</style>