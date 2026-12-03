@extends('layouts.app')

@section('title', 'Pengalaman & Proyek — ' . ($pribadi->nama ?? 'Tristan Hudi Wibisono'))

@section('content')
    <section class="bg-navy text-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="max-w-2xl">
                <span class="inline-block px-3 py-1 rounded bg-royal text-white text-xs font-bold uppercase tracking-wider mb-2">
                    Showcase &amp; Data Teknis
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold">Katalog Pengalaman &amp; Proyek</h1>
                <p class="text-slate-300 text-sm sm:text-base mt-1">
                    Rangkuman komprehensif karya visual, implementasi topologi jaringan MikroTik, data riwayat pekerjaan industri, dan metodologi kerja profesional.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="#tabel-riwayat" class="px-4 py-2.5 rounded-lg border border-white/30 text-white text-xs font-semibold hover:bg-white/10 transition-colors">
                    Tabel Rekapitulasi
                </a>
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg bg-white text-navy text-xs font-semibold hover:bg-slate-100 transition-colors">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    {{-- Galeri Proyek --}}
    <section class="py-14 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Galeri Proyek Utama
                </span>
                <h2 class="text-3xl font-extrabold text-ink">Proyek &amp; Studi Kasus</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($portofolio as $proyek)
                    <article class="network-card rounded-xl overflow-hidden flex flex-col">
                        <div class="relative h-48 bg-navy-deep overflow-hidden">
                            <img src="{{ asset($proyek->gambar ?: 'images/project1.svg') }}" alt="{{ $proyek->nama }}" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 bg-navy/90 text-white font-mono text-[11px] font-bold uppercase px-2.5 py-1 rounded border border-white/15">
                                {{ $proyek->kategori }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="font-mono text-muted">Tahun: {{ $proyek->tahun }}</span>
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-royal border border-blue-200 font-semibold">{{ $proyek->status }}</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-ink mb-2">{{ $proyek->nama }}</h3>
                            <p class="text-xs sm:text-sm text-muted leading-relaxed mb-4 flex-1">{{ $proyek->deskripsi }}</p>
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (($proyek->teknologi ?? []) as $tech)
                                    <span class="text-[11px] font-mono bg-canvas border border-line text-slate-700 px-2 py-0.5 rounded font-semibold">{{ $tech }}</span>
                                @endforeach
                            </div>
                            @if (!empty($proyek->link_url))
                                <a href="{{ $proyek->link_url }}" target="_blank" rel="noopener noreferrer"
                                   class="w-full text-center py-2.5 px-4 rounded-lg bg-royal hover:bg-royal-hover text-white font-semibold text-xs transition-colors">
                                    {{ $proyek->link_text ?: 'Kunjungi Tautan' }} &nearr;
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tabel Rekapitulasi Riwayat Hidup --}}
    <section id="tabel-riwayat" class="py-14 bg-canvas border-y border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Representasi Tabular Formal
                </span>
                <h2 class="text-3xl font-extrabold text-ink">Tabel Rekapitulasi Riwayat Hidup</h2>
                <p class="text-muted text-sm">Data tabular lengkap riwayat pendidikan formal, magang industri, dan kepemimpinan organisasi dari database.</p>
            </div>

            <div class="bg-white rounded-xl border border-line shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-navy text-white text-xs uppercase font-mono">
                            <tr>
                                <th class="px-4 py-3.5 text-center w-14">No</th>
                                <th class="px-4 py-3.5">Peran / Jabatan</th>
                                <th class="px-4 py-3.5">Institusi / Perusahaan</th>
                                <th class="px-4 py-3.5">Periode</th>
                                <th class="px-4 py-3.5">Uraian Tanggung Jawab Utama</th>
                                <th class="px-4 py-3.5 text-center">Kategori</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @php $rowNum = 1; @endphp
                            @foreach ($pendidikan as $edu)
                                <tr class="hover:bg-canvas/70">
                                    <td class="px-4 py-3.5 text-center font-bold font-mono">{{ str_pad((string) $rowNum++, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-4 py-3.5 font-bold text-ink">{{ $edu->jurusan }}</td>
                                    <td class="px-4 py-3.5 text-slate-700">{{ $edu->instansi }}</td>
                                    <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded bg-blue-50 text-royal text-xs font-mono">{{ $edu->periode }}</span></td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600">{{ $edu->deskripsi }}</td>
                                    <td class="px-4 py-3.5 text-center"><span class="px-2.5 py-0.5 rounded bg-navy text-white text-xs font-semibold">Pendidikan</span></td>
                                </tr>
                            @endforeach
                            @foreach ($pengalaman as $exp)
                                <tr class="hover:bg-canvas/70">
                                    <td class="px-4 py-3.5 text-center font-bold font-mono">{{ str_pad((string) $rowNum++, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-4 py-3.5 font-bold text-ink">{{ $exp->posisi }}</td>
                                    <td class="px-4 py-3.5 text-slate-700">{{ $exp->instansi }}</td>
                                    <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded bg-slate-100 text-ink text-xs font-mono">{{ $exp->periode }}</span></td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600">{{ $exp->deskripsi }}</td>
                                    <td class="px-4 py-3.5 text-center"><span class="px-2.5 py-0.5 rounded bg-royal text-white text-xs font-semibold">{{ $exp->kategori }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 5 Langkah Metodologi Kerja --}}
    <section class="py-14 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Standar Operasional Pribadi
                </span>
                <h2 class="text-3xl font-extrabold text-ink">5 Langkah Metodologi Kerja Berorientasi Hasil</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($metodologi as $step)
                    <div class="network-card rounded-xl p-5 text-center space-y-2">
                        <div class="text-3xl font-extrabold text-royal font-mono">{{ $step->nomor }}</div>
                        <h3 class="text-sm font-bold text-ink uppercase tracking-wide">{{ $step->judul }}</h3>
                        <p class="text-xs text-muted leading-relaxed">{{ $step->detail }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
