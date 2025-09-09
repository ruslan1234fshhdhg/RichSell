@extends('layouts.app')

@section('content')
    <div class="products">
        <h2>Товары Ozon</h2>

        <div class="glass-card">
            <h3>Список товаров</h3>

            @if(!empty($products))
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product['product_id'] }}</td>
                            <td>{{ $product['name'] }}</td>
                            <td>{{ number_format($product['price'] ?? 0, 2) }} ₽</td>
                            <td>{{ $product['status'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    @if($page > 1)
                        <a href="?page={{ $page - 1 }}&limit={{ $limit }}" class="btn">← Назад</a>
                    @endif

                    @if(count($products) == $limit)
                        <a href="?page={{ $page + 1 }}&limit={{ $limit }}" class="btn">Вперед →</a>
                    @endif
                </div>
            @else
                <p>Нет данных о товарах</p>
            @endif
        </div>
    </div>
@endsection
