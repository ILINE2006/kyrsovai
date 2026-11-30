@extends('layouts.app')

@section('title', 'Обратная связь')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_support.css') }}">
@endsection

@section('content')
<form action="{{ route('support.store') }}" method="POST" class="feedback-wrapper">
    @csrf

    <div class="feedback-title">Обратная связь</div>

    @if(session('success'))
        <div class="feedback-success">{{ session('success') }}</div>
    @endif

    <div class="feedback-label name">Имя</div>
    <input type="text" name="name" class="feedback-input name-input" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required>

    <div class="feedback-label email">Почта</div>
    <input type="email" name="email" class="feedback-input email-input" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required>

    <div class="feedback-label message">Опишите проблему...</div>
    <textarea name="message" class="feedback-textarea" required>{{ old('message') }}</textarea>

    <button type="submit" class="feedback-button">Отправить</button>
</form>
@endsection