<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Youth IT :: Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- ===== FAVICON ===== -->
    <link rel="icon" type="image/png" href="{{asset('public/uploads/logo/1681984189-YouthITLogo128x128PNG.png')}}">
    <link rel="shortcut icon" type="image/png" href="{{asset('public/uploads/logo/1681984189-YouthITLogo128x128PNG.png')}}">

    <!-- ===== FONTS ===== -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- ===== FONT AWESOME ===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/plugins/font-awesome/css/font-awesome.css" />

    <style>
        /* ============================================
                   RESET & BASE
                ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* ============================================
                   PREMIUM ANIMATED BACKGROUND
                ============================================ */
        .bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .bg-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                #0a0a1a 0%,
                #1a1040 20%,
                #0d2847 40%,
                #1a0a2e 60%,
                #2d1b69 80%,
                #0a0a1a 100%
            );
        }

        .gradient-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(124, 58, 237, 0.2) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(0, 206, 209, 0.08) 0%, transparent 50%);
            animation: gradientPulse 8s ease-in-out infinite alternate;
            z-index: 1;
        }

        @keyframes gradientPulse {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            animation: orbFloat 25s infinite ease-in-out;
            z-index: 1;
        }

        .orb-1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.4), rgba(124, 58, 237, 0) 70%);
            top: -250px;
            right: -150px;
            animation-delay: 0s;
            animation-duration: 22s;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 107, 107, 0.3), rgba(255, 107, 107, 0) 70%);
            bottom: -200px;
            left: -150px;
            animation-delay: 4s;
            animation-duration: 28s;
        }

        .orb-3 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.25), rgba(255, 215, 0, 0) 70%);
            top: 5%;
            left: 50%;
            transform: translateX(-50%);
            animation-delay: 8s;
            animation-duration: 25s;
        }

        .orb-4 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(0, 206, 209, 0.25), rgba(0, 206, 209, 0) 70%);
            bottom: 25%;
            right: 5%;
            animation-delay: 12s;
            animation-duration: 20s;
        }

        .orb-5 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 105, 180, 0.2), rgba(255, 105, 180, 0) 70%);
            top: 55%;
            left: 3%;
            animation-delay: 16s;
            animation-duration: 30s;
        }

        .orb-6 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.2), rgba(52, 211, 153, 0) 70%);
            top: 20%;
            right: 30%;
            animation-delay: 20s;
            animation-duration: 24s;
        }

        @keyframes orbFloat {
            0%, 100% { 
                transform: translate(0, 0) scale(1) rotate(0deg); 
            }
            25% { 
                transform: translate(100px, -80px) scale(1.15) rotate(8deg); 
            }
            50% { 
                transform: translate(-60px, 120px) scale(0.85) rotate(-5deg); 
            }
            75% { 
                transform: translate(80px, 50px) scale(1.05) rotate(6deg); 
            }
        }

        .wave-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            z-index: 1;
            overflow: hidden;
        }

        .wave {
            position: absolute;
            bottom: -10px;
            left: -50%;
            width: 200%;
            height: 100%;
            border-radius: 50%;
            animation: waveMove 12s ease-in-out infinite;
        }

        .wave:nth-child(1) {
            animation-delay: 0s;
            animation-duration: 14s;
            background: radial-gradient(ellipse at center, rgba(124, 58, 237, 0.06) 0%, transparent 70%);
        }

        .wave:nth-child(2) {
            animation-delay: 4s;
            animation-duration: 12s;
            background: radial-gradient(ellipse at center, rgba(255, 215, 0, 0.04) 0%, transparent 70%);
        }

        .wave:nth-child(3) {
            animation-delay: 8s;
            animation-duration: 16s;
            background: radial-gradient(ellipse at center, rgba(0, 206, 209, 0.04) 0%, transparent 70%);
        }

        @keyframes waveMove {
            0%, 100% { transform: translateX(0) scaleY(1); }
            25% { transform: translateX(10%) scaleY(1.2); }
            50% { transform: translateX(0) scaleY(0.8); }
            75% { transform: translateX(-10%) scaleY(1.1); }
        }

        .grid-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 1;
            opacity: 0.4;
        }

        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            animation: particleFloat linear infinite;
        }

        .particle:nth-child(1) { left: 5%; animation-duration: 20s; animation-delay: 0s; width: 6px; height: 6px; }
        .particle:nth-child(2) { left: 12%; animation-duration: 16s; animation-delay: 2s; width: 4px; height: 4px; }
        .particle:nth-child(3) { left: 20%; animation-duration: 22s; animation-delay: 4s; width: 8px; height: 8px; }
        .particle:nth-child(4) { left: 28%; animation-duration: 18s; animation-delay: 1s; width: 5px; height: 5px; }
        .particle:nth-child(5) { left: 35%; animation-duration: 24s; animation-delay: 6s; width: 7px; height: 7px; }
        .particle:nth-child(6) { left: 42%; animation-duration: 17s; animation-delay: 3s; width: 4px; height: 4px; }
        .particle:nth-child(7) { left: 50%; animation-duration: 21s; animation-delay: 7s; width: 6px; height: 6px; }
        .particle:nth-child(8) { left: 58%; animation-duration: 19s; animation-delay: 2s; width: 5px; height: 5px; }
        .particle:nth-child(9) { left: 65%; animation-duration: 23s; animation-delay: 5s; width: 8px; height: 8px; }
        .particle:nth-child(10) { left: 72%; animation-duration: 15s; animation-delay: 8s; width: 4px; height: 4px; }
        .particle:nth-child(11) { left: 80%; animation-duration: 20s; animation-delay: 3s; width: 7px; height: 7px; }
        .particle:nth-child(12) { left: 88%; animation-duration: 18s; animation-delay: 6s; width: 5px; height: 5px; }
        .particle:nth-child(13) { left: 95%; animation-duration: 25s; animation-delay: 1s; width: 6px; height: 6px; }
        .particle:nth-child(14) { left: 15%; animation-duration: 26s; animation-delay: 9s; width: 4px; height: 4px; }
        .particle:nth-child(15) { left: 45%; animation-duration: 19s; animation-delay: 4s; width: 8px; height: 8px; }
        .particle:nth-child(16) { left: 75%; animation-duration: 22s; animation-delay: 7s; width: 5px; height: 5px; }
        .particle:nth-child(17) { left: 55%; animation-duration: 24s; animation-delay: 2s; width: 6px; height: 6px; }
        .particle:nth-child(18) { left: 32%; animation-duration: 20s; animation-delay: 8s; width: 4px; height: 4px; }
        .particle:nth-child(19) { left: 68%; animation-duration: 18s; animation-delay: 5s; width: 7px; height: 7px; }
        .particle:nth-child(20) { left: 85%; animation-duration: 23s; animation-delay: 3s; width: 5px; height: 5px; }

        @keyframes particleFloat {
            0% { 
                transform: translateY(100vh) rotate(0deg); 
                opacity: 0; 
            }
            10% { 
                opacity: 0.5; 
            }
            90% { 
                opacity: 0.5; 
            }
            100% { 
                transform: translateY(-100vh) rotate(720deg); 
                opacity: 0; 
            }
        }

        /* ============================================
                   LOGIN CARD
                ============================================ */
        .login-card-container {
            width: 100%;
            max-width: 430px;
            position: relative;
            z-index: 10;
        }

        .login-card-box {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            padding: 42px 38px 38px;
            box-shadow: 
                0 30px 80px rgba(0, 0, 0, 0.5),
                0 10px 30px rgba(124, 58, 237, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .login-card-box:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 40px 100px rgba(0, 0, 0, 0.55),
                0 15px 40px rgba(124, 58, 237, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .login-card-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, 
                #7c3aed, 
                #8b5cf6, 
                #a855f7, 
                #d946ef, 
                #a855f7, 
                #8b5cf6, 
                #7c3aed
            );
            background-size: 300% 100%;
            animation: gradientMove 5s ease-in-out infinite;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .login-card-box::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at center, rgba(124, 58, 237, 0.04), transparent 70%);
            pointer-events: none;
            animation: cardGlow 30s infinite linear;
        }

        @keyframes cardGlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ============================================
                   LOGO SECTION
                ============================================ */
        .login-card-header {
            text-align: center;
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
        }

        .logo-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logo-img {
            width: 200px;
            height: auto;
            max-height: 80px;
            object-fit: contain;
            display: block;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-img:hover {
            transform: scale(1.04) rotate(-2deg);
        }

        .logo-text .sub-brand {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #8b8fa7;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: -2px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(124, 58, 237, 0.15), rgba(124, 58, 237, 0.3), rgba(124, 58, 237, 0.15), transparent);
            margin: 14px 0 20px;
            position: relative;
            z-index: 2;
        }

        /* ============================================
                   WELCOME TEXT
                ============================================ */
        .welcome-text {
            text-align: center;
            margin-bottom: 26px;
            position: relative;
            z-index: 2;
        }

        .welcome-text h3 {
            font-size: 22px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .welcome-text p {
            font-size: 14px;
            color: #8b8fa7;
            font-weight: 400;
        }

        /* ============================================
                   FORM - NEW BEAUTIFUL INPUT DESIGN
                ============================================ */
        .login-form-inner {
            display: flex;
            flex-direction: column;
            gap: 18px;
            position: relative;
            z-index: 2;
        }

        /* === BEAUTIFUL INPUT GROUP === */
        .login-form-item {
            position: relative;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f8f9fc, #f0f2f7);
            border-radius: 16px;
            border: 2px solid #e8ebf2;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        /* Glow effect on focus */
        .login-form-item::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 18px;
            background: linear-gradient(135deg, #7c3aed, #a855f7, #d946ef, #7c3aed);
            background-size: 300% 300%;
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: -1;
            animation: borderGlow 3s ease-in-out infinite;
        }

        @keyframes borderGlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .login-form-item:focus-within::before {
            opacity: 1;
        }

        .login-form-item:focus-within {
            border-color: transparent;
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(124, 58, 237, 0.12);
        }

        /* Inner background on focus */
        .login-form-item:focus-within::after {
            content: '';
            position: absolute;
            inset: 2px;
            border-radius: 14px;
            background: #ffffff;
            z-index: -1;
        }

        /* Error state */
        .login-form-item.is-invalid {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            box-shadow: 0 2px 12px rgba(239, 68, 68, 0.08);
        }

        .login-form-item.is-invalid::before {
            opacity: 1;
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
            animation: none !important;
        }

        .login-form-item.is-invalid .login-item-left {
            color: #ef4444;
        }

        .login-item-left {
            flex: 0 0 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9aa1b7;
            font-size: 18px;
            transition: all 0.4s ease;
            padding: 4px 0;
            position: relative;
            z-index: 2;
        }

        .login-form-item:focus-within .login-item-left {
            color: #7c3aed;
            transform: scale(1.05);
        }

        .login-item-right {
            flex: 1;
            padding-right: 16px;
            position: relative;
            z-index: 2;
        }

        .login-item-right input {
            width: 100%;
            padding: 15px 0 15px 4px;
            border: none;
            background: transparent;
            font-size: 15px;
            color: #1a1a2e;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .login-item-right input::placeholder {
            color: #b0b8cc;
            font-weight: 400;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .login-form-item:focus-within .login-item-right input::placeholder {
            color: #9aa1b7;
            transform: translateX(4px);
            opacity: 0.5;
        }

        .login-item-right input.is-invalid {
            color: #ef4444;
        }

        /* ============================================
                   SUBMIT BUTTON - Premium
                ============================================ */
        .login-form-submit {
            margin-top: 12px;
            position: relative;
            z-index: 2;
        }

        .login-form-submit button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #7c3aed, #6366f1, #7c3aed);
            background-size: 200% 200%;
            animation: buttonGradient 4s ease-in-out infinite;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 6px 30px rgba(124, 58, 237, 0.3);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.3px;
        }

        @keyframes buttonGradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .login-form-submit button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }

        .login-form-submit button:hover::before {
            left: 100%;
        }

        .login-form-submit button:hover {
            transform: translateY(-3px) scale(1.01);
            box-shadow: 0 10px 45px rgba(124, 58, 237, 0.4);
        }

        .login-form-submit button:active {
            transform: scale(0.97);
        }

        .login-form-submit button i {
            font-size: 16px;
        }

        /* ============================================
                   LINKS
                ============================================ */
        .action-links {
            display: flex;
            justify-content: space-between;
            margin-top: 22px;
            flex-wrap: wrap;
            gap: 8px;
            position: relative;
            z-index: 2;
        }

        .action-links a {
            color: #8b8fa7;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 10px;
            background: transparent;
        }

        .action-links a:hover {
            color: #7c3aed;
            background: rgba(124, 58, 237, 0.06);
            transform: translateX(2px);
        }

        .action-links a i {
            font-size: 13px;
        }

        /* ============================================
                   ERROR ALERT
                ============================================ */
        .alert-error {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #dc2626;
            border: 1px solid #fecaca;
            position: relative;
            z-index: 2;
            box-shadow: 0 2px 10px rgba(220, 38, 38, 0.05);
        }

        .alert-error i {
            font-size: 18px;
            flex-shrink: 0;
        }

        /* ============================================
                   FOOTER
                ============================================ */
        .footer-text {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #b0b4c8;
            border-top: 1px solid #f0f1f5;
            padding-top: 18px;
            position: relative;
            z-index: 2;
            letter-spacing: 0.2px;
        }

        .footer-text strong {
            color: #4a4e62;
            font-weight: 600;
        }

        .footer-text .heart {
            color: #ef4444;
            display: inline-block;
            animation: heartBeat 1.5s ease-in-out infinite;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.25); }
        }

        /* ============================================
                   RESPONSIVE
                ============================================ */
        @media (max-width: 480px) {
            .login-card-box {
                padding: 30px 22px 28px;
                border-radius: 22px;
            }

            .logo-img {
                width: 160px;
                max-height: 60px;
            }

            .logo-text .sub-brand {
                font-size: 10px;
                letter-spacing: 2px;
            }

            .welcome-text h3 {
                font-size: 19px;
            }

            .login-item-right input {
                font-size: 14px;
                padding: 13px 0 13px 4px;
            }

            .login-item-left {
                flex: 0 0 44px;
                font-size: 16px;
            }

            .login-form-item {
                border-radius: 14px;
            }

            .login-form-submit button {
                font-size: 15px;
                padding: 14px;
                border-radius: 14px;
            }

            .action-links a {
                font-size: 12px;
                padding: 4px 8px;
            }

            .orb-1 { width: 350px; height: 350px; top: -150px; right: -100px; }
            .orb-2 { width: 300px; height: 300px; bottom: -120px; left: -80px; }
            .orb-3 { width: 250px; height: 250px; }
            .orb-4 { width: 200px; height: 200px; }
            .orb-5 { width: 180px; height: 180px; }
            .orb-6 { width: 150px; height: 150px; }

            .wave-container { height: 80px; }
        }

        @media (max-width: 380px) {
            .login-card-box {
                padding: 24px 16px 24px;
                border-radius: 18px;
            }

            .logo-img {
                width: 130px;
                max-height: 50px;
            }

            .welcome-text h3 {
                font-size: 17px;
            }

            .login-item-right input {
                font-size: 13px;
                padding: 11px 0 11px 4px;
            }

            .login-item-left {
                flex: 0 0 38px;
                font-size: 14px;
            }

            .login-form-item {
                border-radius: 12px;
            }

            .login-form-submit button {
                font-size: 14px;
                padding: 12px;
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================
    PREMIUM ANIMATED BACKGROUND
    ============================================ -->
    <div class="bg-container">
        <div class="bg-gradient"></div>
        <div class="gradient-overlay"></div>
        
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
        <div class="orb orb-5"></div>
        <div class="orb orb-6"></div>
        
        <div class="grid-overlay"></div>
        
        <div class="wave-container">
            <div class="wave"></div>
            <div class="wave"></div>
            <div class="wave"></div>
        </div>
        
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>

    <!-- ============================================
    LOGIN CARD
    ============================================ -->
    <div class="login-card-container">
        <div class="login-card-box">
            <div class="login-card-inner">

                <!-- ===== LOGO SECTION ===== -->
                <div class="login-card-header">
                    <div class="logo-wrapper">
                        <img src="{{asset('public/uploads/logo/1750095633-Logo01.png')}}" 
                             alt="Youth IT" 
                             class="logo-img" 
                             onerror="this.src='{{asset('public/backEnd')}}/images/logo-default.png'">
                        <div class="logo-text">
                            <span class="sub-brand">Admin Panel</span>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- ===== WELCOME ===== -->
                <div class="welcome-text">
                    <h3>Welcome Back!</h3>
                    <p>Sign in to access your dashboard</p>
                </div>

                <!-- ===== ERRORS ===== -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fa fa-exclamation-circle"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                <!-- ===== FORM WITH NEW BEAUTIFUL INPUTS ===== -->
                <div class="login-card-body">
                    <form action="{{url('auth/login')}}" method="post">
                        @csrf

                        <div class="login-form-inner">

                            <!-- Email -->
                            <div class="login-form-item {{ $errors->has('email') ? ' is-invalid' : '' }}">
                                <div class="login-item-left">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="login-item-right">
                                    <input type="email" 
                                           class="{{ $errors->has('email') ? ' is-invalid' : '' }}" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="Email Address" />
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="login-form-item {{ $errors->has('password') ? ' is-invalid' : '' }}">
                                <div class="login-item-left">
                                    <i class="fa fa-lock"></i>
                                </div>
                                <div class="login-item-right">
                                    <input type="password" 
                                           class="{{ $errors->has('password') ? ' is-invalid' : '' }}" 
                                           name="password" 
                                           placeholder="Password" />
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="login-form-submit">
                                <button type="submit">
                                    <i class="fa fa-sign-in"></i> Sign In
                                    <i class="fa fa-arrow-right" style="font-size: 13px; opacity: 0.7;"></i>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                <!-- ===== LINKS ===== -->
                <div class="action-links">
                    <a href="#">
                        <i class="fa fa-key"></i> Forgot Password?
                    </a>
                    <a href="https://youthit.com.bd" target="_blank">
                        <i class="fa fa-globe"></i> Visit Website
                    </a>
                </div>

                <!-- ===== FOOTER ===== -->
                <div class="footer-text">
                    <p>&copy; {{ date('Y') }} <strong>Youth IT</strong> · Made with <span class="heart">♥</span></p>
                </div>

            </div>
        </div>
    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="{{asset('public/backEnd/')}}/plugins/jquery/jquery.min.js"></script>
    <script src="{{asset('public/backEnd/')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>