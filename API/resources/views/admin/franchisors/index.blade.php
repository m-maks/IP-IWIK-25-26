<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Franczyzodawcy – Admin</title>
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
        header h1 { margin: 0; font-size: 20px; }
        main {
            padding: 20px 24px 32px 24px;
            max-width: 1000px;
            margin: 0 auto;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
        .btn {
            border-radius: 999px;
            border: none;
            background: #3b82f6;
            color: #e5e7eb;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 12px;
        }
        th, td {
            padding: 6px 8px;
            border-bottom: 1px solid #1f2937;
            text-align: left;
        }
        th {
            background: #020617;
        }
        .pagination {
            margin-top: 12px;
            font-size: 13px;
        }
        .status {
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
<header>
    <div>
        <h1>Franczyzodawcy</h1>
        <div style="font-size: 13px; color:#9ca3af;">Lista franczyzodawców w systemie.</div>
    </div>
    <div>
        <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
        &nbsp;|&nbsp;
        <a class="btn" href="{{ route('admin.franchisors.create') }}">Nowy franczyzodawca</a>
    </div>
</header>

<main>
    @if (session('status'))
        <div style="margin-bottom: 12px; padding: 8px 10px; background:#022c22; border-radius:8px; font-size:13px;">
            {{ session('status') }}
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Imię i nazwisko</th>
            <th>E-mail</th>
            <th>Data utworzenia</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($franchisors as $f)
            <tr>
                <td>{{ $f->id }}</td>
                <td>{{ $f->first_name ?? '' }} {{ $f->last_name ?? '' }}</td>
                <td>{{ $f->email }}</td>
                <td>{{ $f->created_at }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="status">Brak franczyzodawców w systemie.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $franchisors->links() }}
    </div>
</main>
</body>
</html>
