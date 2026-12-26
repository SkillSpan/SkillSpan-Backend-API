<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillSpan API Documentation · Sign in</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #0b1742; background: #eef4fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; }
        main { width: min(100%, 400px); padding: 32px; border-radius: 18px; background: white; box-shadow: 0 18px 50px #0b17421a; }
        .brand { font-size: 20px; font-weight: 800; margin-bottom: 28px; }
        .brand span { color: #2482ec; }
        h1 { font-size: 24px; margin: 0 0 8px; }
        p { color: #60708f; line-height: 1.5; margin: 0 0 24px; }
        label { display: block; font-size: 14px; font-weight: 600; margin: 18px 0 8px; }
        input { width: 100%; padding: 12px 14px; border: 1px solid #cfdaec; border-radius: 9px; font: inherit; }
        input:focus { outline: 2px solid #8dbfff; border-color: #2482ec; }
        button { width: 100%; margin-top: 24px; padding: 13px; border: 0; border-radius: 9px; background: #1769dc; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        @media (max-width: 480px) {
            body { min-height: 100dvh; padding: 12px; }
            main { padding: 24px 18px; }
        }
        .error { padding: 11px 13px; border-radius: 8px; background: #fff0f0; color: #a72b2b; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <div class="brand">Skill<span>Span</span></div>
        <h1>API Documentation</h1>
        <p>Sign in to view the API reference.</p>
        @if ($errors->any())
            <div class="error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="post" action="{{ route('api-docs.login.submit') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit">Sign in</button>
        </form>
    </main>
</body>
</html>
