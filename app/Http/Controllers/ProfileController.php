<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $favoriteGames = $user->favorites;

        return view('profile', compact('user', 'favoriteGames'));
    }

    public function toggleFavorite($id)
    {
        Auth::user()->favorites()->toggle($id);

        return back();
    }
}