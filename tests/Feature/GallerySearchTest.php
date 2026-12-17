<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GallerySearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_gallery_items_can_be_searched_by_title_and_description(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Festival Manggis',
            'description' => 'Kegiatan warga desa.',
            'image' => 'gallery/festival.jpg',
            'is_published' => true,
            'sort_order' => 1,
        ]);
        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Kerajinan Desa',
            'description' => 'Produksi opak warga.',
            'image' => 'gallery/kerajinan.jpg',
            'is_published' => true,
            'sort_order' => 2,
        ]);
        GalleryItem::create([
            'author_id' => $admin->id,
            'title' => 'Foto Manggis Draf',
            'description' => 'Belum dipublikasikan.',
            'image' => 'gallery/draft.jpg',
            'is_published' => false,
            'sort_order' => 3,
        ]);

        $this->get('/galeri?q=manggis')
            ->assertOk()
            ->assertSee('Festival Manggis')
            ->assertDontSee('Kerajinan Desa')
            ->assertDontSee('Foto Manggis Draf')
            ->assertSee('name="q"', false)
            ->assertSee('value="manggis"', false);

        $this->get('/galeri?q=opak')
            ->assertOk()
            ->assertSee('Kerajinan Desa')
            ->assertDontSee('Festival Manggis');

        $this->get('/galeri?q=tidak-ada')
            ->assertOk()
            ->assertSee('Tidak ada foto galeri yang cocok dengan pencarian Anda.');
    }
}
