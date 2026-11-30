@extends('layouts.app')

<!-- Динамический заголовок вкладки браузера -->
@section('title', $game->title)

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_game.css') }}">
@endsection

@section('content')
<div class="page"> 
    <!-- Главный контейнер --> 
    <div class="game-card"> 
        <!-- Верхнее большое фото (Фон) --> 
        <img class="cover" src="{{ asset('img/' . ($game->banner_image ?: $game->cover_image)) }}" alt="{{ $game->title }}">
        <div class="poster"> 
            <img src="{{ asset('img/' . $game->cover_image) }}" alt="{{ $game->title }}"> 
        </div>

        <!-- Контент --> 
        <div class="content"> 
            <!-- Левая колонка --> 
            <div class="left"> 
                <!-- Звёзды: динамический рейтинг (целое число) --> 
                @php
                $avgRating = $game->reviews->count() > 0 ? (int) round($game->reviews->avg('rating')) : 5;
                @endphp
                <div class="stars"> 
                @for($i = 1; $i <= 5; $i++)
                    <img src="{{ asset($i <= $avgRating ? 'img/starYellow.png' : 'img/starWhite.png') }}" 
                    class="{{ $i <= $avgRating ? '' : 'star-inactive' }}" 
                        alt="star">
                    @endfor
                </div> 
                
                <div class="title-row">
                    <h1>{{ $game->title }}</h1>

                    <form action="{{ route('favorite.toggle', $game->UniqueID) }}" method="POST" class="favorite-form">
                        @csrf
                        <input type="checkbox"
                               id="heartToggle"
                               class="heart-checkbox"
                               onchange="this.form.submit()"
                               {{ $isFavorite ? 'checked' : '' }}>
                        <label for="heartToggle" class="title-icon"></label>
                    </form>
                </div> 
                
                <!-- Жанры --> 
                <div class="genres"> 
                    <div class="genre">Шутер</div> 
                    <div class="genre">Экшен</div> 
                </div> 
                
                <!-- Информация --> 
                <div class="info"> 
                    <h1>Описание</h1> 
                    <p>{{ $game->description ?? 'Описание для этой игры пока не добавлено.' }}</p> 
                    
                    <h2>Разработчик:</h2> 
                    <ul> 
                        <li><strong>{{ $game->developer ?? 'Неизвестный разработчик' }}</strong></li> 
                    </ul> 
                    
                    <h2>Издатель:</h2> 
                    <ul> 
                        <li>{{ $game->publisher ?? 'Неизвестный издатель' }}</li> 
                    </ul> 
                    
                    <h2>Дата выхода:</h2> 
                    <ul> 
                        <li>{{ $game->release_date ?? 'Дата не указана' }}</li> 
                    </ul> 
                </div> 
            </div> 
            
            <!-- Вертикальная линия --> 
            <div class="divider"></div> 
            
            <!-- Правая колонка --> 
            <div class="right"> 
                <h1>Галерея</h1> 
                <div class="gallery"> 
                    @forelse($game->gallery as $photo)
                        <img src="{{ asset('img/' . $photo->image_url) }}" alt="Скриншот игры">
                    @empty
                        <p style="color: white; padding: 20px;">Скриншоты пока не добавлены.</p>
                    @endforelse
                </div>
            </div> 
        </div> 

        <!-- Твоя форма добавления отзыва --> 
        <form action="{{ route('review.store', $game->UniqueID) }}" method="POST" class="review-form"> 
            @csrf
            <!-- Скрытое поле для передачи выбранного рейтинга -->
            <input type="hidden" name="rating" id="review-rating-value" value="5">

            <input type="text"
                   class="review-input name-input"
                   placeholder="Имя"
                   value="{{ Auth::check() ? Auth::user()->name : '' }}"
                   {{ Auth::check() ? 'readonly' : 'required' }}> 

            <textarea name="comment_text"
                      class="review-input comment-input"
                      placeholder="Комментарий..."
                      required></textarea> 

            <div class="review-stars" id="review-star-picker"> 
                <img src="{{ asset('img/starWhite.png') }}" data-score="1" style="cursor: pointer;" alt="1"> 
                <img src="{{ asset('img/starWhite.png') }}" data-score="2" style="cursor: pointer;" alt="2"> 
                <img src="{{ asset('img/starWhite.png') }}" data-score="3" style="cursor: pointer;" alt="3"> 
                <img src="{{ asset('img/starWhite.png') }}" data-score="4" style="cursor: pointer;" alt="4"> 
                <img src="{{ asset('img/starWhite.png') }}" data-score="5" style="cursor: pointer;" alt="5"> 
            </div> 

            <button type="submit" class="review-submit"> 
                Отправить 
            </button> 
        </form> 

        <!-- Линейный список комментариев под формой -->
        <div class="comments-block">
            <h2 class="comments-title">Комментарии ({{ $game->reviews->count() }})</h2>

            <div class="comments-list">
                @forelse($game->reviews as $review)
                    <div class="comment-item">
                        <div class="comment-header">
                            <span class="comment-user">{{ $review->user->name ?? 'Пользователь' }}</span>
                            <div class="comment-stars">
                            @for($s = 1; $s <= 5; $s++)
                            <img src="{{ asset($s <= $review->rating ? 'img/starYellow.png' : 'img/starWhite.png') }}" 
                            class="{{ $s <= $review->rating ? '' : 'star-inactive' }}" 
                            alt="rating">
                                @endfor
                            </div>
                            <span class="comment-date">{{ $review->created_at ? date('d.m.Y H:i', strtotime($review->created_at)) : '' }}</span>
                        </div>
                        <div class="comment-text">
                            {{ $review->comment_text }}
                        </div>
                    </div>
                @empty
                    <p class="comments-empty">Комментариев пока нет. Будьте первым!</p>
                @endforelse
            </div>
        </div>
    </div> 
</div> 
@endsection
@section('scripts')
    <script src="{{ asset('js/rating.js') }}"></script>
@endsection
