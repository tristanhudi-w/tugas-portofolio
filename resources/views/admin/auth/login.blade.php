<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Control Panel — Tristan Hudi Wibisono</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-navy-deep text-slate-200 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-royal text-white font-extrabold text-xl shadow-lg">
                THW
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Portfolio Control Panel
            </h1>
            <p class="text-xs font-mono text-sky-accent uppercase tracking-widest">
                Tristan Hudi Wibisono &bull; Informatics &amp; Network
            </p>
        </div>

        <div class="bg-white text-ink rounded-2xl p-6 sm:p-8 shadow-2xl border border-line space-y-5">
            @if (session('success'))
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-ink mb-1.5">Email Admin</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-2.5 bg-canvas border border-slate-300 rounded-lg text-ink text-sm focus:outline-none focus:border-royal" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-ink mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2.5 bg-canvas border border-slate-300 rounded-lg text-ink text-sm focus:outline-none focus:border-royal" />
                </div>

                <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="accent-royal" />
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit" class="w-full py-3 px-6 rounded-lg font-bold text-sm text-white bg-royal hover:bg-royal-hover transition-colors shadow-sm cursor-pointer">
                    Masuk ke Control Panel &rarr;
                </button>
            </form>

            @if (app()->isLocal())
                <div class="p-3 rounded-lg bg-canvas border border-line text-[11px] font-mono text-muted space-y-1">
                    <div class="text-royal font-bold">Default Local Credentials:</div>
                    <div>Email: <span class="text-ink">admin@tristanhudi.my.id</span></div>
                    <div>Password: <span class="text-ink">password123</span></div>
                </div>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-mono text-sky-accent hover:underline">&larr; Kembali ke Portofolio Publik</a>
        </div>
    </div>

</body>
</html>
