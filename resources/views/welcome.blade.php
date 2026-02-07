<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Curug Bandung - Wisata Alam Limbangan Cilacap</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800;900&family=DM+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1a6b5a;
            --primary-light: #2d9f8a;
            --primary-glow: #3ecfb5;
            --accent: #c8a45e;
            --accent-light: #e4c77b;
            --dark: #0d1b16;
            --dark-surface: #152420;
            --cream: #f7f3ed;
            --cream-dark: #ede7dd;
            --text: #2c3e36;
            --text-muted: #6b7f75;
            --white: #ffffff;
            --shadow-soft: 0 4px 30px rgba(13, 27, 22, 0.08);
            --shadow-md: 0 12px 40px rgba(13, 27, 22, 0.12);
            --shadow-lg: 0 24px 60px rgba(13, 27, 22, 0.16);
            --shadow-glow: 0 0 60px rgba(60, 207, 181, 0.15);
            --radius-sm: 12px;
            --radius-md: 20px;
            --radius-lg: 32px;
            --radius-xl: 48px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
            background: var(--cream);
            color: var(--text);
        }

        body::-webkit-scrollbar {
            width: 8px;
        }

        body::-webkit-scrollbar-track {
            background: var(--dark);
        }

        body::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--dark);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 48px;
            height: 48px;
            border: 3px solid rgba(200, 164, 94, 0.2);
            border-top: 3px solid var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .loader-text {
            margin-top: 1.5rem;
            color: var(--accent);
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* === NAVBAR === */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.8rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.5s ease;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.45) 0%, transparent 100%);
        }

        .navbar.scrolled {
            padding: 1rem 5%;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(24px) saturate(180%);
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.06);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--dark);
            transition: transform 0.3s;
        }

        .logo:hover .logo-icon {
            transform: rotate(-10deg) scale(1.05);
        }

        .navbar.scrolled .logo {
            color: var(--dark);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }

        .navbar.scrolled .nav-links a {
            color: var(--text-muted);
            text-shadow: none;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .navbar.scrolled .nav-links a.active {
            color: var(--accent);
        }

        .nav-cta {
            padding: 0.7rem 1.8rem !important;
            background: var(--accent) !important;
            color: var(--dark) !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            letter-spacing: 0 !important;
            transition: all 0.3s ease !important;
        }

        .nav-cta::after {
            display: none !important;
        }

        .nav-cta:hover {
            background: var(--accent-light) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(200, 164, 94, 0.35);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            z-index: 1001;
            gap: 5px;
        }

        .menu-toggle span {
            width: 24px;
            height: 2px;
            background: white;
            transition: all 0.3s ease;
        }

        .navbar.scrolled .menu-toggle span {
            background: var(--dark);
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* === HERO === */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            padding-top: 100px;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background: url("/build/images/curugberanda.png") center/cover no-repeat;
            transform: scale(1.05);
            animation: heroZoom 20s ease-in-out infinite alternate;
        }

        @keyframes heroZoom {
            0% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1.12);
            }
        }

        .hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(0, 0, 0, 0.95) 0%,
                    rgba(0, 0, 0, 0.6) 30%,
                    rgba(0, 0, 0, 0.4) 55%,
                    rgba(0, 0, 0, 0.25) 100%);
            z-index: 1;
        }

        .hero-vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, transparent 30%, rgba(0, 0, 0, 0.5) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            padding: 0 5% 6rem;
            padding-top: 120px;
        }

        .hero-location {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            animation: fadeUp 1s ease 0.2s both;
        }

        .hero-location i {
            font-size: 0.7rem;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3.5rem, 8vw, 7rem);
            font-weight: 800;
            color: white;
            line-height: 1.05;
            margin-bottom: 1.5rem;
            animation: fadeUp 1s ease 0.4s both;
        }

        .hero h1 .thin {
            font-weight: 400;
            font-style: italic;
            color: rgba(255, 255, 255, 0.7);
        }

        .hero-desc {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.65);
            max-width: 550px;
            line-height: 1.8;
            margin-bottom: 2.5rem;
            animation: fadeUp 1s ease 0.6s both;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
            animation: fadeUp 1s ease 0.8s both;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding: 1.1rem 2.5rem;
            background: var(--accent);
            color: var(--dark);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.4s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: var(--accent-light);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(200, 164, 94, 0.4);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding: 1.1rem 2.5rem;
            background: transparent;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
        }

        .btn-outline:hover {
            border-color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .hero-scroll {
            position: absolute;
            bottom: 2rem;
            right: 5%;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.8rem;
            cursor: pointer;
        }

        .hero-scroll span {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            writing-mode: vertical-rl;
        }

        .scroll-line {
            width: 1px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 50%;
            background: var(--accent);
            animation: scrollDown 2s ease-in-out infinite;
        }

        @keyframes scrollDown {
            0% {
                top: -50%;
            }

            100% {
                top: 100%;
            }
        }

        /* === STATS === */
        .stats-section {
            background: var(--dark);
            padding: 0 5%;
            position: relative;
            z-index: 10;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .stat-item {
            padding: 3rem 2rem;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: background 0.3s;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-item:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* === SECTION COMMON === */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 1.2rem;
        }

        .section-label::before {
            content: '';
            width: 40px;
            height: 2px;
            background: var(--accent);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            color: var(--dark);
            margin-bottom: 1.2rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 600px;
            line-height: 1.8;
        }

        .section-header {
            margin-bottom: 4rem;
        }

        .section-header.center {
            text-align: center;
        }

        .section-header.center .section-label::before {
            display: none;
        }

        .section-header.center .section-subtitle {
            margin: 0 auto;
        }

        /* === ABOUT === */
        .about {
            padding: 8rem 5%;
            background: var(--cream);
        }

        .about-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .about-images {
            position: relative;
            height: 650px;
        }

        .about-img-main {
            position: absolute;
            top: 0;
            left: 0;
            width: 75%;
            height: 85%;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .about-img-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 6s ease;
        }

        .about-img-main:hover img {
            transform: scale(1.08);
        }

        .about-img-secondary {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 55%;
            height: 50%;
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 6px solid var(--cream);
        }

        .about-img-secondary img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 6s ease;
        }

        .about-img-secondary:hover img {
            transform: scale(1.08);
        }

        .about-floating-badge {
            position: absolute;
            top: 50%;
            right: 30%;
            transform: translateY(-50%);
            background: var(--dark);
            color: var(--accent);
            padding: 1.5rem 2rem;
            border-radius: var(--radius-md);
            font-family: 'Playfair Display', serif;
            box-shadow: var(--shadow-lg);
            z-index: 3;
            text-align: center;
        }

        .about-floating-badge .badge-number {
            font-size: 2.2rem;
            font-weight: 800;
            display: block;
        }

        .about-floating-badge .badge-text {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(200, 164, 94, 0.7);
            font-family: 'DM Sans', sans-serif;
        }

        .about-content p {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.9;
            margin-bottom: 1.5rem;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
            margin-top: 2.5rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.2rem 1.5rem;
            background: white;
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .feature-dot {
            width: 10px;
            height: 10px;
            background: var(--primary-glow);
            border-radius: 50%;
            flex-shrink: 0;
        }

        .feature-item span {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }

        /* === GALLERY === */
        .gallery {
            padding: 8rem 5%;
            background: white;
        }

        .gallery-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-md);
            cursor: pointer;
            height: 450px;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.8s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            background: linear-gradient(to top, rgba(13, 27, 22, 0.9) 0%, transparent 100%);
            transform: translateY(100%);
            transition: transform 0.5s ease;
        }

        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
        }

        .gallery-caption h3 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin-bottom: 0.3rem;
        }

        .gallery-caption p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        /* === FACILITIES === */
        .facilities {
            padding: 8rem 5%;
            background: var(--cream);
        }

        .facilities-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .facility-card {
            background: white;
            padding: 2.5rem;
            border-radius: var(--radius-md);
            transition: all 0.4s ease;
            border: 1px solid rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
        }

        .facility-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-glow));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .facility-card:hover::after {
            transform: scaleX(1);
        }

        .facility-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .facility-icon-wrap {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }

        .facility-card:hover .facility-icon-wrap {
            transform: scale(1.1) rotate(-5deg);
        }

        .facility-card h3 {
            color: var(--dark);
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
        }

        .facility-card p {
            color: var(--text-muted);
            line-height: 1.7;
            font-size: 0.95rem;
        }

        /* === VISIT INFO === */
        .visit-info {
            padding: 8rem 5%;
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }

        .visit-info::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(200, 164, 94, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .visit-info .section-title {
            color: white;
        }

        .visit-info .section-subtitle {
            color: rgba(255, 255, 255, 0.5);
        }

        .visit-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .visit-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(10px);
            padding: 3rem 2.5rem;
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.4s ease;
            text-align: center;
        }

        .visit-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-8px);
            border-color: rgba(200, 164, 94, 0.2);
        }

        .visit-card-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            color: var(--dark);
        }

        .visit-card h3 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .visit-card .visit-tag {
            display: inline-block;
            color: var(--accent);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }

        .visit-features {
            list-style: none;
        }

        .visit-features li {
            padding: 0.9rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.95rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            transition: color 0.3s;
        }

        .visit-features li:last-child {
            border-bottom: none;
        }

        .visit-features li:hover {
            color: rgba(255, 255, 255, 0.9);
        }

        .visit-features i {
            color: var(--primary-glow);
            font-size: 0.8rem;
        }

        /* === TESTIMONIALS === */
        .feedback {
            padding: 8rem 5%;
            background: white;
        }

        .feedback-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .testimonials {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 5rem;
        }

        .testimonial-card {
            background: var(--cream);
            padding: 2.5rem;
            border-radius: var(--radius-md);
            position: relative;
            transition: all 0.4s;
            border: 1px solid transparent;
        }

        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }

        .testimonial-stars {
            color: var(--accent);
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 0.2rem;
        }

        .testimonial-text {
            font-size: 1.05rem;
            color: var(--text);
            line-height: 1.9;
            margin-bottom: 2rem;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 48px;
            height: 48px;
            background: var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .author-info h4 {
            color: var(--dark);
            font-weight: 700;
            font-size: 1rem;
        }

        .author-info p {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 0.2rem;
        }

        /* Testimonial loading skeleton */
        .testimonial-skeleton {
            background: var(--cream);
            padding: 2.5rem;
            border-radius: var(--radius-md);
            animation: pulse 1.5s ease-in-out infinite;
        }

        .testimonial-skeleton .skeleton-stars,
        .testimonial-skeleton .skeleton-text,
        .testimonial-skeleton .skeleton-text-short,
        .testimonial-skeleton .skeleton-avatar,
        .testimonial-skeleton .skeleton-name {
            background: var(--cream-dark);
            border-radius: 8px;
        }

        .testimonial-skeleton .skeleton-stars {
            width: 100px;
            height: 16px;
            margin-bottom: 1.5rem;
        }

        .testimonial-skeleton .skeleton-text {
            width: 100%;
            height: 14px;
            margin-bottom: 0.8rem;
        }

        .testimonial-skeleton .skeleton-text-short {
            width: 70%;
            height: 14px;
            margin-bottom: 2rem;
        }

        .testimonial-skeleton .skeleton-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .testimonial-skeleton .skeleton-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
        }

        .testimonial-skeleton .skeleton-name {
            width: 120px;
            height: 14px;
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

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 600;
            z-index: 10000;
            transition: transform 0.4s ease, opacity 0.4s ease;
            opacity: 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-family: 'DM Sans', sans-serif;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        .toast.success {
            background: var(--dark);
            color: var(--accent);
            box-shadow: 0 12px 40px rgba(13, 27, 22, 0.3);
        }

        .toast.error {
            background: #dc3545;
            color: white;
            box-shadow: 0 12px 40px rgba(220, 53, 69, 0.3);
        }

        /* === FEEDBACK FORM === */
        .feedback-form-container {
            background: var(--dark);
            padding: 4rem 5rem;
            border-radius: var(--radius-lg);
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .feedback-form-container::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(200, 164, 94, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .form-info {
            position: relative;
            z-index: 1;
        }

        .form-info h3 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 2.4rem;
            margin-bottom: 1rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .form-info p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .feedback-form {
            display: grid;
            gap: 1.2rem;
            position: relative;
            z-index: 1;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1.1rem 1.4rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            transition: all 0.3s;
            font-family: 'DM Sans', sans-serif;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.08);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-group select option {
            background: var(--dark);
            color: white;
        }

        .form-group.has-error input,
        .form-group.has-error textarea,
        .form-group.has-error select {
            border-color: #dc3545;
        }

        .form-error {
            color: #ff6b6b;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: none;
        }

        .form-group.has-error .form-error {
            display: block;
        }

        .submit-btn {
            padding: 1.1rem 2.5rem;
            background: var(--accent);
            color: var(--dark);
            border: none;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'DM Sans', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            width: fit-content;
        }

        .submit-btn:hover {
            background: var(--accent-light);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(200, 164, 94, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* === LOCATION === */
        .location {
            padding: 8rem 5%;
            background: var(--cream);
        }

        .location-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 4rem;
            align-items: start;
        }

        .location-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .location-details {
            display: grid;
            gap: 1.2rem;
        }

        .detail-item {
            display: flex;
            gap: 1.2rem;
            padding: 1.5rem;
            background: white;
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-soft);
            transition: all 0.3s;
            border: 1px solid transparent;
        }

        .detail-item:hover {
            border-color: var(--primary-glow);
            transform: translateX(6px);
        }

        .detail-icon {
            width: 48px;
            height: 48px;
            background: var(--dark);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .detail-content h4 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }

        .detail-content p {
            color: var(--text-muted);
            line-height: 1.7;
            font-size: 0.92rem;
        }

        .map-container {
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            height: 500px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* === FOOTER === */
        .footer {
            background: var(--dark);
            color: white;
            padding: 5rem 5% 2rem;
        }

        .footer-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            /* FIX: dari 4 ke 3 */
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            color: white;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .footer-section>p {
            color: rgba(255, 255, 255, 0.4);
            line-height: 1.8;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a,
        .footer-links li {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 0.5rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.9rem;
        }

        /* === BACK TO TOP === */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--dark);
            color: var(--accent);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s;
            z-index: 999;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(200, 164, 94, 0.2);
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-6px);
            background: var(--accent);
            color: var(--dark);
        }

        /* === RESPONSIVE === */
        @media (max-width: 1200px) {

            .about-grid,
            .location-grid {
                grid-template-columns: 1fr;
            }

            .about-images {
                height: 500px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .feedback-form-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: fixed;
                top: 0;
                right: 0;
                width: 85%;
                height: 100vh;
                background: rgba(13, 27, 22, 0.98);
                backdrop-filter: blur(24px);
                flex-direction: column;
                padding: 6rem 2.5rem 2rem;
                gap: 0;
                transform: translateX(100%);
                transition: transform 0.4s ease;
            }

            .nav-links.active {
                display: flex;
                transform: translateX(0);
            }

            .nav-links a {
                color: rgba(255, 255, 255, 0.7) !important;
                text-shadow: none;
                font-size: 1.2rem;
                padding: 1.2rem 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .nav-cta {
                margin-top: 1rem;
            }

            .menu-toggle {
                display: flex;
            }

            .stats-container {
                grid-template-columns: 1fr 1fr;
            }

            .about-images {
                height: 400px;
            }

            .about-features {
                grid-template-columns: 1fr;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
            }

            .gallery-item {
                height: 300px;
            }

            .facilities-grid {
                grid-template-columns: 1fr;
            }

            .visit-container {
                grid-template-columns: 1fr;
            }

            .testimonials {
                grid-template-columns: 1fr;
            }

            .feedback-form-container {
                padding: 3rem 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .hero-scroll {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr 1fr;
                gap: 0;
            }

            .stat-item {
                padding: 2rem 1rem;
            }

            .hero-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn-primary,
            .btn-outline {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="loading-screen" id="loadingScreen">
        <div class="loader"></div>
        <div class="loader-text">Curug Bandung</div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <nav class="navbar" id="navbar">
        <a class="logo" href="#home">
            <div class="logo-icon"><i class="fas fa-water"></i></div>
            <span>Curug Bandung</span>
        </a>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#galeri">Galeri</a></li>
            <li><a href="#fasilitas">Fasilitas</a></li>
            <li><a href="#testimoni">Testimoni</a></li>
            <li><a href="#lokasi" class="nav-cta">Kunjungi</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="hero-gradient"></div>
        <div class="hero-vignette"></div>
        <div class="hero-content">
            <h1>Curug<br>Bandung</h1>
            <p class="hero-desc">Keindahan air terjun alami di jantung Limbangan Cilacap — destinasi wisata alam yang
                mempesona dengan kesegaran tak terlupakan.</p>
            <div class="hero-actions">
                <a href="#galeri" class="btn-primary">
                    <i class="fas fa-images"></i> Lihat Galeri
                </a>
                <a href="#lokasi" class="btn-outline">
                    <i class="fas fa-map-marked-alt"></i> Lokasi & Rute
                </a>
            </div>
        </div>
        <div class="hero-scroll" onclick="document.getElementById('tentang').scrollIntoView({behavior:'smooth'})">
            <span>Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <div class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number" data-count="15">0</div>
                <div class="stat-label">Meter Ketinggian</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="800">0</div>
                <div class="stat-label">Meter Tracking</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="4.8">0</div>
                <div class="stat-label">Rating Pengunjung</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="100">0</div>
                <div class="stat-label">Persen Gratis</div>
            </div>
        </div>
    </div>

    <section class="about" id="tentang">
        <div class="about-grid">
            <div class="about-images" data-aos="fade-right" data-aos-duration="1000">
                <div class="about-img-main">
                    <img src="https://ik.imagekit.io/qonupfkvl/tr:w-800/curugbandung.jpeg" alt="Curug Bandung">
                </div>
                <div class="about-img-secondary">
                    <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600"
                        alt="Hutan Curug Bandung">
                </div>
                <div class="about-floating-badge">
                    <span class="badge-number">4.8</span>
                    <span class="badge-text">Rating</span>
                </div>
            </div>
            <div class="about-content" data-aos="fade-left" data-aos-duration="1000">
                <div class="section-header">
                    <div class="section-label">Tentang Kami</div>
                    <h2 class="section-title">Pesona Alam Curug Bandung</h2>
                </div>
                <p>Curug Bandung adalah destinasi wisata air terjun yang terletak di Desa Limbangan, Kabupaten Cilacap.
                    Dengan ketinggian sekitar 15 meter, air terjun ini menawarkan pemandangan alam yang spektakuler dan
                    udara yang sejuk.</p>
                <p>Dikelilingi oleh pepohonan hijau dan bebatuan alami, Curug Bandung menjadi tempat yang sempurna untuk
                    refreshing, piknik keluarga, atau sekadar menikmati keindahan alam Jawa Tengah.</p>
                <div class="about-features">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-dot"></div>
                        <span>Ketinggian 15 Meter</span>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="150">
                        <div class="feature-dot"></div>
                        <span>Hutan Alami</span>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-dot"></div>
                        <span>Udara Sejuk</span>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="250">
                        <div class="feature-dot"></div>
                        <span>Spot Foto Instagramable</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery" id="galeri">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-label">Galeri Foto</div>
            <h2 class="section-title">Keindahan Curug Bandung</h2>
            <p class="section-subtitle">Jelajahi keindahan alam Curug Bandung melalui koleksi foto-foto menakjubkan kami
            </p>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item" data-aos="fade-up" data-aos-delay="100">
                <img src="/build/images/curugbandung.jpeg" alt="Air Terjun">
                <div class="gallery-caption">
                    <h3>Air Terjun Utama</h3>
                    <p>Pemandangan utama Curug Bandung yang memukau</p>
                </div>
            </div>
            <div class="gallery-item" data-aos="fade-up" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600" alt="Jalur Trekking">
                <div class="gallery-caption">
                    <h3>Jalur Tracking</h3>
                    <p>Petualangan menyusuri alam menuju curug</p>
                </div>
            </div>
            <div class="gallery-item" data-aos="fade-up" data-aos-delay="300">
                <img src="/build/images/curugflora.png" alt="Flora Sekitar">
                <div class="gallery-caption">
                    <h3>Flora Sekitar</h3>
                    <p>Keanekaragaman tumbuhan di sekitar curug</p>
                </div>
            </div>
        </div>
    </section>

    <section class="facilities" id="fasilitas">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-label">Fasilitas</div>
            <h2 class="section-title">Fasilitas Lengkap</h2>
            <p class="section-subtitle">Nikmati berbagai fasilitas untuk kenyamanan kunjungan Anda</p>
        </div>
        <div class="facilities-grid">
            <div class="facility-card" data-aos="fade-up" data-aos-delay="100">
                <div class="facility-icon-wrap"><i class="fas fa-parking"></i></div>
                <h3>Area Parkir</h3>
                <p>Parkir yang aman dan luas untuk kendaraan roda dua</p>
            </div>
            <div class="facility-card" data-aos="fade-up" data-aos-delay="150">
                <div class="facility-icon-wrap"><i class="fas fa-restroom"></i></div>
                <h3>Toilet</h3>
                <p>Fasilitas toilet yang bersih dan terawat untuk kenyamanan pengunjung</p>
            </div>
            <div class="facility-card" data-aos="fade-up" data-aos-delay="200">
                <div class="facility-icon-wrap"><i class="fas fa-utensils"></i></div>
                <h3>Warung</h3>
                <p>Tersedia warung dengan menu makanan dan minuman lokal</p>
            </div>
            <div class="facility-card" data-aos="fade-up" data-aos-delay="250">
                <div class="facility-icon-wrap"><i class="fas fa-mosque"></i></div>
                <h3>Masjid</h3>
                <p>Tempat ibadah yang nyaman bagi pengunjung muslim</p>
            </div>
            <div class="facility-card" data-aos="fade-up" data-aos-delay="300">
                <div class="facility-icon-wrap"><i class="fas fa-info-circle"></i></div>
                <h3>Pusat Informasi</h3>
                <p>Petugas siap membantu memberikan informasi wisata</p>
            </div>
            <div class="facility-card" data-aos="fade-up" data-aos-delay="350">
                <div class="facility-icon-wrap"><i class="fas fa-route"></i></div>
                <h3>Jalur Tracking</h3>
                <p>Sensasi hiking seru sejauh 800 meter menuju lokasi dengan medan menantang yang memicu adrenaline</p>
            </div>
        </div>
    </section>

    <section class="visit-info">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-label" style="color: var(--accent);">Informasi Kunjungan</div>
            <h2 class="section-title">Informasi Kunjungan</h2>
            <p class="section-subtitle">Nikmati wisata alam tanpa biaya masuk</p>
        </div>
        <div class="visit-container">
            <div class="visit-card" data-aos="fade-up" data-aos-delay="100">
                <div class="visit-card-icon"><i class="fas fa-ticket-alt"></i></div>
                <h3>Gratis Masuk</h3>
                <div class="visit-tag">Free Entry</div>
                <ul class="visit-features">
                    <li><i class="fas fa-check"></i> Tanpa Tiket Masuk</li>
                    <li><i class="fas fa-check"></i> Open for Public</li>
                    <li><i class="fas fa-check"></i> Akses penuh area wisata</li>
                </ul>
            </div>
            <div class="visit-card" data-aos="fade-up" data-aos-delay="200">
                <div class="visit-card-icon"><i class="fas fa-users"></i></div>
                <h3>Terbuka Umum</h3>
                <div class="visit-tag">Open for All</div>
                <ul class="visit-features">
                    <li><i class="fas fa-check"></i> Setiap Hari</li>
                    <li><i class="fas fa-check"></i> Tidak ada batasan pengunjung</li>
                    <li><i class="fas fa-check"></i> Ramah keluarga</li>
                </ul>
            </div>
            <div class="visit-card" data-aos="fade-up" data-aos-delay="300">
                <div class="visit-card-icon"><i class="fas fa-car"></i></div>
                <h3>Parkir Gratis</h3>
                <div class="visit-tag">Free Parking</div>
                <ul class="visit-features">
                    <li><i class="fas fa-check"></i> Parkir roda dua & empat</li>
                    <li><i class="fas fa-check"></i> Area parkir aman</li>
                    <li><i class="fas fa-check"></i> Tidak dikenakan biaya</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="feedback" id="testimoni">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-label">Testimoni</div>
            <h2 class="section-title">Kata Pengunjung</h2>
            <p class="section-subtitle">Dengarkan pengalaman pengunjung yang telah menikmati keindahan Curug Bandung</p>
        </div>
        <div class="feedback-container">
            <div class="testimonials" id="testimonialsList">
                <!-- Loading skeleton saat fetch data -->
                <div class="testimonial-skeleton">
                    <div class="skeleton-stars"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text-short"></div>
                    <div class="skeleton-author">
                        <div class="skeleton-avatar"></div>
                        <div class="skeleton-name"></div>
                    </div>
                </div>
                <div class="testimonial-skeleton">
                    <div class="skeleton-stars"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text-short"></div>
                    <div class="skeleton-author">
                        <div class="skeleton-avatar"></div>
                        <div class="skeleton-name"></div>
                    </div>
                </div>
                <div class="testimonial-skeleton">
                    <div class="skeleton-stars"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text-short"></div>
                    <div class="skeleton-author">
                        <div class="skeleton-avatar"></div>
                        <div class="skeleton-name"></div>
                    </div>
                </div>
            </div>

            <div class="feedback-form-container" data-aos="fade-up">
                <div class="form-info">
                    <h3>Berikan Testimoni Anda</h3>
                    <p>Bagikan pengalaman Anda berkunjung ke Curug Bandung. Setiap testimoni sangat berarti bagi kami.
                    </p>
                </div>
                <form class="feedback-form" id="feedbackForm">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Nama Lengkap" required>
                            <div class="form-error">Nama wajib diisi</div>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email" required>
                            <div class="form-error">Email tidak valid</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="city" placeholder="Asal Kota" required>
                            <div class="form-error">Kota wajib diisi</div>
                        </div>
                        <div class="form-group">
                            <select name="rating" required>
                                <option value="">Pilih Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                <option value="4">⭐⭐⭐⭐ Very Good</option>
                                <option value="3">⭐⭐⭐ Good</option>
                                <option value="2">⭐⭐ Fair</option>
                                <option value="1">⭐ Poor</option>
                            </select>
                            <div class="form-error">Pilih rating</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Ceritakan pengalaman Anda..." required></textarea>
                        <div class="form-error">Testimoni wajib diisi</div>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Kirim Testimoni
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="location" id="lokasi">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-label">Lokasi</div>
            <h2 class="section-title">Cara Menuju Curug Bandung</h2>
            <p class="section-subtitle">Temukan rute terbaik untuk mencapai destinasi wisata kami</p>
        </div>
        <div class="location-grid">
            <div class="location-info" data-aos="fade-right">
                <h3>Informasi Lokasi & Akses</h3>
                <div class="location-details">
                    <div class="detail-item">
                        <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="detail-content">
                            <h4>Alamat Lengkap</h4>
                            <p>Dusun Ciheleut, Desa Limbangan, Kecamatan Wanareja, Kabupaten Cilacap, Jawa Tengah</p>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon"><i class="fas fa-car"></i></div>
                        <div class="detail-content">
                            <h4>Akses Kendaraan</h4>
                            <p>Dapat diakses dengan mobil dan motor. Jalan beraspal hingga area parkir</p>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon"><i class="fas fa-clock"></i></div>
                        <div class="detail-content">
                            <h4>Jam Operasional</h4>
                            <p>Setiap hari: 07.00 - 17.00 WIB</p>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon"><i class="fas fa-phone"></i></div>
                        <div class="detail-content">
                            <h4>Kontak</h4>
                            <p>Not available</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="map-container" data-aos="fade-left">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d108.9427!3d-7.7956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65875e4f5d1c1f%3A0x5027a76b3c1b6c0!2sCilacap%2C%20Cilacap%20Regency%2C%20Central%20Java!5e0!3m2!1sen!2sid!4v1234567890"
                    allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-section" data-aos="fade-up" data-aos-delay="100">
                <h3>Curug Bandung</h3>
                <p>Wisata air terjun alami di Desa Limbangan, Cilacap. Nikmati kesegaran alam dan keindahan yang memukau
                    bersama keluarga.</p>
            </div>
            <div class="footer-section" data-aos="fade-up" data-aos-delay="200">
                <h3>Link Cepat</h3>
                <ul class="footer-links">
                    <li><a href="#tentang">Tenrtang Kami</a></li>
                    <li><a href="#galeri">Galeri Foto</a></li>
                    <li><a href="#fasilitas">Fasilitas</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                </ul>
            </div>
            <div class="footer-section" data-aos="fade-up" data-aos-delay="400">
                <h3>Jam Operasional</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-calendar"></i> Setiap Hari</li>
                    <li><i class="fas fa-clock"></i> 07.00 - 17.00 WIB</li>
                    <li><i class="fas fa-phone"></i> Not available</li>
                    <li><i class="fas fa-envelope"></i> Not available</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 KKN Desa Limbangan Unigal. Dibuat untuk pariwisata Cilacap</p>
        </div>
    </footer>

    <div class="back-to-top" id="backToTop"
        onclick="document.getElementById('home').scrollIntoView({behavior:'smooth'})">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // ==========================================
        // LOADING SCREEN
        // ==========================================
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loadingScreen').classList.add('hidden');
            }, 1200);
        });

        // ==========================================
        // AOS INIT
        // ==========================================
        AOS.init({
            duration: 800,
            once: true,
            offset: 80,
            easing: 'ease-out-cubic'
        });

        // ==========================================
        // NAVBAR SCROLL & BACK TO TOP & ACTIVE NAV
        // ==========================================
        const sections = document.querySelectorAll('section[id]');
        const navItems = document.querySelectorAll('.nav-links a:not(.nav-cta)');

        function setActiveNav() {
            let current = '';
            const scrollY = window.scrollY;

            sections.forEach(section => {
                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.offsetHeight;
                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });

            // Default to home if at top
            if (scrollY < 300) current = 'home';

            navItems.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            const backToTop = document.getElementById('backToTop');

            if (window.scrollY > 80) {
                navbar.classList.add('scrolled');
                backToTop.classList.add('visible');
            } else {
                navbar.classList.remove('scrolled');
                backToTop.classList.remove('visible');
            }

            setActiveNav();
        });

        // Set active on load
        setActiveNav();

        // ==========================================
        // MOBILE MENU
        // ==========================================
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    navLinks.classList.remove('active');
                    menuToggle.classList.remove('active');
                }
            });
        });

        // ==========================================
        // STATS COUNTER ANIMATION
        // ==========================================
        const statNumbers = document.querySelectorAll('.stat-number');
        let animated = false;

        function animateStats() {
            if (animated) return;
            const statsSection = document.querySelector('.stats-section');
            const rect = statsSection.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                animated = true;
                statNumbers.forEach(stat => {
                    const target = parseFloat(stat.getAttribute('data-count'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;

                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            stat.textContent = target % 1 === 0 ? target : target.toFixed(1);
                            clearInterval(timer);
                        } else {
                            stat.textContent = current % 1 === 0 ? Math.floor(current) : current.toFixed(1);
                        }
                    }, 16);
                });
            }
        }

        window.addEventListener('scroll', animateStats);
        animateStats();

        // ==========================================
        // TOAST NOTIFICATION
        // ==========================================
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            toast.className = `toast ${type}`;
            toast.innerHTML = `<i class="fas ${icon}"></i> ${message}`;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        // ==========================================
        // TESTIMONIAL SYSTEM
        // ==========================================

        // Helper: Generate star icons from rating number
        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star"></i>';
                } else if (i - 0.5 <= rating) {
                    stars += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    stars += '<i class="far fa-star"></i>';
                }
            }
            return stars;
        }

        // Helper: Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Helper: Render a single testimonial card
        function renderTestimonialCard(t) {
            return `
                <div class="testimonial-card" data-aos="fade-up">
                    <div class="testimonial-stars">${generateStars(t.rating)}</div>
                    <p class="testimonial-text">"${escapeHtml(t.message)}"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">${escapeHtml(t.name.charAt(0).toUpperCase())}</div>
                        <div class="author-info">
                            <h4>${escapeHtml(t.name)}</h4>
                            <p>${escapeHtml(t.city)}</p>
                        </div>
                    </div>
                </div>
            `;
        }

        // Load testimonials from API
        function loadTestimonials() {
            const container = document.getElementById('testimonialsList');

            fetch('/api/testimonials', {
                headers: { 'Accept': 'application/json' }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })
                .then(data => {
                    if (!data || data.length === 0) {
                        container.innerHTML = `
                        <div style="grid-column: 1/-1; text-align:center; padding:3rem; color:var(--text-muted);">
                            <i class="fas fa-comments" style="font-size:2.5rem; margin-bottom:1rem; display:block; color:var(--accent);"></i>
                            <p style="font-size:1.1rem; margin-bottom:0.5rem;">Belum ada testimoni.</p>
                            <p style="font-size:0.9rem;">Jadilah yang pertama memberikan testimoni!</p>
                        </div>`;
                        return;
                    }
                    container.innerHTML = data.map(t => renderTestimonialCard(t)).join('');
                    AOS.refresh();
                })
                .catch(err => {
                    console.error('Gagal load testimoni:', err);
                    container.innerHTML = `
                    <div style="grid-column: 1/-1; text-align:center; padding:3rem; color:var(--text-muted);">
                        <i class="fas fa-exclamation-triangle" style="font-size:2.5rem; margin-bottom:1rem; display:block; color:var(--accent);"></i>
                        <p style="font-size:1.1rem; margin-bottom:0.5rem;">Gagal memuat testimoni.</p>
                        <p style="font-size:0.9rem; cursor:pointer; color:var(--accent); text-decoration:underline;" onclick="loadTestimonials()">Coba lagi</p>
                    </div>`;
                });
        }

        // Form validation
        function validateForm(form) {
            let isValid = true;
            const fields = [
                { name: 'name', check: v => v.trim().length >= 2 },
                { name: 'email', check: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) },
                { name: 'city', check: v => v.trim().length >= 2 },
                { name: 'rating', check: v => v !== '' && v >= 1 && v <= 5 },
                { name: 'message', check: v => v.trim().length >= 10 },
            ];

            fields.forEach(field => {
                const input = form.querySelector(`[name="${field.name}"]`);
                const group = input.closest('.form-group');

                if (!field.check(input.value)) {
                    group.classList.add('has-error');
                    isValid = false;
                } else {
                    group.classList.remove('has-error');
                }
            });

            return isValid;
        }

        // Clear validation errors on input
        document.querySelectorAll('#feedbackForm input, #feedbackForm textarea, #feedbackForm select').forEach(el => {
            el.addEventListener('input', function () {
                this.closest('.form-group').classList.remove('has-error');
            });
            el.addEventListener('change', function () {
                this.closest('.form-group').classList.remove('has-error');
            });
        });

        // Submit testimonial
        document.getElementById('feedbackForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            if (!validateForm(form)) {
                showToast('Mohon lengkapi semua field dengan benar', 'error');
                return;
            }

            const btn = form.querySelector('.submit-btn');
            const originalText = btn.innerHTML;

            const formData = {
                name: form.querySelector('[name="name"]').value.trim(),
                email: form.querySelector('[name="email"]').value.trim(),
                city: form.querySelector('[name="city"]').value.trim(),
                rating: parseInt(form.querySelector('[name="rating"]').value),
                message: form.querySelector('[name="message"]').value.trim(),
            };

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            btn.disabled = true;

            const csrfToken = document.querySelector('meta[name="csrf-token"]');

            fetch('/api/testimonials', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken ? csrfToken.content : '',
                },
                body: JSON.stringify(formData),
            })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(data => {
                            throw data;
                        });
                    }
                    return res.json();
                })
                .then(data => {
                    btn.innerHTML = '<i class="fas fa-check"></i> Terkirim!';
                    showToast('Terima kasih! Testimoni Anda akan ditampilkan setelah disetujui admin.', 'success');

                    setTimeout(() => {
                        form.reset();
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        loadTestimonials();
                    }, 1500);
                })
                .catch(err => {
                    console.error('Submit error:', err);

                    // Handle Laravel validation errors
                    if (err && err.errors) {
                        const firstError = Object.values(err.errors)[0];
                        showToast(firstError[0] || 'Gagal mengirim testimoni', 'error');
                    } else {
                        showToast('Gagal mengirim testimoni. Silakan coba lagi.', 'error');
                    }

                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        });

        // Load testimonials when page is ready
        document.addEventListener('DOMContentLoaded', loadTestimonials);
    </script>
</body>

</html>