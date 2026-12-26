<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\LibraryProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function editor(): User
    {
        return User::query()->create([
            'name' => 'Editor',
            'email' => 'editor@example.test',
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);
    }

    public function test_katalog_page_displays_published_books(): void
    {
        Book::query()->create([
            'title' => 'Pemrograman Laravel',
            'slug' => 'pemrograman-laravel',
            'author' => 'Andi',
            'category' => 'Teknologi',
            'stock' => 2,
            'total' => 2,
            'is_published' => true,
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('Pemrograman Laravel');
    }

    public function test_catalog_search_filters_books(): void
    {
        Book::query()->create([
            'title' => 'Pemrograman Laravel',
            'slug' => 'pemrograman-laravel',
            'author' => 'Andi',
            'category' => 'Teknologi',
            'stock' => 2,
            'total' => 2,
            'is_published' => true,
        ]);
        Book::query()->create([
            'title' => 'Dasar Akuntansi',
            'slug' => 'dasar-akuntansi',
            'author' => 'Budi',
            'category' => 'Ekonomi',
            'stock' => 1,
            'total' => 1,
            'is_published' => true,
        ]);

        $response = $this->get(route('catalog.index', ['q' => 'Laravel']));

        $response->assertOk();
        $response->assertSee('Pemrograman Laravel');
        $response->assertDontSee('Dasar Akuntansi');
    }

    public function test_public_book_suggestion_is_stored(): void
    {
        $response = $this->post(route('suggestions.store'), [
            'nama' => 'Mahasiswa Satu',
            'email' => 'mhs@example.test',
            'prodi' => 'Sistem Informasi',
            'kategori' => 'Teknologi',
            'judul' => 'Clean Code',
            'penulis' => 'Robert C. Martin',
            'alasan' => 'Diperlukan untuk referensi kuliah.',
            'tahun' => '2008',
            'isbn' => '9780132350884',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('book_suggestions', [
            'email' => 'mhs@example.test',
            'book_title' => 'Clean Code',
            'status' => 'baru',
        ]);
    }

    public function test_book_suggestion_validation_fails_for_invalid_input(): void
    {
        $response = $this->from(route('suggestions.create'))->post(route('suggestions.store'), [
            'nama' => '',
            'email' => 'bukan-email',
            'prodi' => '',
            'kategori' => '',
            'judul' => '',
            'penulis' => '',
            'alasan' => '',
            'tahun' => '20',
        ]);

        $response->assertRedirect(route('suggestions.create'));
        $response->assertSessionHasErrors(['nama', 'email', 'prodi', 'kategori', 'judul', 'penulis', 'alasan', 'tahun']);
        $this->assertDatabaseCount('book_suggestions', 0);
    }

    public function test_editor_gets_403_on_admin_users_page(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_home_uses_greeting_photo_from_s3_url(): void
    {
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.url' => 'https://cdn.example.test/uploads',
        ]);

        LibraryProfile::query()->create([
            'greeting_photo' => 'profile/kepala.jpg',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('https://cdn.example.test/uploads/profile/kepala.jpg', false);
    }

    public function test_home_displays_greeting_content_from_profile(): void
    {
        LibraryProfile::query()->create([
            'greeting_name' => 'Prof. Ahmad Fauzi, M.Pd.',
            'greeting_title' => 'Kepala Perpustakaan Politeknik Negeri Banjarmasin',
            'greeting_body' => 'Selamat datang di perpustakaan kami.',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('alt="Prof. Ahmad Fauzi, M.Pd."', false);
        $response->assertSee('Prof. Ahmad Fauzi, M.Pd.');
        $response->assertSee('Selamat datang di perpustakaan kami.');
        $response->assertDontSee('Dr. Ratna Sari, M.Lib.');
    }

    public function test_home_uses_default_greeting_content_when_empty(): void
    {
        LibraryProfile::query()->create([
            'greeting_name' => null,
            'greeting_title' => null,
            'greeting_body' => null,
            'greeting_photo' => null,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('alt="Dr. Ratna Sari, M.Lib."', false);
        $response->assertSee('Dr. Ratna Sari, M.Lib.');
        $response->assertSee('Kepala Perpustakaan Politeknik Negeri Banjarmasin');
        $response->assertSee('Selamat datang di Pustaka Kampus.');
    }

    public function test_home_uses_default_greeting_photo_when_empty(): void
    {
        LibraryProfile::query()->create([
            'greeting_photo' => null,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(e('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80'), false);
    }

    public function test_admin_can_add_book(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.books.store'), [
            'title' => 'Basis Data Lanjut',
            'author' => 'Citra',
            'publisher' => 'Penerbit Kampus',
            'year' => '2024',
            'isbn' => '9780000000001',
            'category' => 'Teknologi',
            'stock' => 3,
            'total' => 5,
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseHas('books', [
            'title' => 'Basis Data Lanjut',
            'author' => 'Citra',
            'slug' => 'basis-data-lanjut',
        ]);
    }
}
