<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Admin Register – Stacje paliw</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a, #020617);
            color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            background: #020617;
            border-radius: 16px;
            padding: 32px 28px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,.6);
            border: 1px solid #1f2937;
        }
        h1 {
            margin: 0 0 8px 0;
            font-size: 22px;
        }
        p {
            margin: 0 0 24px 0;
            color: #9ca3af;
            font-size: 14px;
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
            outline: none;
            margin-bottom: 10px;
        }
        input:focus {
            border-color: #3b82f6;
        }
        .btn {
            width: 100%;
            border-radius: 999px;
            border: none;
            padding: 10px 14px;
            background: #22c55e;
            color: #022c22;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            margin-top: 4px;
        }
        .btn:hover {
            background: #16a34a;
        }
        .errors {
            background: #7f1d1d;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
            margin-bottom: 12px;
        }
        .small {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 12px;
            text-align: center;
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
<div class="card">
    <h1>Rejestracja admina</h1>
    <p>Utwórz konto administratora, aby móc zarządzać systemem.</p>

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.register') }}">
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

        <button class="btn" type="submit">Zarejestruj admina</button>
    </form>

    <div class="small">
        Masz już konto? <a href="{{ route('admin.login.form') }}">Zaloguj się</a><br>
        <a href="{{ route('welcome') }}">← Powrót do API docs</a>
    </div>
</div>
</body>
</html>
