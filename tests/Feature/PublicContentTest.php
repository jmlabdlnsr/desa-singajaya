<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\User;
use App\Models\VillageProfile;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_panel_requires_authentication_and_legacy_routes_are_removed(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
        $this->get('/login')->assertNotFound();
        $this->post('/logout')->assertNotFound();
    }

    public function test_public_users_cannot_access_the_filament_panel(): void
    {
        $publicUser = User::factory()->create(['role' => 'public']);

        $this->actingAs($publicUser)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_administrators_can_access_the_filament_panel(): void
    {
        $admin = User::factory()->create([
            'name' => 'Jamal Abdul Nasir',
            'role' => 'admin',
        ]);

        foreach (range(1, 2) as $number) {
            Post::create([
                'author_id' => $admin->id,
                'title' => "Berita Terbit {$number}",
                'slug' => "berita-terbit-{$number}",
                'content' => 'Isi berita.',
                'status' => 'published',
                'published_at' => now(),
            ]);
        }

        foreach (range(1, 3) as $number) {
            Post::create([
                'author_id' => $admin->id,
                'title' => "Draf {$number}",
                'slug' => "draf-{$number}",
                'content' => 'Isi draf.',
                'status' => 'draft',
                'published_at' => null,
            ]);
        }

        foreach (range(1, 5) as $number) {
            GalleryItem::create([
                'author_id' => $admin->id,
                'title' => "Foto Tayang {$number}",
                'image' => "gallery/foto-{$number}.jpg",
                'is_published' => true,
                'sort_order' => $number,
            ]);
        }
        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Draf',
            'image' => 'gallery/foto-draf.jpg',
            'is_published' => false,
            'sort_order' => 6,
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeInOrder([
                'Konten Situs',
                'Beranda',
                'Profil Desa',
                'Pemerintahan',
                'Berita',
                'Galeri',
                'Kontak',
                'Manajemen Pengguna',
                'Akun Administrator',
            ])
            ->assertSee('fi-welcome-widget', false)
            ->assertDontSee('fi-account-widget', false)
            ->assertSee('fi-sidebar-footer', false)
            ->assertSee('Dashboard')
            ->assertSee("Selamat datang, {$admin->name}!")
            ->assertSee($admin->name)
            ->assertSee('JAN')
            ->assertSee('Administrator')
            ->assertSee('Keluar')
            ->assertSee('Ringkasan Konten Situs')
            ->assertSee('Berita Aktif')
            ->assertSee('Draf Berita')
            ->assertSee('Galeri Tayang')
            ->assertSee('Draf Foto')
            ->assertSee('2')
            ->assertSee('3')
            ->assertSee('5');

        $this->post(Filament::getLogoutUrl())->assertRedirect();
        $this->assertGuest();
    }

    public function test_dashboard_shows_summary_recent_content_and_quick_actions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan Konten Situs')
            ->assertSee('Berita Aktif')
            ->assertSee('Draf Berita')
            ->assertSee('Galeri Tayang')
            ->assertSee('Draf Foto')
            ->assertDontSee('Berita yang tampil di halaman Berita')
            ->assertDontSee('Berita yang belum ditampilkan')
            ->assertDontSee('Foto yang tampil di halaman Galeri')
            ->assertDontSee('Foto yang belum ditampilkan')
            ->assertSee('Konten Terbaru')
            ->assertSeeInOrder([
                'Ringkasan Konten Situs',
                'Konten Terbaru',
                'Log Aktivitas',
            ])
            ->assertSee('Berita Terbaru')
            ->assertSee('Foto Galeri Terbaru')
            ->assertSee('Tulis Berita')
            ->assertSee('/admin/berita/create', false)
            ->assertSee('Tambah Foto Galeri')
            ->assertSee('/admin/galeri/create', false)
            ->assertSee('Belum ada berita.')
            ->assertSee('Belum ada foto galeri.')
            ->assertDontSee('Berita Terjadwal')
            ->assertSee('0');
    }

    public function test_dashboard_lists_recent_news_and_gallery_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $post = Post::create([
            'author_id' => $admin->id,
            'title' => 'Berita Terbaru Dashboard',
            'slug' => 'berita-terbaru-dashboard',
            'content' => 'Isi berita.',
            'status' => 'draft',
        ]);
        $galleryItem = GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Terbaru Dashboard',
            'image' => 'gallery/foto-dashboard.jpg',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Berita Terbaru Dashboard')
            ->assertSee('Foto Terbaru Dashboard')
            ->assertSee('Draf')
            ->assertSee('Tayang')
            ->assertSee('/admin/berita/'.$post->id.'/edit', false)
            ->assertSee('/admin/galeri/'.$galleryItem->id.'/edit', false);
    }

    public function test_dashboard_lists_recent_activity_with_actor_and_changed_fields(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Aktivitas',
            'role' => 'admin',
        ]);
        $this->actingAs($admin);

        $post = Post::create([
            'author_id' => $admin->id,
            'title' => 'Berita Awal',
            'slug' => 'berita-awal',
            'content' => 'Konten berita.',
            'status' => 'draft',
        ]);
        $post->update([
            'title' => 'Berita Diperbarui',
            'status' => 'published',
        ]);
        $post->delete();

        $galleryItem = GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Kegiatan',
            'image' => 'gallery/kegiatan.jpg',
            'is_published' => false,
        ]);
        $galleryItem->update(['is_published' => true]);

        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );
        $profile->update(['vision' => 'Visi desa diperbarui.']);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Log Aktivitas')
            ->assertSee('Admin Aktivitas')
            ->assertSee('mengubah profil desa')
            ->assertSee('Perubahan: visi')
            ->assertSee('mengubah berita')
            ->assertSee('Berita Diperbarui')
            ->assertSee('Perubahan: judul, status')
            ->assertSee('menghapus berita')
            ->assertSee('menambahkan berita')
            ->assertSee('Berita Awal')
            ->assertSee('mengubah foto galeri')
            ->assertSee('Perubahan: status tayang');
    }

    public function test_database_seeder_does_not_create_a_default_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', [
            'email' => 'admin@desasingajaya.id',
        ]);
    }

    public function test_administrator_can_be_provisioned_for_the_future_panel(): void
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

        $this->get("/berita/{$post->slug}")->assertNotFound();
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

    public function test_announcement_public_pages_are_unavailable(): void
    {
        $this->get('/pengumuman')->assertNotFound();
        $this->get('/pengumuman/pemberitahuan')->assertNotFound();
    }

    public function test_unpublished_gallery_photo_is_not_visible_to_public(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        GalleryItem::create([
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

    public function test_agenda_public_pages_are_unavailable(): void
    {
        $this->get('/agenda')->assertNotFound();
        $this->get('/agenda/musyawarah')->assertNotFound();
    }

    public function test_public_footer_navigation_matches_the_main_navigation(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match('/<nav\b[^>]*aria-label="Navigasi footer"[^>]*>(.*?)<\/nav>/s', $html, $footerNavigation);
        $this->assertNotEmpty($footerNavigation);

        preg_match_all('/<a\b[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>/s', $footerNavigation[1], $footerLinks, PREG_SET_ORDER);

        $this->assertSame([
            route('home'),
            route('profile.index'),
            route('government.index'),
            route('posts.index'),
            route('gallery.index'),
            route('contact.index'),
        ], array_column($footerLinks, 1));
        $this->assertSame([
            'Beranda',
            'Profil Desa',
            'Pemerintahan',
            'Berita',
            'Galeri',
            'Kontak',
        ], array_map(fn (array $link): string => trim(strip_tags($link[2])), $footerLinks));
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
        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Ringkasan',
            'image' => 'gallery/ringkasan.jpg',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Selamat Datang di')
            ->assertSee('± 531,26 ha')
            ->assertSee('5 dusun')
            ->assertSee('5.405 jiwa')
            ->assertSee('1.989 KK')
            ->assertSee('Sambutan Kepala Desa')
            ->assertSee('Assalamu’alaikum warahmatullahi wabarakatuh.')
            ->assertSee('Luas Wilayah')
            ->assertSee('Daden Alek Solihin')
            ->assertSee('Kepala Desa Singajaya')
            ->assertSeeInOrder([
                'Sambutan Kepala Desa',
                'Berita Terbaru',
                'Berita Ringkasan',
            ])
            ->assertSee('Jelajahi')
            ->assertSee('Wilayah')
            ->assertDontSee('Pengumuman Terbaru')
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

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Mengenal lebih dekat Desa Singajaya.')
            ->assertSee('href="#profile-section-sejarah"', false)
            ->assertSee('id="profile-section-sarana"', false)
            ->assertSee('berdiri sejak tahun 1980')
            ->assertSee('531,26 ha')
            ->assertSee('Tarunajaya')
            ->assertSee('5.405')
            ->assertSee('1.989')
            ->assertSee('Desa Sirnajaya, Kecamatan Sukaraja')
            ->assertSee('Karya Mukti')
            ->assertSee('Produksi opak');
    }
}
