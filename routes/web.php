<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Chat;

// HOME
Route::get('/', function () {
    return view('welcome');
});

// LOGIN PAGE
Route::get('/login', function(){ return view('auth.login'); })->name('login');
Route::post('/login', function(Request $r){
    $r->validate(['email'=>'required|email','password'=>'required']);
    if(Auth::attempt($r->only('email','password'))){
        $r->session()->regenerate();
        return redirect('/');
    }
    return back()->with('error','Wrong email or password');
});

// REGISTER PAGE
Route::get('/register', function(){ return view('auth.register'); });
Route::post('/register', function(Request $r){
    $r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6']);
    $user = User::create([
        'name'=>$r->name,'email'=>$r->email,
        'password'=>Hash::make($r->password),
        'is_admin' => User::count() == 0, // wa kwanza = Admin
    ]);
    Auth::login($user);
    return redirect('/');
});

// LOGOUT
Route::post('/logout', function(Request $r){
    Auth::logout(); return redirect('/login');
})->name('logout');

// USERS + DASHBOARD - ADMIN PEKEE
Route::get('/users', function(){
    if(!Auth::check() || !Auth::user()->is_admin){
        return redirect('/')->with('error','Admin only');
    }
    $users = User::latest()->get();
    $totalUsers = User::count();
    $totalChats = Chat::count();
    $todayChats = Chat::whereDate('created_at', today())->count();
    $recentChats = Chat::with('user')->latest()->take(10)->get();
    return view('users.index', compact('users','totalUsers','totalChats','todayChats','recentChats'));
})->middleware('auth')->name('users');

// DELETE USER - ADMIN PEKEE
Route::delete('/users/{id}', function($id){
    if(!Auth::check() || !Auth::user()->is_admin){
        return redirect('/')->with('error','Admin only');
    }
    $user = User::findOrFail($id);
    if($user->id == Auth::id()){
        return back()->with('error','You cannot delete yourself!');
    }
    $user->delete();
    return back()->with('success','User deleted!');
})->middleware('auth')->name('users.destroy');

// DELETE CHAT - Mwenyewe tu
Route::delete('/api/chat/{id}', function($id){
    $chat = Chat::where('id',$id)->where('user_id', Auth::id())->first();
    if($chat) $chat->delete();
    return response()->json(['ok'=>true]);
})->middleware('auth');

// HISTORY - Pata chats zangu
Route::get('/api/history', function(){
    if(!Auth::check()) return response()->json([]);
    return Chat::where('user_id', Auth::id())->latest()->take(20)->get();
})->middleware('auth');

// CHAT + SAVE TO DB
Route::post('/api/chat', function (Request $request) {
    $message = $request->input('message');
    $key = env('GEMINI_API_KEY');
    if (!$key) return response()->json(['reply' => 'ERROR: No API key in .env']);

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
        'x-goog-api-key' => $key,
    ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent', [
        'contents' => [[ 'parts' => [[ 'text' =>
            "You are TREVO AI, built by Trevo Dale from Tanzania. NEVER use **, *, ###. Use plain clean text. NEVER introduce yourself unless user asks who are you. Keep answers short. Answer in same language user uses. User says: " . $message
        ]] ]]
    ]);

    $data = $response->json();
    $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Error: No reply';
    $reply = preg_replace('/#{1,6}\s*/', '', $reply);
    $reply = preg_replace('/\*\*(.*?)\*\*/s', '<b>$1</b>', $reply);
    $reply = preg_replace('/\*(.*?)\*/s', '$1', $reply);

    // SAVE HISTORY
    Chat::create([
        'user_id' => Auth::id(),
        'message' => $message,
        'reply' => strip_tags($reply),
    ]);

    return response()->json(['reply' => $reply]);
});

Route::get('/admin/users', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (!Auth::user()->is_admin) {
        return "You are not admin! Access denied.";
    }

    $users = \App\Models\User::all();
    return view('admin.users', ['users' => $users]);
});