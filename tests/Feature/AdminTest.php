<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Announcement;
use App\Models\GalleryItem;
use App\Models\Agenda;
use App\Models\VillageProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_public_role_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'public']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_create_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Warga Baru',
                'email' => 'warga@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'public',
            ])
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'warga@example.com',
            'role' => 'public',
        ]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_database_seeder_does_not_create_a_default_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', [
            'email' => 'admin@desasingajaya.id',
        ]);
    }

    public function test_admin_can_be_provisioned_with_a_unique_interactive_password(): void
    {
        $password = 'unique-admin-password-2026';

        $this->artisan('admin:create')
            ->expectsQuestion('Administrator name', 'New Administrator')
            ->expectsQuestion('Administrator email', 'new-admin@example.com')
            ->expectsQuestion('Password (minimum 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->assertSuccessful();

        $admin = User::where('email', 'new-admin@example.com')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));
    }

    public function test_admin_can_create_and_publish_news(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/posts', [
                'title' => 'Gotong Royong Desa',
                'excerpt' => 'Warga melaksanakan gotong royong.',
                'content' => 'Seluruh warga mengikuti kegiatan gotong royong.',
                'status' => 'published',
            ])
            ->assertRedirect('/admin/posts');

        $post = Post::where('slug', 'gotong-royong-desa')->firstOrFail();

        $this->assertSame($admin->id, $post->author_id);
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);

        $this->get('/berita/gotong-royong-desa')
            ->assertOk()
            ->assertSee('Gotong Royong Desa')
            ->assertSee('Berita dan informasi terkini Desa Singajaya.');
    }

    public function test_draft_news_is_not_visible_to_public(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $post = Post::create([
            'author_id' => $admin->id,
            'title' => 'Berita Draf',
            'slug' => 'berita-draf',
            'content' => 'Isi draf',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get("/berita/{$post->slug}")
            ->assertNotFound();
    }

    public function test_public_news_can_be_searched_by_title_and_content(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Post::create([
            'author_id' => $admin->id,
            'title' => 'Panen Manggis Desa',
            'slug' => 'panen-manggis-desa',
            'excerpt' => 'Kabar hasil panen warga.',
            'content' => 'Kegiatan perkebunan manggis berlangsung di desa.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Post::create([
            'author_id' => $admin->id,
            'title' => 'Gotong Royong Warga',
            'slug' => 'gotong-royong-warga',
            'content' => 'Warga membersihkan lingkungan desa.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Post::create([
            'author_id' => $admin->id,
            'title' => 'Manggis Rahasia',
            'slug' => 'manggis-rahasia',
            'content' => 'Berita yang masih berupa draf.',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get('/berita?q=manggis')
            ->assertOk()
            ->assertSee('Panen Manggis Desa')
            ->assertDontSee('Gotong Royong Warga')
            ->assertDontSee('Manggis Rahasia')
            ->assertSee('name="q"', false)
            ->assertSee('value="manggis"', false);

        $this->get('/berita?q=perkebunan')
            ->assertOk()
            ->assertSee('Panen Manggis Desa')
            ->assertDontSee('Gotong Royong Warga');
    }

    public function test_admin_can_create_and_publish_announcement_without_a_public_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/announcements', [
                'title' => 'Pemberitahuan Musyawarah Desa',
                'excerpt' => 'Musyawarah akan dilaksanakan Sabtu pagi.',
                'content' => 'Seluruh warga diundang hadir dalam musyawarah desa.',
                'status' => 'published',
            ])
            ->assertRedirect('/admin/announcements');

        $announcement = Announcement::where('slug', 'pemberitahuan-musyawarah-desa')->firstOrFail();

        $this->assertSame($admin->id, $announcement->author_id);
        $this->assertSame('published', $announcement->status);
        $this->assertNotNull($announcement->published_at);
        $this->assertDatabaseHas('announcements', ['slug' => 'pemberitahuan-musyawarah-desa']);
    }

    public function test_announcement_public_pages_are_unavailable(): void
    {
        $this->get('/pengumuman')->assertNotFound();
        $this->get('/pengumuman/pemberitahuan')->assertNotFound();
    }

    public function test_admin_can_upload_and_publish_gallery_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/gallery', [
                'title' => 'Kerja Bakti Desa',
                'description' => 'Warga membersihkan lingkungan desa.',
                'image' => UploadedFile::fake()->image('kerja-bakti.jpg'),
                'is_published' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect('/admin/gallery');

        $galleryItem = GalleryItem::where('title', 'Kerja Bakti Desa')->firstOrFail();

        $this->assertSame($admin->id, $galleryItem->author_id);
        $this->assertTrue($galleryItem->is_published);
        Storage::disk('public')->assertExists($galleryItem->image);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Kerja Bakti Desa');
    }

    public function test_unpublished_gallery_photo_is_not_visible_to_public(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $galleryItem = GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Draf',
            'description' => 'Belum dipublikasikan',
            'image' => 'gallery/draft.jpg',
            'is_published' => false,
            'sort_order' => 10,
        ]);

        $this->get('/galeri')
            ->assertOk()
            ->assertDontSee('Foto Draf');
    }

    public function test_admin_can_create_and_publish_agenda_without_a_public_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/agendas', [
                'title' => 'Musyawarah Perencanaan Desa',
                'description' => 'Pembahasan rencana pembangunan desa.',
                'location' => 'Balai Desa',
                'starts_at' => '2027-01-15 09:00',
                'ends_at' => '2027-01-15 12:00',
                'status' => 'published',
            ])
            ->assertRedirect('/admin/agendas');

        $agenda = Agenda::where('slug', 'musyawarah-perencanaan-desa')->firstOrFail();

        $this->assertSame($admin->id, $agenda->author_id);
        $this->assertSame('published', $agenda->status);
        $this->assertDatabaseHas('agendas', ['slug' => 'musyawarah-perencanaan-desa']);
    }

    public function test_agenda_public_pages_are_unavailable(): void
    {
        $this->get('/agenda')->assertNotFound();
        $this->get('/agenda/musyawarah')->assertNotFound();
    }

    public function test_homepage_shows_latest_published_news_and_hides_drafts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Post::create([
            'author_id' => $admin->id,
            'title' => 'Berita Ringkasan',
            'slug' => 'berita-ringkasan',
            'content' => 'Berita yang tampil di beranda.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Post::create([
            'author_id' => $admin->id,
            'title' => 'Berita Draf Rahasia',
            'slug' => 'berita-draf-rahasia',
            'content' => 'Draf tidak tampil.',
            'status' => 'draft',
        ]);
        Announcement::create([
            'author_id' => $admin->id,
            'title' => 'Pengumuman Ringkasan',
            'slug' => 'pengumuman-ringkasan',
            'content' => 'Pengumuman yang tampil di beranda.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Ringkasan',
            'image' => 'gallery/ringkasan.jpg',
            'is_published' => true,
            'sort_order' => 1,
        ]);
        Agenda::create([
            'author_id' => $admin->id,
            'title' => 'Agenda Ringkasan',
            'slug' => 'agenda-ringkasan',
            'starts_at' => now()->addDay(),
            'status' => 'published',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Selamat Datang di')
            ->assertSee('± 531,26 ha')
            ->assertSee('5 dusun')
            ->assertSee('5.405 jiwa')
            ->assertSee('1.989 KK')
            ->assertSee('Wilujeng Sumping, Warga Desa Singajaya')
            ->assertSee('Assalamu’alaikum warahmatullahi wabarakatuh.')
            ->assertSee('Luas Wilayah')
            ->assertSee('Jamal Abdul Nasir')
            ->assertSee('Kepala Desa Singajaya · 2021–2027')
            ->assertSeeInOrder([
                'Wilujeng Sumping, Warga Desa Singajaya',
                'Berita Terbaru',
                'Berita Ringkasan',
            ])
            ->assertSee('Jelajahi')
            ->assertSee('Wilayah')
            ->assertDontSee('Pengumuman Terbaru')
            ->assertDontSee('Pengumuman Ringkasan')
            ->assertDontSee('Agenda Ringkasan')
            ->assertDontSee('Foto Ringkasan')
            ->assertDontSee('Berita Draf Rahasia');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Ringkasan')
            ->assertSee('Informasi dan kegiatan terkini Desa Singajaya.')
            ->assertDontSee('Berita Draf Rahasia');
        $this->get('/pengumuman')->assertNotFound();
        $this->get('/agenda')->assertNotFound();
        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Foto Ringkasan')
            ->assertSee('Dokumentasi kegiatan dan keindahan Desa Singajaya.');
        $this->get('/wilayah')
            ->assertOk()
            ->assertSee('Wilayah Administratif')
            ->assertSee('± 531,26 ha')
            ->assertSee('5.405 jiwa')
            ->assertSee('1.989 KK');
        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Mengenal lebih dekat Desa Singajaya.')
            ->assertSee('href="#profile-section-sejarah"', false)
            ->assertSee('id="profile-section-sarana"', false)
            ->assertSee('berdiri pada tahun 1980')
            ->assertSee('531,26 ha')
            ->assertSee('Tarunajaya')
            ->assertSee('5.405')
            ->assertSee('1.989')
            ->assertSee('Desa Sirnajaya, Kecamatan Sukaraja')
            ->assertSee('Karya Mukti')
            ->assertSee('Produksi opak');
    }

    public function test_admin_can_update_village_profile(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put('/admin/profil-desa', [
                'name' => 'Desa Harmoni',
                'district' => 'Cibalong',
                'regency' => 'Kabupaten Tasikmalaya',
                'province' => 'Jawa Barat',
                'address' => 'Kantor Desa Singajaya',
                'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
                'service_hours' => "Senin-Jumat\n08.00-15.00",
                'area_hectares' => '531.26',
                'hamlet_count' => '5',
                'population_count' => '5405',
                'family_count' => '1989',
                'history' => 'Desa ini berdiri sejak lama.',
                'vision' => 'Desa mandiri dan sejahtera.',
                'mission' => "Meningkatkan pelayanan\nMemajukan ekonomi warga",
                'geography' => 'Wilayah berbukit dan pertanian.',
                'potential' => 'Pertanian dan UMKM.',
            ])
            ->assertRedirect('/admin/profil-desa');

        $this->assertDatabaseHas('village_profiles', [
            'name' => 'Desa Harmoni',
            'address' => 'Kantor Desa Singajaya',
            'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
            'service_hours' => "Senin-Jumat\n08.00-15.00",
            'area_hectares' => 531.26,
            'hamlet_count' => 5,
            'population_count' => 5405,
            'family_count' => 1989,
        ]);

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('Profil Desa')
            ->assertSee('Sejarah Desa')
            ->assertSee('berdiri pada tahun 1980')
            ->assertSee('Visi dan Misi')
            ->assertSee('Visi Desa Singajaya')
            ->assertDontSee('Visi 2027')
            ->assertSee('Potensi Unggulan')
            ->assertSee('Salah satu hasil alam lokal yang menjadi potensi unggulan desa.')
            ->assertSee('Olahan pangan yang menjadi salah satu potensi usaha masyarakat.')
            ->assertSee('Bagian dari kekayaan budaya masyarakat Desa Singajaya.')
            ->assertDontSee('Identitas Desa')
            ->assertDontSee('Desa mandiri dan sejahtera.');

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Kantor Desa Singajaya')
            ->assertSee('Senin-Jumat')
            ->assertSee('08.00-15.00')
            ->assertSee('https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9');

        $this->get('/')
            ->assertOk()
            ->assertSee('Desa Harmoni')
            ->assertSee('Informasi Layanan Desa')
            ->assertSee('Kantor Desa Singajaya')
            ->assertSee('± 531,26 ha')
            ->assertSee('5 dusun')
            ->assertSee('5.405 jiwa')
            ->assertSee('1.989 KK');

        $this->get('/wilayah')
            ->assertOk()
            ->assertSee('Informasi wilayah administratif dan data Desa Harmoni.')
            ->assertSee('Wilayah Administratif')
            ->assertSee('± 531,26 ha')
            ->assertSee('5.405 jiwa');
    }

    public function test_admin_can_save_headman_greeting_and_photo_for_homepage(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put('/admin/profil-desa', [
                'name' => 'Desa Singajaya',
                'area_hectares' => '531.26',
                'hamlet_count' => '5',
                'population_count' => '5405',
                'family_count' => '1989',
                'headman_name' => 'Budi Santoso',
                'headman_position' => 'Kepala Desa',
                'headman_period' => '2023-2029',
                'headman_greeting' => 'Mari membangun Desa Singajaya bersama.',
                'headman_photo' => UploadedFile::fake()->image('kepala-desa.jpg'),
            ])
            ->assertRedirect('/admin/profil-desa');

        $profile = VillageProfile::firstOrFail();
        $this->assertSame('Budi Santoso', $profile->headman_name);
        $this->assertSame('Kepala Desa', $profile->headman_position);
        $this->assertSame('2023-2029', $profile->headman_period);
        $this->assertSame('Mari membangun Desa Singajaya bersama.', $profile->headman_greeting);
        Storage::disk('public')->assertExists($profile->headman_photo);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sambutan Kepala Desa')
            ->assertSee('Budi Santoso')
            ->assertSee('Kepala Desa · 2023-2029')
            ->assertSee('Mari membangun Desa Singajaya bersama.')
            ->assertSee('Selengkapnya');
    }
}
