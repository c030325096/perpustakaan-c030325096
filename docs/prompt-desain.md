# Prompt Desain Google Stitch - Portal Perpustakaan Kampus

Gunakan prompt berikut di Google Stitch. Setiap prompt meminta variasi **desktop (1366px)** dan **mobile (360px)** dengan gaya visual konsisten.

## 1. Halaman Publik (Beranda + Katalog)
```text
Desain UI portal Perpustakaan Kampus modern, bersih, dan profesional untuk institusi pendidikan. Buat tampilan halaman publik dengan struktur:
- Header: logo/nama perpustakaan, menu (Beranda, Profil, Berita, Pengumuman, Katalog, Usulan Buku), tombol Login Admin.
- Hero section: judul kuat, subjudul singkat, tombol CTA "Lihat Katalog", ilustrasi/foto perpustakaan.
- Section Sambutan kepala perpustakaan (foto, nama, jabatan, kutipan singkat).
- Section Berita terbaru (3 kartu) dan Pengumuman terbaru (list/card ringkas) dengan tautan "Lihat semua".
- Section Visi & Misi (dua kolom/card jelas).
- Section Program Studi (grid kartu) dan Fasilitas perpustakaan (grid dengan ikon/foto).
- Section Katalog Buku unggulan dengan search bar, filter kategori, tombol cari, hasil kartu buku, paginasi.
- Section Form Usulan Buku (nama, email, judul buku, penulis, alasan) dengan tombol kirim dan area pesan sukses.
- Footer: alamat, kontak, jam layanan, tautan cepat, media sosial, copyright.

Gaya visual: palet biru tua + hijau teal + putih, tipografi sans-serif mudah dibaca, kartu dengan radius lembut, bayangan halus, ikon sederhana. Prioritaskan keterbacaan, hierarki jelas, dan aksesibilitas.
Hasilkan dua versi layout: Desktop 1366px dan Mobile 360px (menu hamburger, section bertumpuk, tombol mudah dijangkau).
Bahasa konten: Indonesia.
```

## 2. Halaman Login Admin
```text
Desain UI halaman Login Admin untuk Portal Perpustakaan Kampus yang aman, sederhana, dan profesional.
Komponen:
- Area brand/logo perpustakaan dan judul "Masuk Dashboard".
- Form login: label Email, input email, label Password, input password dengan toggle tampil/sembunyi, opsi "Ingat saya", tautan "Lupa password?" (opsional), tombol utama "Masuk".
- Area pesan error validasi dan pesan gagal login.
- Panel samping/ilustrasi bertema perpustakaan (desktop) yang berubah menjadi header ringkas pada mobile.
- Catatan kecil keamanan/akses internal.

Gaya visual konsisten dengan halaman publik: biru tua, teal, putih, sans-serif, radius lembut, kontras tinggi.
Sertakan state: default, fokus input, error, loading pada tombol.
Hasilkan dua versi layout: Desktop 1366px dan Mobile 360px.
Bahasa konten: Indonesia.
```

## 3. Dashboard Admin
```text
Desain UI Dashboard Admin Portal Perpustakaan Kampus untuk mengelola konten dan katalog.
Struktur:
- Sidebar navigasi: Dashboard, Berita, Pengumuman, Buku, Usulan Buku, Sambutan, Visi & Misi, Program Studi, Fasilitas, Pengguna/Role (admin), Logout.
- Topbar: judul halaman, breadcrumb, profil user, badge role (Admin/Editor).
- Halaman dashboard utama: kartu statistik (jumlah buku, berita, pengumuman, usulan baru), tabel aktivitas terbaru, grafik sederhana tren usulan/pengunjung (opsional).
- Contoh halaman modul CRUD (Berita/Buku): tombol "Tambah", search/filter, tabel data dengan kolom aksi (Lihat/Edit/Hapus), paginasi, modal/form CRUD dengan field validasi.
- Contoh state akses: menu/aksi yang tidak tersedia untuk role Editor terlihat non-aktif/tersembunyi sesuai hak akses.
- Tampilkan komponen notifikasi sukses/error.

Gaya visual: clean enterprise, biru tua + teal + abu muda, tipografi sans-serif, tabel mudah dibaca, form jelas.
Prioritaskan usability untuk admin, responsif, dan konsisten dengan halaman publik.
Hasilkan dua versi layout: Desktop 1366px dan Mobile 360px (sidebar menjadi drawer/bottom nav sederhana).
Bahasa konten: Indonesia.
```

## Catatan Penggunaan
- Minta Stitch menghasilkan komponen yang mudah diimplementasikan dengan Tailwind CSS.
- Pastikan jarak sentuh tombol/link nyaman di mobile (360px).
- Pertahankan konsistensi warna, tipografi, dan gaya tombol antar halaman.
