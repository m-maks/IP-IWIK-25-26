<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Nowy franczyzodawca – Admin</title>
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
            max-width: 600px;
            margin: 0 auto;
        }
        label {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            border-radius: 999px;
            border: 1px solid #374151;
            background: #020617;
            padding: 8px 12px;
            color: #e5e7eb;
            font-size: 14px;
            margin-bottom: 10px;
        }
        input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        .btn {
            border-radius: 999px;
            border: none;
            background: #3b82f6;
            color: #e5e7eb;
            padding: 8px 14px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn:hover {
            background: #2563eb;
        }
        .btn-link {
            border: none;
            background: transparent;
            color: #60a5fa;
            cursor: pointer;
            font-size: 13px;
            padding: 0;
        }
        .errors {
            background: #7f1d1d;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
            margin-bottom: 12px;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
    <div>
        <h1>Nowy franczyzodawca</h1>
        <div style="font-size: 13px; color:#9ca3af;">Dodaj nowego franczyzodawcę do systemu.</div>
    </div>
    <div>
        <a href="{{ route('admin.franchisors.index') }}">← Lista franczyzodawców</a>
    </div>
</header>

<main>
    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.franchisors.store') }}">
        @csrf

        <label for="first_name">Imię</label>
        <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required>

        <label for="last_name">Nazwisko</label>
        <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required>

        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Hasło</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Potwierdź hasło</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button class="btn" type="submit">Utwórz franczyzodawcę</button>
    </form>
</main>
</body>
</html>
