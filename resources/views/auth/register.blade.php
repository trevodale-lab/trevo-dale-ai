<!DOCTYPE html>
<html><head><title>Register - TREVO AI</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
<div class="bg-white p-8 rounded-2xl shadow w-full max-w-sm">
<h1 class="text-2xl font-bold text-center mb-1">Create Account</h1>
<p class="text-gray-500 text-sm text-center mb-6">Join TREVO AI for free</p>
@if($errors->any())<div class="bg-red-100 text-red-600 text-sm p-3 rounded mb-4">{{ $errors->first() }}</div>@endif
<form method="POST" action="/register"><input type="hidden" name="_token" value="{{ csrf_token() }}">
<input name="name" required placeholder="Full Name" class="w-full border rounded-xl px-4 py-3 mb-3 outline-none">
<input name="email" type="email" required placeholder="Email" class="w-full border rounded-xl px-4 py-3 mb-3 outline-none">
<input name="password" type="password" required placeholder="Password" class="w-full border rounded-xl px-4 py-3 mb-4 outline-none">
<button class="w-full bg-violet-600 text-white py-3 rounded-xl font-bold">Create Account</button>
</form>
<p class="text-center text-sm mt-4">Already have an account? <a href="/login" class="text-violet-600 font-bold">Login</a></p>
<a href="/" class="block text-center text-sm text-gray-400 mt-2">Back to Home</a>
</div></body></html>