<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Kantin - Dark Mode</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;       /* Slate 950 - Background Luar */
            --bg-panel: #1e293b;      /* Slate 800 - Panel Login */
            --bg-input: #0f172a;      /* Slate 950 - Input */
            --text-white: #f8fafc;    /* Slate 50 */
            --text-muted: #94a3b8;    /* Slate 400 */
            --accent-color: #6366f1;  /* Indigo Accent */
            --border-color: rgba(255, 255, 255, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body, html {
            height: 100%;
            background-color: var(--bg-dark);
            color: var(--text-white);
            overflow: hidden;
        }

        .main-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* PANEL LOGIN KIRI (DEEP DARK) */
        .login-panel {
            width: 550px; 
            background-color: var(--bg-panel);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px;
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.3);
            z-index: 10;
            border-right: 1px solid var(--border-color);
        }

        .content-box {
            width: 100%;
        }

        .header {
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-white);
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .header p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.6;
        }

        /* FORM STYLING */
        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input {
            width: 100%;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: var(--bg-input);
            color: var(--text-white);
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: var(--accent-color);
            background-color: #020617; /* Lebih dalam saat fokus */
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        input::placeholder {
            color: #475569;
        }

        .btn-submit {
            width: 100%;
            padding: 18px;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .btn-submit:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        .footer {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 700;
        }

        /* PANEL VISUAL KANAN (TEXTURE DARK) */
        .visual-panel {
            flex: 1;
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(rgba(255, 255, 255, 0.05) 1.5px, transparent 1.5px);
            background-size: 35px 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .visual-panel::after {
            content: "WAREHOUSE";
            font-weight: 900;
            font-size: 10rem;
            color: rgba(255, 255, 255, 0.02);
            letter-spacing: -8px;
            transform: rotate(-90deg);
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .visual-panel { display: none; }
            .login-panel { width: 100%; padding: 40px; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        
        <div class="login-panel">
            <div class="content-box">
                <div class="header">
                    <h1>Inventaris Kantin</h1>
                    <p>Panel logistik & monitoring stok makanan SMKN 11 Malang.</p>
                </div>

                <form method="POST" action="/login">
                    @csrf
                    <div class="form-group">
                        <label>Email Petugas</label>
                        <input type="email" name="email" placeholder="petugas@smk11.sch.id" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-submit">Sign In to Dashboard</button>
                </form>

                @if(session('error'))
                    <div style="margin-top: 20px; padding: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #fca5a5; border-radius: 10px; font-size: 13px; text-align: center;">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="footer">
                    Tidak Punya Akun? <a href="/register">Register</a>
                </div>
            </div>
        </div>

        <div class="visual-panel"></div>

    </div>

</body>
</html>