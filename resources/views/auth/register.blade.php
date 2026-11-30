@extends('layouts.app')

@section('title', 'Регистрация')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_register.css') }}">
    <style>
        .error-text { color: #ff4d4d; font-size: 13px; margin-top: 5px; }
    </style>
@endsection

@section('content')
<div class="login-wrapper"> 
    <div class="login-card"> 
        <h1 class="login-title">Регистрация</h1> 
        <div class="login-line"></div> 
        
        
        <form action="{{ route('register.process') }}" method="POST">
            @csrf 

            <div class="form-group"> 
                <div class="label">Имя</div> 
                <input type="text" name="name" class="input" value="{{ old('name') }}" required> 
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div> 
            
            <div class="form-group"> 
                <div class="label">Почта</div> 
                <input type="email" name="email" class="input" value="{{ old('email') }}" required> 
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div> 
            
            <div class="form-group"> 
                <div class="label">Пароль</div> 
                <input type="password" name="password" class="input" required> 
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div> 
            
            <button type="submit" class="submit-btn">Создать профиль</button> 
        </form>
        
        <div class="bottom-buttons"> 
            <a href="{{ route('login') }}" class="btn-login" style="text-decoration: none; text-align: center; display: inline-block; line-height: 2.5;">Вход</a> 
            <button class="btn-register">Регистрация</button> 
        </div> 
    </div> 
</div> 
@endsection