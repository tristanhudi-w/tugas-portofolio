-- =============================================================================
-- Skema Database Portofolio Laravel 13 — Tristan Hudi Wibisono
-- Engine: MySQL / MariaDB
-- =============================================================================

CREATE DATABASE IF NOT EXISTS db_portofolio_tristan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_portofolio_tristan;

CREATE TABLE IF NOT EXISTS tbl_data_pribadi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) DEFAULT '125103XXX',
    nama VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NOT NULL,
    bio_ringkas TEXT NULL,
    bio_lengkap JSON NULL,
    fokus_utama VARCHAR(150) NULL,
    pendekatan VARCHAR(150) NULL,
    status_kerja VARCHAR(200) NULL,
    domisili VARCHAR(100) DEFAULT 'Jakarta, Indonesia',
    telepon VARCHAR(40) DEFAULT '8999-031-789',
    whatsapp_url TEXT NULL,
    email VARCHAR(100) DEFAULT 'tristan.wibi@gmail.com',
    github_url TEXT NULL,
    instagram_url TEXT NULL,
    linkedin_url TEXT NULL,
    website_url TEXT NULL,
    footer_text VARCHAR(150) NULL,
    copyright_text VARCHAR(150) NULL,
    badges JSON NULL,
    avatar VARCHAR(255) DEFAULT 'images/tristan_hudi.png',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_portofolio (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor VARCHAR(10) DEFAULT '01',
    nama VARCHAR(150) NOT NULL,
    singkatan VARCHAR(10) DEFAULT 'PRJ',
    kategori VARCHAR(80) NOT NULL,
    gambar VARCHAR(255) NULL,
    meta VARCHAR(100) NULL,
    deskripsi TEXT NULL,
    studi_kasus TEXT NULL,
    teknologi JSON NULL,
    peran VARCHAR(80) NULL,
    status VARCHAR(50) DEFAULT 'Aktif',
    link_url TEXT NULL,
    link_text VARCHAR(100) NULL,
    fitur_kunci JSON NULL,
    tahun VARCHAR(50) NULL,
    is_featured TINYINT(1) DEFAULT 1,
    urutan INT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_pendidikan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jurusan VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(50) NOT NULL,
    deskripsi TEXT NULL,
    urutan INT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_skill (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor VARCHAR(10) DEFAULT '01',
    kategori VARCHAR(50) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    detail TEXT NOT NULL,
    level TINYINT UNSIGNED DEFAULT 80,
    urutan INT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_pengalaman (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    posisi VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    kategori VARCHAR(80) DEFAULT 'Magang Industri',
    periode VARCHAR(50) NOT NULL,
    deskripsi TEXT NULL,
    urutan INT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_kontak (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(50) NULL,
    kategori VARCHAR(50) DEFAULT 'magang',
    subjek VARCHAR(200) NULL,
    layanan VARCHAR(50) DEFAULT 'jaringan',
    pesan TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
