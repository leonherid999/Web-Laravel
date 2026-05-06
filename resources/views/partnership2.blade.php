<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Designify</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="stylegg2.css">

    <style>
        /* Memaksa background penuh & memposisikan konten di tengah */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header simpel ala Netflix (Hanya Logo & Tombol Sign In) */
        .navbar-minimal {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-subtle);
            background: rgba(30,30,36,0.6);
            backdrop-filter: blur(15px);
            z-index: 10;
        }

        .sign-in-link {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 15px;
            transition: 0.3s;
        }
        .sign-in-link:hover {
            color: var(--accent);
        }

        /* Area Konten Utama */
        .signup-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }

        /* Kotak Form ala Netflix tapi versi Glassmorphism */
        .signup-box {
            max-width: 460px;
            width: 100%;
            padding: 50px 40px;
            animation: fadeInUp 0.8s ease forwards;
        }

        /* Indikator Step ala Netflix */
        .step-indicator {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
            letter-spacing: 1px;
            display: block;
            margin-bottom: 8px;
        }

        .signup-title {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 15px;
            color: var(--text-primary);
        }

        .signup-desc {
            font-size: 16px;
            color: var(--text-secondary);
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Modifikasi Input agar lebih lega */
        .glass-input.large {
            padding: 16px 20px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Tombol Next Besar */
        .btn-next {
            width: 100%;
            padding: 18px;
            font-size: 18px;
            font-weight: 700;
            margin-top: 10px;
        }

        /* Footer simpel */
        .footer-minimal {
            padding: 30px;
            text-align: center;
            border-top: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            font-size: 13px;
            background: rgba(30,30,36,0.6);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive HP */
        @media (max-width: 600px) {
            .navbar-minimal { padding: 20px; }
            .signup-box { padding: 40px 20px; border: none; box-shadow: none; background: transparent; backdrop-filter: none; }
            .signup-title { font-size: 28px; }
        }
    </style>
</head>
<body>

    <header class="navbar-minimal">
        <a href="Web1 copy.php" class="logo nav-brand">
            <img src="img/logo.png" alt="Logo" style="height: 30px; object-fit: contain;">
            <span>Designify</span>
        </a>
        <a href="#" class="sign-in-link">Sign In</a>
    </header>

    <main class="signup-container">
        <div class="signup-box glass-panel">
            
            <span class="step-indicator">STEP 1 OF 3</span>
            
            <h1 class="signup-title">Create a password to start your membership.</h1>
            <p class="signup-desc">Just a few more steps and you're done! We hate paperwork, too.</p>

            <form action="#" method="POST">
                <input type="email" placeholder="Email address" class="glass-input large" required>
                <input type="password" placeholder="Add a password" class="glass-input large" required>
                
                <button type="submit" class="btn btn-primary btn-next">Next</button>
            </form>

        </div>
    </main>

    <footer class="footer-minimal">
        <p>Questions? Contact us.</p>
        <p style="margin-top: 10px;">Copyright © 2026 Designify. All rights reserved.</p>
    </footer>

</body>
</html>