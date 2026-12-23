# AGENTS.md — Panduan Kerja Agen untuk Portal Perpustakaan Kampus

## 1. Ringkasan Proyek
Proyek ini adalah **Portal Perpustakaan Kampus** (Project UAS No. 22) yang dibangun menggunakan **Laravel, Blade, Tailwind CSS, Alpine.js**, dengan database **MySQL** (lokal) dan **PostgreSQL** (Supabase) untuk produksi.

## 2. Aturan Arsitektur & Konvensi Kode
- **Framework**: Gunakan konvensi standar Laravel (Eloquent ORM, Form Validation di Controller/Request, Blade Components/Layouts, Named Routes).
- **Frontend**:
  - Gunakan **Tailwind CSS** untuk seluruh styling dan pastikan responsif pada viewport mobile `360px` dan desktop `1366px`.
  - Gunakan **Alpine.js** untuk interaktivitas ringan di sisi klien (toggle menu mobile, dropdown, modal konfirmasi, filter cepat, tab).
  - Jangan gunakan framework SPA (React/Vue); seluruh tampilan harus berupa **Blade templates**.
- **Database & Slug**:
  - Semua konten publik (`books`, `news`, `announcements`, `programs`, `facilities`) wajib memiliki kolom `slug` yang **unik**.
  - Gunakan paginasi (`paginate()`) untuk daftar katalog, usulan buku, berita, pengumuman, dan tabel admin.
- **Keamanan & Hak Akses**:
  - Middleware `auth` melindungi seluruh route `/admin/*`.
  - Middleware `role:admin` wajib dipasang pada route manajemen pengguna (`/admin/users*`) agar user dengan role `editor` mendapat respons **403 Forbidden**.
  - Jangan pernah melakukan commit file `.env`, API key, atau password ke repositori Git.
- **Pengujian**:
  - Setiap perubahan fitur utama atau hak akses wajib diverifikasi dengan `php artisan test`.
  - Minimal terdapat 5 feature test yang mencakup halaman publik, modul khusus (`books` dan `book_requests`), autentikasi/CRUD admin, dan penolakan `403` untuk `editor` pada manajemen pengguna.
