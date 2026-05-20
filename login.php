<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - XI RPL 2</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0c1018;
            --panel: rgba(255, 255, 255, 0.08);
            --panel-strong: rgba(255, 255, 255, 0.12);
            --text: #f8fafc;
            --muted: #a3b3c2;
            --accent: #8ed1fc;
            --accent-strong: #57a3ff;
            --border: rgba(255, 255, 255, 0.14);
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, rgba(142, 209, 252, 0.14), transparent 28%),
                        radial-gradient(circle at bottom right, rgba(87, 163, 255, 0.18), transparent 24%),
                        linear-gradient(180deg, #111821 0%, #0b121b 40%, #0c1018 100%);
            color: var(--text);
        }

        body::before {
            content: 'XI RPL 2';
            position: fixed;
            top: 12%;
            left: 8%;
            font-size: 5rem;
            color: rgba(255, 255, 255, 0.05);
            letter-spacing: 0.35rem;
            pointer-events: none;
            user-select: none;
        }

        .page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
        }

        .login-card {
            position: relative;
            width: min(420px, 100%);
            padding: 3rem 2.5rem 2.5rem;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 28px;
            backdrop-filter: blur(18px);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(142, 209, 252, 0.14);
        }

        .login-card::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(87, 163, 255, 0.12);
        }

        .brand {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .brand h1 {
            margin: 0;
            font-size: 2.4rem;
            letter-spacing: -0.05rem;
        }

        .brand p {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.18rem;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            margin: 1.5rem 0;
        }

        .description {
            margin: 0 0 1.75rem;
            color: var(--muted);
            line-height: 1.8;
        }

        .flash { padding: 0.85rem 1rem; border-radius: 12px; font-weight: 700; margin-bottom: 1rem; }
        .flash-success { background: rgba(76, 175, 80, 0.12); color: #bff1c6; border: 1px solid rgba(76,175,80,0.18); }
        .flash-error { background: rgba(244, 67, 54, 0.08); color: #ffd6d6; border: 1px solid rgba(244,67,54,0.12); }

        form {
            display: grid;
            gap: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: var(--muted);
        }

        input {
            width: 100%;
            padding: 1rem 1.1rem;
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 16px;
            background: rgba(255,255,255,0.05);
            color: var(--text);
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            border-color: rgba(142, 209, 252, 0.9);
            box-shadow: 0 0 0 8px rgba(142, 209, 252, 0.12);
            transform: translateY(-1px);
        }

        button {
            width: 100%;
            padding: 1rem 1.1rem;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #57a3ff, #8ed1fc);
            color: #081326;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 16px 30px rgba(24, 89, 156, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 36px rgba(24, 89, 156, 0.28);
        }

        .footer-text {
            margin: 1.5rem 0 0;
            color: var(--muted);
            font-size: 0.88rem;
            text-align: center;
            line-height: 1.7;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="login-card">
            <div class="brand">
                <div>
                    <h1>XI RPL 2</h1>
                    <p>Masuk ke sistem inventaris</p>
                </div>
                <span>Elegan</span>
            </div>

            <div class="divider"></div>
            <p class="description">Efisien. Akurat. Terintegrasi..</p>

            <?php if (isset($_SESSION['flash'])): $f = $_SESSION['flash']; ?>
                <div class="flash <?= $f['type'] === 'success' ? 'flash-success' : 'flash-error' ?>">
                    <?= htmlspecialchars($f['msg']); ?>
                </div>
            <?php unset($_SESSION['flash']); endif; ?>

            <form action="cek_login.php" method="POST">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan username" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit" name="login">Masuk</button>
            </form>

            <p style="margin-top:1rem; text-align:center;">Belum punya akun? <a href="register.php" style="color:var(--accent); font-weight:700; text-decoration:none;">Daftar di sini</a></p>

            <p class="footer-text">XI RPL 2 • Aplikasi Inventaris</p>
        </section>
    </main>
</body>
</html>