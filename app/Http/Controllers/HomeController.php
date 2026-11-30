<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $carouselGames = Game::where('is_carousel', 1)->get();

        $query = Game::query()->withAvg('reviews', 'rating');

        if ($request->filled('genre') && $request->genre !== 'all') {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.UniqueID', $request->genre);
            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'new':
                    $query->orderBy('release_date', 'desc');
                    break;
                case 'old':
                    $query->orderBy('release_date', 'asc');
                    break;
                case 'title_asc':
                    $query->orderBy('title', 'asc');
                    break;
                case 'title_desc':
                    $query->orderBy('title', 'desc');
                    break;
            }
        } else {
            $query->orderBy('UniqueID', 'desc');
        }

        $games = $query->get();
        $genres = Genre::all();
        $newGames = Game::withAvg('reviews', 'rating')
            ->where('is_new', 1)
            ->orderBy('UniqueID', 'desc')
            ->get();

        return view('home', compact('carouselGames', 'newGames', 'games', 'genres'));
    }
}