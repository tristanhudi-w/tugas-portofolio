@extends('layouts.app')

@section('title', 'Tentang Saya — ' . ($pribadi->nama ?? 'Tristan Hudi Wibisono'))

@section('content')
    <section class="bg-navy text-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded bg-royal text-white text-xs font-bold uppercase tracking-wider mb-2">
                    Profil &amp; Rekam Jejak
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold">Tentang {{ $pribadi->nama }}</h1>
                <p class="text-slate-300 text-sm sm:text-base mt-1">{{ $pribadi->tagline }}</p>
            </div>
            <a href="{{ route('projects.index') }}" class="px-4 py-2.5 rounded-lg bg-white text-navy font-semibold text-xs sm:text-sm hover:bg-slate-100 transition-colors">
                Lihat Katalog Proyek &rarr;
            </a>
        </div>
    </section>

    <section class="py-12 bg-canvas">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4 network-card rounded-xl p-6 text-center space-y-4">
                    <div class="w-44 h-44 mx-auto rounded-full overflow-hidden border-4 border-navy bg-slate-100">
                        <img src="{{ asset($pribadi->avatar ?: 'images/tristan_hudi.png') }}" alt="{{ $pribadi->nama }}" class="w-full h-full object-cover" />
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $pribadi->nama }}</h2>
                        <p class="text-xs text-muted">{{ $pribadi->domisili }}</p>
                    </div>
                    <div class="text-left p-3.5 rounded-lg bg-canvas border border-line text-xs space-y-1.5">
                        <div><strong>Fokus Utama:</strong> {{ $pribadi->fokus_utama }}</div>
                        <div><strong>Pendekatan:</strong> {{ $pribadi->pendekatan }}</div>
                    </div>
                </div>

                <div class="lg:col-span-8 network-card rounded-xl p-6 sm:p-8 space-y-5">
                    <h2 class="text-2xl font-extrabold text-ink">Biografi &amp; Perjalanan Akademis</h2>
                    <div class="space-y-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                        @foreach (($pribadi->bio_lengkap ?? []) as $paragraf)
                            <p>{{ $paragraf }}</p>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-line">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-ink mb-4">Riwayat Pendidikan</h3>
                        <div class="space-y-4">
                            @foreach ($pendidikan as $edu)
                                <div class="p-4 rounded-lg bg-canvas border border-line">
                                    <div class="flex flex-wrap justify-between items-center gap-2 mb-1">
                                        <span class="font-bold text-ink">{{ $edu->instansi }}</span>
                                        <span class="text-xs font-mono px-2.5 py-0.5 rounded bg-blue-50 text-royal border border-blue-200">{{ $edu->periode }}</span>
                                    </div>
                                    <div class="text-xs font-semibold text-royal mb-1">{{ $edu->jurusan }}</div>
                                    <p class="text-xs text-slate-600">{{ $edu->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="network-card rounded-xl p-6 space-y-4">
                    <h3 class="text-lg font-extrabold text-ink">Hard Skills (Keahlian Teknis)</h3>
                    <div class="space-y-4">
                        @foreach ($spesialisasi as $skill)
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1">
                                    <span class="text-ink">{{ $skill->judul }}</span>
                                    <span class="font-mono text-royal">{{ $skill->level }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                                    <div class="h-full bg-royal rounded-full" style="width: {{ $skill->level }}%"></div>
                                </div>
                                <p class="text-xs text-muted mt-1">{{ $skill->detail }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="network-card rounded-xl p-6 space-y-4">
                        <h3 class="text-lg font-extrabold text-ink">Soft Skills &amp; Kepemimpinan</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($softSkills as $soft)
                                <div class="p-3.5 rounded-lg bg-canvas border border-line">
                                    <div class="font-bold text-xs text-ink mb-1">{{ $soft->judul }}</div>
                                    <p class="text-[11px] text-muted leading-relaxed">{{ $soft->detail }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="network-card rounded-xl p-6 space-y-4">
                        <h3 class="text-lg font-extrabold text-ink">Pengalaman Industri &amp; Organisasi</h3>
                        <div class="space-y-3">
                            @foreach ($pengalaman as $exp)
                                <div class="p-3.5 rounded-lg bg-canvas border border-line">
                                    <div class="flex justify-between items-start gap-2">
                                        <div class="font-bold text-sm text-ink">{{ $exp->posisi }}</div>
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-navy text-white shrink-0">{{ $exp->kategori }}</span>
                                    </div>
                                    <div class="text-xs font-mono text-muted mb-1">{{ $exp->instansi }} &bull; {{ $exp->periode }}</div>
                                    <p class="text-xs text-slate-600">{{ $exp->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
