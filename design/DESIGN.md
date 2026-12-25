---
name: "Pustaka Kampus"
description: "Sistem desain portal akademik dan perpustakaan kampus dengan palet biru tua, hijau teal, dan putih yang bersih, mudah dibaca, dan profesional."
project: Campus Library Portal UI (projects/6815502606332821286)
source: Stitch MCP export
---

## Overview

Pustaka Kampus dirancang untuk menghadirkan pengalaman perpustakaan perguruan tinggi yang terpercaya, tenang, dan mudah diakses oleh mahasiswa, dosen, serta staf pengelola. Pendekatan **Corporate / Modern** memadukan hierarki tipografi yang tegas dengan permukaan putih bersih dan aksen biru tua-teal agar pencarian katalog, berita akademik, dan pengelolaan data di dashboard admin terasa efisien dan bebas distraksi.

## Colors

Palet warna berakar pada **Biru Tua Akademik** sebagai warna utama untuk otoritas institusi, dipadukan dengan **Hijau Teal** sebagai aksen interaktif yang segar, serta latar putih dan abu-abu sejuk agar teks panjang dan tabel data nyaman dibaca.

- **Primary:** Biru tua untuk header, tombol aksi utama, navigasi aktif, dan elemen identitas kampus.
- **Secondary (Teal):** Hijau teal untuk CTA sekunder, sorotan katalog, tautan aktif, dan indikator status positif.
- **Surface & Neutral:** Putih bersih untuk kartu konten dan abu-abu lembut untuk latar halaman serta pemisah halus.
- **Status:** Merah untuk error/peringatan kritis, hijau untuk konfirmasi sukses, dan amber untuk status menunggu tinjauan.

```yaml
colors:
  primary: "#0F3460"
  on-primary: "#FFFFFF"
  primary-container: "#D5E3FF"
  on-primary-container: "#001B3C"
  secondary: "#006A61"
  on-secondary: "#FFFFFF"
  secondary-container: "#89F5E7"
  on-secondary-container: "#00201D"
  tertiary: "#405F8E"
  on-tertiary: "#FFFFFF"
  surface: "#FAF9FD"
  surface-dim: "#DAD9DE"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F4F3F7"
  surface-container: "#EEEDF2"
  surface-container-high: "#E8E7EC"
  on-surface: "#1A1C1F"
  on-surface-variant: "#43474F"
  outline: "#747780"
  outline-variant: "#C3C6D0"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  success: "#006A61"
  on-success: "#FFFFFF"
  success-container: "#D2F6F1"
  on-success-container: "#00201D"
  warning: "#885126"
  on-warning: "#FFFFFF"
  warning-container: "#FFEDE3"
  on-warning-container: "#301400"
```

## Typography

Sistem tipografi memadukan **Mulish** untuk judul yang berwibawa namun ramah dengan **Instrument Sans** untuk teks isi, formulir, dan tabel data yang sangat mudah dipindai. **Source Code Pro** digunakan khusus untuk kode ISBN, nomor panggil buku, dan angka tabular pada statistik.

```yaml
typography:
  display-lg: { fontFamily: "Mulish", fontSize: 44px, fontWeight: 800, lineHeight: 52px, letterSpacing: -0.5px }
  display-lg-mobile: { fontFamily: "Mulish", fontSize: 30px, fontWeight: 800, lineHeight: 38px, letterSpacing: -0.25px }
  headline-lg: { fontFamily: "Mulish", fontSize: 32px, fontWeight: 700, lineHeight: 40px, letterSpacing: -0.25px }
  headline-md: { fontFamily: "Mulish", fontSize: 24px, fontWeight: 700, lineHeight: 32px, letterSpacing: 0px }
  headline-sm: { fontFamily: "Mulish", fontSize: 20px, fontWeight: 700, lineHeight: 28px, letterSpacing: 0px }
  title-md: { fontFamily: "Mulish", fontSize: 16px, fontWeight: 700, lineHeight: 24px, letterSpacing: 0px }
  body-lg: { fontFamily: "Instrument Sans", fontSize: 16px, fontWeight: 400, lineHeight: 26px, letterSpacing: 0px }
  body-md: { fontFamily: "Instrument Sans", fontSize: 14px, fontWeight: 400, lineHeight: 22px, letterSpacing: 0px }
  label-lg: { fontFamily: "Instrument Sans", fontSize: 14px, fontWeight: 600, lineHeight: 20px, letterSpacing: 0.1px }
  label-sm: { fontFamily: "Instrument Sans", fontSize: 12px, fontWeight: 600, lineHeight: 16px, letterSpacing: 0.2px }
  mono-sm: { fontFamily: "Source Code Pro", fontSize: 12px, fontWeight: 500, lineHeight: 18px, letterSpacing: 0px }
```

## Layout & Spacing

Halaman publik menggunakan grid 12 kolom dengan lebar maksimal `1280px` pada viewport desktop (`1366px`) dan tata letak tumpuk satu kolom pada mobile (`360px`) dengan margin sisi `16px` dan target sentuh minimal `44px`. Dashboard admin menggunakan sidebar tetap selebar `260px` pada desktop yang berubah menjadi header ringkas dan navigasi bawah/drawer pada mobile. Skala spasi berbasis kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui lapisan tonal (`surface` ke `surface-container-lowest`) yang dipadukan dengan garis tepi tipis `outline-variant` dan bayangan ambient sangat halus (`shadow-sm`) pada kartu interaktif serta modal agar antarmuka tetap ringan, bersih, dan terstruktur.

## Shapes

Sudut membulat lembut (`8px` hingga `12px`) memberi kesan modern dan mudah didekati tanpa mengurangi ketegasan institusional. Tombol aksi dan input menggunakan radius `8px`, kartu menggunakan `12px`, dan badge status menggunakan `9999px`.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan terukur: perubahan status hover dan fokus selesai dalam `120ms`, sedangkan kemunculan modal atau panel notifikasi menggunakan kurva deselerasi `220ms`. Tidak ada animasi dekoratif berulang.

```yaml
motion:
  state-change: { duration: 120ms, delay: 0ms, timingFunction: ease-out }
  surface-enter: { duration: 220ms, delay: 0ms, timingFunction: cubic-bezier(0.2, 0, 0, 1) }
  surface-exit: { duration: 150ms, delay: 0ms, timingFunction: cubic-bezier(0.3, 0, 1, 1) }
```

## Voice & Content Strategy

Seluruh teks antarmuka menggunakan Bahasa Indonesia baku yang komunikatif, jelas, dan sopan.

- **Nada:** Informatif, terstruktur, dan membantu (contoh: "Lihat Katalog", "Usulan berhasil dikirim", "Periksa kembali format email Anda").
- **Kapitalisasi:** *Sentence case* untuk paragraf dan pesan notifikasi; *Title Case* ringkas untuk judul seksi, label menu, dan tombol aksi utama.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas (`Masuk Dashboard`, `Kirim Usulan`, `Tambah Buku`, `Simpan Perubahan`).
- **Format Angka & Tanggal:** Gunakan pemisah ribuan titik (`14.280 buku`) dan format tanggal Indonesia (`24 Des 2026`).
