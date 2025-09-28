<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EatzHub — Signing out</title>
    <style>
        :root { --primary: #8cc63f; --text: #0f172a; --muted: #64748b; }
        html, body { height: 100%; margin: 0; }
        body { display: flex; align-items: center; justify-content: center; background: #f8fafc; color: var(--text); font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji"; }
        .card { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,0.08); padding: 32px 28px; width: min(92vw, 420px); text-align: center; }
        .logo { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .logo-badge { background: var(--primary); color: #fff; border-radius: 10px; padding: 10px 14px; font-weight: 800; letter-spacing: 0.5px; }
        .title { font-size: 22px; font-weight: 800; margin: 6px 0 8px; }
        .subtitle { font-size: 14px; color: var(--muted); margin-bottom: 18px; }
        .spinner { width: 38px; height: 38px; border-radius: 50%; border: 3px solid #e2e8f0; border-top-color: var(--primary); margin: 0 auto 6px; animation: spin 0.9s linear infinite; }
        .hint { font-size: 12px; color: #94a3b8; margin-top: 6px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (min-width: 768px) { .card { padding: 40px 36px; } }
    </style>
</head>
<body>
    <div class="card" role="status" aria-live="polite">
        <div class="logo">
            <div class="logo-badge">EATZ HUB</div>
        </div>
        <div class="title">Signing out…</div>
        <div class="subtitle">Please wait while we securely sign you out.</div>
        <div class="spinner"></div>
        <div class="hint">You will be redirected automatically.</div>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">
            @csrf
            <button type="submit">Sign Out</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submit = () => document.getElementById('logout-form').submit();
            setTimeout(submit, 80);
            setTimeout(function(){ window.location.href = '/'; }, 2500);
        });
    </script>
</body>
</html>