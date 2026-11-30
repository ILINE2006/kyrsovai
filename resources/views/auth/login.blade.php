@extends('layouts.app')

@section('title', 'Вход')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_login.css') }}">
    <style>
        .error-text { color: #ff4d4d; font-size: 13px; margin-top: 5px; text-align: center; }
    </style>
@endsection

@section('content')
<div class="login-wrapper"> 
    <div class="login-card"> 
        <h1 class="login-title">Вход</h1> 
        <div class="login-line"></div> 
        
        @error('auth_error') <div class="error-text" style="margin-bottom: 15px;">{{ $message }}</div> @enderror

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group"> 
                <div class="label">Почта</div> 
                <input type="email" name="email" class="input" value="{{ old('email') }}" required> 
            </div> 
            
            <div class="form-group"> 
                <div class="label">Пароль</div> 
                <input type="password" name="password" class="input" required> 
            </div> 
            
            <button type="submit" class="submit-btn">Войти</button> 
        </form>
        
        <div class="bottom-buttons"> 
            <button class="btn-login">Вход</button> 
            <a href="{{ route('register') }}" class="btn-register" style="text-decoration: none; text-align: center; display: inline-block; line-height: 2.5;">Регистрация</a> 
        </div> 
    </div> 
</div> 
@endsection