@extends('layouts.app')
@section('title', 'Календарь')
@section('styles')
    <link rel="stylesheet" href="{{ asset('calendar.css') }}">
@endsection
@section('content')
<h2 class="calendar-title">Календарь игр</h2>

<div class="months-container">
    <a href="/calendar/winter" class="block">Зима</a>
    <a href="/calendar/spring" class="block">Весна</a>
    <a href="/calendar/summer" class="block">Лето</a>
    <a href="/calendar/autumn" class="block">Осень</a>
    <a href="/calendar" class="block">Все</a>
</div>

<!-- Карточки игр -->
<div class="cards-container">
    @forelse($games as $game)
        <a href="{{ url('/game/' . $game->UniqueID) }}" class="card">
            <img src="{{ asset('img/' . $game->cover_image) }}" alt="{{ $game->title }}" class="card-image">
            <div class="card-title">{{ $game->title }}</div>
        </a>
    @empty
        <p class="calendar-empty">В этом сезоне игр пока нет.</p>
    @endforelse
</div>
@endsection