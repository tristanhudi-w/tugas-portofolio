@extends('layouts.app')

@section('title', ($pribadi->nama ?? 'Tristan Hudi Wibisono') . ' — Portofolio & Resume IT')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section id="beranda" class="bg-gradient-to-b from-navy to-navy-surface text-white py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 text-center lg:text-left space-y-5">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-slate-200 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 ring-4 ring-emerald-500/30 animate-pulse"></span>
                        <span>{{ $pribadi->status_kerja ?: 'Terbuka untuk Magang & Peluang IT' }}</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
                        Halo, Saya
                        <span class="bg-gradient-to-r from-sky-soft to-sky-accent bg-clip-text text-transparent">
                            {{ $pribadi->nama }}
                        </span>
                    </h1>

                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        {{ $pribadi->bio_ringkas }}
                    </p>

                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 pt-1">
                        <a href="#proyek" class="px-5 py-3 rounded-lg bg-royal hover:bg-royal-hover text-white font-semibold text-sm transition-colors shadow-sm">
                            Jelajahi Proyek
                        </a>
                        <a href="#kontak" class="px-5 py-3 rounded-lg border border-white/30 hover:bg-white/10 text-white font-semibold text-sm transition-colors">
                            Hubungi Saya
                        </a>
                        <a href="{{ route('about.index') }}" class="px-5 py-3 rounded-lg bg-navy-deep hover:bg-slate-900 text-slate-200 font-semibold text-sm border border-white/10 transition-colors">
                            Tentang Saya
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-3 pt-3">
                        <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 text-center">
                            <div class="text-2xl font-extrabold text-sky-accent">{{ $portofolio->count() }}+</div>
                            <div class="text-xs text-slate-400 mt-1">Proyek Utama</div>
                        </div>
                        <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 text-center">
                            <div class="text-2xl font-extrabold text-sky-accent">2024</div>
                            <div class="text-xs text-slate-400 mt-1">Magang Industri</div>
                        </div>
                        <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 text-center">
                            <div class="text-2xl font-extrabold text-sky-accent">TKJ</div>
                            <div class="text-xs text-slate-400 mt-1">MikroTik &amp; WinBox</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl p-5 shadow-2xl border border-white/15 text-center text-ink">
                        <div class="w-48 h-48 sm:w-52 sm:h-52 mx-auto mb-4 rounded-full overflow-hidden border-4 border-navy shadow-md bg-slate-100">
                            <img src="{{ asset($pribadi->avatar ?: 'images/tristan_hudi.png') }}"
                                 alt="Foto Resmi {{ $pribadi->nama }}"
                                 class="w-full h-full object-cover" />
                        </div>

                        <h2 class="text-lg font-bold text-ink">{{ $pribadi->nama }}</h2>
                        <p class="text-xs text-muted mb-2.5">{{ $pribadi->domisili }} &bull; Teknik Informatika</p>
                        <span class="inline-block bg-slate-100 text-navy font-bold text-[11px] px-3 py-1 rounded uppercase tracking-wider mb-4">
                            Teknik Komputer Jaringan
                        </span>

                        <div class="text-left p-3.5 bg-canvas rounded-xl border border-line space-y-2 text-xs text-ink">
                            @if (!empty($pribadi->telepon))
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-royal font-bold">TEL</span>
                                    <span><strong>Telp:</strong> <a href="tel:{{ preg_replace('/[^0-9]/', '', $pribadi->telepon) }}" class="hover:text-royal">{{ $pribadi->telepon }}</a></span>
                                </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-royal font-bold">EML</span>
                                <span class="truncate"><strong>Email:</strong> <a href="mailto:{{ $pribadi->email }}" class="hover:text-royal">{{ $pribadi->email }}</a></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-royal font-bold">LOC</span>
                                <span><strong>Domisili:</strong> {{ $pribadi->domisili }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TENTANG SAYA --}}
    <section id="tentang" class="py-16 bg-canvas border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Profil &amp; Rekam Jejak
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Tentang Saya</h2>
                <p class="text-muted text-sm sm:text-base">
                    Mengenal lebih dekat dedikasi akademis, keahlian teknis, rekam jejak kepemimpinan, dan perjalanan profesional {{ $pribadi->nama }}.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Kolom Kiri: Biografi, Pendidikan & Magang --}}
                <article class="network-card rounded-xl p-6 sm:p-7 space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-ink mb-2">Biografi &amp; Latar Belakang</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $pribadi->bio_lengkap[0] ?? $pribadi->bio_ringkas }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">Riwayat Pendidikan</h4>
                        <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-1.5 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-slate-300">
                            @foreach ($pendidikan as $edu)
                                <div class="relative">
                                    <span class="absolute -left-6 top-1.5 w-3.5 h-3.5 rounded-full bg-white border-[3px] border-royal"></span>
                                    <div class="font-bold text-sm text-ink">{{ $edu->instansi }}</div>
                                    <div class="text-xs font-mono text-muted mb-1">{{ $edu->jurusan }} | {{ $edu->periode }}</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $edu->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">Pengalaman Magang Industri</h4>
                        <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-1.5 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-slate-300">
                            @foreach ($pengalaman->where('kategori', 'Magang Industri') as $exp)
                                <div class="relative">
                                    <span class="absolute -left-6 top-1.5 w-3.5 h-3.5 rounded-full bg-white border-[3px] border-royal"></span>
                                    <div class="font-bold text-sm text-ink">{{ $exp->posisi }}</div>
                                    <div class="text-xs font-mono text-muted mb-1">{{ $exp->instansi }} | {{ $exp->periode }}</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $exp->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>

                {{-- Kolom Kanan: Hard Skills, Soft Skills & Kepemimpinan --}}
                <aside class="space-y-6">
                    <div class="network-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-ink mb-2">Hard Skills (Keahlian Teknis)</h3>
                        <p class="text-xs text-muted mb-4">Kompetensi teknis jaringan komputer, manajemen proyek, dan pengembangan web:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($spesialisasi as $skill)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold bg-blue-50 border border-blue-200 text-blue-800">
                                    {{ $skill->judul }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="network-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-ink mb-2">Soft Skills &amp; Nilai Pribadi</h3>
                        <p class="text-xs text-muted mb-4">Karakteristik kepribadian dan kemampuan interpersonal dalam tim kerja:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($softSkills as $soft)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold bg-slate-100 border border-slate-300 text-slate-800">
                                    {{ $soft->judul }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="network-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-ink mb-3">Kepemimpinan &amp; Pengalaman Media</h3>
                        <div class="relative pl-6 space-y-4 before:content-[''] before:absolute before:left-1.5 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-slate-300">
                            @foreach ($pengalaman->where('kategori', '!=', 'Magang Industri') as $org)
                                <div class="relative">
                                    <span class="absolute -left-6 top-1.5 w-3.5 h-3.5 rounded-full bg-white border-[3px] border-royal"></span>
                                    <div class="font-bold text-sm text-ink">{{ $org->posisi }}</div>
                                    <div class="text-xs font-mono text-muted mb-1">{{ $org->instansi }} | {{ $org->periode }}</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $org->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 3. PROYEK PILIHAN --}}
    <section id="proyek" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Showcase Portofolio
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Proyek &amp; Karya Pilihan</h2>
                <p class="text-muted text-sm sm:text-base">
                    Kumpulan proyek nyata yang mencakup sistem kontrol proyek telekomunikasi, konfigurasi topologi jaringan MikroTik, dan manajemen media kepemimpinan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featured as $proyek)
                    <article class="network-card rounded-xl overflow-hidden flex flex-col">
                        <div class="relative h-48 bg-navy-deep overflow-hidden">
                            <img src="{{ asset($proyek->gambar ?: 'images/project1.svg') }}"
                                 alt="{{ $proyek->nama }}"
                                 class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 bg-navy/90 text-white font-mono text-[11px] font-bold uppercase px-2.5 py-1 rounded border border-white/15">
                                {{ $proyek->kategori }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="font-mono text-muted">Tahun: {{ $proyek->tahun }}</span>
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-royal border border-blue-200 font-semibold">
                                    {{ $proyek->status }}
                                </span>
                            </div>
                            <h3 class="text-lg font-extrabold text-ink mb-2">{{ $proyek->nama }}</h3>
                            <p class="text-xs sm:text-sm text-muted leading-relaxed mb-4 flex-1">{{ $proyek->deskripsi }}</p>

                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (($proyek->teknologi ?? []) as $tech)
                                    <span class="text-[11px] font-mono bg-canvas border border-line text-slate-700 px-2 py-0.5 rounded font-semibold">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>

                            <button type="button" data-modal-open="modal-project-{{ $proyek->id }}"
                                    class="w-full py-2.5 px-4 rounded-lg border border-royal text-royal hover:bg-royal hover:text-white font-semibold text-xs transition-colors cursor-pointer">
                                Detail Proyek &amp; Studi Kasus
                            </button>
                        </div>
                    </article>

                    {{-- Modal Detail Proyek --}}
                    <div id="modal-project-{{ $proyek->id }}" data-modal-root class="hidden fixed inset-0 z-50 bg-navy-deep/75 backdrop-blur-sm items-center justify-center p-4">
                        <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-line">
                            <div class="bg-navy text-white px-6 py-4 flex items-center justify-between">
                                <h3 class="font-bold text-base">{{ $proyek->nama }}</h3>
                                <button type="button" data-modal-close class="text-slate-300 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
                            </div>
                            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                                <img src="{{ asset($proyek->gambar ?: 'images/project1.svg') }}" alt="{{ $proyek->nama }}" class="w-full h-52 object-cover rounded-lg border border-line" />
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <span class="px-2.5 py-1 rounded bg-royal text-white font-semibold">{{ $proyek->kategori }}</span>
                                    <span class="px-2.5 py-1 rounded bg-slate-100 text-ink font-mono">{{ $proyek->tahun }}</span>
                                    @if ($proyek->peran)
                                        <span class="px-2.5 py-1 rounded bg-navy text-white">{{ $proyek->peran }}</span>
                                    @endif
                                </div>
                                @if ($proyek->studi_kasus)
                                    <div>
                                        <h4 class="text-xs font-bold uppercase text-ink mb-1">Uraian Studi Kasus:</h4>
                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $proyek->studi_kasus }}</p>
                                    </div>
                                @endif
                                @if (!empty($proyek->fitur_kunci))
                                    <div>
                                        <h4 class="text-xs font-bold uppercase text-ink mb-1">Pencapaian &amp; Fitur Teknis:</h4>
                                        <ul class="list-disc list-inside text-sm text-slate-600 space-y-1">
                                            @foreach ($proyek->fitur_kunci as $fitur)
                                                <li>{{ $fitur }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <div class="bg-canvas px-6 py-3 flex justify-end gap-2 border-t border-line">
                                <button type="button" data-modal-close class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-ink text-xs font-semibold cursor-pointer">Tutup</button>
                                <a href="{{ route('projects.index') }}" class="px-4 py-2 rounded-lg bg-royal hover:bg-royal-hover text-white text-xs font-semibold">Lihat Semua di Arsip</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 p-6 rounded-2xl bg-canvas border border-line flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <h4 class="font-bold text-ink text-base">Ingin melihat rincian tabel pengalaman kerja &amp; metodologi?</h4>
                    <p class="text-xs sm:text-sm text-muted">Buka halaman rekapitulasi data lengkap dengan tabel formal dan 5 langkah standar kerja.</p>
                </div>
                <a href="{{ route('projects.index') }}" class="px-5 py-2.5 rounded-lg bg-navy hover:bg-navy-surface text-white text-xs sm:text-sm font-semibold shrink-0 transition-colors">
                    Buka Halaman Portofolio &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- 4. KONTAK EMBEDDED --}}
    <section id="kontak" class="py-16 bg-canvas border-t border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <span class="inline-block font-mono text-xs font-bold text-royal bg-blue-50 border border-blue-200 px-3 py-1 rounded uppercase tracking-wider">
                    Hubungi Saya
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Koneksi &amp; Komunikasi</h2>
                <p class="text-muted text-sm sm:text-base">
                    Silakan kirimkan tawaran pekerjaan, magang IT, konsultasi jaringan MikroTik, atau kerja sama proyek melalui formulir berikut.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <aside class="lg:col-span-5">
                    <div class="network-card rounded-xl p-6 space-y-5 h-full">
                        <h3 class="text-lg font-bold text-ink">Informasi Resmi</h3>
                        <div class="space-y-4 text-sm">
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Telepon / Seluler</div>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', $pribadi->telepon ?? '8999031789') }}" class="font-bold text-ink hover:text-royal">{{ $pribadi->telepon ?? '8999-031-789' }}</a>
                            </div>
                            @if (!empty($pribadi->whatsapp_url))
                                <div>
                                    <div class="text-xs font-bold uppercase text-muted">WhatsApp Langsung</div>
                                    <a href="{{ $pribadi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:underline">+62 899-903-1789</a>
                                </div>
                            @endif
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Email Resmi</div>
                                <a href="mailto:{{ $pribadi->email }}" class="font-bold text-ink hover:text-royal break-all">{{ $pribadi->email }}</a>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Domisili</div>
                                <div class="font-bold text-ink">{{ $pribadi->domisili }}</div>
                            </div>
                        </div>
                        <div class="p-4 rounded-lg bg-canvas border border-line text-xs text-muted">
                            <strong class="text-ink block mb-1">Status Ketersediaan: Aktif</strong>
                            Siap bergabung dalam program magang (internship) atau posisi junior network/system administrator.
                        </div>
                    </div>
                </aside>

                <article class="lg:col-span-7">
                    <div class="network-card rounded-xl p-6 sm:p-7">
                        <h3 class="text-lg font-bold text-ink mb-1">Kirimkan Pesan Anda</h3>
                        <p class="text-xs text-muted mb-5">Pesan akan disimpan langsung ke database portofolio.</p>

                        @if (session('contact_success'))
                            <div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                                &#10003; {{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                                @foreach ($errors->all() as $error)
                                    <div>&bull; {{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="source" value="home" />
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="home_nama" class="block text-xs font-bold text-ink mb-1">Nama Lengkap *</label>
                                    <input type="text" id="home_nama" name="nama" value="{{ old('nama') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="home_email" class="block text-xs font-bold text-ink mb-1">Alamat Email *</label>
                                    <input type="email" id="home_email" name="email" value="{{ old('email') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="home_telepon" class="block text-xs font-bold text-ink mb-1">Nomor Telepon / WhatsApp</label>
                                    <input type="tel" id="home_telepon" name="telepon" value="{{ old('telepon') }}"
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="home_kategori" class="block text-xs font-bold text-ink mb-1">Kategori Keperluan</label>
                                    <select id="home_kategori" name="kategori" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal">
                                        <option value="magang">Peluang Magang (Internship)</option>
                                        <option value="rekrutmen">Peluang Kerja / Rekrutmen</option>
                                        <option value="jaringan">Instalasi / Konfigurasi MikroTik</option>
                                        <option value="kolaborasi">Kolaborasi Proyek / Acara</option>
                                        <option value="lainnya">Pertanyaan Umum Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="home_subjek" class="block text-xs font-bold text-ink mb-1">Subjek Pesan</label>
                                <input type="text" id="home_subjek" name="subjek" value="{{ old('subjek') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                            </div>
                            <div>
                                <label for="home_pesan" class="block text-xs font-bold text-ink mb-1">Pesan &amp; Uraian Rincian *</label>
                                <textarea id="home_pesan" name="pesan" rows="4" required
                                          class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal">{{ old('pesan') }}</textarea>
                            </div>
                            <button type="submit" class="w-full py-3 px-6 rounded-lg bg-royal hover:bg-royal-hover text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer">
                                Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
