<?php

namespace Tests\Feature;

use App\Filament\Resources\GalleryItemResource\Pages\CreateGalleryItem;
use App\Filament\Resources\GalleryItemResource\Pages\EditGalleryItem;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_publish_a_gallery_photo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');

        $this->get('/admin/galeri')
            ->assertOk()
            ->assertSee('Galeri')
            ->assertDontSee('Urutkan ulang data')
            ->assertSeeInOrder(['Cari', 'Filter', 'Tambah foto'])
            ->assertDontSee('Daftar');

        $this->get('/admin/galeri/create')
            ->assertOk()
            ->assertSee('Batal')
            ->assertDontSee('Buat & buat lainnya')
            ->assertDontSee('Daftar')
            ->assertSeeInOrder(['Foto Galeri', 'Buat Foto Galeri']);
        $this->assertSame(
            ['Foto Galeri', 'Buat'],
            array_values(Livewire::test(CreateGalleryItem::class)->instance()->getBreadcrumbs()),
        );

        Livewire::test(CreateGalleryItem::class)
            ->set('data.title', 'Kegiatan Desa')
            ->set('data.description', 'Dokumentasi kegiatan warga.')
            ->set('data.image', UploadedFile::fake()->image('kegiatan.jpg')->size(1800))
            ->set('data.is_published', true)
            ->set('data.sort_order', 1)
            ->call('create')
            ->assertHasNoErrors();

        $galleryItem = GalleryItem::query()->where('title', 'Kegiatan Desa')->firstOrFail();

        $this->assertSame($admin->id, $galleryItem->author_id);
        $this->assertSame(1, $galleryItem->sort_order);
        $this->assertTrue($galleryItem->is_published);
        $this->assertStringStartsWith('gallery/', $galleryItem->image);
        Storage::disk('public')->assertExists($galleryItem->image);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Kegiatan Desa')
            ->assertSee('Dokumentasi kegiatan warga.')
            ->assertSee(asset('storage/'.$galleryItem->image), false)
            ->assertSee('loading="lazy"', false);
    }

    public function test_admin_can_replace_and_remove_gallery_photos_and_hide_drafts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');

        Livewire::test(CreateGalleryItem::class)
            ->set('data.title', 'Foto untuk Draf')
            ->set('data.description', 'Belum ditayangkan.')
            ->set('data.image', UploadedFile::fake()->image('lama.jpg')->size(1800))
            ->set('data.is_published', true)
            ->call('create')
            ->assertHasNoErrors();

        $galleryItem = GalleryItem::query()->where('title', 'Foto untuk Draf')->firstOrFail();
        $oldImage = $galleryItem->image;
        Storage::disk('public')->assertExists($oldImage);

        Livewire::test(EditGalleryItem::class, ['record' => $galleryItem->getRouteKey()])
            ->set('data.image', [])
            ->set('data.image', UploadedFile::fake()->image('baru.jpg')->size(1800))
            ->set('data.is_published', false)
            ->call('save')
            ->assertHasNoErrors();

        $newImage = $galleryItem->fresh()->image;
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);
        $this->get('/galeri')
            ->assertOk()
            ->assertDontSee('Foto untuk Draf');

        $galleryItem->fresh()->delete();
        Storage::disk('public')->assertMissing($newImage);
    }
}
