# To-Do List Full Stack (PHP REST API + SQLite)

Aplikasi web manajemen tugas (To-Do List) *full stack* ringan dengan arsitektur pemisahan *frontend* dan *backend* REST API berbasis JSON. Dibuat dan dijalankan langsung di perangkat Android menggunakan **Termux** dan **Acode**.

## Fitur Utama
- **CRUD Lengkap:** Tambah tugas baru, ubah judul tugas (*edit*), dan hapus tugas (*delete*).
- **Status & Filter Tugas:** Tandai tugas selesai atau belum selesai secara *real-time* tanpa *reload* halaman, dilengkapi filter kategori (**Semua**, **Belum Selesai**, **Selesai**).
- **Arsitektur REST API (JSON):** Pemisahan logika antara antarmuka pengguna (`index.php`) dan *endpoint* API (`api.php`) menggunakan JavaScript `fetch()`.
- **Database SQLite Otomatis:** Menggunakan SQLite (`todo.db`) yang otomatis dibuat saat pertama kali diakses tanpa perlu konfigurasi server database terpisah.
- **Desain Responsif:** Tampilan antarmuka modern yang nyaman digunakan di layar perangkat mobile maupun desktop.

## Struktur Proyek
- `index.php` — Antarmuka pengguna (*frontend*) HTML, CSS, dan JavaScript Fetch API.
- `api.php` — *Backend* REST API untuk menangani request `GET`, `POST`, `PUT`, dan `DELETE` ke database SQLite.
- `.gitignore` — Mengabaikan file database lokal (`*.db`) agar tidak ikut terunggah ke repository.

## Cara Menjalankan di Android (Termux)
1. Pastikan paket `php` dan `php-sqlite` sudah terpasang:
   ```bash
   pkg update && pkg install php php-sqlite -y