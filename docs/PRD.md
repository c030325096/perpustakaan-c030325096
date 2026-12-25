# PRD Portal Perpustakaan Kampus

## 1. Ringkasan
Portal Perpustakaan Kampus adalah aplikasi web untuk menampilkan informasi perpustakaan dan mengelola katalog buku secara daring. Aplikasi dibangun dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js. Basis data menggunakan MySQL untuk pengembangan lokal dan PostgreSQL (Supabase) untuk lingkungan online. Kode dan query harus kompatibel dengan keduanya.

## 2. Tujuan
- Menyediakan halaman publik yang informatif dan mudah diakses.
- Memudahkan admin mengelola konten dan data buku.
- Menyediakan fitur usulan buku dari pengunjung.
- Menjamin akses berbasis peran yang aman dan jelas.

## 3. Pengguna & Peran
### 3.1 Pengunjung (Publik)
- Mengakses informasi kampus/perpustakaan.
- Mencari dan melihat detail buku.
- Mengirim usulan buku.

### 3.2 Admin
- Hak akses: penuh untuk semua modul.
- Dapat CRUD: berita, pengumuman, profil/sambutan, visi-misi, program studi, fasilitas, buku/katalog, usulan buku (lihat/kelola status/hapus), dan pengguna/role (jika modul disediakan).

### 3.3 Editor
- Hak akses terbatas: hanya modul **Berita**, **Pengumuman**, dan **Buku**.
- Tidak dapat mengakses modul lain (mis. sambutan, visi-misi, program studi, fasilitas, usulan buku, pengaturan/pengguna).
- Upaya akses ke modul terlarang harus ditolak dengan respons `403 Forbidden`.

## 4. Ruang Lingkup Fitur
### 4.1 Publik
- **Beranda/Hero**: banner utama, CTA ke katalog.
- **Sambutan**: sambutan kepala/pengelola perpustakaan.
- **Berita**: daftar dan detail berita.
- **Pengumuman**: daftar dan detail pengumuman.
- **Visi & Misi**: konten visi dan misi perpustakaan.
- **Program Studi**: daftar/informasi program studi terkait.
- **Fasilitas**: daftar fasilitas perpustakaan.
- **Footer**: kontak, alamat, jam layanan, tautan penting, media sosial (jika ada).
- **Katalog Buku**:
  - Pencarian (judul/penulis/kata kunci).
  - Filter (minimal: kategori; opsional tambahan seperti tahun/ketersediaan jika data tersedia).
  - Paginasi.
  - Halaman detail buku (metadata lengkap, deskripsi/sinopsis, ketersediaan).
- **Form Usulan Buku**:
  - Input pengunjung (nama, email, judul buku, penulis, alasan/usulan; field dapat disesuaikan).
  - Tersimpan ke database untuk ditinjau admin.
  - Pesan sukses/gagal yang jelas.

### 4.2 Admin (Dashboard)
- Autentikasi login/logout.
- CRUD Berita (buat, lihat, ubah, hapus).
- CRUD Pengumuman.
- CRUD Sambutan/profil konten beranda.
- CRUD Visi & Misi.
- CRUD Program Studi.
- CRUD Fasilitas.
- CRUD Buku/Katalog.
- Kelola Usulan Buku (lihat daftar, detail, ubah status/tindak lanjut, hapus).
- Manajemen akses berbasis role (admin/editor).

## 5. Kebutuhan Fungsional
- Semua form memiliki **validasi server-side**.
- Slug untuk konten yang memakai URL ramah (berita, pengumuman, buku, dan entitas lain yang relevan) harus **unik**.
- Pencarian katalog tidak case-sensitive secara fungsional dan aman dari input tidak valid.
- Paginasi digunakan pada daftar data publik/admin yang berpotensi banyak.
- Status/aksi CRUD memberikan umpan balik (flash message).
- Soft delete opsional; jika tidak digunakan, hapus permanen harus aman dan terkonfirmasi di UI.
- Konten publik hanya menampilkan data yang dipublikasikan/aktif (jika ada status).

