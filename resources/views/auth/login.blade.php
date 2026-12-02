<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Maison Jemta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Arapey:ital@0;1&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <div class="login-wrap">
        <h1 class="login-logo">MAISON JEMTA</h1>
        <p class="login-sub">ADMIN PANEL</p>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" class="login-card">
            @csrf
            <h2>Admin Login</h2>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Log in</button>
        </form>
    </div>
</body>
</html>