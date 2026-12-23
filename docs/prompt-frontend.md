# Prompt Frontend — Portal Perpustakaan Kampus

Buat seluruh tampilan frontend menggunakan **Laravel Blade**, **Tailwind CSS**, dan **Alpine.js** berdasarkan `docs/PRD.md`:

1. **Layout Utama (`resources/views/layouts/app.blade.php`)**:
   - Navbar responsif dengan menu mobile berbasis Alpine.js (`x-data="{ open: false }"`), rapi pada lebar `360px` dan `1366px`.
   - Footer institusi berisi alamat perpustakaan, jam layanan, kontak, dan tautan cepat.
2. **Halaman Beranda (`home.blade.php`)**:
   - Hero section dengan form pencarian langsung ke `/katalog`, tombol ke `/usulan-buku`.
   - Bagian Sambutan Kepala Perpustakaan dan Visi-Misi.
   - Katalog Pilihan (`$featuredBooks`), Berita Terbaru (`$latestNews`), Pengumuman (`$announcements`), Program Layanan (`$programs`), dan Fasilitas (`$facilities`).
3. **Halaman Katalog (`/katalog` & `/katalog/{slug}`)**:
   - Form filter pencarian (`q`, `category`, `availability`), grid buku responsif, badge stok tersedia, dan paginasi.
   - Detail buku menampilkan cover/placeholder, ISBN, penerbit, tahun, kategori, lokasi rak, stok, dan sinopsis.
4. **Halaman Usulan Buku (`/usulan-buku`)**:
   - Form pengajuan usulan buku dengan tampilan pesan error validasi per field (`@error`) dan alert sukses.
   - Tabel/daftar ringkas status usulan buku terbaru (`pending`, `approved`, `rejected`, `purchased`).
5. **Halaman Berita, Pengumuman, Profil, Layanan, dan Fasilitas**:
   - Terpaginasi untuk daftar berita dan pengumuman, serta halaman detail dengan slug unik.
