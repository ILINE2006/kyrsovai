@extends('layouts.app')
@section('title', 'Главная страница')
@section('styles')
    <link rel="stylesheet" href="{{ asset('style_home.css') }}">
@endsection
@section('content')
    <!-- СЛАЙДЕР -->
    <div class="slider-wrapper" id="top">
        <div class="slider">
            <div class="slides">
                @foreach($carouselGames as $game)
                    <a href="{{ url('/game/' . $game->UniqueID) }}">
                        <img src="{{ asset('img/' . ($game->banner_image ?: $game->cover_image)) }}" alt="{{ $game->title }}">
                    </a>
                @endforeach
            </div>
            <div class="nav-btn prev"><span>&lt;</span></div>
            <div class="nav-btn next"><span>&gt;</span></div>
        </div>
    </div>

    <!-- Заголовок "Новое и трендовое" -->
    <div class="section-title" id="section-one">
        <h2>Новое и трендовое</h2>
    </div>
    
    <!-- ОСНОВНОЙ КОНТЕНТ (КАРТОЧКИ + САЙДБАР) -->
    <div class="content-wrapper">
        <div class="cards-container">
            @foreach($games as $game)
                <div class="game-card">
                    <div class="card-image">
                        <a href="/game/{{ $game->UniqueID }}">
                            <img src="{{ asset('img/' . $game->cover_image) }}" alt="{{ $game->title }}">
                        </a>
                        <div class="game-badge">НОВИНКА</div>
                    </div>
                    <div class="card-content">
                        <a href="/game/{{ $game->UniqueID }}" style="text-decoration: none; color: inherit;">
                            <h3 class="game-title">{{ $game->title }}</h3>
                        </a>
                        <div class="game-meta">
                            <!-- Жанр можно будет тоже выводить динамически, но пока оставим как есть -->
                            <span class="game-tag">Шутер</span>
                            @php
                            $avgRating = !is_null($game->reviews_avg_rating)
                            ? (int) round($game->reviews_avg_rating)
                            : 0;
                            @endphp

                            <div class="game-rating">
                            <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                            <img src="{{ asset($i <= $avgRating ? 'img/starYellow.png' : 'img/starWhite.png') }}"
                            class="{{ $i <= $avgRating ? '' : 'star-inactive' }}"
                            alt="star">
                            @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- САЙДБАР С ОБЗОРАМИ -->
        <div class="right-sidebar">
            <div class="game-reviews">
                <h3 class="reviews-title">Обзоры игр</h3>
                
                <div class="review-game">
                    <div class="review-game-header">
                        <div class="review-game-image">
                            <img src="{{ asset('img/1795524559_cover_Call_logo.png') }}" alt="Call of Duty: Black Ops 7">
                        </div>
                        <div class="review-game-info">
                            <h4 class="review-game-name">Call of Duty: Black Ops 7</h4>
                            <div class="review-game-rating">
                                <div class="stars">
                                    <img src="{{ asset('img/starYellow.png') }}" alt="star">
                                    <img src="{{ asset('img/starYellow.png') }}" alt="star">
                                    <img src="{{ asset('img/starYellow.png') }}" alt="star">
                                    <img src="{{ asset('img/starYellow.png') }}" alt="star">
                                    <img src="{{ asset('img/starYellow.png') }}" alt="star">
                                </div>
                                <p class="rating-value">5</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="reviews-list">
                        <div class="review-item">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    <div class="avatar-placeholder">АП</div>
                                </div>
                                <div class="reviewer-details">
                                    <div class="reviewer-name">Алексей Петров</div>
                                    <div class="review-date">2 дня назад</div>
                                </div>
                            </div>
                            <div class="review-text">
                                Отличная часть! Графика на высшем уровне, сюжет захватывающий. Мультиплеер стал еще лучше.
                            </div>
                        </div>
                        
                        <div class="review-item">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    <div class="avatar-placeholder">МИ</div>
                                </div>
                                <div class="reviewer-details">
                                    <div class="reviewer-name">Мария Иванова</div>
                                    <div class="review-date">5 дней назад</div>
                                </div>
                            </div>
                            <div class="review-text">
                                Ожидала большего. Кампания коротковата, но графика действительно впечатляет.
                            </div>
                        </div>
                        
                        <div class="review-item">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    <div class="avatar-placeholder">ДС</div>
                                </div>
                                <div class="reviewer-details">
                                    <div class="reviewer-name">Дмитрий Соколов</div>
                                    <div class="review-date">1 неделю назад</div>
                                </div>
                            </div>
                            <div class="review-text">
                                Лучшая часть серии! Заметны улучшения в ИИ,<br> графика просто фантастическая.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ПАНЕЛЬ ФИЛЬТРОВ И СОРТИРОВКИ -->
    <form action="{{ url('/') }}" method="GET" class="filters-bar">
        <!-- Динамический список жанров -->
        <select name="genre" class="filter-select filter-genre">
            <option value="all">Все жанры</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->UniqueID }}" 
                    {{ request('genre') == $genre->UniqueID ? 'selected' : '' }}>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>

        <!-- Сортировка -->
        <select name="sort" class="filter-select filter-sort">
            <option value="new" {{ request('sort') == 'new' ? 'selected' : '' }}>Сначала новые</option>
            <option value="old" {{ request('sort') == 'old' ? 'selected' : '' }}>Сначала старые</option>
            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>По алфавиту (А-Я)</option>
            <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>По алфавиту (Я-А)</option>
        </select>
        
        <button type="submit" class="filter-btn">
            Применить
        </button>
    </form>

    <!-- СЕКЦИЯ КАРТОЧЕК (Динамический вывод из базы с учетом фильтров) -->
    <div class="ghost-section">
        <div class="ghost-cards-container">
            @foreach($games as $game)
            <div class="ghost-card">
                <a href="{{ url('/game/' . $game->UniqueID) }}" style="text-decoration: none; color: inherit;">
                    <div class="ghost-image-container">
                        <div class="ghost-image">
                            <img src="{{ asset('img/' . $game->cover_image) }}" alt="{{ $game->title }}">
                        </div>
                    </div>
                    <div class="ghost-footer">
                        <div class="ghost-title">{{ $game->title }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- НОВОСТИ -->
    <div class="news-section" id="section-two">
        <h2 class="news-title">Новости</h2>
    </div>
    <div class="news-wrapper">
        <div class="news-block left">
            <img src="{{ asset('img/gta_news.png') }}" class="news-img" alt="Новость 1">
            <div class="news-text">
            Гонка неофициальных ПК-портов GTA VI набирает обороты: уже 19 из 41 проектов запускают игру, а Belobug обошёл CGBJ
            </div>
        </div>
        <div class="news-block right">
            <div class="news-text">
            Тим Суини поддержал ставку Ubisoft на ИИ, допустив четырёхкратный рост производительности разработчиков            </div>
            <img src="{{ asset('img/cynni_news.jpg') }}" class="news-img" alt="Новость 2">
        </div>
        <div class="news-block left">
            <img src="{{ asset('img/xyang_news.jpg') }}" class="news-img" alt="Новость 3">
            <div class="news-text">
            Дженсен Хуанг возвращается к руководству NVIDIA - инвесторы отреагировали резким ростом акций            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('js/slider.js') }}"></script>
@endsection