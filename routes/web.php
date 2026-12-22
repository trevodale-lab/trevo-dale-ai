<?php

use App\Http\Controllers\ChatController;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => redirect()->route('home', ['mode' => 'login']))->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    })->name('login.store');

    Route::get('/register', fn () => redirect()->route('home', ['mode' => 'register']))->name('register');
    Route::post('/register', function (Request $request) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => User::query()->doesntExist(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    })->name('register.store');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/api/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::get('/api/history', [ChatController::class, 'history'])->name('chat.history');
    Route::delete('/api/chat/{chat}', [ChatController::class, 'destroy'])
        ->whereNumber('chat')
        ->name('chat.destroy');

    Route::get('/users', function () {
        abort_unless(Auth::user()->is_admin, 403);

        $users = User::query()->latest()->get();
        $totalUsers = User::query()->count();
        $totalChats = Chat::query()->count();
        $todayChats = Chat::query()->whereDate('created_at', today())->count();
        $recentChats = Chat::query()->with('user')->latest()->take(10)->get();

        return view('users.index', compact('users', 'totalUsers', 'totalChats', 'todayChats', 'recentChats'));
    })->name('users');

    Route::delete('/users/{user}', function (User $user) {
        abort_unless(Auth::user()->is_admin, 403);

        if ($user->is(Auth::user())) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    })->name('users.destroy');

    Route::get('/admin/users', function () {
        abort_unless(Auth::user()->is_admin, 403);

        return view('admin.users', ['users' => User::query()->get()]);
    })->name('admin.users');
});
