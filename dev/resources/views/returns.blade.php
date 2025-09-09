@extends('layouts.app')

@section('content')
    <div class="returns">
        <h2>Отказы и возвраты</h2>

        <div class="glass-card">
            <h3>Список возвратов</h3>

            @if(!empty($returns))
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID возврата</th>
                        <th>ID товара</th>
                        <th>Причина</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($returns as $return)
                        <tr>
                            <td>{{ $return['return_id'] }}</td>
                            <td>{{ $return['product_id'] }}</td>
                            <td>{{ $return['reason'] }}</td>
                            <td>{{ $return['status'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    @if($page > 1)
                        <a href="?page={{ $page - 1 }}&limit={{ $limit }}" class="btn">← Назад</a>
                    @endif

                    @if(count($returns) == $limit)
                        <a href="?page={{ $page + 1 }}&limit={{ $limit }}" class="btn">Вперед →</a>
                    @endif
                </div>
            @else
                <p>Нет данных о возвратах</p>
            @endif
        </div>
    </div>
@endsection
