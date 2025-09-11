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
                        <th>ID товара</th>
                        <th>Offer ID</th>
                        <th>Архивирован</th>
                        <th>Есть FBO стоки</th>
                        <th>Есть FBS стоки</th>
                        <th>Со скидкой</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product['product_id'] ?? 'N/A' }}</td>
                            <td>{{ $product['offer_id'] ?? 'N/A' }}</td>
                            <td>{{ $product['archived'] ? 'Да' : 'Нет' }}</td>
                            <td>{{ $product['has_fbo_stocks'] ? 'Да' : 'Нет' }}</td>
                            <td>{{ $product['has_fbs_stocks'] ? 'Да' : 'Нет' }}</td>
                            <td>{{ $product['is_discounted'] ? 'Да' : 'Нет' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    @if(!empty($lastId))
                        <a href="?last_id={{ $lastId }}&limit={{ $limit }}" class="btn">Вперед →</a>
                    @endif
                </div>
            @else
                <p>Нет данных о товарах OZON</p>
            @endif
        </div>
    </div>
@endsection
