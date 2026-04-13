<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Fixit POS' }}</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f8fb;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --danger: #dc2626;
            --border: #e5e7eb;
            --success: #16a34a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background: var(--bg);
        }
        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08);
        }
        .heading {
            margin: 0 0 6px 0;
            font-size: 24px;
            font-weight: 700;
        }
        .subheading {
            margin: 0 0 20px 0;
            color: var(--muted);
            font-size: 14px;
        }
        .label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .input:focus {
            border-color: var(--primary);
            outline: 2px solid rgba(29, 78, 216, 0.2);
        }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .checkbox {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
        }
        .button {
            width: 100%;
            border: 0;
            background: var(--primary);
            color: #fff;
            border-radius: 8px;
            padding: 11px 14px;
            cursor: pointer;
            font-weight: 600;
        }
        .button:hover {
            background: var(--primary-dark);
        }
        .alert {
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: var(--danger);
        }
        .dashboard {
            max-width: 820px;
            width: 100%;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .badge {
            display: inline-block;
            font-size: 12px;
            background: #eff6ff;
            color: var(--primary);
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 4px 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-top: 14px;
        }
        .stat {
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
        }
        .stat h3 {
            margin: 0 0 5px 0;
            font-size: 13px;
            color: var(--muted);
            font-weight: 600;
        }
        .stat p {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }
    </style>
</head>
<body>
<main class="page">
    @yield('content')
</main>
</body>
</html>
