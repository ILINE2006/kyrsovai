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
            $genreId = $request->genre;
            $query->where(function ($q) use ($genreId) {
                $q->whereJsonContains('genres', (string) $genreId)
                    ->orWhereJsonContains('genres', (int) $genreId);
            });
        }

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
            default:
                $query->orderBy('UniqueID', 'desc');
                break;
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