## 6. Kebutuhan Non-Fungsional
- **Teknologi**: Laravel 13, Blade, Tailwind CSS, Alpine.js.
- **Database**: MySQL (lokal) dan PostgreSQL Supabase (online). Migrasi, query, dan fitur harus berjalan di keduanya.
- **Responsif**: tampilan usable dan rapi pada lebar **360px** (mobile) dan **1366px** (desktop).
- **Aksesibilitas dasar**: kontras cukup, label form jelas, navigasi keyboard dasar.
- **Keamanan**: CSRF aktif, validasi input, proteksi route admin dengan auth + authorization, password di-hash.
- **Kinerja**: paginasi untuk daftar, eager loading seperlunya, hindari N+1 query.

## 7. Hak Akses (Matrix)
| Modul/Fitur | Publik | Editor | Admin |
|---|---:|---:|---:|
| Lihat halaman publik | Ya | Ya | Ya |
| Kirim usulan buku | Ya | Ya | Ya |
| Login dashboard | Tidak | Ya | Ya |
| CRUD Berita | Tidak | Ya | Ya |
| CRUD Pengumuman | Tidak | Ya | Ya |
| CRUD Buku | Tidak | Ya | Ya |
| CRUD Sambutan/Visi-Misi/Prodi/Fasilitas | Tidak | Tidak | Ya |
| Kelola Usulan Buku | Tidak | Tidak | Ya |
| Kelola pengguna/role | Tidak | Tidak | Ya |

Catatan: middleware/ policy/gate wajib menegakkan aturan ini di level route dan aksi.

## 8. Model Data (Garis Besar)
- **users**: name, email, password, role (admin/editor).
- **news**: title, slug (unik), excerpt/body, image (opsional), published_at/status.
- **announcements**: title, slug (unik), body, published_at/status.
- **books**: title, slug (unik), author, publisher, year, isbn, category, synopsis, cover (opsional), stock/status.
- **book_suggestions**: name, email, book_title, author, message, status.
- **profiles/settings/content**: sambutan, visi-misi, kontak/footer (bisa tabel tunggal atau terpisah).
- **study_programs**: name, description.
- **facilities**: name, description, image (opsional).

## 9. Pengujian
Minimal **5 feature test**, termasuk:
1. Editor dapat mengakses/CRUD modul berita (berhasil).
2. Editor mendapat **403** saat mengakses modul terlarang (mis. fasilitas/program studi/usulan buku/pengguna).
3. Publik dapat melihat daftar katalog dan melakukan pencarian/filter/paginasi.
4. Publik dapat mengirim form usulan buku dengan data valid (tersimpan).
5. Validasi server menolak input tidak valid (mis. field wajib kosong/format salah) pada modul kritikal (buku/usulan/berita).

Tambahan yang disarankan: test keunikan slug dan test akses admin ke semua modul.

## 10. Kriteria Selesai (Definition of Done)
- Semua fitur publik dan admin pada ruang lingkup tersedia dan dapat digunakan.
- Role admin dan editor berjalan sesuai matrix hak akses; editor dipastikan mendapat 403 untuk modul terlarang.
- Validasi server-side aktif di semua form CRUD dan form usulan buku.
- Slug unik tervalidasi dan teruji.
- Query/migrasi berjalan di MySQL lokal dan PostgreSQL Supabase (tanpa fitur SQL yang tidak kompatibel).
- Minimal 5 feature test lulus, termasuk skenario editor 403.
- UI responsif dan layak pakai pada lebar 360px dan 1366px.
- Tidak ada secret/`.env` yang di-commit; konfigurasi environment terdokumentasi.
- Halaman utama, katalog, detail, login, dan dashboard dapat diakses tanpa error fatal.
