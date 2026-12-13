# The Forest Island Purwokerto — Website Promosi & CMS

Website promosi dinamis berbasis **Content Management System (CMS)** untuk objek wisata **The Forest Island Purwokerto** (Jl. Raya Baturraden No. Km. 6, Dusun I Pandak, Kec. Baturraden, Kabupaten Banyumas, Jawa Tengah).

Proyek ini dikembangkan untuk memenuhi Tugas Besar mata kuliah **Pengembangan Aplikasi Web (PAW)**, Program Studi S1 Sistem Informasi (SI-09-A), Fakultas Rekayasa Industri, Telkom University Purwokerto.

---

## Anggota Kelompok 8 & Pembagian Modul

| No | Nama | NIM | Modul Tanggung Jawab | Branch Git | Endpoint REST API |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | Abdiel Satria Pambudi | 109062500119 | Wahana & Fasilitas | `feat/wahana` | `GET /api/wahana`, `GET /api/wahana/{id}` |
| 2 | Zaffa Muhammad Al Faqih | 109062500067 | Galeri Foto | `feat/galeri` | `GET /api/galeri`, `GET /api/galeri/{id}` |
| 3 | Muhammad Ardra Farros | 109062500036 | Beranda, Autentikasi, Dashboard & Manajemen User Admin | `feat/manajemen-user` | `GET /api/users`, `GET /api/users/{id}` |
| 4 | Naufal Oktafiano | 109062500137 | Tiket & Promo | `feat/promo` | `GET /api/promo`, `GET /api/promo/{id}` |

---

## Teknologi yang Digunakan

* **Backend:** Laravel (PHP 8.3)
* **Database:** MySQL (via Laragon)
* **Frontend:** Blade Template Engine, Bootstrap 5 (CDN), Bootstrap Icons, Google Fonts (*Plus Jakarta Sans*)
* **Version Control:** Git & GitHub (*feature branch workflow*)

---

## Panduan Instalasi Lokal (Laragon + MySQL)

1. **Clone repository dan masuk ke folder proyek:**
   ```powershell
   git clone [https://github.com/ArdraFarr/TubesPAW8-TFI2.git](https://github.com/ArdraFarr/TubesPAW8-TFI2.git)
   cd TubesPAW8-TFI2