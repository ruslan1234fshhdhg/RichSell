@extends('layouts.app')

@section('content')
<div class="glass-form-container">
    <div class="glass-form">
        <h2 class="glass-form-title">Регистрация</h2>

        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            <!-- Имя -->
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" id="name" name="name" class="glass-input @error('name') is-invalid @enderror" value="{{ old('name') }}">
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror   
                
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="glass-input @error('email') is-invalid @enderror" value="{{ old('email') }}" >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Пароль -->
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" class="glass-input @error('password') is-invalid @enderror" >
                 @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <!-- Подтверждение пароля -->
            <div class="form-group">
                <label for="password_confirmation">Подтверждение пароля</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="glass-input">
            </div>
            <!-- Client ID -->
            <div class="form-group">
                <label for="client_id">Client ID (Ozon)</label>
                <input type="text" id="client_id" name="client_id" class="glass-input @error('client_id') is-invalid @enderror" value="{{ old('client_id') }}" >
                 @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- API Key -->
            <div class="form-group">
                <label for="api_key">API Key (Ozon)</label>
                <input type="text" id="api_key" name="api_key" class="glass-input @error('api_key') is-invalid @enderror" value="{{ old('api_key') }}" >
                 @error('api_key')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Кнопка -->
            <button type="submit" class="glass-button">Зарегистрироваться</button>

            <p class="glass-form-footer">
                Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
            </p>
        </form>
    </div>
</div>
@endsection
