<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Berita Terbaru')
            ->assertSee('Informasi Layanan Desa')
            ->assertSee('Peta Lokasi Desa')
            ->assertSee('Peta lokasi sedang dimuat...')
            ->assertDontSee('<iframe', false)
            ->assertSee('Jalan Raya Karangnunggal No. 73')
            ->assertSee('(0265) 566274')
            ->assertSee('desasingajaya9@gmail.com')
            ->assertSee('Informasi jam pelayanan belum tersedia.')
            ->assertSee('Wilayah & Kontak')
            ->assertSee('href="tel:0265566274"', false)
            ->assertSee('mailto:desasingajaya9@gmail.com', false)
            ->assertDontSee('Dummy dulu')
            ->assertSee('Belum ada berita terbaru.')
            ->assertDontSee('Pengumuman Terbaru')
            ->assertDontSee('Belum ada pengumuman terbaru.');
    }

    public function test_contact_page_displays_village_contact_information(): void
    {
        $response = $this->get('/kontak');

        $response
            ->assertOk()
            ->assertSee('Kontak Desa Singajaya')
            ->assertSee('Alamat kantor dan informasi kontak resmi Desa Singajaya.')
            ->assertSee('Alamat Kantor Desa')
            ->assertSee('Jam Pelayanan')
            ->assertSee('Telepon Kantor Desa')
            ->assertSee('Email Desa')
            ->assertDontSee('Sambungan Telepon')
            ->assertDontSee('Surat Elektronik')
            ->assertSee('Jalan Raya Karangnunggal No. 73')
            ->assertSee('(0265) 566274')
            ->assertSee('desasingajaya9@gmail.com')
            ->assertSee('Informasi jam pelayanan belum tersedia.')
            ->assertDontSee('Dummy dulu')
            ->assertSee('Peta Lokasi')
            ->assertSee('https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9')
            ->assertSee('Wilayah Administratif')
            ->assertSee('Kabupaten Tasikmalaya');
    }

    public function test_region_information_is_only_available_on_the_village_profile_page(): void
    {
        $this->get('/wilayah')->assertNotFound();

        $this->get('/profil-desa')
            ->assertOk()
            ->assertSee('Wilayah')
            ->assertSee('Gambaran Geografis dan Batas Wilayah')
            ->assertSee('Tarunajaya')
            ->assertSee('531,26 ha');
    }

    public function test_government_page_displays_the_village_official_structure(): void
    {
        $response = $this->get('/pemerintahan-desa')
            ->assertOk()
            ->assertSee('Daden Alek Solihin')
            ->assertSee('Jajang Suhendar, A.Md')
            ->assertSee('Gesdian')
            ->assertSee('Samsudin')
            ->assertSee('Dodi Rohendi, SE')
            ->assertSee('Tuti Ruhaeti')
            ->assertSee('Seni Pratiwi')
            ->assertSee('Alvi Mukti Maulana')
            ->assertSee('Nurlela')
            ->assertSee('Pranama F Fatwa')
            ->assertSee('Ayi Shofiana')
            ->assertSee('Ekawati')
            ->assertSee('Eli Sutanto')
            ->assertSee('Neni')
            ->assertSee('Ani Nuraini');

        $response
            ->assertSee('Sekretaris Desa')
            ->assertSee('Kaur Umum Penata Usaha')
            ->assertSee('Operator Desa')
            ->assertSee('Kadus Sindanghurip')
            ->assertDontSee('Nama Perangkat');
    }

    public function test_homepage_loads_village_profile_once_per_request(): void
    {
        $this->get('/')->assertOk();

        $profileQueries = 0;
        DB::listen(function ($query) use (&$profileQueries): void {
            if (str_contains($query->sql, 'village_profiles')) {
                $profileQueries++;
            }
        });

        $this->get('/')->assertOk();

        $this->assertSame(1, $profileQueries);
    }
}
