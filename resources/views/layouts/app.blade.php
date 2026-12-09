<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'API Sanitaria')</title>
    <style>
        :root {
            --bg: #f4f8f9;
            --surface: #ffffff;
            --border: #dce6ea;
            --text: #15252b;
            --muted: #5c7078;
            --primary: #0d7a6f;
            --primary-dark: #095c54;
            --primary-soft: #e6f4f2;
            --danger: #c62828;
            --danger-dark: #9e1c1c;
            --danger-soft: #fdecec;
            --success: #1b7a3d;
            --success-soft: #e8f6ed;
            --shadow: 0 8px 24px rgba(15, 45, 55, 0.07);
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .site-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 72px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text);
        }

        .brand-badge {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-text strong {
            font-size: 1.05rem;
            letter-spacing: -0.01em;
        }

        .brand-text small {
            font-size: 0.78rem;
            color: var(--muted);
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-greeting {
            font-weight: 600;
            color: var(--primary-dark);
            background: var(--primary-soft);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 0.92rem;
        }

        .logout-form {
            display: inline;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline {
            background: #fff;
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-soft);
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: var(--danger-dark);
        }

        .btn-sm {
            padding: 6px 11px;
            font-size: 0.82rem;
        }

        /* Main */
        main {
            flex: 1;
            padding: 32px 0 48px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 24px;
            margin-bottom: 24px;
        }

        .auth-wrapper {
            max-width: 460px;
            margin: 24px auto;
        }

        h1 {
            font-size: 1.6rem;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        h2 {
            font-size: 1.2rem;
            margin-bottom: 14px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            background: #fff;
            color: var(--text);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 122, 111, 0.14);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.92rem;
        }

        .alert-error {
            background: var(--danger-soft);
            color: var(--danger-dark);
            border: 1px solid #f5c2c2;
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success);
            border: 1px solid #b7e4c7;
        }

        .alert ul {
            margin-left: 18px;
        }

        .token-box {
            background: #f0f5f7;
            border: 1px dashed var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
            font-size: 0.85rem;
            word-break: break-all;
            margin-top: 8px;
        }

        /* Table */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th, td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        th {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            background: #f9fbfc;
        }

        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 600;
            font-size: 0.8rem;
        }

        .muted-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .muted-link:hover {
            text-decoration: underline;
        }

        .site-footer {
            border-top: 1px solid var(--border);
            background: var(--surface);
            padding: 16px 0;
            text-align: center;
            color: var(--muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main>
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            API Sanitaria &middot; Laravel {{ app()->version() }}
        </div>
    </footer>
</body>
</html>
