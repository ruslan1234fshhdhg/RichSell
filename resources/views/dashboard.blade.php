@extends('layouts.app')

@section('content')
    <div class="dashboard">
        <h2>Дашборд Ozon Seller</h2>

        {{--        Основные метрики. продажи, финансы, возвраты тп--}}
        <div class="glass-card">
            <h3>Основные метрики</h3>
            <div class="stats-grid">
                <div class="glass-card">
                    <h3>Количество товаров</h3>
                    <h4>5 шт</h4>
                </div>
                <div class="glass-card">
                    <h3>Доходы</h3>
                    <h4>300 000</h4>
                </div>
                <div class="glass-card">
                    <h3></h3>
                    <h4></h4>
                </div>
            </div>
        </div>
        {{--        Основные метрики. продажи, финансы, возвраты тп--}}

        <div class="stats-grid">
            <div class="glass-card">
                <h3>Товары</h3>
                <p>Общее количество товаров</p>
                <a href="{{ route('products') }}" class="btn">Посмотреть</a>
            </div>

            <div class="glass-card">
                <h3>Отказы</h3>
                <p>Аналитика возвратов</p>
                <a href="{{ route('returns') }}" class="btn">Посмотреть</a>
            </div>

            <div class="glass-card">
                <h3>Финансы</h3>
                <p>Финансовые отчеты</p>
                <a href="{{ route('finances') }}" class="btn">Посмотреть</a>
            </div>
        </div>
    </div>

    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stats-grid .glass-card {
            text-align: center;
        }

        .stats-grid h3 {
            margin-top: 0;
            color: #fff;
            font-size: 1.5rem;
        }

        .stats-grid p {
            color: rgba(255, 255, 255, 0.8);
            margin: 1rem 0;
        }
    </style>
@endsection
