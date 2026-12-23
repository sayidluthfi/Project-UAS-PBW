<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_pages_and_catalog_search_work(): void
    {
        $book = Book::create([
            'title' => 'Sistem Informasi Kota Cerdas',
            'slug' => 'sistem-informasi-kota-cerdas',
            'author' => 'Hendra Wijaya',
            'category' => 'Sistem Informasi',
            'stock' => 4,
            'available_stock' => 2,
            'is_featured' => true,
        ]);

        News::create([
            'title' => 'Berita Perpustakaan',
            'slug' => 'berita-perpustakaan',
            'content' => 'Konten berita perpustakaan kampus.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Pengumuman UAS',
            'slug' => 'pengumuman-uas',
            'content' => 'Jam buka diperpanjang.',
            'priority' => 'important',
            'published_at' => now(),
            'is_published' => true,
        ]);

        Program::create([
            'name' => 'Layanan Sirkulasi',
            'slug' => 'layanan-sirkulasi',
            'description' => 'Peminjaman buku.',
            'is_active' => true,
        ]);

        Facility::create([
            'name' => 'Ruang Baca',
            'slug' => 'ruang-baca',
            'description' => 'Ruang baca tenang.',
            'is_available' => true,
        ]);

        $this->get('/')->assertOk()->assertSee($book->title);
        $this->get('/katalog?q=Kota+Cerdas')->assertOk()->assertSee($book->title);
        $this->get('/katalog/' . $book->slug)->assertOk()->assertSee('Hendra Wijaya');
        $this->get('/berita')->assertOk()->assertSee('Berita Perpustakaan');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman UAS');
        $this->get('/profil')->assertOk();
        $this->get('/layanan')->assertOk()->assertSee('Layanan Sirkulasi');
        $this->get('/fasilitas')->assertOk()->assertSee('Ruang Baca');
    }

    public function test_public_book_request_form_validates_and_saves(): void
    {
        $this->post('/usulan-buku', [])
            ->assertSessionHasErrors(['requester_name', 'requester_email', 'book_title', 'reason']);

        $response = $this->post('/usulan-buku', [
            'requester_name' => 'Sayid Luthfi',
            'requester_id_number' => '2310114001',
            'requester_email' => 'sayid@kampus.ac.id',
            'department' => 'Sistem Informasi Kota Cerdas',
            'book_title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'publisher' => 'Prentice Hall',
            'publication_year' => 2023,
            'isbn' => '978-0132350884',
            'reason' => 'Dibutuhkan untuk referensi pemrograman terstruktur.',
        ]);

        $response->assertRedirect(route('book-requests.create'));
        $this->assertDatabaseHas('book_requests', [
            'book_title' => 'Clean Code',
            'status' => 'pending',
        ]);
    }

    public function test_editor_can_create_books_with_unique_slug(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->post('/admin/books', [
            'title' => 'Buku Panduan Laravel',
            'author' => 'Penulis Satu',
            'category' => 'Pemrograman',
            'stock' => 5,
            'available_stock' => 5,
        ])->assertRedirect(route('admin.books.index'));

        $this->actingAs($editor)->post('/admin/books', [
            'title' => 'Buku Panduan Laravel',
            'author' => 'Penulis Dua',
            'category' => 'Pemrograman',
            'stock' => 3,
            'available_stock' => 3,
        ])->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('books', ['slug' => 'buku-panduan-laravel']);
        $this->assertDatabaseHas('books', ['slug' => 'buku-panduan-laravel-2']);
    }

    public function test_editor_can_update_book_request_status(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $bookRequest = BookRequest::create([
            'requester_name' => 'Mahasiswa Uji',
            'requester_id_number' => '2310114099',
            'requester_email' => 'mhs@kampus.ac.id',
            'department' => 'SIKC',
            'book_title' => 'Smart City Architecture',
            'author' => 'John Doe',
            'reason' => 'Referensi tugas akhir.',
            'status' => 'pending',
        ]);

        $this->actingAs($editor)
            ->put(route('admin.book-requests.update', $bookRequest), [
                'status' => 'approved',
                'admin_notes' => 'Disetujui untuk pengadaan.',
            ])
            ->assertRedirect(route('admin.book-requests.index'));

        $this->assertDatabaseHas('book_requests', [
            'id' => $bookRequest->id,
            'status' => 'approved',
        ]);
    }

    public function test_editor_is_forbidden_from_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru@kampus.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
    }

    public function test_admin_can_access_and_create_user_in_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editorbaru@kampus.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'editorbaru@kampus.ac.id',
            'role' => 'editor',
        ]);
    }
}
