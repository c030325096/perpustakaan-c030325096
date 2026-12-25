# AGENTS.md - Aturan Kerja Proyek

## Ruang Lingkup
Dokumen ini berlaku untuk seluruh perubahan di repo `perpustakaan`.

## Aturan Coding
- Gunakan konvensi Laravel 13: controller/resource route, Form Request untuk validasi, policy/gate/middleware untuk otorisasi, Eloquent untuk akses data.
- Gunakan Blade + Tailwind CSS + Alpine.js untuk UI; jaga komponen tetap sederhana dan konsisten.
- Ikuti gaya kode yang sudah ada; jangan tambah komentar kode kecuali diminta.
- Jangan gunakan dependency baru kecuali benar-benar perlu; cek dulu `composer.json`/`package.json`.
- Semua input pengguna divalidasi di server (Form Request/validator), termasuk form publik.
- Pastikan slug unik untuk entitas yang memakai slug; tangani bentrok slug dengan aman.
- Terapkan kontrol akses berbasis peran (admin/editor) di route dan aksi.
- Jaga responsivitas (minimal layak di 360px dan 1366px).
- Hindari N+1 query (gunakan eager loading saat perlu) dan pertahankan paginasi pada daftar.

## Kompatibilitas Database (Wajib)
- Semua migration dan query harus berjalan di **MySQL** (lokal) dan **PostgreSQL Supabase** (online).
- Hindari SQL mentah yang spesifik vendor; jika terpaksa, sediakan alternatif yang kompatibel.
- Gunakan tipe kolom, fungsi, dan perilaku yang didukung keduanya (perhatikan perbedaan boolean, `ilike`, collation, date function, dan auto-increment/identity).
- Jangan mengandalkan case-sensitivity default MySQL; buat pencarian/filter yang berperilaku konsisten lintas DB.
- Uji perubahan data utama dengan skenario yang relevan pada kedua target database bila memungkinkan.

## Keamanan & Environment
- **Jangan commit `.env`** atau secret/kredensial apa pun.
- Gunakan `.env.example` untuk dokumentasi variabel konfigurasi.
- Jangan log atau hardcode API key, password, token, atau kredensial Supabase.

## Pengujian & Verifikasi
- Tambah/ubah feature test untuk perilaku penting (termasuk otorisasi 403 untuk editor).
- Jalankan test yang relevan sebelum selesai: `php artisan test`.
- Jika ada perubahan frontend/build, jalankan build yang sesuai (`npm run build`) bila diperlukan.

## Workflow Git
- Jangan commit kecuali diminta pengguna.
- Jangan amend commit kecuali diminta pengguna.
- Jangan ubah kode di luar kebutuhan tugas.
