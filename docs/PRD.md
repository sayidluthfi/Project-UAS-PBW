# Product Requirements Document (PRD)
## Portal Institusi: Perpustakaan Kampus (Project No. 22)

- **Mahasiswa**: Sayid Luthfi
- **Program Studi**: Sistem Informasi Kota Cerdas (Semester III)
- **Mata Kuliah**: Praktik Web (Dosen Pengampu: Arifin Noor Asyikin)
- **Stack Teknologi**: Laravel (12/13), Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel

---

## 1. Latar Belakang & Tujuan
Portal Perpustakaan Kampus dibangun sebagai pusat informasi digital dan layanan koleksi pustaka bagi mahasiswa, dosen, dan sivitas akademika. Selain menyediakan profil institusi, berita, pengumuman, layanan, dan fasilitas, portal ini memiliki **modul khusus** berupa **Katalog Koleksi Buku (`books`)** dengan pencarian & filter, serta **Form Usulan Buku (`book_requests`)** agar sivitas akademika dapat mengusulkan pengadaan buku baru secara daring.

---

## 2. Fitur Publik
1. **Beranda (`/`)**:
   - **Hero Section**: Tajuk utama perpustakaan, ringkasan layanan, tombol cepat ke Katalog Koleksi dan Usulan Buku, serta pencarian cepat katalog.
   - **Sambutan Kepala Perpustakaan**: Profil singkat dan pesan sambutan.
   - **Visi & Misi**: Tujuan dan arah layanan perpustakaan kampus.
   - **Katalog Pilihan**: 4–6 buku unggulan terbaru dengan status ketersediaan stok.
   - **Berita Terbaru & Pengumuman**: Ringkasan berita dan pengumuman penting terkini.
   - **Program Layanan & Fasilitas**: Ringkasan layanan unggulan (literasi informasi, bebas pustaka, akses e-journal) dan fasilitas ruang baca/diskusi.
   - **Footer**: Alamat, jam operasional, kontak, dan tautan navigasi cepat.
2. **Katalog Koleksi (`/katalog` & `/katalog/{slug}`)**:
   - Pencarian berdasarkan judul, penulis, penerbit, atau ISBN.
   - Filter berdasarkan kategori dan status ketersediaan (`tersedia` / `habis`).
   - Paginasi daftar buku.
   - Halaman detail buku (`/katalog/{slug}`) menampilkan informasi bibliografi lengkap, lokasi rak, stok tersedia, dan sinopsis.
3. **Form Usulan Buku (`/usulan-buku`)**:
   - Formulir publik untuk mengusulkan buku baru (Nama Pengusul, NIM/NIP, Email, Program Studi/Unit, Judul Buku, Penulis, Penerbit, Tahun Terbit, ISBN, Alasan Usulan).
   - Validasi di sisi server dan penyimpanan ke tabel `book_requests` dengan status awal `pending`.
   - Menampilkan daftar ringkas status usulan terbaru (judul buku, pengusul, prodi, status) tanpa mengekspos email pribadi.
4. **Berita (`/berita` & `/berita/{slug}`)** & **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**:
   - Daftar terpaginasi, slug unik, dan halaman detail.
5. **Profil, Layanan & Fasilitas (`/profil`, `/layanan`, `/fasilitas`)**:
   - Informasi visi-misi, struktur/sambutan, daftar program layanan, dan fasilitas perpustakaan.

---

## 3. Fitur Admin & Hak Akses (Role-Based Access Control)
Sistem memiliki autentikasi berbasis sesi dan dua role pada tabel `users` (`role`: `admin` | `editor`):

| Modul / Fitur | `admin` | `editor` |
| --- | :---: | :---: |
| Dashboard Statistik (`/admin`) | Ya | Ya |
| CRUD Berita (`news`) | Ya | Ya |
| CRUD Pengumuman (`announcements`) | Ya | Ya |
| CRUD Program Layanan (`programs`) | Ya | Ya |
| CRUD Fasilitas (`facilities`) | Ya | Ya |
| CRUD Katalog Buku (`books`) | Ya | Ya |
| Kelola & Ubah Status Usulan Buku (`book_requests`) | Ya | Ya |
| Manajemen Pengguna (`users`) | **Ya** | **Ditolak (403 Forbidden)** |

---

## 4. Struktur Data (Database Schema)
Selain tabel `users` (dengan kolom tambahan `role` default `'editor'`), sistem memiliki **6 tabel utama**:

1. **`books`** (Modul Khusus - Katalog Koleksi)
   - `id`, `title`, `slug` (unique), `author`, `publisher`, `publication_year`, `isbn`, `category`, `shelf_location`, `stock`, `available_stock`, `cover_image` (nullable), `description`, `is_featured`, `timestamps`
2. **`book_requests`** (Modul Khusus - Form Usulan Buku)
   - `id`, `requester_name`, `requester_id_number`, `requester_email`, `department`, `book_title`, `author`, `publisher`, `publication_year`, `isbn`, `reason`, `status` (`pending`|`approved`|`rejected`|`purchased`), `admin_notes`, `timestamps`
3. **`news`** (Berita Perpustakaan)
   - `id`, `title`, `slug` (unique), `excerpt`, `content`, `thumbnail`, `published_at`, `is_published`, `user_id` (FK), `timestamps`
4. **`announcements`** (Pengumuman)
   - `id`, `title`, `slug` (unique), `content`, `priority` (`normal`|`important`), `published_at`, `is_published`, `timestamps`
5. **`programs`** (Program & Layanan Perpustakaan)
   - `id`, `name`, `slug` (unique), `summary`, `description`, `schedule`, `is_active`, `timestamps`
6. **`facilities`** (Fasilitas Perpustakaan)
   - `id`, `name`, `slug` (unique), `description`, `capacity`, `location`, `image`, `is_available`, `timestamps`

---

## 5. Kriteria Selesai (Acceptance Criteria)
1. Seluruh halaman publik (beranda, katalog koleksi, detail buku, form usulan buku, berita, pengumuman, profil, layanan, fasilitas) berjalan tanpa error dan responsif pada lebar `360px` dan `1366px`.
2. Seluruh CRUD admin dan editor berjalan dengan validasi server, paginasi, serta generate **slug unik** otomatis.
3. Role `editor` ditolak dengan status HTTP `403` saat mengakses route manajemen pengguna (`/admin/users*`).
4. Minimal 5 feature test (`php artisan test`) lulus seluruhnya.
5. Konfigurasi mendukung PostgreSQL (Supabase) dan penyimpanan gambar siap diarahkan ke Supabase Storage / deployment Vercel tanpa menyimpan kredensial `.env` ke Git.
