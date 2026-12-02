<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Feedback;
use Illuminate\Support\Facades\File;
use App\Models\Genre;

class AdminController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('admin.index', ['games' => $games]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'release_date' => 'nullable|date|before_or_equal:9999-12-31|after_or_equal:1000-01-01',
            'cover_image' => 'required|image|max:4096',
            'banner_image' => 'nullable|image|max:4096',
            'calendar_season' => 'nullable|in:winter,spring,summer,autumn',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|max:4096',
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,UniqueID',
        ], [
            'genres.required' => 'Ошибка: выберите хотя бы один жанр для игры!',
            'genres.min' => 'Ошибка: выберите хотя бы один жанр для игры!',
        ]);

        $coverFile = $request->file('cover_image');
        $coverName = time() . '_cover_' . $coverFile->getClientOriginalName();
        $coverFile->move(public_path('img'), $coverName);

        $bannerName = null;
        if ($request->hasFile('banner_image')) {
            $bannerFile = $request->file('banner_image');
            $bannerName = time() . '_banner_' . $bannerFile->getClientOriginalName();
            $bannerFile->move(public_path('img'), $bannerName);
        }

        $game = Game::create([
            'title' => $request->title,
            'genres' => $request->genres,
            'developer' => $request->developer,
            'publisher' => $request->publisher,
            'release_date' => $request->release_date,
            'description' => $request->description,
            'is_carousel' => $request->has('is_carousel') ? 1 : 0,
            'is_new' => $request->has('is_new') ? 1 : 0,
            'calendar_season' => $request->calendar_season ?: null,
            'cover_image' => $coverName,
            'banner_image' => $bannerName,
        ]);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $photo) {
                $photoName = time() . '_gallery_' . $index . '_' . $photo->getClientOriginalName();
                $photo->move(public_path('img'), $photoName);

                $game->gallery()->create([
                    'image_url' => $photoName,
                ]);
            }
        }

        return redirect()->route('admin.index');
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.create', compact('genres'));
    }

    public function feedback()
    {
        $feedbacks = Feedback::orderBy('UniqueID', 'desc')->get();

        return view('admin.feedback', compact('feedbacks'));
    }

    public function destroy($id)
    {
        $game = Game::findOrFail($id);

        if ($game->cover_image && File::exists(public_path('img/' . $game->cover_image))) {
            File::delete(public_path('img/' . $game->cover_image));
        }

        if ($game->banner_image && File::exists(public_path('img/' . $game->banner_image))) {
            File::delete(public_path('img/' . $game->banner_image));
        }

        foreach ($game->gallery as $photo) {
            if ($photo->image_url && File::exists(public_path('img/' . $photo->image_url))) {
                File::delete(public_path('img/' . $photo->image_url));
            }
        }

        $game->gallery()->delete();

        DB::table('favorites')->where('game_id', $game->UniqueID)->delete();

        $game->delete();

        return redirect()->route('admin.index');
    }
}