@extends('layouts.app')

@section('content')
<div class="glass-form-container">
    <div class="glass-form">
        <h2 class="glass-form-title">Вход</h2>

        <form action="{{ route('login.auth') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="glass-input" required>
            </div>

            <!-- Пароль -->
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" class="glass-input" required>
            </div>

            <div class="">
                <input name="remember" class="form-check-input" type="checkbox"
                id="remember">
                <label class="" for="remember">
                   Запомнить меня
                </label>
            </div>
            <!-- Кнопка -->
            <button type="submit" class="glass-button">Войти</button>
           <div style="margin-top: 20px">
            <a href="{{ route('password.request') }}" >Забыли пароль?</a>
           </div>
        </form>
    </div>
</div>
@endsection
