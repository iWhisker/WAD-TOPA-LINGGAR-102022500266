<?php

namespace Tests\Feature;

use App\Models\Teknisi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_mengarahkan_ke_teknisi(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/teknisi');
    }

    public function test_halaman_teknisi_dapat_dibuka_tanpa_login(): void
    {
        $teknisi = Teknisi::create([
            'nama'     => 'Teknisi Contoh',
            'nik'      => '1234567890123456',
            'email'    => 'teknisi.contoh@example.com',
            'no_hp'    => '081234567890',
            'alamat'   => 'Bandung',
            'keahlian' => 'Network',
            'foto'     => 'foto/sample.jpg',
        ]);

        $this->get('/teknisi')
            ->assertStatus(200)
            ->assertSee('Kontak Teknisi')
            ->assertSee('Teknisi Contoh');

        $this->get('/teknisi/create')
            ->assertStatus(200)
            ->assertSee('Tambah Data Teknisi Support');

        $this->get("/teknisi/{$teknisi->id}/edit")
            ->assertStatus(200)
            ->assertSee('Edit Data Teknisi')
            ->assertSee('Teknisi Contoh');
    }
}
