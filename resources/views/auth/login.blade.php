<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - MAGTAS FM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
    <main class="auth-card panel">
        <a href="{{ route('home') }}" class="brand auth-brand">
            <span class="brand-mark">FM</span>
            <span><strong>MAGTAS FM</strong><small>Admin Panel</small></span>
        </a>
        <h1>Login Admin</h1>
        @if (session('error') || $errors->any())
            <div class="flash flash-error">{{ session('error') ?? $errors->first() }}</div>
        @endif
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <label>Email</label>
            <input name="email" type="email" value="{{ old('email', 'admin@magtasfm.test') }}" required>
            <label>Password</label>
            <input name="password" type="password" placeholder="password123" required>
            <button class="btn primary full" type="submit">Masuk Dashboard</button>
        </form>
    </main>
</body>
</html>
