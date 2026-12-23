<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@perpustakaan.test'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@perpustakaan.test'],
            [
                'name' => 'Editor Konten',
                'password' => Hash::make('password123'),
                'role' => 'editor',
            ]
        );

        $books = [
            [
                'title' => 'Arsitektur Sistem Informasi Kota Cerdas',
                'slug' => 'arsitektur-sistem-informasi-kota-cerdas',
                'author' => 'Dr. Hendra Wijaya',
                'publisher' => 'Penerbit Informatika Nusantara',
                'publication_year' => 2025,
                'isbn' => '978-602-1234-01-1',
                'category' => 'Sistem Informasi',
                'shelf_location' => 'Rak A-01',
                'stock' => 6,
                'available_stock' => 4,
                'description' => 'Panduan komprehensif merancang arsitektur data, IoT, dan layanan publik digital untuk pengembangan kota cerdas di Indonesia.',
                'is_featured' => true,
            ],
            [
                'title' => 'Rekayasa Web Modern dengan Laravel dan Tailwind CSS',
                'slug' => 'rekayasa-web-modern-laravel-tailwind',
                'author' => 'Arifin Noor Asyikin, M.Kom.',
                'publisher' => 'Pustaka Akademika',
                'publication_year' => 2026,
                'isbn' => '978-602-1234-02-8',
                'category' => 'Pemrograman Web',
                'shelf_location' => 'Rak B-04',
                'stock' => 8,
                'available_stock' => 5,
                'description' => 'Membahas praktik terbaik membangun aplikasi web institusi mulai dari perancangan PRD, database relasional, hingga deployment cloud.',
                'is_featured' => true,
            ],
            [
                'title' => 'Basis Data Relasional & Migrasi PostgreSQL',
                'slug' => 'basis-data-relasional-migrasi-postgresql',
                'author' => 'Siti Rahmawati, M.T.',
                'publisher' => 'Graha Ilmu',
                'publication_year' => 2024,
                'isbn' => '978-602-1234-03-5',
                'category' => 'Basis Data',
                'shelf_location' => 'Rak B-09',
                'stock' => 5,
                'available_stock' => 2,
                'description' => 'Pembahasan mendalam normalisasi, indexing, transaksi ACID, serta strategi migrasi dari MySQL ke PostgreSQL.',
                'is_featured' => true,
            ],
            [
                'title' => 'Analitik Data Perkotaan & Visualisasi Spasial',
                'slug' => 'analitik-data-perkotaan-visualisasi-spasial',
                'author' => 'Budi Santoso, Ph.D.',
                'publisher' => 'Andi Offset',
                'publication_year' => 2024,
                'isbn' => '978-602-1234-04-2',
                'category' => 'Data Sains',
                'shelf_location' => 'Rak C-02',
                'stock' => 4,
                'available_stock' => 0,
                'description' => 'Studi kasus pengolahan data transportasi, lingkungan, dan kependudukan untuk pengambilan keputusan berbasis data.',
                'is_featured' => true,
            ],
            [
                'title' => 'Keamanan Jaringan dan Tata Kelola TI Kampus',
                'slug' => 'keamanan-jaringan-tata-kelola-ti-kampus',
                'author' => 'Rizky Pratama, M.Cs.',
                'publisher' => 'Deepublish',
                'publication_year' => 2023,
                'isbn' => '978-602-1234-05-9',
                'category' => 'Keamanan Siber',
                'shelf_location' => 'Rak D-01',
                'stock' => 3,
                'available_stock' => 3,
                'description' => 'Standar pengamanan aplikasi web, kontrol akses berbasis peran (RBAC), dan audit keamanan sistem informasi.',
                'is_featured' => false,
            ],
            [
                'title' => 'Metodologi Penelitian Sistem Informasi',
                'slug' => 'metodologi-penelitian-sistem-informasi',
                'author' => 'Prof. Ahmad Fauzi',
                'publisher' => 'Erlangga',
                'publication_year' => 2025,
                'isbn' => '978-602-1234-06-6',
                'category' => 'Metodologi Riset',
                'shelf_location' => 'Rak E-03',
                'stock' => 7,
                'available_stock' => 6,
                'description' => 'Referensi utama penyusunan proposal tugas akhir, penelitian kualitatif dan kuantitatif di bidang sistem informasi.',
                'is_featured' => false,
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(['slug' => $book['slug']], $book);
        }

        $requests = [
            [
                'requester_name' => 'Sayid Luthfi',
                'requester_id_number' => '2310114001',
                'requester_email' => 'sayidluthfi@kampus.ac.id',
                'department' => 'Sistem Informasi Kota Cerdas',
                'book_title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'publisher' => "O'Reilly Media",
                'publication_year' => 2024,
                'isbn' => '978-1449373320',
                'reason' => 'Sangat dibutuhkan sebagai referensi mata kuliah arsitektur sistem terdistribusi dan basis data skala besar.',
                'status' => 'approved',
                'admin_notes' => 'Disetujui untuk pengadaan triwulan berjalan.',
            ],
            [
                'requester_name' => 'Nadia Putri',
                'requester_id_number' => '2310114018',
                'requester_email' => 'nadiaputri@kampus.ac.id',
                'department' => 'Sistem Informasi Kota Cerdas',
                'book_title' => 'Smart Cities: Spatialised Intelligence',
                'author' => 'Rob Kitchin',
                'publisher' => 'Routledge',
                'publication_year' => 2023,
                'isbn' => '978-0367489120',
                'reason' => 'Mendukung tugas akhir terkait pemetaan infrastruktur kota cerdas.',
                'status' => 'pending',
                'admin_notes' => null,
            ],
            [
                'requester_name' => 'Bagas Saputra',
                'requester_id_number' => '2210114007',
                'requester_email' => 'bagas@kampus.ac.id',
                'department' => 'Teknik Informatika',
                'book_title' => 'Clean Architecture',
                'author' => 'Robert C. Martin',
                'publisher' => 'Pearson',
                'publication_year' => 2022,
                'isbn' => '978-0134494166',
                'reason' => 'Referensi pola perancangan perangkat lunak untuk praktikum rekayasa perangkat lunak.',
                'status' => 'purchased',
                'admin_notes' => 'Buku sudah tiba dan sedang proses katalogisasi rak B-07.',
            ],
        ];

        foreach ($requests as $req) {
            BookRequest::updateOrCreate(
                ['requester_id_number' => $req['requester_id_number'], 'book_title' => $req['book_title']],
                $req
            );
        }

        $newsList = [
            [
                'title' => 'Perpustakaan Kampus Hadirkan Katalog Digital & Layanan Usulan Buku Daring',
                'slug' => 'perpustakaan-hadirkan-katalog-digital-usulan-buku',
                'excerpt' => 'Sivitas akademika kini dapat mengecek ketersediaan stok buku secara real-time dan mengusulkan koleksi baru secara online.',
                'content' => "Perpustakaan Kampus resmi meluncurkan portal katalog digital terbaru guna memudahkan mahasiswa dan dosen mencari referensi akademik.\n\nMelalui fitur Katalog Koleksi, pengguna dapat mencari berdasarkan judul, penulis, atau ISBN serta mengetahui lokasi rak secara langsung. Selain itu, fitur Usulan Buku memungkinkan mahasiswa dan dosen mengajukan judul buku baru yang dibutuhkan untuk perkuliahan dan riset.",
                'published_at' => now()->subDays(2),
                'is_published' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Workshop Literasi Informasi dan Manajemen Referensi Zotero',
                'slug' => 'workshop-literasi-informasi-manajemen-referensi-zotero',
                'excerpt' => 'Pelatihan gratis bagi mahasiswa semester III ke atas untuk menyusun sitasi karya ilmiah secara otomatis.',
                'content' => "Perpustakaan Kampus akan menyelenggarakan workshop literasi informasi bertajuk Optimalisasi Zotero untuk Penulisan Karya Ilmiah.\n\nKegiatan ini terbuka bagi seluruh mahasiswa dan dosen. Peserta akan dibimbing langsung cara menelusuri jurnal bereputasi dan mengelola daftar pustaka secara otomatis.",
                'published_at' => now()->subDays(5),
                'is_published' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Penambahan 150 Judul Koleksi Baru Bidang Kota Cerdas & AI',
                'slug' => 'penambahan-150-judul-koleksi-baru-kota-cerdas',
                'excerpt' => 'Koleksi terbaru mencakup topik Smart City, Internet of Things, Cloud Computing, dan Keamanan Siber.',
                'content' => "Sebagai bentuk dukungan terhadap kurikulum Program Studi Sistem Informasi Kota Cerdas, perpustakaan telah menambah 150 judul buku cetak dan referensi digital.\n\nSeluruh koleksi baru sudah tersedia di Rak A dan Rak B serta dapat dipinjam mulai pekan ini.",
                'published_at' => now()->subDays(9),
                'is_published' => true,
                'user_id' => $admin->id,
            ],
        ];

        foreach ($newsList as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $announcements = [
            [
                'title' => 'Jam Layanan Perpustakaan Selama Minggu Ujian Akhir Semester',
                'slug' => 'jam-layanan-perpustakaan-minggu-uas',
                'content' => 'Selama masa Ujian Akhir Semester, layanan ruang baca dan peminjaman dibuka lebih lama mulai pukul 07.30 hingga 20.00 WITA (Senin–Sabtu).',
                'priority' => 'important',
                'published_at' => now()->subDay(),
                'is_published' => true,
            ],
            [
                'title' => 'Prosedur Pengurusan Surat Bebas Pustaka Secara Online',
                'slug' => 'prosedur-surat-bebas-pustaka-online',
                'content' => 'Mahasiswa tingkat akhir wajib memastikan tidak ada tunggakan peminjaman buku sebelum mengajukan surat bebas pustaka di meja layanan sirkulasi.',
                'priority' => 'normal',
                'published_at' => now()->subDays(4),
                'is_published' => true,
            ],
            [
                'title' => 'Pemeliharaan Sistem Akses E-Journal Kampus',
                'slug' => 'pemeliharaan-sistem-akses-ejournal',
                'content' => 'Akses remote e-journal akan mengalami pemeliharaan singkat pada hari Minggu pukul 00.00–03.00 WITA.',
                'priority' => 'normal',
                'published_at' => now()->subDays(7),
                'is_published' => true,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $programs = [
            [
                'name' => 'Layanan Sirkulasi & Peminjaman Koleksi',
                'slug' => 'layanan-sirkulasi-peminjaman-koleksi',
                'summary' => 'Peminjaman, perpanjangan, dan pengembalian buku teks akademik hingga 5 eksemplar selama 14 hari.',
                'description' => 'Layanan sirkulasi melayani peminjaman mandiri maupun melalui petugas menggunakan kartu mahasiswa/dosen yang aktif.',
                'schedule' => 'Senin–Jumat, 08.00–17.00 WITA',
                'is_active' => true,
            ],
            [
                'name' => 'Klinik Literasi Informasi & Cek Plagiarisme',
                'slug' => 'klinik-literasi-informasi-cek-plagiarisme',
                'summary' => 'Pendampingan penelusuran jurnal ilmiah, manajemen referensi, dan pemeriksaan kemiripan naskah.',
                'description' => 'Pustakawan siap membantu mahasiswa menyusun strategi pencarian literatur dan pemeriksaan similarity index untuk tugas akhir.',
                'schedule' => 'Selasa & Kamis, 09.00–15.00 WITA',
                'is_active' => true,
            ],
            [
                'name' => 'Layanan Usulan Pengadaan Buku Akademik',
                'slug' => 'layanan-usulan-pengadaan-buku',
                'summary' => 'Fasilitas bagi dosen dan mahasiswa untuk mengusulkan buku referensi mata kuliah dan riset.',
                'description' => 'Setiap usulan yang masuk melalui portal akan dievaluasi oleh tim pengadaan koleksi setiap bulan.',
                'schedule' => 'Tersedia 24 Jam (Daring)',
                'is_active' => true,
            ],
        ];

        foreach ($programs as $item) {
            Program::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $facilities = [
            [
                'name' => 'Ruang Baca Utama & Zona Tenang',
                'slug' => 'ruang-baca-utama-zona-tenang',
                'description' => 'Area baca berkapasitas besar dengan pencahayaan alami, meja individu, stopkontak di setiap kursi, dan koneksi Wi-Fi kecepatan tinggi.',
                'capacity' => 120,
                'location' => 'Lantai 2 Gedung Perpustakaan',
                'is_available' => true,
            ],
            [
                'name' => 'Ruang Diskusi Kelompok (Co-Working Pod)',
                'slug' => 'ruang-diskusi-kelompok',
                'description' => 'Empat bilik diskusi kedap suara yang dilengkapi papan tulis kaca dan layar presentasi untuk kerja kelompok mahasiswa.',
                'capacity' => 32,
                'location' => 'Lantai 3 Sayap Barat',
                'is_available' => true,
            ],
            [
                'name' => 'Sudut Komputer & Akses Repository Digital',
                'slug' => 'sudut-komputer-repository-digital',
                'description' => 'Unit komputer khusus untuk penelusuran OPAC, skripsi/tugas akhir digital, dan akses basis data jurnal langganan kampus.',
                'capacity' => 24,
                'location' => 'Lantai 1 Area Sirkulasi',
                'is_available' => true,
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
