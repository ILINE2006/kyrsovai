<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Показ формы регистрации
    public function showRegisterForm()
    {
        return view('auth.register'); // Мы создадим этот шаблон на следующем шаге
    }

    // Обработка данных из формы
    public function register(Request $request)
    {
        // 1. Валидация (проверка) данных
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|', // confirmed требует повтора пароля
        ], [
            // Переводим ошибки на русский
            'name.required' => 'Поле "Имя" обязательно для заполнения.',
            'email.required' => 'Поле "Email" обязательно.',
            'email.unique' => 'Пользователь с таким Email уже существует.',
            'password.required' => 'Поле "Пароль" обязательно.',
            'password.min' => 'Пароль должен быть не менее 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        // 2. Создание пользователя в БД
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Хешируем пароль для безопасности
        ]);

        // 3. Автоматическая авторизация сразу после регистрации
        Auth::login($user);

        // 4. Перенаправление на главную страницу (как мы рисовали в диаграмме)
        return redirect('/')->with('success', 'Вы успешно зарегистрировались!');
    }

    // Показ формы входа
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Обработка авторизации
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'С возвращением!');
        }

        return back()->withErrors([
            'auth_error' => 'Неверный email или пароль.',
        ])->onlyInput('email');
    }

    // Выход из аккаунта
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Вы успешно вышли.');
    }
}