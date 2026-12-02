<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление игры</title>
    <link rel="stylesheet" href="{{ asset('style_admin.css') }}">
</head>
<body>

<div class="website-container">
    <div class="admin-card">
        
        <div class="admin-header">
            <h1 class="admin-title">Добавление новой игры</h1>
            <a href="{{ route('admin.index') }}" class="btn-main">Назад</a>
        </div>
        <div class="admin-line"></div>

        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <span class="label">Название игры:</span>
                <input type="text" name="title" class="input" required>
            </div>

            <div class="form-group">
                <span class="label">Разработчик:</span>
                <input type="text" name="developer" class="input">
            </div>

            <div class="form-group">
                <span class="label">Издатель:</span>
                <input type="text" name="publisher" class="input">
            </div>

            <div class="form-group">
                <span class="label">Дата выхода:</span>
                <input type="date" name="release_date" class="input">
            </div>

            <div class="form-group">
                <span class="label">Описание:</span>
                <textarea name="description" class="input"></textarea>
            </div>

            <div class="form-group">
                <span class="label">Жанры игры (Обязательно, минимум 1):</span>
                <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;">
                    @forelse($genres as $genre)
                        <label style="display: flex; align-items: center; gap: 8px; color: white; cursor: pointer; background: rgba(255,255,255,0.08); padding: 8px 14px; border-radius: 6px;">
                            <input type="checkbox" name="genres[]" value="{{ $genre->UniqueID }}" class="admin-checkbox">
                            <span>{{ $genre->name }}</span>
                        </label>
                    @empty
                        <span style="color: #aaa;">В базе пока нет жанров. Добавьте их в таблицу genres.</span>
                    @endforelse
                </div>
                @error('genres')
                    <div style="color: #ff6b6b; font-size: 16px; margin-top: 10px; font-weight: bold;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px;">
                <input type="checkbox" name="is_carousel" value="1" style="width: 25px; height: 25px;">
                <span class="label" style="margin: 0;">Показывать в главной карусели</span>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" name="is_new" value="1" class="admin-checkbox">
                <span class="label">Показывать в новинках</span>
            </div>

            <div class="form-group">
                <span class="label">Календарь игр (сезон):</span>
                <select name="calendar_season" class="input">
                    <option value="">Не добавлять в календарь</option>
                    <option value="winter">Зима</option>
                    <option value="spring">Весна</option>
                    <option value="summer">Лето</option>
                    <option value="autumn">Осень</option>
                </select>
            </div>

            <div class="form-group">
                <span class="label">Скриншоты для галереи (до 6 фото):</span>
                <input type="file" name="gallery[]" accept="image/*" multiple class="admin-file-input">
            </div>

            <div class="form-group">
                <span class="label">Обложка для карточки (Обязательно):</span>
                <input type="file" name="cover_image" accept="image/*" style="color: white; font-size: 18px;" required>
            </div>

            <div class="form-group">
                <span class="label">Широкий баннер (Только если в карусели):</span>
                <input type="file" name="banner_image" accept="image/*" style="color: white; font-size: 18px;">
            </div>

            <button type="submit" class="btn-main" style="margin-top: 40px; width: 100%;">Сохранить игру</button>
        </form>
    </div>
</div>

</body>
</html>