<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обратная связь — Админ-панель</title>
    <link rel="stylesheet" href="{{ asset('style_admin.css') }}">
</head>
<body>

<div class="website-container">
    <div class="admin-card">
        
        <div class="admin-header">
            <h1 class="admin-title">Обратная связь</h1>
        </div>
        <div class="admin-line"></div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Отправитель</th>
                    <th>Сообщение</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedbacks as $item)
                <tr>
                    <td>{{ $item->UniqueID }}</td>
                    <td>
                        {{ $item->name }}<br>
                        <span class="feedback-email">{{ $item->email }}</span>
                    </td>
                    <td class="feedback-message">{{ $item->message }}</td>
                    <td>{{ $item->created_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Сообщений пока нет.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="admin-footer-actions">
            <a href="{{ route('admin.index') }}" class="back-link"> Назад</a>
        </div>

    </div>
</div>

</body>
</html>