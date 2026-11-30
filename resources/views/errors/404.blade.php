
@extends('layouts.app')

@section('title', 'Страница не найдена')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style_error.css') }}">
@endsection

@section('content')
<div class="error-container"> 
            <img src="/img/baner1.png" alt="" class="error-one"> 
            <img src="/img/404.png" alt="" class="error-two"> 
        </div>  
@endsection