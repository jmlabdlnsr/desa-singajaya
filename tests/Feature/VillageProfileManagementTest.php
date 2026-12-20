<?php

namespace Tests\Feature;

use App\Filament\Pages\EditContactInfo;
use App\Filament\Pages\EditGovernment;
use App\Filament\Pages\EditHomePage;
use App\Filament\Pages\EditVillageProfile;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Models\Post;
use App\Models\User;
use App\Models\VillageProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class VillageProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_the_single_profile_and_public_homepage_uses_the_saved_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/profil-desa')
            ->assertOk()
            ->assertSee('Statistik desa');

        $this->get('/admin/beranda')
            ->assertOk()
            ->assertSee('Gambar latar hero');
        $this->get('/admin/kontak')->assertOk();

        Livewire::test(EditVillageProfile::class)
            ->set('data.name', 'Desa Contoh')
            ->set('data.population_count', 5432)
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(EditHomePage::class)
            ->set('data.headman_greeting', "Kalimat pertama.\nKalimat kedua.")
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('village_profiles', 1);
        $this->assertDatabaseHas('village_profiles', [
            'id' => 1,
            'name' => 'Desa Contoh',
            'population_count' => 5432,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Desa Contoh')
            ->assertSee('5.432 jiwa')
            ->assertSee('whitespace-pre-line', false)
            ->assertSee("Kalimat pertama.\nKalimat kedua.", false);
    }

    public function test_admin_can_manage_potential_cards_and_their_photos(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );

        $this->actingAs($admin)
            ->get('/admin/profil-desa')
            ->assertOk()
            ->assertSee('Nama potensi')
            ->assertSee('Foto potensi')
            ->assertDontSee('Tambah potensi desa');

        Livewire::actingAs($admin)
            ->test(EditVillageProfile::class)
            ->set('data.potentials', [[
                'name' => 'Kerajinan anyaman',
                'description' => 'Produk anyaman buatan warga desa.',
                'image' => null,
            ]])
            ->set('data.potentials.0.image', [UploadedFile::fake()->image('anyaman.jpg')->size(1500)])
            ->call('save')
            ->assertHasNoErrors();

        $potential = $profile->fresh()->potentials[0];
        $this->assertSame('Kerajinan anyaman', $potential['name']);
        $this->assertSame('Produk anyaman buatan warga desa.', $potential['description']);
        $this->assertStringStartsWith('village-profile/potentials/', $potential['image']);
        $this->assertStringContainsString('Kerajinan anyaman: Produk anyaman buatan warga desa.', $profile->fresh()->potential);
        Storage::disk('public')->assertExists($potential['image']);

        $originalImage = $potential['image'];
        Storage::disk('public')->assertExists($originalImage);

        $profileEditor = Livewire::actingAs($admin)->test(EditVillageProfile::class);
        $potentialKey = array_key_first($profileEditor->get('data.potentials'));

        $profileEditor
            ->set("data.potentials.{$potentialKey}.image", [])
            ->set("data.potentials.{$potentialKey}.image", [UploadedFile::fake()->image('anyaman-baru.jpg')->size(1500)])
            ->call('save')
            ->assertHasNoErrors();

        $potential = $profile->fresh()->potentials[0];
        $this->assertNotSame($originalImage, $potential['image']);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($potential['image']);

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Kerajinan anyaman')
            ->assertSee('Produk anyaman buatan warga desa.')
            ->assertSee(Storage::disk('public')->url($potential['image']), false);

        Livewire::actingAs($admin)
            ->test(EditVillageProfile::class)
            ->set('data.potentials', [])
            ->call('save')
            ->assertHasNoErrors();

        Storage::disk('public')->assertMissing($potential['image']);
        $this->get('/profil-desa')->assertDontSee('Kerajinan anyaman');

        Livewire::actingAs($admin)
            ->test(EditVillageProfile::class)
            ->set('data.potentials', [
                ['name' => 'Potensi 1', 'description' => '', 'image' => null],
                ['name' => 'Potensi 2', 'description' => '', 'image' => null],
                ['name' => 'Potensi 3', 'description' => '', 'image' => null],
                ['name' => 'Potensi 4', 'description' => '', 'image' => null],
            ])
            ->call('save')
            ->assertHasErrors(['data.potentials']);
    }

    public function test_contact_editor_updates_the_shared_contact_details_on_public_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/kontak')
            ->assertOk()
            ->assertSee('Alamat dan layanan');

        Livewire::test(EditContactInfo::class)
            ->set('data.address', 'Alamat kantor baru')
            ->set('data.phone', '(0265) 123456')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Alamat kantor baru')
            ->assertSee('(0265) 123456');

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Alamat kantor baru')
            ->assertSee('(0265) 123456');
    }

    public function test_government_editor_updates_the_public_government_structure(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/pemerintahan')
            ->assertOk()
            ->assertSee('Sekretaris desa');

        Livewire::test(EditGovernment::class)
            ->set('data.secretary', [
                'position' => 'Sekretaris Desa Contoh',
                'name' => 'Nama Sekretaris Baru',
            ])
            ->set('data.secretariat_officials', [
                ['position' => 'Kaur Baru', 'name' => 'Nama Kaur Baru'],
            ])
            ->set('data.technical_officials', [
                [
                    'position' => 'Kasi Baru',
                    'name' => 'Nama Kasi Baru',
                    'supporting_officials' => [
                        ['position' => 'Operator Baru', 'name' => 'Nama Operator Baru'],
                    ],
                ],
            ])
            ->set('data.hamlet_heads', [
                ['position' => 'Kadus Contoh', 'name' => 'Nama Kadus Baru'],
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/pemerintahan-desa')
            ->assertOk()
            ->assertSee('Nama Sekretaris Baru')
            ->assertSee('Sekretaris Desa Contoh')
            ->assertSee('Nama Kaur Baru')
            ->assertSee('Nama Kasi Baru')
            ->assertSee('Nama Operator Baru')
            ->assertSee('Nama Kadus Baru');
    }

    public function test_public_government_page_keeps_empty_official_groups_empty(): void
    {
        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );
        $profile->update([
            'secretariat_officials' => [],
            'technical_officials' => [],
            'hamlet_heads' => [],
        ]);

        $this->get('/pemerintahan-desa')
            ->assertOk()
            ->assertDontSee('Tuti Ruhaeti')
            ->assertDontSee('Gesdian')
            ->assertDontSee('Ayi Shofiana');
    }

    public function test_admin_can_create_and_edit_news_and_publish_it_on_the_public_site(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get('/admin/berita')
            ->assertOk()
            ->assertSee('Berita')
            ->assertSeeInOrder(['Cari', 'Filter', 'Tambah berita'])
            ->assertDontSee('Daftar');

        $this->get('/admin/berita/create')
            ->assertOk()
            ->assertSee('Batal')
            ->assertDontSee('Buat & buat lainnya')
            ->assertDontSee('Daftar')
            ->assertSeeInOrder(['Berita', 'Buat Berita']);
        $this->assertSame(
            ['Berita', 'Buat'],
            array_values(Livewire::test(CreatePost::class)->instance()->getBreadcrumbs()),
        );

        Livewire::test(CreatePost::class)
            ->set('data.title', 'Kegiatan Gotong Royong')
            ->set('data.excerpt', 'Warga bersama membersihkan lingkungan desa.')
            ->set('data.content', "Kerja bakti berlangsung pagi ini.\nWarga ikut berpartisipasi.")
            ->set('data.status', 'published')
            ->call('create')
            ->assertHasNoErrors();

        $post = Post::query()->where('title', 'Kegiatan Gotong Royong')->firstOrFail();

        $this->assertSame($admin->id, $post->author_id);
        $this->assertSame('kegiatan-gotong-royong', $post->slug);
        $this->assertNotNull($post->published_at);

        $this->get("/berita/{$post->slug}")
            ->assertOk()
            ->assertSee('Kegiatan Gotong Royong')
            ->assertSee('Warga bersama membersihkan lingkungan desa.')
            ->assertSee('Kerja bakti berlangsung pagi ini.');

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->set('data.title', 'Gotong Royong Desa Singajaya')
            ->set('data.content', 'Berita diperbarui.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Gotong Royong Desa Singajaya',
            'slug' => 'gotong-royong-desa-singajaya',
            'author_id' => $admin->id,
        ]);
        $this->get('/berita/gotong-royong-desa-singajaya')
            ->assertOk()
            ->assertSee('Berita diperbarui.');
    }

    public function test_news_photo_is_removed_when_replaced_or_news_is_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');

        Livewire::test(CreatePost::class)
            ->set('data.title', 'Berita Bergambar')
            ->set('data.content', 'Konten berita.')
            ->set('data.image', UploadedFile::fake()->image('berita-lama.jpg')->size(1500))
            ->call('create')
            ->assertHasNoErrors();

        $post = Post::query()->where('title', 'Berita Bergambar')->firstOrFail();
        $oldImage = $post->image;
        Storage::disk('public')->assertExists($oldImage);

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->set('data.image', [])
            ->set('data.image', UploadedFile::fake()->image('berita-baru.jpg')->size(1500))
            ->call('save')
            ->assertHasNoErrors();

        $newImage = $post->fresh()->image;
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $post->fresh()->delete();
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_can_schedule_news_for_future_publication(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $publishAt = now()->addDay()->startOfMinute();

        Livewire::test(CreatePost::class)
            ->set('data.title', 'Berita Terjadwal')
            ->set('data.content', 'Konten yang belum waktunya tampil.')
            ->set('data.status', 'published')
            ->set('data.published_at', $publishAt->format('Y-m-d H:i:s'))
            ->call('create')
            ->assertHasNoErrors();

        $post = Post::query()->where('title', 'Berita Terjadwal')->firstOrFail();
        $this->assertSame($publishAt->format('Y-m-d H:i:s'), $post->published_at->format('Y-m-d H:i:s'));
        $this->get("/berita/{$post->slug}")->assertNotFound();

        $this->travelTo($publishAt->addMinute());
        $this->get("/berita/{$post->slug}")
            ->assertOk()
            ->assertSee('Berita Terjadwal');
    }

    public function test_headman_photo_upload_is_saved_to_the_public_disk(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');

        Livewire::test(EditHomePage::class)
            ->set('data.headman_photo', UploadedFile::fake()->image('headman.jpg')->size(1500))
            ->call('save')
            ->assertHasNoErrors();

        $photoPath = VillageProfile::query()->firstOrFail()->headman_photo;

        $this->assertStringStartsWith('village-profile/', $photoPath);
        Storage::disk('public')->assertExists($photoPath);
    }

    public function test_admin_can_change_the_homepage_hero_background(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');

        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );
        $this->get('/')
            ->assertOk()
            ->assertSee('images/kantor-desa-singajaya.webp');

        $previousBackground = UploadedFile::fake()
            ->image('previous-hero.jpg')
            ->store('homepage/hero', 'public');
        $profile->update(['hero_background' => $previousBackground]);

        Livewire::test(EditHomePage::class)
            ->set('data.hero_background', [])
            ->set('data.hero_background', UploadedFile::fake()->image('new-hero.jpg')->size(1500))
            ->call('save')
            ->assertHasNoErrors();

        $heroPath = $profile->fresh()->hero_background;

        $this->assertStringStartsWith('homepage/hero/', $heroPath);
        $this->assertNotSame($previousBackground, $heroPath);
        Storage::disk('public')->assertExists($heroPath);
        Storage::disk('public')->assertMissing($previousBackground);

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('storage/'.$heroPath), false)
            ->assertDontSee('images/kantor-desa-singajaya.webp');
    }

    public function test_profile_page_uses_database_lists_and_numbers_missions_automatically(): void
    {
        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );

        $profile->update([
            'history' => 'Sejarah yang diperbarui.',
            'vision' => 'Visi yang diperbarui.',
            'mission' => "1. Misi pertama.\n2) Misi kedua.",
            'geography' => 'Gambaran geografis yang diperbarui.',
            'potentials' => [
                ['name' => 'Potensi utama', 'description' => 'Deskripsi utama.', 'image' => null],
                ['name' => 'Potensi kedua', 'description' => 'Deskripsi kedua.', 'image' => null],
            ],
        ]);

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Sejarah yang diperbarui.')
            ->assertSee('Visi yang diperbarui.')
            ->assertSee('Misi pertama.')
            ->assertSee('Misi kedua.')
            ->assertSee('>1</span>', false)
            ->assertSee('>2</span>', false)
            ->assertDontSee('1. Misi pertama.')
            ->assertSee('Potensi utama')
            ->assertSee('potential-card', false)
            ->assertSee('Deskripsi utama.')
            ->assertSee('Gambaran geografis yang diperbarui.');

        $profile->update([
            'potentials' => null,
            'potential' => 'Potensi lama: Data dari format sebelumnya.',
        ]);

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Potensi lama')
            ->assertSee('Data dari format sebelumnya.');
    }
}
