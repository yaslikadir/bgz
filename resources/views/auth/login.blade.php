<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0a1628">
    <title>Giris Yap | KysLab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a1628 0%, #0d1f3c 50%, #0a1628 100%);
            min-height: 100vh;
            overflow: hidden;
            color: #e2e8f0;
        }

        /* Three.js Container */
        #three-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        #three-container > div {
            cursor: grab;
        }

        #three-container > div:active {
            cursor: grabbing;
        }

        /* Element Styles */
        .element {
            width: 90px;
            height: 108px;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.35);
            border: 1px solid rgba(16, 185, 129, 0.25);
            font-family: 'Space Grotesk', sans-serif;
            text-align: center;
            line-height: normal;
            cursor: default;
            border-radius: 6px;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
            will-change: transform;
        }

        .element:hover {
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.7);
            border: 1px solid rgba(16, 185, 129, 0.7);
        }

        .element .number {
            position: absolute;
            top: 8px;
            right: 10px;
            font-size: 10px;
            color: rgba(16, 185, 129, 0.8);
            font-weight: 600;
        }

        .element .symbol {
            position: absolute;
            top: 24px;
            left: 0;
            right: 0;
            font-size: 36px;
            font-weight: bold;
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 0 12px rgba(16, 185, 129, 0.7);
        }

        .element .details {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            font-size: 9px;
            color: rgba(16, 185, 129, 0.7);
            font-weight: 500;
        }

        /* Category Colors */
        .element.alkali { background: rgba(255, 107, 107, 0.15); border-color: rgba(255, 107, 107, 0.4); }
        .element.alkali .symbol { text-shadow: 0 0 15px rgba(255, 107, 107, 0.8); }
        .element.alkali:hover { box-shadow: 0 0 25px rgba(255, 107, 107, 0.6); border-color: rgba(255, 107, 107, 0.7); }
        
        .element.alkaline { background: rgba(255, 159, 67, 0.15); border-color: rgba(255, 159, 67, 0.4); }
        .element.alkaline .symbol { text-shadow: 0 0 15px rgba(255, 159, 67, 0.8); }
        .element.alkaline:hover { box-shadow: 0 0 25px rgba(255, 159, 67, 0.6); border-color: rgba(255, 159, 67, 0.7); }
        
        .element.transition { background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.4); }
        .element.transition .symbol { text-shadow: 0 0 15px rgba(16, 185, 129, 0.8); }
        .element.transition:hover { box-shadow: 0 0 25px rgba(16, 185, 129, 0.6); border-color: rgba(16, 185, 129, 0.7); }
        
        .element.post-transition { background: rgba(99, 179, 237, 0.15); border-color: rgba(99, 179, 237, 0.4); }
        .element.post-transition .symbol { text-shadow: 0 0 15px rgba(99, 179, 237, 0.8); }
        .element.post-transition:hover { box-shadow: 0 0 25px rgba(99, 179, 237, 0.6); border-color: rgba(99, 179, 237, 0.7); }
        
        .element.metalloid { background: rgba(167, 139, 250, 0.15); border-color: rgba(167, 139, 250, 0.4); }
        .element.metalloid .symbol { text-shadow: 0 0 15px rgba(167, 139, 250, 0.8); }
        .element.metalloid:hover { box-shadow: 0 0 25px rgba(167, 139, 250, 0.6); border-color: rgba(167, 139, 250, 0.7); }
        
        .element.nonmetal { background: rgba(52, 211, 153, 0.15); border-color: rgba(52, 211, 153, 0.4); }
        .element.nonmetal .symbol { text-shadow: 0 0 15px rgba(52, 211, 153, 0.8); }
        .element.nonmetal:hover { box-shadow: 0 0 25px rgba(52, 211, 153, 0.6); border-color: rgba(52, 211, 153, 0.7); }
        
        .element.halogen { background: rgba(251, 191, 36, 0.15); border-color: rgba(251, 191, 36, 0.4); }
        .element.halogen .symbol { text-shadow: 0 0 15px rgba(251, 191, 36, 0.8); }
        .element.halogen:hover { box-shadow: 0 0 25px rgba(251, 191, 36, 0.6); border-color: rgba(251, 191, 36, 0.7); }
        
        .element.noble { background: rgba(236, 72, 153, 0.15); border-color: rgba(236, 72, 153, 0.4); }
        .element.noble .symbol { text-shadow: 0 0 15px rgba(236, 72, 153, 0.8); }
        .element.noble:hover { box-shadow: 0 0 25px rgba(236, 72, 153, 0.6); border-color: rgba(236, 72, 153, 0.7); }
        
        .element.lanthanide { background: rgba(139, 92, 246, 0.15); border-color: rgba(139, 92, 246, 0.4); }
        .element.lanthanide .symbol { text-shadow: 0 0 15px rgba(139, 92, 246, 0.8); }
        .element.lanthanide:hover { box-shadow: 0 0 25px rgba(139, 92, 246, 0.6); border-color: rgba(139, 92, 246, 0.7); }
        
        .element.actinide { background: rgba(244, 114, 182, 0.15); border-color: rgba(244, 114, 182, 0.4); }
        .element.actinide .symbol { text-shadow: 0 0 15px rgba(244, 114, 182, 0.8); }
        .element.actinide:hover { box-shadow: 0 0 25px rgba(244, 114, 182, 0.6); border-color: rgba(244, 114, 182, 0.7); }

        /* Login Container */
        .login-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            pointer-events: none;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            pointer-events: auto;
        }

        .login-card {
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(24px);
            border-radius: 24px;
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 40px;
            box-shadow: 
                0 0 80px rgba(16, 185, 129, 0.12),
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            animation: cardFloat 6s ease-in-out infinite;
        }

        @keyframes cardFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-section img {
            height: 56px;
            width: auto;
            filter: drop-shadow(0 0 20px rgba(16, 185, 129, 0.4));
            transition: all 0.3s ease;
        }

        .logo-section img:hover {
            filter: drop-shadow(0 0 30px rgba(16, 185, 129, 0.6));
            transform: scale(1.05);
        }

        .system-title {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(16, 185, 129, 0.5);
            margin-top: 14px;
        }

        .login-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 6px;
            background: linear-gradient(135deg, #10b981 0%, #34d399 50%, #6ee7b7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            transition: color 0.3s ease;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 15px 48px 15px 18px;
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(71, 85, 105, 0.4);
            border-radius: 12px;
            color: #e2e8f0;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12), 0 0 20px rgba(16, 185, 129, 0.15);
            background: rgba(30, 41, 59, 0.8);
        }

        .form-input:focus ~ .input-icon {
            color: #10b981;
        }

        .form-input::placeholder {
            color: #475569;
        }

        .form-input.is-invalid {
            border-color: rgba(239, 68, 68, 0.5);
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #86efac;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            accent-color: #10b981;
            cursor: pointer;
        }

        .checkbox-wrapper label {
            font-size: 13px;
            color: #94a3b8;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: rgba(16, 185, 129, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .forgot-link:hover {
            color: #10b981;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 12px;
            color: #0a1628;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.35);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Badges */
        .badges {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid rgba(71, 85, 105, 0.2);
        }

        .badge {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.15);
            border-radius: 16px;
            font-size: 10px;
            color: rgba(16, 185, 129, 0.8);
            font-weight: 500;
        }

        .badge svg {
            width: 12px;
            height: 12px;
        }

        /* View Mode Buttons */
        .view-controls {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            z-index: 200;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            padding: 6px;
            border-radius: 14px;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .view-btn {
            padding: 10px 18px;
            background: transparent;
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: 10px;
            color: rgba(16, 185, 129, 0.8);
            font-size: 11px;
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .view-btn:hover, .view-btn.active {
            background: rgba(16, 185, 129, 0.15);
            border-color: rgba(16, 185, 129, 0.5);
            color: #10b981;
        }

        /* Current Element Display */
        .current-element {
            position: fixed;
            top: 30px;
            left: 30px;
            z-index: 200;
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(16px);
            padding: 20px 24px;
            border-radius: 16px;
            border: 1px solid rgba(16, 185, 129, 0.25);
            min-width: 160px;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s ease;
            box-shadow: 0 0 40px rgba(16, 185, 129, 0.1);
        }

        .current-element.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .current-element .ce-number {
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
        }

        .current-element .ce-symbol {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 52px;
            font-weight: 700;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .current-element .ce-name {
            font-size: 15px;
            color: #e2e8f0;
            margin-top: 4px;
            font-weight: 500;
        }

        .current-element .ce-mass {
            font-size: 11px;
            color: #475569;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(71, 85, 105, 0.3);
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 85px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            z-index: 150;
        }

        .footer-text {
            font-size: 11px;
            color: #475569;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-card {
                padding: 32px 24px;
            }

            .view-controls {
                bottom: 20px;
                padding: 5px;
                gap: 4px;
            }

            .view-btn {
                padding: 8px 12px;
                font-size: 9px;
            }

            .current-element {
                top: 15px;
                left: 15px;
                padding: 14px 18px;
                min-width: 130px;
            }

            .current-element .ce-symbol {
                font-size: 40px;
            }

            .footer {
                bottom: 70px;
            }

            .element {
                width: 70px;
                height: 90px;
            }

            .element .symbol {
                font-size: 28px;
                top: 20px;
            }

            .element .number {
                font-size: 8px;
                top: 5px;
                right: 6px;
            }

            .element .details {
                font-size: 7px;
                bottom: 6px;
            }
        }

        @media (max-width: 480px) {
            .badges {
                flex-wrap: wrap;
                gap: 8px;
            }

            .current-element {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Three.js Container -->
    <div id="three-container"></div>

    <!-- Current Element Display -->
    <div class="current-element" id="currentElement">
        <div class="ce-number" id="ceNumber">Atom No: 1</div>
        <div class="ce-symbol" id="ceSymbol">H</div>
        <div class="ce-name" id="ceName">Hidrojen</div>
        <div class="ce-mass" id="ceMass">Kutle: 1.00794 u</div>
    </div>

    <!-- Login Form -->
    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-card">
                <div class="logo-section">
                    <img src="https://bogazici.kyslab.com.tr./set/logo_1779345872.png" alt="Boğaziçi Laboratuvarı">
                    <div class="system-title">Laboratuvar Yonetim Sistemi</div>
                </div>

                <h1 class="login-title">Hosgeldiniz</h1>
                <p class="login-subtitle">Sistemde oturum acmak icin giris yapin</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">E-Posta Adresi</label>
                        <div class="input-wrapper">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-input @error('email') is-invalid @enderror" 
                                placeholder="bogazici@muayene.com"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                            >
                            <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sifre</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                class="form-input @error('password') is-invalid @enderror" 
                                placeholder="Sifrenizi girin"
                                required
                                autocomplete="current-password"
                            >
                            <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                    </div>

                    <div class="remember-forgot">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember">Beni hatirla</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Sifremi unuttum</a>
                        @endif
                    </div>

                    <button type="submit" class="submit-btn">
                        Giris Yap
                    </button>

                    <div class="badges">
                        <div class="badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            ISO 17025
                        </div>
                        <div class="badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                            TURKAK
                        </div>
                        <div class="badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22,4 12,14.01 9,11.01"/>
                            </svg>
                            Akredite
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Controls -->
    <div class="view-controls">
        <button class="view-btn active" id="tableBtn">TABLO</button>
        <button class="view-btn" id="sphereBtn">KURE</button>
        <button class="view-btn" id="helixBtn">HELIX</button>
        <button class="view-btn" id="gridBtn">GRID</button>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p class="footer-text">&copy; 2026 KysLab. Tum haklar saklidir.</p>
    </div>

    <!-- Import Maps for Three.js -->
    <script type="importmap">
        {
            "imports": {
                "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
                "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
            }
        }
    </script>

    <script type="module">
        import * as THREE from 'three';
        import { TrackballControls } from 'three/addons/controls/TrackballControls.js';
        import { CSS3DRenderer, CSS3DObject } from 'three/addons/renderers/CSS3DRenderer.js';
        import TWEEN from 'three/addons/libs/tween.module.js';

        // Periodic Table Data
        const table = [
            ['H', 'Hidrojen', '1.00794', 1, 1, 'nonmetal'],
            ['He', 'Helyum', '4.002602', 18, 1, 'noble'],
            ['Li', 'Lityum', '6.941', 1, 2, 'alkali'],
            ['Be', 'Berilyum', '9.012182', 2, 2, 'alkaline'],
            ['B', 'Bor', '10.811', 13, 2, 'metalloid'],
            ['C', 'Karbon', '12.0107', 14, 2, 'nonmetal'],
            ['N', 'Azot', '14.0067', 15, 2, 'nonmetal'],
            ['O', 'Oksijen', '15.9994', 16, 2, 'nonmetal'],
            ['F', 'Flor', '18.9984', 17, 2, 'halogen'],
            ['Ne', 'Neon', '20.1797', 18, 2, 'noble'],
            ['Na', 'Sodyum', '22.9898', 1, 3, 'alkali'],
            ['Mg', 'Magnezyum', '24.305', 2, 3, 'alkaline'],
            ['Al', 'Aluminyum', '26.9815', 13, 3, 'post-transition'],
            ['Si', 'Silisyum', '28.0855', 14, 3, 'metalloid'],
            ['P', 'Fosfor', '30.9738', 15, 3, 'nonmetal'],
            ['S', 'Kukurt', '32.065', 16, 3, 'nonmetal'],
            ['Cl', 'Klor', '35.453', 17, 3, 'halogen'],
            ['Ar', 'Argon', '39.948', 18, 3, 'noble'],
            ['K', 'Potasyum', '39.0983', 1, 4, 'alkali'],
            ['Ca', 'Kalsiyum', '40.078', 2, 4, 'alkaline'],
            ['Sc', 'Skandiyum', '44.9559', 3, 4, 'transition'],
            ['Ti', 'Titanyum', '47.867', 4, 4, 'transition'],
            ['V', 'Vanadyum', '50.9415', 5, 4, 'transition'],
            ['Cr', 'Krom', '51.9961', 6, 4, 'transition'],
            ['Mn', 'Mangan', '54.938', 7, 4, 'transition'],
            ['Fe', 'Demir', '55.845', 8, 4, 'transition'],
            ['Co', 'Kobalt', '58.9332', 9, 4, 'transition'],
            ['Ni', 'Nikel', '58.6934', 10, 4, 'transition'],
            ['Cu', 'Bakir', '63.546', 11, 4, 'transition'],
            ['Zn', 'Cinko', '65.38', 12, 4, 'transition'],
            ['Ga', 'Galyum', '69.723', 13, 4, 'post-transition'],
            ['Ge', 'Germanyum', '72.63', 14, 4, 'metalloid'],
            ['As', 'Arsenik', '74.9216', 15, 4, 'metalloid'],
            ['Se', 'Selenyum', '78.96', 16, 4, 'nonmetal'],
            ['Br', 'Brom', '79.904', 17, 4, 'halogen'],
            ['Kr', 'Kripton', '83.798', 18, 4, 'noble'],
            ['Rb', 'Rubidyum', '85.4678', 1, 5, 'alkali'],
            ['Sr', 'Stronsiyum', '87.62', 2, 5, 'alkaline'],
            ['Y', 'Itriyum', '88.9059', 3, 5, 'transition'],
            ['Zr', 'Zirkonyum', '91.224', 4, 5, 'transition'],
            ['Nb', 'Niyobyum', '92.9064', 5, 5, 'transition'],
            ['Mo', 'Molibden', '95.96', 6, 5, 'transition'],
            ['Tc', 'Teknetyum', '(98)', 7, 5, 'transition'],
            ['Ru', 'Rutenyum', '101.07', 8, 5, 'transition'],
            ['Rh', 'Rodyum', '102.906', 9, 5, 'transition'],
            ['Pd', 'Paladyum', '106.42', 10, 5, 'transition'],
            ['Ag', 'Gumus', '107.868', 11, 5, 'transition'],
            ['Cd', 'Kadmiyum', '112.411', 12, 5, 'transition'],
            ['In', 'Indiyum', '114.818', 13, 5, 'post-transition'],
            ['Sn', 'Kalay', '118.71', 14, 5, 'post-transition'],
            ['Sb', 'Antimon', '121.76', 15, 5, 'metalloid'],
            ['Te', 'Tellur', '127.6', 16, 5, 'metalloid'],
            ['I', 'Iyot', '126.904', 17, 5, 'halogen'],
            ['Xe', 'Ksenon', '131.293', 18, 5, 'noble'],
            ['Cs', 'Sezyum', '132.905', 1, 6, 'alkali'],
            ['Ba', 'Baryum', '137.327', 2, 6, 'alkaline'],
            ['La', 'Lantan', '138.905', 3, 6, 'lanthanide'],
            ['Ce', 'Seryum', '140.116', 4, 6, 'lanthanide'],
            ['Pr', 'Praseodim', '140.908', 5, 6, 'lanthanide'],
            ['Nd', 'Neodim', '144.242', 6, 6, 'lanthanide'],
            ['Pm', 'Prometyum', '(145)', 7, 6, 'lanthanide'],
            ['Sm', 'Samaryum', '150.36', 8, 6, 'lanthanide'],
            ['Eu', 'Evropiyum', '151.964', 9, 6, 'lanthanide'],
            ['Gd', 'Gadolinyum', '157.25', 10, 6, 'lanthanide'],
            ['Tb', 'Terbiyum', '158.925', 11, 6, 'lanthanide'],
            ['Dy', 'Disprosyum', '162.5', 12, 6, 'lanthanide'],
            ['Ho', 'Holmiyum', '164.93', 13, 6, 'lanthanide'],
            ['Er', 'Erbiyum', '167.259', 14, 6, 'lanthanide'],
            ['Tm', 'Tulyum', '168.934', 15, 6, 'lanthanide'],
            ['Yb', 'Iterbiyum', '173.054', 16, 6, 'lanthanide'],
            ['Lu', 'Lutesyum', '174.967', 17, 6, 'lanthanide'],
            ['Hf', 'Hafniyum', '178.49', 4, 7, 'transition'],
            ['Ta', 'Tantal', '180.948', 5, 7, 'transition'],
            ['W', 'Tungsten', '183.84', 6, 7, 'transition'],
            ['Re', 'Renyum', '186.207', 7, 7, 'transition'],
            ['Os', 'Osmiyum', '190.23', 8, 7, 'transition'],
            ['Ir', 'Iridyum', '192.217', 9, 7, 'transition'],
            ['Pt', 'Platin', '195.084', 10, 7, 'transition'],
            ['Au', 'Altin', '196.967', 11, 7, 'transition'],
            ['Hg', 'Civa', '200.59', 12, 7, 'transition'],
            ['Tl', 'Talyum', '204.383', 13, 7, 'post-transition'],
            ['Pb', 'Kursun', '207.2', 14, 7, 'post-transition'],
            ['Bi', 'Bizmut', '208.98', 15, 7, 'post-transition'],
            ['Po', 'Polonyum', '(209)', 16, 7, 'post-transition'],
            ['At', 'Astatin', '(210)', 17, 7, 'halogen'],
            ['Rn', 'Radon', '(222)', 18, 7, 'noble'],
            ['Fr', 'Fransiyum', '(223)', 1, 8, 'alkali'],
            ['Ra', 'Radyum', '(226)', 2, 8, 'alkaline'],
            ['Ac', 'Aktinyum', '(227)', 3, 8, 'actinide'],
            ['Th', 'Toryum', '232.038', 4, 8, 'actinide'],
            ['Pa', 'Protaktinyum', '231.036', 5, 8, 'actinide'],
            ['U', 'Uranyum', '238.029', 6, 8, 'actinide'],
            ['Np', 'Neptunyum', '(237)', 7, 8, 'actinide'],
            ['Pu', 'Plutonyum', '(244)', 8, 8, 'actinide'],
            ['Am', 'Amerikyum', '(243)', 9, 8, 'actinide'],
            ['Cm', 'Kuriyum', '(247)', 10, 8, 'actinide'],
            ['Bk', 'Berkelyum', '(247)', 11, 8, 'actinide'],
            ['Cf', 'Kaliforniyum', '(251)', 12, 8, 'actinide'],
            ['Es', 'Aynstayniyum', '(252)', 13, 8, 'actinide'],
            ['Fm', 'Fermiyum', '(257)', 14, 8, 'actinide'],
            ['Md', 'Mendelevyum', '(258)', 15, 8, 'actinide'],
            ['No', 'Nobelyum', '(259)', 16, 8, 'actinide'],
            ['Lr', 'Lavrensiyum', '(262)', 17, 8, 'actinide'],
            ['Rf', 'Rutherfordyum', '(267)', 4, 9, 'transition'],
            ['Db', 'Dubniyum', '(268)', 5, 9, 'transition'],
            ['Sg', 'Seaborgiyum', '(271)', 6, 9, 'transition'],
            ['Bh', 'Bohriyum', '(272)', 7, 9, 'transition'],
            ['Hs', 'Hassiyum', '(270)', 8, 9, 'transition'],
            ['Mt', 'Meitneriyum', '(276)', 9, 9, 'transition'],
            ['Ds', 'Darmstadtiyum', '(281)', 10, 9, 'transition'],
            ['Rg', 'Roentgeniyum', '(280)', 11, 9, 'transition'],
            ['Cn', 'Kopernikyum', '(285)', 12, 9, 'transition'],
            ['Nh', 'Nihoniyum', '(286)', 13, 9, 'post-transition'],
            ['Fl', 'Flerovyum', '(289)', 14, 9, 'post-transition'],
            ['Mc', 'Moskovyum', '(290)', 15, 9, 'post-transition'],
            ['Lv', 'Livermoriyum', '(293)', 16, 9, 'post-transition'],
            ['Ts', 'Tennesin', '(294)', 17, 9, 'halogen'],
            ['Og', 'Oganeson', '(294)', 18, 9, 'noble']
        ];

        let camera, scene, renderer, controls;
        const objects = [];
        const targets = { table: [], sphere: [], helix: [], grid: [] };
        let currentView = 'table';
        let autoRotateTimer;

        // Element display
        const currentElementDiv = document.getElementById('currentElement');
        const ceSymbol = document.getElementById('ceSymbol');
        const ceName = document.getElementById('ceName');
        const ceNumber = document.getElementById('ceNumber');
        const ceMass = document.getElementById('ceMass');

        function init() {
            camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 1, 10000);
            camera.position.z = 2500;

            scene = new THREE.Scene();

            // Create elements
            for (let i = 0; i < table.length; i++) {
                const [symbol, name, mass, col, row, category] = table[i];

                const element = document.createElement('div');
                element.className = 'element ' + category;

                const number = document.createElement('div');
                number.className = 'number';
                number.textContent = i + 1;
                element.appendChild(number);

                const symbolDiv = document.createElement('div');
                symbolDiv.className = 'symbol';
                symbolDiv.textContent = symbol;
                element.appendChild(symbolDiv);

                const details = document.createElement('div');
                details.className = 'details';
                details.innerHTML = name + '<br>' + mass;
                element.appendChild(details);

                // Hover events
                element.addEventListener('mouseenter', () => {
                    ceSymbol.textContent = symbol;
                    ceName.textContent = name;
                    ceNumber.textContent = 'Atom No: ' + (i + 1);
                    ceMass.textContent = 'Kutle: ' + mass + ' u';
                    currentElementDiv.classList.add('visible');
                });

                element.addEventListener('mouseleave', () => {
                    currentElementDiv.classList.remove('visible');
                });

                const objectCSS = new CSS3DObject(element);
                objectCSS.position.x = Math.random() * 2000 - 1000;
                objectCSS.position.y = Math.random() * 2000 - 1000;
                objectCSS.position.z = Math.random() * 2000 - 1000;
                scene.add(objectCSS);
                objects.push(objectCSS);

                // Table target
                const object = new THREE.Object3D();
                object.position.x = (col * 105) - 1050;
                object.position.y = -(row * 125) + 600;
                targets.table.push(object);
            }

            // Sphere targets
            const vector = new THREE.Vector3();
            for (let i = 0, l = objects.length; i < l; i++) {
                const phi = Math.acos(-1 + (2 * i) / l);
                const theta = Math.sqrt(l * Math.PI) * phi;

                const object = new THREE.Object3D();
                object.position.setFromSphericalCoords(700, phi, theta);
                vector.copy(object.position).multiplyScalar(2);
                object.lookAt(vector);
                targets.sphere.push(object);
            }

            // Helix targets
            for (let i = 0, l = objects.length; i < l; i++) {
                const theta = i * 0.2 + Math.PI;
                const y = -(i * 7) + 400;

                const object = new THREE.Object3D();
                object.position.setFromCylindricalCoords(750, theta, y);

                vector.x = object.position.x * 2;
                vector.y = object.position.y;
                vector.z = object.position.z * 2;
                object.lookAt(vector);
                targets.helix.push(object);
            }

            // Grid targets
            for (let i = 0; i < objects.length; i++) {
                const object = new THREE.Object3D();
                object.position.x = ((i % 6) * 180) - 450;
                object.position.y = (-(Math.floor(i / 6) % 6) * 180) + 450;
                object.position.z = (Math.floor(i / 36)) * 400 - 600;
                targets.grid.push(object);
            }

            // Renderer
            renderer = new CSS3DRenderer();
            renderer.setSize(window.innerWidth, window.innerHeight);
            document.getElementById('three-container').appendChild(renderer.domElement);

            // Controls
            controls = new TrackballControls(camera, renderer.domElement);
            controls.minDistance = 400;
            controls.maxDistance = 4000;
            controls.rotateSpeed = 2.0;
            controls.zoomSpeed = 1.5;
            controls.panSpeed = 1.0;
            controls.dynamicDampingFactor = 0.2;
            controls.addEventListener('change', render);

            // Button events
            const buttons = {
                tableBtn: 'table',
                sphereBtn: 'sphere',
                helixBtn: 'helix',
                gridBtn: 'grid'
            };

            Object.entries(buttons).forEach(([btnId, target]) => {
                document.getElementById(btnId).addEventListener('click', function() {
                    document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    currentView = target;
                    transform(targets[target], 700);
                    resetAutoRotate();
                });
            });

            // Initial transform - faster
            transform(targets.table, 800);

            // Auto rotate
            startAutoRotate();

            window.addEventListener('resize', onWindowResize);
        }

        function startAutoRotate() {
            autoRotateTimer = setInterval(() => {
                const views = ['table', 'sphere', 'helix', 'grid'];
                const currentIndex = views.indexOf(currentView);
                const nextIndex = (currentIndex + 1) % views.length;
                currentView = views[nextIndex];

                document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
                document.getElementById(currentView + 'Btn').classList.add('active');

                transform(targets[currentView], 700);
            }, 8000);
        }

        function resetAutoRotate() {
            clearInterval(autoRotateTimer);
            startAutoRotate();
        }

        function transform(targets, duration) {
            TWEEN.removeAll();

            for (let i = 0; i < objects.length; i++) {
                const object = objects[i];
                const target = targets[i];

                new TWEEN.Tween(object.position)
                    .to({ x: target.position.x, y: target.position.y, z: target.position.z }, Math.random() * duration * 0.3 + duration)
                    .easing(TWEEN.Easing.Quadratic.InOut)
                    .start();

                new TWEEN.Tween(object.rotation)
                    .to({ x: target.rotation.x, y: target.rotation.y, z: target.rotation.z }, Math.random() * duration * 0.3 + duration)
                    .easing(TWEEN.Easing.Quadratic.InOut)
                    .start();
            }

            new TWEEN.Tween({})
                .to({}, duration * 1.3)
                .onUpdate(render)
                .start();
        }

        function onWindowResize() {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
            render();
        }

        function animate() {
            requestAnimationFrame(animate);
            TWEEN.update();
            controls.update();
        }

        function render() {
            renderer.render(scene, camera);
        }

        init();
        animate();
    </script>
</body>
</html>
