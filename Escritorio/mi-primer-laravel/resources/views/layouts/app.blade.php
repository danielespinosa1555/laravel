<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión de Estudiantes')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --sena-green: #006633;
            --sena-green-light: #008844;
            --sena-green-pale: #e6f4ee;
            --sena-green-mid: #00a855;
            --accent: #FFD100;
            --accent-soft: #fff8d6;
            --surface: #f7faf8;
            --card-bg: #ffffff;
            --text-primary: #0d1f18;
            --text-muted: #6b8070;
            --border: #d4e8dc;
            --shadow-sm: 0 1px 3px rgba(0,102,51,0.07), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 16px rgba(0,102,51,0.10), 0 2px 6px rgba(0,0,0,0.05);
            --shadow-lg: 0 12px 40px rgba(0,102,51,0.14);
            --radius: 14px;
            --radius-sm: 8px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .app-navbar {
            background: var(--sena-green);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,102,51,0.25);
        }

        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        /* 🔥 LOGO SENA */
        .brand-logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 4px;
            box-shadow: 0 2px 8px rgba(255,255,255,0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            letter-spacing: 0.02em;
        }

        .brand-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            font-weight: 400;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .navbar-badge {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            color: rgba(255,255,255,0.85);
            font-size: 11px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.04em;
        }

        /* ── Page container ── */
        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 36px 24px 64px;
        }

        /* ── Alerts ── */
        .alert-success-custom {
            background: #f0faf5;
            border: 1px solid #a3d9bc;
            border-left: 4px solid var(--sena-green);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            color: var(--sena-green);
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            animation: slideDown 0.3s ease;
        }

        .alert-success-custom::before {
            content: '✓';
            font-weight: 700;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="app-navbar">
    <div class="navbar-inner">
        <a href="#" class="navbar-brand-custom">
            <img src="https://e7.pngegg.com/pngimages/964/723/png-clipart-logo-sena-la-granja-leaf-text-thumbnail.png"
                 alt="Logo SENA"
                 class="brand-logo">

            <div class="brand-text">
                <span class="brand-title">Gestión de Estudiantes</span>
                <span class="brand-sub">SENA · Colombia</span>
            </div>
        </a>

        <span class="navbar-badge">Sistema Académico</span>
    </div>
</nav>

<div class="page-container">
    @if(session('success'))
        <div class="alert-success-custom">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>