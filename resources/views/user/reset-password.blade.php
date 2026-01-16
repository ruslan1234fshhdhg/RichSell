@extends('layouts.app')

@section('content')
<div class="glass-form-container">
    <div class="glass-form">
        <h2 class="glass-form-title">Сброс пароля</h2>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{$token}}">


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


            <!-- Кнопка -->
            <button type="submit" class="glass-button">Сбросить пароль</button>


        </form>
    </div>
</div>
@endsection
