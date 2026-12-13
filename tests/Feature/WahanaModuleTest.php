<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wahana;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WahanaModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_wahana_dapat_diakses(): void
    {
        Wahana::create([
            'judul' => 'Air Pegunungan Alami',
            'tagline' => 'SEGAR & MENENANGKAN',
            'deskripsi' => 'Air pegunungan alami yang jernih dan segar.',
            'tags' => 'Air Dingin Alami,Taman Bermain Kolam',
        ]);

        $response = $this->get('/wahana');

        $response->assertStatus(200);
        $response->assertSee('Alasan Kamu Harus Berkunjung');
        $response->assertSee('Air Pegunungan Alami');
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_wahana(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin Konten',
        ]);

        // Tambah data
        $this->actingAs($admin)->post('/admin/wahana', [
            'judul' => 'Kolam Teduh Beratap',
            'tagline' => 'BEBAS HUJAN & PANAS',
            'deskripsi' => 'Spot kolam utama dengan kedalaman 120 cm.',
            'tags' => 'Kolam Dengan Atap,Bebas Terik & Hujan',
        ])->assertRedirect('/admin/wahana');

        $wahana = Wahana::where('judul', 'Kolam Teduh Beratap')->firstOrFail();

        // Ubah data
        $this->actingAs($admin)->put("/admin/wahana/{$wahana->id}", [
            'judul' => 'Kolam Teduh Beratap Baru',
            'tagline' => 'BEBAS HUJAN & PANAS',
            'deskripsi' => 'Deskripsi terbaru kolam utama.',
            'tags' => 'Kolam Dengan Atap',
        ])->assertRedirect('/admin/wahana');

        $this->assertDatabaseHas('wahanas', ['judul' => 'Kolam Teduh Beratap Baru']);

        // Hapus data
        $this->actingAs($admin)->delete("/admin/wahana/{$wahana->id}")
            ->assertRedirect('/admin/wahana');

        $this->assertDatabaseMissing('wahanas', ['id' => $wahana->id]);
    }

    public function test_rest_api_wahana_mengembalikan_format_json_sesuai_standar(): void
    {
        $wahana = Wahana::create([
            'judul' => 'Taman Dinosaurus',
            'tagline' => 'NYEMIL & BERSANTAI',
            'deskripsi' => 'Taman edukasi dengan replika dinosaurus.',
            'tags' => 'Patung Dinosaurus Interaktif,Taman Asri',
        ]);

        $this->getJson('/api/wahana')
            ->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'total' => 1,
            ]);

        $this->getJson("/api/wahana/{$wahana->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.judul', 'Taman Dinosaurus');

        $this->getJson('/api/wahana/99999')
            ->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'data' => null,
            ]);
    }
}