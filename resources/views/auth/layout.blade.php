<!doctype html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Bumalo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('dashdark/assets/main.css') }}">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; padding: 36px 18px; color: #eef2ff; background: radial-gradient(ellipse at 75% 5%, rgba(113, 68, 189, .28), transparent 40%), radial-gradient(ellipse at 10% 95%, rgba(0, 194, 255, .12), transparent 36%), #080f25; }
        .auth-card { width: min(100%, 470px); }
        .auth-card .card { overflow: hidden; border: 1px solid rgba(169,187,236,.2); border-radius: 20px; background: rgba(15,27,58,.72); box-shadow: 0 24px 80px rgba(0,0,0,.32); backdrop-filter: blur(22px); }
        .auth-card .card-body { padding: clamp(24px, 6vw, 38px) !important; }
        .auth-brand { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 26px; color: #f4f6ff; font-size: 22px; font-weight: 700; text-decoration: none; }
        .auth-kicker { margin: 0 0 9px; color: #db7bff; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .auth-title { margin: 0 0 9px !important; color: #f4f6ff; font-size: 25px !important; line-height: 1.25 !important; }
        .auth-copy { margin: 0 0 25px; color: #aeb9e1; font-size: 14px; line-height: 1.6; }
        .auth-form { display: grid; gap: 18px; }
        .auth-field { display: grid; gap: 8px; color: #c5cfee; font-size: 13px; font-weight: 500; }
        .auth-input { box-sizing: border-box; width: 100%; min-height: 48px; padding: 11px 14px !important; border: 1px solid rgba(169,187,236,.22) !important; border-radius: 10px !important; background: rgba(9,18,43,.72) !important; color: #f4f6ff !important; font: inherit; font-size: 14px; }
        .auth-input:focus { border-color: #cb3cff !important; box-shadow: 0 0 0 3px rgba(203,60,255,.14) !important; }
        .auth-remember { display: flex; align-items: center; gap: 9px; color: #aeb9e1; font-size: 13px; }
        .auth-submit { min-height: 48px; margin-top: 2px; border-radius: 10px !important; font-weight: 600; }
        .auth-alert { margin: 0 0 20px; padding: 12px 14px; border: 1px solid rgba(255,90,101,.3); border-radius: 10px; background: rgba(255,90,101,.1); color: #ff9ca3; font-size: 13px; line-height: 1.5; }
        .auth-status { margin: 0 0 20px; padding: 12px 14px; border: 1px solid rgba(59,217,147,.28); border-radius: 10px; background: rgba(59,217,147,.1); color: #8ce6b9; font-size: 13px; line-height: 1.5; }
        .auth-bottom { margin: 23px 0 0; color: #aeb9e1; font-size: 13px; text-align: center; line-height: 1.8; }
        .auth-legal { margin: 18px 0 0; color: #8492b7; font-size: 12px; text-align: center; }
        .auth-link { color: #db7bff; text-decoration: none; }
        .auth-link:hover { text-decoration: underline; }
        .auth-forgot-link { justify-self: end; font-size: 12px; }
        .password-field { position: relative; }
        .password-field { display: block; width: 100%; }
        .password-field .auth-input { padding-right: 100px !important; }
        .password-toggle { position: absolute; top: 50%; right: 12px; transform: translateY(-50%); border: 0; background: transparent; color: #db7bff; font: inherit; font-size: 12px; cursor: pointer; }
    </style>
</head>
<body class="bg-default text-default">
    <main class="auth-card">
        <a href="{{ route('home') }}" class="auth-brand">
            <img src="{{ asset('dashdark/image/logo.svg') }}" alt="" width="32" height="32">
            <span>Bumalo<span class="text-primary">.</span></span>
        </a>
        <section class="card">
            <div class="card-body">
                @yield('auth-content')
            </div>
        </section>
        <p class="auth-legal">© {{ date('Y') }} Bumalo · Langkah nyaman dimulai di sini.</p>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
                button.setAttribute('aria-pressed', String(isHidden));
            });
        });
    </script>
</body>
</html>
