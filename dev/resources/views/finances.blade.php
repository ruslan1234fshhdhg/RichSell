@extends('layouts.app')

@section('content')
    <div class="finances">
        <h2>Финансовые операции</h2>

        <div class="glass-card">
            <h3>Список операций</h3>

            @if(!empty($transactions))
                <table class="table">
                    <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Тип операции</th>
                        <th>Сумма</th>
                        <th>Валюта</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction['operation_date'] }}</td>
                            <td>{{ $transaction['operation_type'] }}</td>
                            <td>{{ number_format($transaction['amount'], 2) }}</td>
                            <td>{{ $transaction['currency'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    @if($page > 1)
                        <a href="?page={{ $page - 1 }}&limit={{ $limit }}" class="btn">← Назад</a>
                    @endif

                    @if(count($transactions) == $limit)
                        <a href="?page={{ $page + 1 }}&limit={{ $limit }}" class="btn">Вперед →</a>
                    @endif
                </div>
            @else
                <p>Нет данных о финансовых операциях</p>
            @endif
        </div>
    </div>
@endsection
