<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Панель цветочного магазина' }}</title>
    <style>
        :root {
            color-scheme: light;
            --page: #f7f7f2;
            --panel: #ffffff;
            --text: #233129;
            --muted: #6d7a72;
            --line: #dfe5db;
            --primary: #2f7d5c;
            --primary-dark: #25644a;
            --soft: #edf6ef;
            --danger: #bf3e46;
            --success-bg: #eef8f0;
            --success-line: #aad9b8;
            --success-text: #276b42;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: var(--page);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(10px);
        }

        .topbar-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .brand {
            min-width: 190px;
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .nav a {
            color: #385245;
            background: var(--soft);
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 999px;
            font-weight: 700;
            border: 1px solid #d6e8d9;
        }

        .nav a:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .content {
            padding: 30px 24px 42px;
        }

        main {
            max-width: 1240px;
            margin: 0 auto;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 14px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
        }

        .muted {
            color: var(--muted);
            margin: 8px 0 0;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 16px 32px rgba(47, 125, 92, 0.08);
        }

        .panel-pad {
            padding: 22px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f2f7f0;
            color: #4d6357;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: flex-start;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 9px 13px;
            border: 0;
            border-radius: 7px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-light {
            background: #eef4ed;
            color: #2d4738;
        }

        .btn-light:hover {
            background: #dce9dc;
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #9f3037;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 12px 26px rgba(47, 125, 92, 0.07);
        }

        .card-name {
            color: var(--muted);
            font-weight: 800;
        }

        .card-value {
            font-size: 32px;
            font-weight: 800;
            margin-top: 10px;
            color: var(--primary-dark);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px 18px;
        }

        label {
            display: block;
            color: #385245;
            font-weight: 800;
            margin-bottom: 7px;
        }

        input, textarea, select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #cfdccc;
            border-radius: 7px;
            background: #fff;
            color: var(--text);
            font: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: 3px solid rgba(47, 125, 92, 0.16);
            border-color: var(--primary);
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 8px;
            background: var(--success-bg);
            border: 1px solid var(--success-line);
            color: var(--success-text);
            font-weight: 800;
        }

        .error {
            color: var(--danger);
            margin: 6px 0 0;
            font-weight: 800;
        }

        .pagination {
            margin-top: 16px;
        }

        @media (max-width: 820px) {
            .topbar-inner { align-items: flex-start; flex-direction: column; padding: 14px 18px; }
            .brand { min-width: 0; }
            .content { padding: 20px 18px 32px; }
            .page-head { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">Flower Suite</div>
        <nav class="nav">
            <a href="{{ route('flower-suite.dashboard') }}">Главная</a>
            <a href="{{ route('flower-suite.products.index') }}">Товары</a>
            <a href="{{ route('flower-suite.categories.index') }}">Категории</a>
            <a href="{{ route('flower-suite.suppliers.index') }}">Поставщики</a>
            <a href="{{ route('flower-suite.customers.index') }}">Клиенты</a>
            <a href="{{ route('flower-suite.warehouses.index') }}">Склады</a>
            <a href="{{ route('flower-suite.orders.index') }}">Заказы</a>
        </nav>
    </div>
</header>
<div class="content">
    <main>
        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
