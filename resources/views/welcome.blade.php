<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TREVO AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900">
@guest
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-100">
        <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-xl font-bold text-white">T</span>
                <span>
                    <span class="block text-lg font-extrabold leading-tight">TREVO AI</span>
                    <span class="text-xs text-slate-500">Your AI assistant</span>
                </span>
            </a>
            <a href="{{ route('home', ['mode' => 'login']) }}" data-auth-mode="login" class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold hover:bg-slate-50">Sign in</a>
        </header>

        <main class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-10 lg:grid-cols-2 lg:py-20">
            <section class="max-w-xl">
                <p class="mb-4 inline-flex rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800">Built for learning, work, and creativity</p>
                <h1 class="text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">A helpful assistant, all in one place.</h1>
                <p class="mt-5 max-w-lg text-lg leading-relaxed text-slate-600">Ask questions, explore ideas, and keep your conversations saved to your account.</p>
                <div class="mt-8 flex flex-wrap gap-3 text-sm text-slate-600">
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">AI chat powered by Gemini</span>
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">Private conversation history</span>
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">One account, one home</span>
                </div>
            </section>

            <section class="mx-auto w-full max-w-md rounded-3xl border border-slate-100 bg-white p-6 shadow-xl shadow-blue-900/5 sm:p-8">
                <div class="mb-6 grid grid-cols-2 rounded-xl bg-slate-100 p-1">
                    <button type="button" data-auth-mode="login" class="auth-tab rounded-lg px-4 py-2.5 text-sm font-semibold">Sign in</button>
                    <button type="button" data-auth-mode="register" class="auth-tab rounded-lg px-4 py-2.5 text-sm font-semibold">Create account</button>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <form id="loginForm" method="POST" action="{{ route('login.store') }}" class="auth-form space-y-4">
                    @csrf
                    <div>
                        <h2 class="text-xl font-bold">Welcome back</h2>
                        <p class="mt-1 text-sm text-slate-500">Sign in to continue your conversations.</p>
                    </div>
                    <label class="block text-sm font-medium text-slate-700">Email
                        <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">Password
                        <input name="password" type="password" required autocomplete="current-password" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold text-white hover:bg-blue-700">Sign in</button>
                </form>

                <form id="registerForm" method="POST" action="{{ route('register.store') }}" class="auth-form hidden space-y-4">
                    @csrf
                    <div>
                        <h2 class="text-xl font-bold">Create your account</h2>
                        <p class="mt-1 text-sm text-slate-500">Your chats will be saved to your account.</p>
                    </div>
                    <label class="block text-sm font-medium text-slate-700">Name
                        <input name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">Email
                        <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">Password
                        <input name="password" type="password" required minlength="6" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">Confirm password
                        <input name="password_confirmation" type="password" required minlength="6" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold text-white hover:bg-blue-700">Create account</button>
                </form>
                <p class="mt-5 text-center text-xs text-slate-400">By continuing, you agree to use TREVO AI responsibly.</p>
            </section>
        </main>
    </div>
@endguest

