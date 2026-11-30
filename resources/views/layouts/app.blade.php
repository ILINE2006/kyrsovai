<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GamePlay</title>
    @yield('styles')
</head>
<body>
    <div class="website-container">
        <header class="header">
            <div class="left-section">
                <div class="logo-container">
                    <div class="logo">
                        <img src="{{ asset('img/logo.png') }}" alt="Логотип">
                    </div>
                </div>
                <nav class="nav-links">
                    <a href="/" class="nav-link">Новое</a>
                    <a href="/#section-two" class="nav-link">Новости</a>
                    <a href="/calendar" class="nav-link">Календарь игр</a>
                </nav>
            </div>
            <div class="right-section">
            <div class="search-container" style="position: relative;"> 
                <input type="text" id="live-search-input" class="search-input" placeholder="Поиск игр..." autocomplete="off"> 
                <div class="search-icon"> 
                    <img src="{{ asset('img/search-icon.png') }}" alt="Поиск"> 
                        </div> 
                            <div id="search-dropdown" style="display: none; position: absolute; top: 60px; left: 0; width: 100%; background: #16202D; border-radius: 10px; z-index: 1000; box-shadow: 0 5px 15px rgba(0,0,0,0.5); overflow: hidden;">
                        </div>
                    </div>
                    <div class="user-icon">
                        @auth
                            <a href="{{ url('/profile') }}">
                                <img src="{{ asset('img/profile-icon.png') }}" alt="Профиль">
                            </a>
                        @else
                            <a href="{{ route('register') }}">
                                <img src="{{ asset('img/profile-icon.png') }}" alt="Регистрация">
                            </a>
                        @endauth
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <div class="footer-block">
    <div class="footer-logo">
        <a href="/">
            <img src="{{ asset('img/logo.png') }}" alt="GamePlay">
        </a>
    </div>
    <div class="footer-social-icons">
        <a href="https://t.me/" target="_blank" rel="noopener noreferrer">
            <img src="{{ asset('img/telegram.png') }}" alt="Telegram">
        </a>
        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer">
            <img src="{{ asset('img/youtube.png') }}" alt="YouTube">
        </a>
        <a href="https://vk.com/" target="_blank" rel="noopener noreferrer">
            <img src="{{ asset('img/vk.png') }}" alt="VK">
        </a>
    </div>
    <div class="footer-social-text">
        <a href="https://t.me/" target="_blank" rel="noopener noreferrer">Telegram</a>
        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer">YouTube</a>
        <a href="https://vk.com/" target="_blank" rel="noopener noreferrer">VK</a>
    </div>
    <div class="footer-line"></div>
    <div class="footer-links">
        <a href="/support">Обратная связь</a>
        <a href="/calendar">Календарь игр</a>
        <a href="/#section-one">Новое</a>
    </div>
    
</div>
<div class="copyright">
            © 2025 GamePlay. Все права защищены. Никакая часть данного веб-сайта или его<br> содержимого
            не может быть воспроизведена без разрешения владельца авторских прав.
        </div>
    </div>
    <script src="{{ asset('js/search.js') }}"></script>
    @yield('scripts')
</body>
</html>