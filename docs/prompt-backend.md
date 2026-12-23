# Prompt Backend — Portal Perpustakaan Kampus

Bangun backend Laravel berdasarkan `docs/PRD.md`:

1. **Database & Migrations**:
   - Tambahkan kolom `role` (`admin` / `editor`, default `editor`) pada tabel `users`.
   - Buat 6 tabel utama: `books`, `book_requests`, `news`, `announcements`, `programs`, `facilities`.
   - Pastikan kolom `slug` bersifat `unique` pada `books`, `news`, `announcements`, `programs`, dan `facilities`.
2. **Models & Seeders**:
   - Buat Eloquent Model dengan `$fillable`, casts, relasi, dan helper generate slug unik otomatis.
   - Buat Seeder untuk 2 akun uji (`admin@perpustakaan.test` role `admin`, `editor@perpustakaan.test` role `editor`) serta data contoh realistis untuk semua 6 tabel.
3. **Autentikasi & Middleware Role**:
   - Login/logout berbasis session Laravel (`/login`, `/logout`).
   - Middleware `EnsureUserHasRole` (`role:admin`) yang mengembalikan HTTP `403` jika role `editor` mengakses `/admin/users*`.
4. **Controllers & Validasi Server**:
   - `PublicController`: beranda, katalog + filter/pencarian + detail buku, form & simpan usulan buku, berita, pengumuman, profil, layanan, fasilitas.
   - `Admin\DashboardController`, `Admin\BookController`, `Admin\BookRequestController`, `Admin\NewsController`, `Admin\AnnouncementController`, `Admin\ProgramController`, `Admin\FacilityController`, `Admin\UserController` (khusus `admin`).
   - Semua input divalidasi di sisi server dan menggunakan paginasi.
5. **Feature Tests (`tests/Feature/`)**:
   - Minimal 5 feature test: akses halaman publik & pencarian katalog, submit form usulan buku valid & gagal validasi, login & CRUD buku oleh admin/editor, akses manajemen pengguna oleh admin (200), dan penolakan akses manajemen pengguna oleh editor (403).
