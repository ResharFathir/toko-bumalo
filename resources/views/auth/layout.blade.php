<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Bumalo.id</title>
    <link rel="stylesheet" href="{{ asset('assets/css/studio.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 36px 20px; display: grid; place-items: center; color: var(--bumalo-ink); background: var(--bumalo-paper); }
        .auth-card { width: min(100%, 470px); min-width: 0; }
        .auth-brand { display: block; text-align: center; margin-bottom: 28px; color: inherit; }
        .card-body { padding: clamp(24px, 6vw, 40px); background: white; }
        .auth-kicker { margin: 0 0 10px; font-size: 11px; font-weight: bold; letter-spacing: .14em; text-transform: uppercase; }
        .auth-title { margin: 0 0 10px; font: 400 32px/1.16 Anton,sans-serif; text-transform: uppercase; }
        .auth-copy { margin: 0 0 24px; color: var(--bumalo-muted); font-size: 14px; line-height: 1.6; }
        .auth-form { display: grid; gap: 18px; }
        .auth-field { display: grid; gap: 8px; font-size: 13px; font-weight: bold; }
        .auth-input { width: 100%; min-width: 0; height: 48px; padding: 0 14px; border: 1px solid #ccc; border-radius: 3px; font-size: 16px; }
        .auth-input:focus { outline: 2px solid #111; }
        .auth-remember { display: flex; align-items: center; gap: 8px; font-size: 13px; }
        .auth-submit { cursor: pointer; min-height: 48px; border: none; border-radius: 30px; background: #111; color: white; font-weight: bold; font-size: 15px; }
        .auth-submit:hover { background: #333; }
        .auth-alert,.auth-status { margin: 0 0 20px; padding: 12px 14px; background: #fff0ee; color: #942c1b; font-size: 13px; line-height: 1.5; }
        .auth-status { background: #edf9f2; color: var(--bumalo-success); }
        .auth-bottom,.auth-legal { margin: 22px 0 0; text-align: center; font-size: 13px; line-height: 1.9; color: var(--bumalo-muted); }
        .auth-bottom a { color: #111; font-weight: bold; text-underline-offset: 3px; }
        .password-field { position: relative; display: block; }
        .password-field .auth-input { padding-right: 100px; }
        .password-toggle { position: absolute; top: 50%; right: 12px; transform: translateY(-50%); border: 0; background: transparent; font: inherit; font-size: 12px; cursor: pointer; }
    </style>
</head>
<body>
    <main class="auth-card">
        <a href="{{ route('home') }}" class="auth-brand">
            <span class="wordmark">Bumalo<i>.id</i></span>
        </a>
        <section class="card">
            <div class="card-body">
                @yield('auth-content')
            </div>
        </section>
        <p class="auth-legal">© {{ date('Y') }} Bumalo.id · Langkah nyaman dimulai di sini.</p>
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
