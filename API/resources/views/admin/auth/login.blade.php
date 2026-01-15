<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Admin Login – Stacje paliw</title>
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
            max-width: 380px;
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
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #3b82f6;
        }
        .field {
            margin-bottom: 14px;
        }
        .btn {
            width: 100%;
            border-radius: 999px;
            border: none;
            padding: 10px 14px;
            background: #3b82f6;
            color: #e5e7eb;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn:hover {
            background: #2563eb;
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
        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Admin panel</h1>
    <p>Zaloguj się jako administrator, aby zarządzać systemem.</p>

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Hasło</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="remember">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Zapamiętaj mnie</label>
        </div>

        <button class="btn" type="submit">Zaloguj</button>
    </form>

    <div class="small">
        <a href="{{ route('welcome') }}">← Powrót do API docs</a>
    </div>
</div>
</body>
</html>
