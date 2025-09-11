@extends('layouts.app')

@section('content')
    <div class="finances">
        <h2>Финансовые операции</h2>
{{----}}
        <div class="glass-card">
            <h3>Фильтр операций</h3>
            <form method="GET" action="{{ route('finances') }}" class="filter-form">
                <div class="form-group">
                    <label for="date_from">Дата с:</label>
                    <input type="datetime-local" id="date_from" name="date_from" value="{{ $date_from ?? '' }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="date_to">Дата по:</label>
                    <input type="datetime-local" id="date_to" name="date_to" value="{{ $date_to ?? '' }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="limit">Количество на странице:</label>
                    <select id="limit" name="limit" class="form-control">
                        <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                <button type="submit" class="btn">Применить фильтр</button>
            </form>
        </div>

        <div class="glass-card">
            <h3>Список операций</h3>

            <div class="stats-summary">
                <p>Всего операций: <strong>{{ $total_count }}</strong></p>
                <p>Страница: <strong>{{ $page }} из {{ $page_count }}</strong></p>
            </div>

            @if(!empty($transactions))
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID операции</th>
                        <th>Дата</th>
                        <th>Тип операции</th>
                        <th>Название операции</th>
                        <th>Сумма</th>
                        <th>Тип транзакции</th>
                        <th>Номер отправления</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction['operation_id'] ?? 'N/A' }}</td>
                            <td>{{ $transaction['operation_date'] ?? 'N/A' }}</td>
                            <td>{{ $transaction['operation_type'] ?? 'N/A' }}</td>
                            <td>{{ $transaction['operation_type_name'] ?? 'N/A' }}</td>
                            <td class="{{ isset($transaction['amount']) && $transaction['amount'] < 0 ? 'text-danger' : 'text-success' }}">
                                {{ isset($transaction['amount']) ? number_format($transaction['amount'], 2) : 'N/A' }}
                            </td>
                            <td>{{ $transaction['type'] ?? 'N/A' }}</td>
                            <td>{{ $transaction['posting']['posting_number'] ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    @if($page > 1)
                        <a href="?page={{ $page - 1 }}&limit={{ $limit }}&date_from={{ $date_from }}&date_to={{ $date_to }}" class="btn">← Назад</a>
                    @endif

                    @if($page < $page_count)
                        <a href="?page={{ $page + 1 }}&limit={{ $limit }}&date_from={{ $date_from }}&date_to={{ $date_to }}" class="btn">Вперед →</a>
                    @endif
                </div>
            @else
                <p>Нет данных о финансовых операциях за выбранный период</p>
            @endif
        </div>
    </div>

    <style>
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .stats-summary {
            display: flex;
            gap: 2rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        .text-danger {
            color: #ff4757;
        }

        .text-success {
            color: #2ed573;
        }
    </style>
@endsection
