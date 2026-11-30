<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель GamePlay</title>
    <link rel="stylesheet" href="{{ asset('style_admin.css') }}">
</head>
<body>

<div class="website-container">
    <div class="admin-card">
        
        <div class="admin-header">
            <h1 class="admin-title">Управление каталогом</h1>
        </div>
        <div class="admin-line"></div>

        <!-- Кнопка теперь здесь, сразу под линией -->
        <div class="admin-top-actions">

    <a href="{{ route('admin.feedback') }}" class="btn-main">Обратная связь</a>
    <a href="{{ route('admin.create') }}" class="btn-main">Добавить игру</a>

        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Разработчик</th>
                    <th>В карусели?</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($games as $game)
                <tr>
                    <td>{{ $game->UniqueID }}</td>
                    <td>{{ $game->title }}</td>
                    <td>{{ $game->developer ?? 'Не указан' }}</td>
                    <td>{{ $game->is_carousel == 1 ? 'Да' : 'Нет' }}</td>
                    <td>
                        <div class="action-buttons">
                      
                      <form action="{{ route('admin.destroy', $game->UniqueID) }}" method="POST"
      onsubmit="return confirm('Вы действительно хотите удалить эту игру?');">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn-delete">Удалить</button>
</form>
                    </div>
                  </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Внизу осталась только ссылка возврата -->
        <div class="admin-footer-actions">
            <a href="{{ url('/') }}" class="back-link"> На сайт</a>
        </div>

    </div>
</div>

</body>
</html>