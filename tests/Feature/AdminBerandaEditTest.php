<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\KontenBeranda;
use Database\Seeders\KontenBerandaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBerandaEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_homepage_content_and_publish_it_immediately(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->seed(KontenBerandaSeeder::class);
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.beranda.preview'))
            ->assertOk()
            ->assertSee('Mode Admin:')
            ->assertSee('Edit Beranda')
            ->assertDontSee('id="admin-sidebar"', false)
            ->assertSee('data-mobile-menu-toggle', false)
            ->assertSee('aria-label="Buka menu"', false)
            ->assertSee('id="mobile-navigation"', false)
            ->assertSee('name="gallery_images[]" accept=', false);

        $hero = KontenBeranda::where('section_key', 'hero')->firstOrFail();
        $this->put(route('admin.beranda.update', $hero), [
            'judul' => 'Judul Hero Baru',
            'isi_konten' => 'Deskripsi hero baru.',
            'gambar' => UploadedFile::fake()->create('hero.jpg', 10, 'image/jpeg'),
            'status_tampil' => 'Tampil',
        ])->assertRedirect(route('admin.beranda.preview'))
            ->assertSessionHas('success');

        $hero->refresh();
        $this->assertSame($admin->id_admin, $hero->id_admin);
        $this->assertNotEmpty($hero->updated_at);
        Storage::disk('public')->assertExists($hero->gambar);
        $this->get(route('home'))->assertSee('Judul Hero Baru')->assertSee('Deskripsi hero baru.');

        $this->put(route('admin.beranda.update', $hero), [
            'judul' => 'Judul Hero Baru',
            'isi_konten' => 'Deskripsi hero baru.',
            'status_tampil' => 'Disembunyikan',
        ])->assertRedirect(route('admin.beranda.preview'));

        $this->get(route('home'))->assertDontSee('Judul Hero Baru');
        $this->get(route('admin.beranda.preview'))
            ->assertSee('Judul Hero Baru')
            ->assertSee('Disembunyikan dari pengunjung');
    }

    public function test_admin_can_add_multiple_gallery_photos_at_once(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->seed(KontenBerandaSeeder::class);
        $this->actingAs($admin, 'admin');

        $galleryHeading = KontenBeranda::where('section_key', 'gallery.heading')->firstOrFail();
        $this->put(route('admin.beranda.update', $galleryHeading), [
            'judul' => $galleryHeading->judul,
            'isi_konten' => $galleryHeading->isi_konten,
            'status_tampil' => 'Tampil',
            'gallery_images' => [
                UploadedFile::fake()->create('gallery-one.jpg', 10, 'image/jpeg'),
                UploadedFile::fake()->create('gallery-two.jpg', 10, 'image/jpeg'),
            ],
        ])->assertRedirect(route('admin.beranda.preview'));

        $photos = KontenBeranda::where('section_key', 'like', 'gallery.photo.%')
            ->whereNotNull('gambar')
            ->where('gambar', '!=', '')
            ->get();

        $this->assertCount(2, $photos);
        foreach ($photos as $photo) {
            Storage::disk('public')->assertExists($photo->gambar);
            $this->get(route('home'))->assertSee('storage/' . $photo->gambar, false);
        }
    }

    public function test_admin_can_edit_gallery_photo_without_a_description(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->seed(KontenBerandaSeeder::class);
        $this->actingAs($admin, 'admin');

        $photo = KontenBeranda::where('section_key', 'gallery.photo.1')->firstOrFail();

        $this->put(route('admin.beranda.update', $photo), [
            'judul' => 'Foto Galeri Diperbarui',
            'status_tampil' => 'Tampil',
            'gambar' => UploadedFile::fake()->create('gallery-updated.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('admin.beranda.preview'))
            ->assertSessionHas('success');

        $photo->refresh();
        $this->assertSame('', $photo->isi_konten);
        $this->assertSame('Foto Galeri Diperbarui', $photo->judul);
        Storage::disk('public')->assertExists($photo->gambar);
    }

    public function test_replacing_homepage_image_removes_the_previous_file(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->seed(KontenBerandaSeeder::class);
        $this->actingAs($admin, 'admin');

        $hero = KontenBeranda::where('section_key', 'hero')->firstOrFail();
        $this->put(route('admin.beranda.update', $hero), [
            'judul' => $hero->judul,
            'isi_konten' => $hero->isi_konten,
            'status_tampil' => 'Tampil',
            'gambar' => UploadedFile::fake()->create('hero-old.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('admin.beranda.preview'));

        $hero->refresh();
        $oldImage = $hero->gambar;

        $this->put(route('admin.beranda.update', $hero), [
            'judul' => $hero->judul,
            'isi_konten' => $hero->isi_konten,
            'status_tampil' => 'Tampil',
            'gambar' => UploadedFile::fake()->create('hero-new.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('admin.beranda.preview'));

        $hero->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($hero->gambar);
    }

    public function test_visitors_cannot_access_admin_edit_mode(): void
    {
        $this->get(route('admin.beranda.preview'))->assertRedirect(route('admin.login'));
    }

    private function createAdmin(): Admin
    {
        $adminId = DB::table('admin')->insertGetId([
            'username' => 'Admin Test',
            'email' => 'beranda-admin@example.test',
            'password' => bcrypt('password'),
            'created_at' => now(),
        ]);

        return Admin::findOrFail($adminId);
    }
}
