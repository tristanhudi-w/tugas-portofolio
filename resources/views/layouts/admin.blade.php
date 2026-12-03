<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Control Panel — Tristan Portfolio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink font-sans antialiased min-h-screen flex flex-col md:flex-row">
    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->unread()->count();
    @endphp

    {{-- Sidebar --}}
    <aside class="w-full md:w-64 bg-navy-deep text-slate-200 shrink-0 flex flex-col">
        <div class="p-5 border-b border-white/10 flex items-center justify-between md:justify-start gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg bg-royal text-white font-extrabold text-sm">
                    THW
                </span>
                <div>
                    <div class="font-extrabold text-base text-white leading-none">Control Panel</div>
                    <div class="text-[10px] font-mono text-sky-accent uppercase tracking-wider mt-0.5">Tristan Portfolio</div>
                </div>
            </a>
        </div>

        <nav class="p-4 flex-1 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Profil &amp; Bio</span>
            </a>
            <a href="{{ route('admin.projects.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.projects.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Proyek</span>
            </a>
            <a href="{{ route('admin.skills.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.skills.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Skills</span>
            </a>
            <a href="{{ route('admin.educations.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.educations.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Pendidikan</span>
            </a>
            <a href="{{ route('admin.experiences.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.experiences.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Pengalaman</span>
            </a>
            <a href="{{ route('admin.messages.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.messages.*') ? 'bg-royal text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>Pesan Masuk</span>
                @if ($unreadMessagesCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ request()->routeIs('admin.messages.*') ? 'bg-white text-royal' : 'bg-royal text-white' }}">
                        {{ $unreadMessagesCount }}
                    </span>
                @endif
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="block w-full text-center px-3 py-2 rounded-lg text-xs font-mono text-sky-accent bg-white/10 hover:bg-white/20 transition-colors">
                Lihat Website Publik &nearr;
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full px-3 py-2 rounded-lg text-xs font-semibold text-rose-100 bg-rose-900/60 hover:bg-rose-900 transition-colors cursor-pointer">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-line px-6 flex items-center justify-between">
            <h1 class="font-extrabold text-lg sm:text-xl text-ink">
                @yield('header', 'Dashboard')
            </h1>
            <div class="text-xs font-mono text-muted">
                Admin: <strong class="text-ink">{{ auth()->user()->name ?? 'Tristan' }}</strong>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6 flex-1">
            @if (session('success'))
                <div class="p-4 rounded-xl border bg-blue-50 border-blue-200 text-royal text-sm font-medium">
                    &#10003; {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl border bg-rose-50 border-rose-200 text-rose-800 space-y-1">
                    <div class="font-semibold text-sm">Terdapat kesalahan input:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
