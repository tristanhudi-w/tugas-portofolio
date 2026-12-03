<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $table = 'tbl_data_pribadi';

    protected $fillable = [
        'nim',
        'nama',
        'tagline',
        'bio_ringkas',
        'bio_lengkap',
        'fokus_utama',
        'pendekatan',
        'status_kerja',
        'domisili',
        'telepon',
        'whatsapp_url',
        'email',
        'github_url',
        'instagram_url',
        'linkedin_url',
        'website_url',
        'footer_text',
        'copyright_text',
        'badges',
        'avatar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bio_lengkap' => 'array',
            'badges' => 'array',
        ];
    }

    /**
     * Retrieve the primary profile record or a sensible default instance.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self([
            'nim' => '125103XXX',
            'nama' => 'Tristan Hudi Wibisono',
            'tagline' => 'Informatics Student • Network Specialist (TKJ) • Telecom Project Control',
            'bio_ringkas' => 'Mahasiswa Teknik Informatika Universitas Paramadina dengan fondasi kuat di bidang Teknik Komputer & Jaringan (TKJ), administrasi proyek telekomunikasi, dan pengembangan web modern.',
            'bio_lengkap' => [
                'Saya adalah lulusan SMK Budhi Warman 1 dengan spesialisasi Teknik Komputer dan Jaringan (TKJ) yang kini menempuh studi S1 Teknik Informatika di Universitas Paramadina.',
                'Memiliki dasar kokoh dalam instalasi, konfigurasi, dan perawatan infrastruktur jaringan lokal (LAN), manajemen router MikroTik RouterOS via WinBox maupun CLI, serta pengendalian administrasi proyek dan perencanaan material di industri telekomunikasi.',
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
        ]);
    }
}
