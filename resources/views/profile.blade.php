@extends('layouts.app')

@section('title', 'Профиль')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_profile.css') }}">
@endsection

@section('content')
<div class="profile-wrapper">
    <div class="profile-card">
        
        <h1 class="profile-login">{{ $user->name }}</h1>
        
        <div class="profile-line"></div>
        
        <h2 class="profile-favorites-title">Избранное</h2>

        @if($favoriteGames->isEmpty())
            <p class="favorites-empty">Вы пока не добавили ни одной игры в избранное.</p>
        @else
            <div class="favorites-grid">
                @foreach($favoriteGames as $game)
                    <div class="favorite-card">
                        <a href="{{ url('/game/' . $game->UniqueID) }}" class="favorite-card-link">
                            <div class="favorite-image-container">
                                <div class="favorite-image">
                                    <img src="{{ asset('img/' . $game->cover_image) }}" alt="{{ $game->title }}">
                                </div>
                            </div>
                            <div class="favorite-footer">
                                <div class="favorite-title">{{ $game->title }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="profile-actions">
            @if($user->role === 'admin')
                <a href="{{ route('admin.index') }}" class="profile-btn admin-btn">Админ-панель</a>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="profile-btn logout-btn">Выйти</button>
            </form>
        </div>

    </div>
</div>
@endsection