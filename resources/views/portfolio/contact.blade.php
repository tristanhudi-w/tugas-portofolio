@extends('layouts.app')

@section('title', 'Kontak Resmi — ' . ($pribadi->nama ?? 'Tristan Hudi Wibisono'))

@section('content')
    <section class="bg-navy text-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="max-w-2xl">
                <span class="inline-block px-3 py-1 rounded bg-royal text-white text-xs font-bold uppercase tracking-wider mb-2">
                    Saluran Komunikasi Resmi
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold">Hubungi {{ $pribadi->nama }}</h1>
                <p class="text-slate-300 text-sm sm:text-base mt-1">
                    Pintu komunikasi terbuka untuk tawaran magang (internship), rekrutmen IT, kebutuhan konfigurasi MikroTik, atau kolaborasi proyek.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if (!empty($pribadi->whatsapp_url))
                    <a href="{{ $pribadi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                        Chat WhatsApp
                    </a>
                @endif
                <a href="mailto:{{ $pribadi->email }}" class="px-4 py-2.5 rounded-lg border border-white/30 text-white text-xs font-semibold hover:bg-white/10 transition-colors">
                    Email Langsung
                </a>
            </div>
        </div>
    </section>

    <section class="py-14 bg-canvas">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <aside class="lg:col-span-5">
                    <div class="network-card rounded-xl p-6 space-y-5 h-full">
                        <h2 class="text-lg font-bold text-ink">Informasi Kontak Resmi</h2>
                        <div class="space-y-4 text-sm">
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Telepon / Seluler</div>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', $pribadi->telepon ?? '8999031789') }}" class="font-bold text-ink hover:text-royal">{{ $pribadi->telepon ?? '8999-031-789' }}</a>
                                <div class="text-xs text-muted">09.00 - 18.00 WIB</div>
                            </div>
                            @if (!empty($pribadi->whatsapp_url))
                                <div>
                                    <div class="text-xs font-bold uppercase text-muted">WhatsApp Cepat</div>
                                    <a href="{{ $pribadi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:underline">+62 899-903-1789</a>
                                    <div class="text-xs text-muted">Tersedia pesan teks &amp; panggilan</div>
                                </div>
                            @endif
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Email Resmi</div>
                                <a href="mailto:{{ $pribadi->email }}" class="font-bold text-ink hover:text-royal break-all">{{ $pribadi->email }}</a>
                                <div class="text-xs text-muted">Dibalas dalam kurun waktu 1x24 jam</div>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase text-muted">Lokasi Domisili</div>
                                <div class="font-bold text-ink">{{ $pribadi->domisili }}</div>
                                <div class="text-xs text-muted">Fleksibel untuk lokasi Jabodetabek / Remote</div>
                            </div>
                        </div>
                        <div class="p-4 rounded-lg bg-canvas border border-line text-xs text-muted">
                            <strong class="text-ink block mb-1">Status Peluang Karir</strong>
                            Terbuka untuk posisi <em>Junior Network Engineer</em>, <em>IT Support</em>, atau <em>Project Admin Intern</em>.
                        </div>
                    </div>
                </aside>

                <article class="lg:col-span-7">
                    <div class="network-card rounded-xl p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-ink mb-1">Formulir Pertanyaan &amp; Penawaran</h2>
                        <p class="text-xs text-muted mb-5">Seluruh pesan tersimpan ke database dan dapat dipantau melalui Control Panel.</p>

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
                            <input type="hidden" name="source" value="contact" />
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="nama" class="block text-xs font-bold text-ink mb-1">Nama Lengkap *</label>
                                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="email" class="block text-xs font-bold text-ink mb-1">Alamat Email *</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="telepon" class="block text-xs font-bold text-ink mb-1">Nomor WhatsApp / HP</label>
                                    <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}"
                                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                                </div>
                                <div>
                                    <label for="kategori" class="block text-xs font-bold text-ink mb-1">Kategori Inquiry</label>
                                    <select id="kategori" name="kategori" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal">
                                        <option value="magang">Peluang Magang / Internship</option>
                                        <option value="pekerjaan">Rekrutmen Karyawan / IT Role</option>
                                        <option value="mikrotik">Konsultasi Jaringan / MikroTik</option>
                                        <option value="kolaborasi">Kolaborasi Acara / Event</option>
                                        <option value="umum">Pertanyaan Umum Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="subjek" class="block text-xs font-bold text-ink mb-1">Subjek Pesan</label>
                                <input type="text" id="subjek" name="subjek" value="{{ old('subjek') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal" />
                            </div>
                            <div>
                                <label for="pesan" class="block text-xs font-bold text-ink mb-1">Pesan Lengkap *</label>
                                <textarea id="pesan" name="pesan" rows="5" required
                                          class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-royal">{{ old('pesan') }}</textarea>
                            </div>
                            <button type="submit" class="w-full py-3 px-6 rounded-lg bg-royal hover:bg-royal-hover text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer">
                                Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </article>
            </div>

            {{-- FAQ --}}
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl font-extrabold text-ink text-center mb-6">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <div class="bg-white rounded-xl border border-line divide-y divide-line overflow-hidden shadow-sm">
                    <div>
                        <button type="button" data-faq-toggle="faq-1" class="w-full px-5 py-4 text-left font-bold text-sm text-ink flex justify-between items-center cursor-pointer">
                            <span>Berapa lama rata-rata respon balasan untuk pesan yang masuk?</span>
                            <span data-faq-icon class="transition-transform">&darr;</span>
                        </button>
                        <div id="faq-1" class="hidden px-5 pb-4 text-xs sm:text-sm text-muted">
                            Pesan yang dikirimkan melalui formulir ini atau via email akan dibalas selambat-lambatnya dalam 1x24 jam kerja.
                        </div>
                    </div>
                    <div>
                        <button type="button" data-faq-toggle="faq-2" class="w-full px-5 py-4 text-left font-bold text-sm text-ink flex justify-between items-center cursor-pointer">
                            <span>Apakah Tristan terbuka untuk kerja remote maupun on-site?</span>
                            <span data-faq-icon class="transition-transform">&darr;</span>
                        </button>
                        <div id="faq-2" class="hidden px-5 pb-4 text-xs sm:text-sm text-muted">
                            Ya, Tristan berdomisili di Jakarta dan fleksibel untuk penugasan on-site di area Jabodetabek maupun kolaborasi berbasis remote / hybrid.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
