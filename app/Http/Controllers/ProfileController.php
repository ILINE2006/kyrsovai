<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // Если пользователь не вошёл — отправляем на страницу входа
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $favoriteGames = $user->favorites;

        return view('profile', compact('user', 'favoriteGames'));
    }
    public function toggleFavorite($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Auth::user()->favorites()->toggle($id);

        return back();
    }
}