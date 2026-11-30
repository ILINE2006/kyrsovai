<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        // Проверяем, что поля заполнены корректно
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Сохраняем в базу
        Feedback::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'user_id' => Auth::check() ? Auth::id() : null,
            'created_at' => now(),
        ]);

        // Возвращаем обратно с сообщением об успехе
        return back()->with('success', 'Сообщение успешно отправлено!');
    }
}