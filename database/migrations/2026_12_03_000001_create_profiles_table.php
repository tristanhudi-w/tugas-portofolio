<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_data_pribadi', function (Blueprint $table): void {
            $table->id();
            $table->string('nim', 30)->default('125103XXX');
            $table->string('nama', 150);
            $table->string('tagline', 200);
            $table->text('bio_ringkas')->nullable();
            $table->json('bio_lengkap')->nullable();
            $table->string('fokus_utama', 150)->default('Network Engineering (MikroTik) & Pengembangan Web Laravel');
            $table->string('pendekatan', 150)->default('5 Langkah Metodologi Kerja Berorientasi Hasil (QA & On-Track)');
            $table->string('status_kerja', 200)->nullable();
            $table->string('domisili', 100)->default('Jakarta, Indonesia');
            $table->string('telepon', 40)->nullable()->default('8999-031-789');
            $table->text('whatsapp_url')->nullable();
            $table->string('email', 100)->default('tristan.wibi@gmail.com');
            $table->text('github_url')->nullable();
            $table->text('instagram_url')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->text('website_url')->nullable();
            $table->string('footer_text', 150)->default('THW — Tristan Hudi Wibisono | Informatics & Network Specialist');
            $table->string('copyright_text', 150)->default('© 2026 Tristan Hudi Wibisono. Seluruh hak cipta dilindungi.');
            $table->json('badges')->nullable();
            $table->string('avatar', 255)->default('images/tristan_hudi.png');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