@auth
    <div id="chatApp"
         class="flex h-screen overflow-hidden bg-slate-100"
         data-chat-url="{{ route('chat.store') }}"
         data-history-url="{{ route('chat.history') }}"
         data-delete-url="{{ route('chat.destroy', ['chat' => '__ID__']) }}">
        <aside class="hidden w-72 shrink-0 flex-col bg-slate-900 p-5 text-white lg:flex">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-lg font-bold">T</span>
                <span><span class="block font-bold leading-tight">TREVO AI</span><span class="text-xs text-white/50">AI Assistant</span></span>
            </a>
            <button id="newChatButton" type="button" class="mb-6 rounded-xl bg-white/10 px-4 py-3 text-left text-sm hover:bg-white/20">+ New chat</button>
            <label for="searchHistory" class="mb-2 text-xs font-bold tracking-widest text-white/50">RECENT CHATS</label>
            <input id="searchHistory" type="search" placeholder="Search your chats" class="mb-3 rounded-lg bg-white/10 px-3 py-2.5 text-xs text-white outline-none placeholder:text-white/40">
            <div id="historyList" class="flex-1 space-y-1 overflow-y-auto" aria-label="Recent chats"></div>
            <div class="mt-4 border-t border-white/10 pt-4 text-sm">
                <p class="truncate font-semibold">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-white/50">{{ Auth::user()->email }}</p>
                @if (Auth::user()->is_admin)
                    <a href="{{ route('users') }}" class="mt-3 block rounded-full bg-white px-3 py-2 text-center text-xs font-bold text-slate-900">Admin dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="w-full rounded-full bg-red-500/20 py-2 text-xs text-red-200 hover:bg-red-500/30">Sign out</button>
                </form>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b bg-white px-5 py-4 sm:px-8">
                <div>
                    <h1 class="text-lg font-extrabold">TREVO AI</h1>
                    <p class="text-xs font-semibold text-green-700">Your conversations are saved to your account</p>
                </div>
                <button id="mobileNewChatButton" type="button" class="rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 lg:hidden">New chat</button>
            </header>

            @if (session('error'))
                <div role="alert" class="bg-red-100 px-4 py-2 text-center text-sm text-red-700">{{ session('error') }}</div>
            @endif
            <section id="chatBox" class="w-full max-w-4xl flex-1 space-y-5 self-center overflow-y-auto px-4 py-6 sm:px-8 sm:py-10" aria-live="polite">
                <div id="welcomeMsg" class="flex min-h-full flex-col items-center justify-center text-center">
                    <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-blue-600 text-3xl font-bold text-white shadow-lg">T</div>
                    <h2 class="mb-3 text-3xl font-extrabold sm:text-4xl">How can I help today?</h2>
                    <p class="max-w-md leading-relaxed text-slate-500">Ask a question or choose a prompt to get started.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-2">
                        <button type="button" data-prompt="Help me write a CV" class="rounded-full border bg-white px-4 py-2 text-sm hover:bg-slate-50">Help me write a CV</button>
                        <button type="button" data-prompt="Explain photosynthesis simply" class="rounded-full border bg-white px-4 py-2 text-sm hover:bg-slate-50">Explain a topic</button>
                        <button type="button" data-prompt="Give me business ideas in Tanzania" class="rounded-full border bg-white px-4 py-2 text-sm hover:bg-slate-50">Business ideas</button>
                    </div>
                </div>
            </section>

            <div class="border-t bg-white px-4 py-4 sm:px-8">
                <form id="chatForm" class="mx-auto flex max-w-4xl items-center gap-2 rounded-full border-2 border-indigo-200 p-1.5 pl-5 focus-within:border-blue-400">
                    <input id="msgInput" name="message" maxlength="10000" autocomplete="off" required placeholder="Ask TREVO AI anything..." class="min-w-0 flex-1 bg-transparent text-[15px] outline-none">
                    <button id="sendButton" type="submit" class="h-11 w-11 shrink-0 rounded-full bg-blue-600 text-lg text-white hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60" aria-label="Send message">➤</button>
                </form>
                <p id="chatNotice" class="min-h-5 pt-2 text-center text-xs text-slate-500" role="status"></p>
                <p class="text-center text-xs text-slate-400">TREVO AI can make mistakes. Built by Trevo Dale • Tanzania</p>
            </div>
        </main>
    </div>
@endauth

@guest
    <script>
        (() => {
            const forms = {
                login: document.getElementById('loginForm'),
                register: document.getElementById('registerForm'),
            };
            const tabs = document.querySelectorAll('[data-auth-mode]');

            function selectMode(mode, updateUrl) {
                const selected = mode === 'register' ? 'register' : 'login';
                Object.entries(forms).forEach(([key, form]) => form.classList.toggle('hidden', key !== selected));
                tabs.forEach((tab) => {
                    const active = tab.dataset.authMode === selected;
                    tab.classList.toggle('bg-white', active);
                    tab.classList.toggle('text-blue-700', active);
                    tab.classList.toggle('shadow-sm', active);
                });
                if (updateUrl) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('mode', selected);
                    window.history.replaceState({}, '', url);
                }
            }

            tabs.forEach((tab) => tab.addEventListener('click', () => selectMode(tab.dataset.authMode, true)));
            selectMode(new URLSearchParams(window.location.search).get('mode'), false);
        })();
    </script>
@endguest
</body>
</html>
