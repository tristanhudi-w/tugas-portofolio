<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Portofolio resmi {{ $pribadi->nama ?? 'Tristan Hudi Wibisono' }} - Mahasiswa S1 Teknik Informatika Paramadina & Spesialis Jaringan Komputer TKJ." />
    <title>@yield('title', ($pribadi->nama ?? 'Tristan Hudi Wibisono') . ' — Portofolio & Resume IT')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-ink font-sans antialiased flex flex-col min-h-screen">

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-navy/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-3.5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="inline-flex items-center justify-center px-2.5 py-1.5 rounded bg-royal text-white font-extrabold text-xs tracking-wider shadow-sm">
                        THW
                    </span>
                    <div>
                        <span class="block text-white font-bold text-sm sm:text-base leading-tight group-hover:text-sky-accent transition-colors">
                            {{ $pribadi->nama ?? 'Tristan Hudi Wibisono' }}
                        </span>
                        <span class="block text-[11px] text-slate-400 font-normal">
                            Informatics &amp; Network Specialist
                        </span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1.5 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-md transition-colors {{ request()->routeIs('home') ? 'text-white bg-white/10 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Beranda
                    </a>
                    <a href="{{ route('about.index') }}"
                       class="px-3.5 py-2 rounded-md transition-colors {{ request()->routeIs('about.*') ? 'text-white bg-white/10 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Tentang Saya
                    </a>
                    <a href="{{ route('projects.index') }}"
                       class="px-3.5 py-2 rounded-md transition-colors {{ request()->routeIs('projects.*') ? 'text-white bg-white/10 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Pengalaman &amp; Proyek
                    </a>
                    <a href="{{ route('contact.create') }}"
                       class="px-3.5 py-2 rounded-md transition-colors {{ request()->routeIs('contact.*') ? 'text-white bg-white/10 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Kontak
                    </a>
                    <a href="{{ route('admin.login') }}"
                       class="ml-2 px-3.5 py-1.5 rounded-md border border-royal text-white text-xs font-semibold hover:bg-royal transition-colors">
                        Control Panel
                    </a>
                    <a href="{{ route('contact.create') }}"
                       class="ml-1 px-3.5 py-1.5 rounded-md bg-royal hover:bg-royal-hover text-white text-xs font-semibold transition-colors shadow-sm">
                        Kirim Pesan
                    </a>
                </nav>

                <button id="mobile-nav-toggle" type="button" aria-label="Toggle Menu"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-md border border-slate-700 text-slate-200 hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobile-nav-menu" class="hidden lg:hidden pb-4 space-y-1 border-t border-white/10 pt-3">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('home') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Beranda</a>
                <a href="{{ route('about.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('about.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Tentang Saya</a>
                <a href="{{ route('projects.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('projects.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Pengalaman &amp; Proyek</a>
                <a href="{{ route('contact.create') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('contact.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Kontak</a>
                <a href="{{ route('admin.login') }}" class="block px-3 py-2 rounded-md text-sm text-sky-accent font-semibold">Control Panel (/admin)</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-navy-deep text-slate-300 border-t border-white/10 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 justify-between">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded bg-royal text-white font-extrabold text-xs tracking-wider">THW</span>
                        <span class="text-white font-extrabold text-lg">{{ $pribadi->nama ?? 'Tristan Hudi Wibisono' }}</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Mahasiswa S1 Teknik Informatika Universitas Paramadina &amp; Lulusan TKJ SMK Budhi Warman 1. Berkomitmen menghadirkan solusi teknologi jaringan yang handal dan tata kelola proyek yang berorientasi hasil.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        @if (!empty($pribadi->email))
                            <a href="mailto:{{ $pribadi->email }}" class="px-3 py-1.5 rounded border border-white/20 text-xs text-slate-200 hover:bg-white/10 transition-colors">Email</a>
                        @endif
                        @if (!empty($pribadi->telepon))
                            <a href="tel:{{ preg_replace('/[^0-9]/', '', $pribadi->telepon) }}" class="px-3 py-1.5 rounded border border-white/20 text-xs text-slate-200 hover:bg-white/10 transition-colors">Telepon</a>
                        @endif
                        @if (!empty($pribadi->whatsapp_url))
                            <a href="{{ $pribadi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded border border-emerald-500/40 text-xs text-emerald-300 hover:bg-emerald-500/10 transition-colors">WhatsApp</a>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Navigasi Halaman</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">&rsaquo; Beranda Utama</a></li>
                        <li><a href="{{ route('about.index') }}" class="hover:text-white transition-colors">&rsaquo; Tentang Saya</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-white transition-colors">&rsaquo; Arsip &amp; Proyek</a></li>
                        <li><a href="{{ route('contact.create') }}" class="hover:text-white transition-colors">&rsaquo; Halaman Kontak</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Kontak Resmi</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><span class="text-sky-accent font-mono text-xs mr-2">LOC</span> {{ $pribadi->domisili ?? 'Jakarta, Indonesia' }}</li>
                        <li><span class="text-sky-accent font-mono text-xs mr-2">TEL</span> {{ $pribadi->telepon ?? '8999-031-789' }}</li>
                        <li><span class="text-sky-accent font-mono text-xs mr-2">EML</span> {{ $pribadi->email ?? 'tristan.wibi@gmail.com' }}</li>
                        <li><span class="text-sky-accent font-mono text-xs mr-2">EDU</span> Universitas Paramadina</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-400">
                <div>{{ $pribadi->copyright_text ?? '© 2026 Tristan Hudi Wibisono. Seluruh hak cipta dilindungi.' }}</div>
                <div>Laravel 13 &bull; Tailwind CSS v4 &bull; Database Terintegrasi</div>
            </div>
        </div>
    </footer>

    <a href="#" id="back-to-top" aria-label="Kembali ke atas"
       class="fixed bottom-6 right-6 w-11 h-11 rounded-full bg-royal hover:bg-royal-hover text-white shadow-lg flex items-center justify-center opacity-0 pointer-events-none transition-all z-30">
        &uarr;
    </a>

</body>
</html>
