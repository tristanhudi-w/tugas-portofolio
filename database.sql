-- =============================================================================
-- Skema Database Portofolio Laravel 13 — Tristan Hudi Wibisono
-- Engine: PostgreSQL / Supabase
-- =============================================================================

CREATE TABLE IF NOT EXISTS tbl_data_pribadi (
    id SERIAL PRIMARY KEY,
    nim VARCHAR(30) DEFAULT '125103XXX',
    nama VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NOT NULL,
    bio_ringkas TEXT,
    bio_lengkap JSONB,
    fokus_utama VARCHAR(150),
    pendekatan VARCHAR(150),
    status_kerja VARCHAR(200),
    domisili VARCHAR(100) DEFAULT 'Jakarta, Indonesia',
    telepon VARCHAR(40) DEFAULT '8999-031-789',
    whatsapp_url TEXT,
    email VARCHAR(100) DEFAULT 'tristan.wibi@gmail.com',
    github_url TEXT,
    instagram_url TEXT,
    linkedin_url TEXT,
    website_url TEXT,
    footer_text VARCHAR(150),
    copyright_text VARCHAR(150),
    badges JSONB,
    avatar VARCHAR(255) DEFAULT 'images/tristan_hudi.png',
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS tbl_portofolio (
    id SERIAL PRIMARY KEY,
    nomor VARCHAR(10) DEFAULT '01',
    nama VARCHAR(150) NOT NULL,
    singkatan VARCHAR(10) DEFAULT 'PRJ',
    kategori VARCHAR(80) NOT NULL,
    gambar VARCHAR(255),
    meta VARCHAR(100),
    deskripsi TEXT,
    studi_kasus TEXT,
    teknologi JSONB,
    peran VARCHAR(80),
    status VARCHAR(50) DEFAULT 'Aktif',
    link_url TEXT,
    link_text VARCHAR(100),
    fitur_kunci JSONB,
    tahun VARCHAR(50),
    is_featured BOOLEAN DEFAULT TRUE,
    urutan INT DEFAULT 1,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS tbl_pendidikan (
    id SERIAL PRIMARY KEY,
    jurusan VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 1,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS tbl_skill (
    id SERIAL PRIMARY KEY,
    nomor VARCHAR(10) DEFAULT '01',
    kategori VARCHAR(50) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    detail TEXT NOT NULL,
    level SMALLINT DEFAULT 80,
    urutan INT DEFAULT 1,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS tbl_pengalaman (
    id SERIAL PRIMARY KEY,
    posisi VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    kategori VARCHAR(80) DEFAULT 'Magang Industri',
    periode VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 1,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS tbl_kontak (
    id BIGSERIAL PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(50),
    kategori VARCHAR(50) DEFAULT 'magang',
    subjek VARCHAR(200),
    layanan VARCHAR(50) DEFAULT 'jaringan',
    pesan TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);
