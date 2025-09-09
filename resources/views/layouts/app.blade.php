<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RichSeller</title>
    <link rel="stylesheet" href="{{ asset('css/glass.css') }}">
</head>
<body>
<div class="glass-container">
    <nav class="glass-nav">
        <h1>RichSeller</h1>
        <ul>
            <li><a href="{{ route('dashboard') }}" class="{{ request()->is('/') ? 'active' : '' }}">Дашборд</a></li>
            <li><a href="{{ route('products') }}" class="{{ request()->is('products') ? 'active' : '' }}">Товары</a></li>
            <li><a href="{{ route('returns') }}" class="{{ request()->is('returns') ? 'active' : '' }}">Отказы</a></li>
            <li><a href="{{ route('finances') }}" class="{{ request()->is('finances') ? 'active' : '' }}">Финансы</a></li>
        </ul>
    </nav>

    <main class="glass-content">
        @yield('content')
    </main>
</div>
</body>
</html>
