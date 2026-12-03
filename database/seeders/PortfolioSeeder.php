<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the portfolio tables with Tristan Hudi Wibisono's dataset.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'nim' => '125103XXX',
                'nama' => 'Tristan Hudi Wibisono',
                'tagline' => 'Informatics Student • Network Specialist (TKJ) • Telecom Project Control',
                'bio_ringkas' => 'Mahasiswa Teknik Informatika Universitas Paramadina dengan fondasi kuat di bidang Teknik Komputer & Jaringan (TKJ), administrasi proyek telekomunikasi, dan pengembangan web modern.',
                'bio_lengkap' => [
                    'Saya adalah lulusan SMK Budhi Warman 1 dengan spesialisasi Teknik Komputer dan Jaringan (TKJ) yang kini menempuh studi S1 Teknik Informatika di Universitas Paramadina.',
                    'Memiliki dasar kokoh dalam instalasi, konfigurasi, dan perawatan infrastruktur jaringan lokal (LAN), manajemen router MikroTik RouterOS via WinBox maupun CLI, serta pengendalian administrasi proyek dan perencanaan material di industri telekomunikasi.',
                    'Selain kapabilitas teknis, saya juga aktif mengasah kepemimpinan organisasi dan komunikasi publik melalui pengalaman sebagai Ketua Seksi Bidang serta Penyiar Radio Sekolah.',
                ],
                'fokus_utama' => 'Network Engineering (MikroTik) & Pengembangan Web Laravel',
                'pendekatan' => '5 Langkah Metodologi Kerja Berorientasi Hasil (QA & On-Track)',
                'status_kerja' => 'Terbuka untuk Magang & Peluang IT',
                'domisili' => 'Jakarta, Indonesia',
                'telepon' => '8999-031-789',
                'whatsapp_url' => 'https://wa.me/628999031789',
                'email' => 'tristan.wibi@gmail.com',
                'github_url' => 'https://github.com/tristanhudi-w',
                'instagram_url' => '',
                'linkedin_url' => '',
                'website_url' => '',
                'footer_text' => 'THW — Tristan Hudi Wibisono | Informatics & Network Specialist',
                'copyright_text' => '© 2026 Tristan Hudi Wibisono. Seluruh hak cipta dilindungi.',
                'badges' => [
                    'MikroTik RouterOS',
                    'WinBox & CLI',
                    'Project Control',
                    'Material Planning',
                    'Laravel 13',
                ],
                'avatar' => 'images/tristan_hudi.png',
            ]
        );

        $projects = [
            [
                'id' => 1,
                'nomor' => '01',
                'nama' => 'Project Control & Material Planning',
                'singkatan' => 'PCM',
                'kategori' => 'Industri Telekomunikasi',
                'gambar' => 'images/project1.svg',
                'meta' => 'PT. Bintang Komunikasi Utama • Magang Industri',
                'deskripsi' => 'Sistem pemantauan administratif dan perencanaan ketersediaan material produksi telekomunikasi di PT. Bintang Komunikasi Utama. Berhasil mempertahankan kepatuhan jadwal kerja proyek hingga 98.4% secara on-track.',
                'studi_kasus' => 'Selama magang di PT. Bintang Komunikasi Utama, Tristan mengemban peran ganda sebagai Project Control and Administration Intern dan Material Planner Intern. Tanggung jawab meliputi pemantauan jadwal harian proyek instalasi perangkat komunikasi, koordinasi ketersediaan bahan baku, rekapitulasi pengeluaran dana proyek, serta penyusunan dokumen berita acara uji fungsi (QA).',
                'teknologi' => ['Project Control', 'Material Planning', 'Quality QA', 'MS Excel'],
                'peran' => 'Project Control & Material Planner Intern',
                'status' => 'Selesai',
                'link_url' => '',
                'link_text' => 'Studi Kasus Industri',
                'fitur_kunci' => [
                    'Memastikan tingkat kepatuhan jadwal kerja proyek (Schedule Compliance) berada pada rata-rata 98.4%.',
                    'Mengurangi selisih pencatatan inventaris material produksi melalui pelaporan sistematis berbasis Microsoft Excel terintegrasi.',
                ],
                'tahun' => '2024',
                'is_featured' => true,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'nomor' => '02',
                'nama' => 'Infrastruktur Jaringan MikroTik & WinBox',
                'singkatan' => 'MKT',
                'kategori' => 'Infrastruktur TKJ',
                'gambar' => 'images/project2.svg',
                'meta' => 'SMK Budhi Warman 1 • Lab Jaringan RouterOS v7',
                'deskripsi' => 'Desain dan instalasi topologi jaringan komputer lokal (LAN). Meliputi konfigurasi RouterOS melalui GUI WinBox dan CLI, perutean firewall NAT, alokasi IP DHCP pool, serta pembatasan kuota bandwidth jaringan dengan Simple Queues.',
                'studi_kasus' => 'Proyek ini merepresentasikan perancangan dan implementasi infrastruktur jaringan laboratorium komputer SMK Budhi Warman 1. Tristan melakukan segmentasi subnet IP menggunakan WinBox dan Command Line Interface (CLI), mengonfigurasi Network Address Translation (NAT masq), DHCP Server multi-pool, dan manajemen lalu lintas data.',
                'teknologi' => ['MikroTik RouterOS', 'WinBox', 'CLI Tools', 'Firewall NAT', 'Simple Queues'],
                'peran' => 'Network Technician',
                'status' => 'Selesai',
                'link_url' => '',
                'link_text' => 'Dokumentasi Lab TKJ',
                'fitur_kunci' => [
                    'Firewall Filter Rules untuk memblokir port yang tidak aman dan proteksi DDoS dasar.',
                    'Simple Queues & Queue Tree untuk membatasi kuota unduh/unggah tiap segmen client.',
                    'Static & Dynamic DNS Cache untuk akselerasi akses browsing lokal laboratorium.',
                ],
                'tahun' => '2023 - 2024',
                'is_featured' => true,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'nomor' => '03',
                'nama' => 'Penyiaran Radio & Manajemen Event',
                'singkatan' => 'RME',
                'kategori' => 'Media & Kepemimpinan',
                'gambar' => 'images/project3.svg',
                'meta' => 'SMK Budhi Warman 1 • Organisasi Siswa',
                'deskripsi' => 'Eksekusi program penyiaran radio komunitas sekolah dengan materi edukatif terjadwal. Mengoordinasikan seluruh panitia dalam penyelenggaraan festival kebudayaan dan seminar kompetensi bahasa Inggris antarsekolah.',
                'studi_kasus' => 'Menggabungkan keterampilan komunikasi audio dan kepemimpinan organisasi. Tristan aktif sebagai penyiar resmi Radio SMK Budhi Warman 1 serta memegang amanah sebagai Ketua Seksi Bidang Sastra & Budaya serta Ketua Seksi Bidang Komunikasi Bahasa Inggris.',
                'teknologi' => ['Public Speaking', 'Event Management', 'Audio Broadcast', 'Canva', 'VN Editor'],
                'peran' => 'Ketua Seksi Bidang & Penyiar Radio',
                'status' => 'Selesai',
                'link_url' => '',
                'link_text' => 'Arsip Organisasi',
                'fitur_kunci' => [
                    'Menghasilkan puluhan jam siaran edukatif terstruktur yang meningkatkan keterlibatan siswa.',
                    'Sukses memimpin acara festival sastra dan lomba pidato bahasa Inggris dengan partisipasi antarsekolah se-wilayah.',
                ],
                'tahun' => '2022 - 2024',
                'is_featured' => true,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'nomor' => '04',
                'nama' => 'Portofolio Web Fullstack (Laravel 13)',
                'singkatan' => 'THW',
                'kategori' => 'Web Development',
                'gambar' => 'images/profile.svg',
                'meta' => 'Universitas Paramadina • Pemrograman Web',
                'deskripsi' => 'Migrasi penuh website portofolio dari HTML/Bootstrap statis ke arsitektur MVC Laravel 13 dan Tailwind CSS v4 lengkap dengan Backend Control Panel (/admin) dan penyimpanan pesan ke database.',
                'studi_kasus' => 'Dibangun sebagai proyek mata kuliah Pemrograman Web untuk memisahkan lapisan data (Model), logika bisnis (Controller), dan antarmuka (Blade View) dengan dukungan database relasional SQLite/MySQL/PostgreSQL.',
                'teknologi' => ['Laravel 13', 'Tailwind CSS v4', 'Eloquent ORM', 'SQLite'],
                'peran' => 'Fullstack Web Developer',
                'status' => 'Aktif',
                'link_url' => 'https://github.com/tristanhudi-w/tugas-portofolio',
                'link_text' => 'Lihat Repositori GitHub',
                'fitur_kunci' => [
                    'Arsitektur MVC Laravel 13 dengan Eloquent ORM dan migrasi terstruktur.',
                    'Backend Control Panel (/admin) untuk mengelola profil, proyek, skill, dan pesan.',
                    'Validasi form server-side dengan proteksi CSRF Laravel.',
                ],
                'tahun' => '2026',
                'is_featured' => false,
                'urutan' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['id' => $project['id']], $project);
        }

        $educations = [
            [
                'id' => 1,
                'jurusan' => 'S1 Teknik Informatika',
                'instansi' => 'Universitas Paramadina',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Mendalami rekayasa perangkat lunak, algoritma pemrograman, struktur data, dan pengembangan web modern berbasis arsitektur MVC Laravel.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'jurusan' => 'Teknik Komputer dan Jaringan (TKJ)',
                'instansi' => 'SMK Budhi Warman 1',
                'periode' => '2022 - 2025',
                'deskripsi' => 'Fokus praktik pada konfigurasi MikroTik RouterOS, WinBox, CLI Tools, routing dinamis/statis, firewall NAT, dan penyiapan infrastruktur jaringan komputer.',
                'urutan' => 2,
            ],
        ];

        foreach ($educations as $education) {
            Education::query()->updateOrCreate(['id' => $education['id']], $education);
        }

        $skills = [
            [
                'id' => 1,
                'nomor' => '01',
                'kategori' => 'spesialisasi',
                'judul' => 'MikroTik RouterOS & WinBox',
                'detail' => 'Konfigurasi router MikroTik melalui antarmuka GUI WinBox maupun Command Line Interface (CLI) untuk manajemen jaringan lokal.',
                'level' => 92,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'nomor' => '02',
                'kategori' => 'spesialisasi',
                'judul' => 'Firewall NAT, DHCP, DNS & Bandwidth Queues',
                'detail' => 'Pengamanan jaringan menggunakan Firewall Filter & NAT, alokasi IP otomatis DHCP multi-pool, serta pembatasan bandwidth dengan Simple Queues.',
                'level' => 88,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'nomor' => '03',
                'kategori' => 'spesialisasi',
                'judul' => 'CLI Tools & Infrastruktur LAN',
                'detail' => 'Instalasi, segmentasi subnet IP, troubleshooting konektivitas, dan perawatan infrastruktur jaringan komputer lokal (LAN).',
                'level' => 86,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'nomor' => '04',
                'kategori' => 'spesialisasi',
                'judul' => 'Web Development (HTML5, Tailwind/Bootstrap, Laravel)',
                'detail' => 'Membangun antarmuka web semantik responsif serta aplikasi web fullstack berbasis Laravel 13 dan database relasional.',
                'level' => 84,
                'urutan' => 4,
            ],
            [
                'id' => 5,
                'nomor' => '05',
                'kategori' => 'spesialisasi',
                'judul' => 'Project Control, MS Office & Google Docs Suite',
                'detail' => 'Pengendalian jadwal proyek telekomunikasi, rekapitulasi inventaris material, dan pelaporan QA menggunakan Microsoft Excel & Google Workspace.',
                'level' => 90,
                'urutan' => 5,
            ],
            [
                'id' => 6,
                'nomor' => '06',
                'kategori' => 'spesialisasi',
                'judul' => 'Desain & Media (Canva Graphics & VN Video Editor)',
                'detail' => 'Pembuatan aset visual publikasi acara, materi presentasi, serta penyuntingan video dokumentasi dan konten media.',
                'level' => 82,
                'urutan' => 6,
            ],
            [
                'id' => 7,
                'nomor' => '01',
                'kategori' => 'soft_skill',
                'judul' => 'Public Speaking & Broadcasting',
                'detail' => 'Berpengalaman membawakan siaran radio edukatif sekolah serta memandu acara formal dan lomba antarsekolah.',
                'level' => 90,
                'urutan' => 1,
            ],
            [
                'id' => 8,
                'nomor' => '02',
                'kategori' => 'soft_skill',
                'judul' => 'Teamwork Kolaboratif & Komunikasi Efektif',
                'detail' => 'Mampu berkoordinasi lintas divisi dalam tim proyek telekomunikasi maupun kepanitiaan organisasi siswa.',
                'level' => 92,
                'urutan' => 2,
            ],
            [
                'id' => 9,
                'nomor' => '03',
                'kategori' => 'soft_skill',
                'judul' => 'Adaptability & Flexibility',
                'detail' => 'Cepat beradaptasi dengan lingkungan kerja industri, perangkat baru, serta penugasan on-site maupun remote.',
                'level' => 88,
                'urutan' => 3,
            ],
            [
                'id' => 10,
                'nomor' => '04',
                'kategori' => 'soft_skill',
                'judul' => 'Event Planning & Content Management',
                'detail' => 'Merancang susunan acara, mengoordinasikan panitia, serta menyusun script dan jadwal konten publikasi.',
                'level' => 87,
                'urutan' => 4,
            ],
            [
                'id' => 11,
                'nomor' => '01',
                'kategori' => 'metodologi',
                'judul' => 'Identifikasi',
                'detail' => 'Menganalisis kebutuhan, ketersediaan material, dan spesifikasi teknis jaringan.',
                'level' => 92,
                'urutan' => 1,
            ],
            [
                'id' => 12,
                'nomor' => '02',
                'kategori' => 'metodologi',
                'judul' => 'Komunikasi',
                'detail' => 'Menyelaraskan target tim melalui komunikasi aktif, transparan, dan terarah.',
                'level' => 90,
                'urutan' => 2,
            ],
            [
                'id' => 13,
                'nomor' => '03',
                'kategori' => 'metodologi',
                'judul' => 'Perencanaan',
                'detail' => 'Menyusun jadwal linier terukur dan memetakan alokasi sumber daya kritis.',
                'level' => 94,
                'urutan' => 3,
            ],
            [
                'id' => 14,
                'nomor' => '04',
                'kategori' => 'metodologi',
                'judul' => 'Eksekusi',
                'detail' => 'Mengimplementasikan konfigurasi teknis dan prosedur kerja dengan ketelitian tinggi.',
                'level' => 91,
                'urutan' => 4,
            ],
            [
                'id' => 15,
                'nomor' => '05',
                'kategori' => 'metodologi',
                'judul' => 'Evaluasi',
                'detail' => 'Melakukan pengujian mutu (QA), evaluasi performa jaringan, dan dokumentasi tuntas.',
                'level' => 93,
                'urutan' => 5,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(['id' => $skill['id']], $skill);
        }

        $experiences = [
            [
                'id' => 1,
                'posisi' => 'Project Control & Administration Intern',
                'instansi' => 'PT. Bintang Komunikasi Utama',
                'kategori' => 'Magang Industri',
                'periode' => '2024',
                'deskripsi' => 'Mengelola pengendalian administratif proyek, memastikan target jadwal terpenuhi (98.4% on-track), memantau utilisasi anggaran proyek, dan menjaga kepatuhan mutu (QA).',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'posisi' => 'Material Planner Intern',
                'instansi' => 'PT. Bintang Komunikasi Utama',
                'kategori' => 'Magang Industri',
                'periode' => '2024',
                'deskripsi' => 'Merencanakan dan mengoordinasikan pengadaan serta alokasi ketersediaan material produksi infrastruktur telekomunikasi secara efisien.',
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'posisi' => 'Ketua Seksi Bidang (Sastra & Budaya)',
                'instansi' => 'SMK Budhi Warman 1',
                'kategori' => 'Kepemimpinan',
                'periode' => '2023 - 2024',
                'deskripsi' => 'Memimpin penyelenggaraan festival seni, lomba sastra, dan perayaan apresiasi budaya tingkat sekolah.',
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'posisi' => 'Ketua Seksi Bidang (Bahasa Inggris)',
                'instansi' => 'SMK Budhi Warman 1',
                'kategori' => 'Kepemimpinan',
                'periode' => '2022 - 2023',
                'deskripsi' => 'Menyelenggarakan forum peningkatan kemahiran komunikasi berbahasa Inggris dan program kolaborasi antarsekolah.',
                'urutan' => 4,
            ],
            [
                'id' => 5,
                'posisi' => 'Penyiar Radio Sekolah',
                'instansi' => 'Radio SMK Budhi Warman 1',
                'kategori' => 'Broadcasting',
                'periode' => '2022 - 2023',
                'deskripsi' => 'Menyiarkan program radio edukatif, menyusun script siaran informatif, dan memperkuat citra publik radio sekolah.',
                'urutan' => 5,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(['id' => $experience['id']], $experience);
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@tristanhudi.my.id'],
            [
                'name' => 'Tristan Hudi Wibisono',
                'password' => Hash::make('password123'),
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama' => 'HR Recruitment PT. Bintang Komunikasi Utama',
                'email' => 'recruitment@bintangkomunikasi.co.id',
                'telepon' => '0812-9000-1122',
                'kategori' => 'rekrutmen',
                'subjek' => 'Peluang Junior Network & Project Control',
                'layanan' => 'jaringan',
                'pesan' => 'Halo Tristan, kami melihat rekam jejak Anda di bidang MikroTik dan Project Control. Apakah bersedia mengikuti diskusi lanjutan minggu ini?',
                'is_read' => false,
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 2],
            [
                'nama' => 'Raya Mahardika',
                'email' => 'raya@example.com',
                'telepon' => '0812-3456-7890',
                'kategori' => 'kolaborasi',
                'subjek' => 'Kolaborasi Proyek Web Laravel',
                'layanan' => 'web',
                'pesan' => 'Halo Tristan! Mantap banget migrasi portofolionya ke Laravel 13 dan Tailwind CSS v4.',
                'is_read' => true,
            ]
        );
    }
}
