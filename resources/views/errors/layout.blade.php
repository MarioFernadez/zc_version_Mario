<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('code') · @yield('title') — ZonaCompras</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, Helvetica, Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: max(24px, env(safe-area-inset-top)) 20px max(24px, env(safe-area-inset-bottom));
            line-height: 1.5;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 36px 28px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: #0f172a;
        }
        .brand img {
            height: 28px;
            width: auto;
            display: block;
        }
        .code-badge {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ffffff;
            background: #b91c1c;
            padding: 4px 10px;
            margin-bottom: 14px;
        }
        h1 {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
            margin-bottom: 10px;
        }
        p {
            font-size: 14px;
            color: #475569;
            margin-bottom: 26px;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-decoration: none;
            padding: 12px 18px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: opacity 0.15s ease, background-color 0.15s ease;
        }
        .btn-primary {
            background: #0f172a;
            color: #ffffff;
            flex: 1 1 160px;
        }
        .btn-primary:hover { background: #1e293b; }
        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
            border-color: #cbd5e1;
            flex: 1 1 140px;
        }
        .btn-secondary:hover { background: #f8fafc; border-color: #0f172a; }
        .foot {
            margin-top: 20px;
            font-size: 11px;
            color: #94a3b8;
            text-align: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
    </style>
</head>
<body>
    <main class="card">
        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" onerror="this.style.display='none'">
        </a>

        <div class="code-badge">ERROR @yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>

        <div class="actions">
            @yield('actions')
        </div>
    </main>
    <div class="foot">ZONACOMPRAS · ENCARNACIÓN, PARAGUAY</div>
</body>
</html>
