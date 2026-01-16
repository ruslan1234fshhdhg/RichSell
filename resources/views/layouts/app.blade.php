
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RichSeller</title>

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> --}}
    <link rel="stylesheet" href="{{ asset('css/glass.css') }}">
</head>
<body>
<div class="glass-container">
    <nav class="glass-nav">
        <h1>RichSeller</h1>
        <ul>


            @if (Route::has('login'))
                @auth
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->is('/') ? 'active' : '' }}">Дашборд</a></li>
            <li><a href="{{ route('products') }}" class="{{ request()->is('products') ? 'active' : '' }}">Товары</a></li>
            <li><a href="{{ route('returns') }}" class="{{ request()->is('returns') ? 'active' : '' }}">Отказы</a></li>
            <li><a href="{{ route('finances') }}" class="{{ request()->is('finances') ? 'active' : '' }}">Финансы</a></li>
            {{-- <li><a href="{{ route('register') }}" class="{{ request()->is('register') ? 'active' : '' }}">Регистрация</a></li> --}}
            <li><a href="#" class="{{ request()->is('logout') ? 'active' : '' }}">{{auth()->user()->name}}</a></li>
            <li><a href="{{ route('logout') }}" class="{{ request()->is('logout') ? 'active' : '' }}">Выйти</a></li>
                @else
                <li><a href="{{ route('register') }}" class="{{ request()->is('register') ? 'active' : '' }}">Регистрация</a></li>
                <li><a href="{{ route('login') }}" class="{{ request()->is('login') ? 'active' : '' }}">Войти</a></li>
                 @endif
            @endif
        </ul>
    </nav>
{{-- @if (Route::has('login'))
     @auth --}}
    <main class="glass-content">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success')}}
            </div>
        @endif
        @yield('content')
    </main>
     {{-- @endif
@endif --}}
</div>
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> --}}
</body>
</html>
