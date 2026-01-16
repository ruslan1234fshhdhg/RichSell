@extends('layouts.app')

@section('content')
<div class="glass-form-container">
    <div class="glass-form">
        <h2 class="glass-form-title">Восстановление пароля</h2>

        <p>Введите свой email для получения ссылки на сброс пароля.</p>
        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="glass-input @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <!-- Кнопка -->
            <button type="submit" class="glass-button">Отправить ссылку</button>

        </form>
    </div>
</div>
@endsection
