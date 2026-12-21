<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Chat;
class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);
        $msg = $request->message;
        try {
            $key = env('GEMINI_API_KEY');
            $res = Http::timeout(60)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $key, ['contents' => [['parts' => [['text' => "You are TREVO AI. User: " . $msg]]]]]);
            if (!$res->successful()) { return response()->json(['reply' => 'GEMINI ERROR: ' . $res->body()]); }
            $reply = $res->json('candidates.0.content.parts.0.text') ?? 'No reply';
            if (Auth::check()) { Chat::create(['user_id' => Auth::id(), 'message' => $msg, 'reply' => $reply]); }
            return response()->json(['reply' => $reply]);
        } catch (\Exception $e) { return response()->json(['reply' => 'REAL ERROR: ' . $e->getMessage()]); }
    }
    public function history()
    {
        if (!Auth::check()) return response()->json([]);
        return response()->json(Chat::where('user_id', Auth::id())->latest()->take(20)->get());
    }
    public function destroy($id)
    {
        if (Auth::check()) { Chat::where('id', $id)->where('user_id', Auth::id())->delete(); }
        return response()->json(['ok' => true]);
    }
}