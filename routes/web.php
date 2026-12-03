<?php

use Illuminate\Support\Facades\Route;
use App\Models\Game;
use App\Models\Review;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;

// Профиль
Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('profile');

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Календарь игр
Route::get('/calendar', function (Illuminate\Http\Request $request) {
    $season = $request->query('season', 'all');

    $query = Game::whereNotNull('calendar_season');

    if (in_array($season, ['winter', 'spring', 'summer', 'autumn'])) {
        $query->where('calendar_season', $season);
    }

    $games = $query->orderBy('UniqueID', 'desc')->get();

    return view('calendar', compact('games', 'season'));
});

// Регистрация и вход
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:60,1') 
    ->name('login.process');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Страница отдельной игры
Route::get('/game/{id}', function ($id) {
    $game = App\Models\Game::where('UniqueID', $id)->first();

    if (!$game) {
        abort(404);
    }

    $isFavorite = false;
    if (Auth::check()) {
        $isFavorite = Auth::user()
            ->favorites()
            ->where('games.UniqueID', $game->UniqueID)
            ->exists();
    }

    return view('game', [
        'game' => $game,
        'isFavorite' => $isFavorite
    ]);
});

// Избранное (добавить / убрать)
Route::post('/favorite/{id}', [ProfileController::class, 'toggleFavorite'])
    ->middleware('auth')
    ->name('favorite.toggle');

// Комментарии к игре (сохранение)
Route::post('/game/{id}/review', function (Illuminate\Http\Request $request, $id) {
    $request->validate([
        'comment_text' => 'required|string|max:1000',
        'rating' => 'nullable|integer|min:1|max:5',
    ], [
        'comment_text.required' => 'Ошибка: напишите текст комментария!',
        'comment_text.max' => 'Ошибка: вы ввели больше 1000 символов! Сократите комментарий до 1000 символов.',
    ]);

    Review::create([
        'game_id' => $id,
        'user_id' => Auth::user()->UniqueID,
        'comment_text' => $request->comment_text,
        'rating' => $request->rating ?? 5, // Сохраняем оценку из формы
    ]);

    return back();
})->middleware('auth')->name('review.store');

// Помощь / Обратная связь
Route::get('/support', function () {
    return view('support');
});
Route::post('/support', [FeedbackController::class, 'store'])->name('support.store');

// Живой поиск
Route::get('/search-live', function (Illuminate\Http\Request $request) {
    $query = $request->input('query');
    
    if (!$query) {
        return response()->json([]); 
    }
    
    $games = App\Models\Game::where('title', 'LIKE', '%' . $query . '%')->limit(5)->get();
    
    return response()->json($games);
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/create', [AdminController::class, 'create'])->name('create');
        Route::post('/store', [AdminController::class, 'store'])->name('store');
        Route::get('/feedback', [AdminController::class, 'feedback'])->name('feedback');
        Route::delete('/games/{id}', [AdminController::class, 'destroy'])->name('destroy');
    });