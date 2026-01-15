<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – Stacje paliw</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #020617;
            color: #e5e7eb;
        }
        header {
            padding: 16px 24px;
            background: #0b1120;
            border-bottom: 1px solid #1f2937;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 22px;
        }
        header .right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        header form {
            margin: 0;
        }
        .btn-outline {
            border-radius: 999px;
            border: 1px solid #374151;
            background: transparent;
            color: #e5e7eb;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-outline:hover {
            background: #111827;
        }
        .btn-primary {
            border-radius: 999px;
            border: none;
            background: #3b82f6;
            color: #e5e7eb;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-primary:hover {
            background: #2563eb;
        }
        main {
            padding: 20px 24px 32px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .card {
            background: #020617;
            border-radius: 12px;
            padding: 16px 14px;
            border: 1px solid #1f2937;
        }
        .card h2 {
            margin: 0 0 12px 0;
            font-size: 16px;
        }
        .metric {
            font-size: 24px;
            font-weight: 600;
        }
        .metric-sub {
            font-size: 13px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .section-title {
            margin: 16px 0 8px 0;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th, td {
            padding: 6px 8px;
            border-bottom: 1px solid #1f2937;
            text-align: left;
        }
        th {
            background: #020617;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .status-pill {
            display: inline-block;
            border-radius: 999px;
            padding: 2px 8px;
            font-size: 11px;
        }
        .status-pending {
            background: #7c2d12;
            color: #fed7aa;
        }
        .status-processed {
            background: #064e3b;
            color: #bbf7d0;
        }
        .status-info {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .alert {
            margin-bottom: 12px;
            padding: 8px 10px;
            background: #022c22;
            border-radius: 8px;
            color: #a7f3d0;
            font-size: 13px;
        }
    </style>
</head>
<body>
<header>
    <div>
        <h1>Admin dashboard</h1>
        <div style="font-size: 13px; color:#9ca3af;">Podgląd danych ze stacji i użytkowników systemu.</div>
    </div>
    <div class="right">
        <a class="btn-outline" href="{{ route('admin.franchisors.index') }}">Franczyzodawcy</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn-primary" type="submit">Wyloguj</button>
        </form>
    </div>
</header>

<main>
    @if (session('status'))
        <div class="alert">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid">
        <div class="card">
            <h2>Stacje</h2>
            <div class="metric">{{ $totalStations }}</div>
            <div class="metric-sub">Łączna liczba stacji w systemie.</div>
        </div>
        <div class="card">
            <h2>Użytkownicy</h2>
            <div class="metric">{{ $totalFranchisees + $totalFranchisors + $totalEmployees }}</div>
            <div class="metric-sub">
                Franczyzobiorcy: {{ $totalFranchisees }}<br>
                Franczyzodawcy: {{ $totalFranchisors }}<br>
                Kasjerzy: {{ $totalEmployees }}
            </div>
        </div>
        <div class="card">
            <h2>Dzisiejsza sprzedaż</h2>
            <div class="metric">{{ number_format($todayReceiptsSum, 2, ',', ' ') }} zł</div>
            <div class="metric-sub">Paragonów dziś: {{ $todayReceiptsCount }}</div>
        </div>
        <div class="card">
            <h2>Zapotrzebowania</h2>
            <div class="metric">{{ $pendingRequests }}</div>
            <div class="metric-sub">
                Oczekujące<br>
                <span class="status-info">Rozpatrzone: {{ $processedRequests }}</span>
            </div>
        </div>
    </div>

    <h2 class="section-title">Szybkie akcje</h2>
    <div class="grid">
        <div class="card">
            <h2>Dodaj franczyzodawcę</h2>
            <p style="font-size: 13px; color:#d1d5db; margin: 0 0 8px 0;">
                Utwórz nowego franczyzodawcę, który będzie mógł zarządzać stacjami franczyzobiorców.
            </p>
            <a class="btn-primary" href="{{ route('admin.franchisors.create') }}">Nowy franczyzodawca</a>
        </div>
        <div class="card">
            <h2>Podgląd franczyzodawców</h2>
            <p style="font-size: 13px; color:#d1d5db; margin: 0 0 8px 0;">
                Lista wszystkich franczyzodawców w systemie.
            </p>
            <a class="btn-outline" href="{{ route('admin.franchisors.index') }}">Przejdź do listy</a>
        </div>
    </div>
</main>
</body>
</html>
