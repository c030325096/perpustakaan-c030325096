<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookSuggestion;
use App\Models\Facility;
use App\Models\LibraryProfile;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->create(['name'=>'Admin','email'=>'admin@example.test','password'=>Hash::make('password'),'role'=>'admin']);
    }

    private function editor(): User
    {
        return User::query()->create(['name'=>'Editor','email'=>'editor@example.test','password'=>Hash::make('password'),'role'=>'editor']);
    }

    public function test_editor_can_crud_news_announcements_and_books(): void
    {
        Storage::fake('public');
        $editor = $this->editor();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Berita A', 'body' => 'Isi berita', 'is_published' => '1', 'image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertRedirect(route('admin.news.index'));
        $news = News::query()->firstOrFail();
        $this->assertSame('berita-a', $news->slug);
        $this->assertTrue(Storage::disk('public')->exists($news->image));

        $this->actingAs($editor)->put(route('admin.news.update', $news), [
            'title' => 'Berita A', 'body' => 'Isi berubah', 'is_published' => '1',
        ])->assertRedirect(route('admin.news.index'));
        $this->assertSame('berita-a', $news->fresh()->slug);

        $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman A', 'body' => 'Isi', 'is_published' => '1',
        ])->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseHas('announcements', ['slug' => 'pengumuman-a']);

        $this->actingAs($editor)->post(route('admin.books.store'), [
            'title' => 'Buku A', 'author' => 'Penulis', 'stock' => 2, 'total' => 3, 'is_published' => '1', 'cover' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect(route('admin.books.index'));
        $book = Book::query()->firstOrFail();
        $this->assertSame('buku-a', $book->slug);

        $this->actingAs($editor)->delete(route('admin.books.destroy', $book))->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_editor_gets_403_for_admin_only_modules(): void
    {
        $editor = $this->editor();
        $program = StudyProgram::query()->create(['name'=>'TI','slug'=>'ti','book_count'=>0]);
        $facility = Facility::query()->create(['name'=>'Ruang Baca']);
        $suggestion = BookSuggestion::query()->create(['name'=>'A','email'=>'a@a.test','program_studi'=>'TI','category'=>'Umum','book_title'=>'X','author'=>'Y','reason'=>'Z','status'=>'baru']);

        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.profile.edit'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.book-suggestions.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.study-programs.store'), ['name'=>'Baru'])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.facilities.update', $facility), ['name'=>'X'])->assertForbidden();
        $this->actingAs($editor)->patch(route('admin.book-suggestions.update', $suggestion), ['status'=>'diproses'])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.book-suggestions.destroy', $suggestion))->assertForbidden();
        $this->assertDatabaseHas('study_programs', ['id'=>$program->id]);
    }

    public function test_admin_can_manage_study_program_facility_profile_and_suggestions(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Sistem Informasi', 'icon' => 'school', 'book_count' => 10,
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['slug' => 'sistem-informasi']);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Ruang Baca', 'description' => 'Nyaman', 'image' => UploadedFile::fake()->image('f.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::query()->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($facility->image));

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'hero_title' => 'Perpustakaan', 'vision' => 'Visi', 'mission' => "Misi 1\nMisi 2", 'email' => 'lib@example.test',
        ])->assertRedirect(route('admin.profile.edit'));
        $this->assertDatabaseHas('library_profiles', ['hero_title' => 'Perpustakaan', 'email' => 'lib@example.test']);

        $suggestion = BookSuggestion::query()->create(['name'=>'A','email'=>'a@a.test','program_studi'=>'TI','category'=>'Umum','book_title'=>'X','author'=>'Y','reason'=>'Z','status'=>'baru']);
        $this->actingAs($admin)->patch(route('admin.book-suggestions.update', $suggestion), ['status'=>'diproses'])
            ->assertRedirect(route('admin.book-suggestions.show', $suggestion));
        $this->assertSame('diproses', $suggestion->fresh()->status);
        $this->actingAs($admin)->delete(route('admin.book-suggestions.destroy', $suggestion))->assertRedirect(route('admin.book-suggestions.index'));
        $this->assertDatabaseMissing('book_suggestions', ['id'=>$suggestion->id]);
    }

    public function test_slug_is_unique_when_title_conflicts(): void
    {
        $editor = $this->editor();
        News::query()->create(['title'=>'Judul Sama','slug'=>'judul-sama','body'=>'x','is_published'=>true]);
        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Judul Sama', 'body' => 'Isi lain', 'is_published' => '1',
        ])->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseHas('news', ['slug' => 'judul-sama-2']);
    }

    public function test_validation_rejects_invalid_book_input(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->post(route('admin.books.store'), [
            'title' => '', 'author' => '', 'stock' => -1, 'total' => -5, 'year' => '20',
        ])->assertSessionHasErrors(['title','author','stock','total','year']);
    }
}

