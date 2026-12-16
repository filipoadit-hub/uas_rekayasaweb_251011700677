<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AsetKampusTest extends TestCase
{
    use RefreshDatabase;

    private function seedMasterData(): array
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nim_nip' => '100001',
        ]);

        $peminjam = User::create([
            'name' => 'Peminjam Test',
            'email' => 'peminjam@test.com',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
            'nim_nip' => '251011700677',
        ]);

        $kategori = KategoriAset::create([
            'kode_kategori' => 'KAT-01',
            'nama_kategori' => 'Elektronik',
        ]);

        $lokasi = Lokasi::create([
            'kode_lokasi' => 'LOK-01',
            'nama_lokasi' => 'Lab Komputer 1',
            'gedung' => 'Gedung A',
            'lantai' => '2',
        ]);

        $aset = Aset::create([
            'kode_aset' => 'AST-TEST-001',
            'nama_aset' => 'Proyektor Epson',
            'kategori_aset_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        return compact('admin', 'peminjam', 'kategori', 'lokasi', 'aset');
    }

    public function test_autentikasi_dan_otorisasi_multi_role(): void
    {
        $data = $this->seedMasterData();

        $responseLogin = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);
        $responseLogin->assertRedirect(route('admin.dashboard'));

        $this->actingAs($data['peminjam'])
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_admin_dapat_menambah_dan_validasi_aset(): void
    {
        $data = $this->seedMasterData();

        $this->actingAs($data['admin'])
            ->post('/aset', [])
            ->assertSessionHasErrors(['kode_aset', 'nama_aset', 'kategori_aset_id', 'lokasi_id']);

        $this->actingAs($data['admin'])
            ->post('/aset', [
                'kode_aset' => 'AST-TEST-002',
                'nama_aset' => 'Kamera Mirrorless',
                'kategori_aset_id' => $data['kategori']->id,
                'lokasi_id' => $data['lokasi']->id,
                'kondisi' => 'baik',
                'status' => 'tersedia',
            ])
            ->assertRedirect(route('aset.index'));

        $this->assertDatabaseHas('aset', ['kode_aset' => 'AST-TEST-002']);
    }

    public function test_alur_bisnis_peminjaman_dan_perawatan_otomatis(): void
    {
        $data = $this->seedMasterData();

        $this->actingAs($data['peminjam'])
            ->post('/peminjaman', [
                'aset_id' => $data['aset']->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali_rencana' => now()->addDays(2)->toDateString(),
                'keperluan' => 'Presentasi sidang tugas akhir',
            ])
            ->assertRedirect(route('peminjaman.index'));

        $peminjaman = Peminjaman::first();
        $this->assertEquals('menunggu', $peminjaman->status);

        $this->actingAs($data['admin'])
            ->patch(route('peminjaman.setujui', $peminjaman))
            ->assertRedirect();

        $this->assertDatabaseHas('aset', [
            'id' => $data['aset']->id,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($data['admin'])
            ->patch(route('peminjaman.kembalikan', $peminjaman), [
                'kondisi_kembali' => 'rusak_ringan',
                'catatan_kembali' => 'Lensa sedikit buram',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('perawatan', [
            'aset_id' => $data['aset']->id,
            'kondisi_sebelum' => 'baik',
            'kondisi_sesudah' => 'rusak_ringan',
        ]);
    }

    public function test_rest_api_sanctum_login_dan_daftar_aset(): void
    {
        $this->seedMasterData();

        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $token = $loginResponse->json('data.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/aset')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}