<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;
use App\Models\Feedback;
use Illuminate\Support\Facades\File;


class AdminController extends Controller
{
    public function index()
    {


      // Твой старый код проверки...
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(404);
        }
    
        $games = Game::all();
        return view('admin.index', ['games' => $games]);
    }
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'cover_image' => 'required|image|max:4096',
            'banner_image' => 'nullable|image|max:4096',
            'calendar_season' => 'nullable|in:winter,spring,summer,autumn',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|max:4096',
        ]);

        // Сохраняем обложку в public/img/
        $coverFile = $request->file('cover_image');
        $coverName = time() . '_cover_' . $coverFile->getClientOriginalName();
        $coverFile->move(public_path('img'), $coverName);

        // Сохраняем баннер (если загружен)
        $bannerName = null;
        if ($request->hasFile('banner_image')) {
            $bannerFile = $request->file('banner_image');
            $bannerName = time() . '_banner_' . $bannerFile->getClientOriginalName();
            $bannerFile->move(public_path('img'), $bannerName);
        }

        $game = Game::create([
            'title' => $request->title,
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
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(404);
        }

        return view('admin.create');
    }

    public function feedback()
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(404);
    }

    // Сначала показываем самые свежие сообщения
    $feedbacks = Feedback::orderBy('UniqueID', 'desc')->get();

    return view('admin.feedback', compact('feedbacks'));
}
public function destroy($id)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(404);
    }

    $game = Game::findOrFail($id);

    // Удаляем обложку
    if ($game->cover_image && File::exists(public_path('img/' . $game->cover_image))) {
        File::delete(public_path('img/' . $game->cover_image));
    }

    // Удаляем баннер
    if ($game->banner_image && File::exists(public_path('img/' . $game->banner_image))) {
        File::delete(public_path('img/' . $game->banner_image));
    }

    // Удаляем файлы галереи
    foreach ($game->gallery as $photo) {
        if ($photo->image_url && File::exists(public_path('img/' . $photo->image_url))) {
            File::delete(public_path('img/' . $photo->image_url));
        }
    }
    // Удаляем записи галереи из БД разом по game_id
    $game->gallery()->delete();

    // Удаляем связи с жанрами и из избранного у пользователей
    $game->genres()->detach();
    DB::table('favorites')->where('game_id', $game->UniqueID)->delete();

    // Удаляем саму игру
    $game->delete();

    return redirect()->route('admin.index');
}
}