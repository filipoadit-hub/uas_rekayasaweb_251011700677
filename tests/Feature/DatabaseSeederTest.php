<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use App\Models\Perawatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_all_application_tables(): void
    {
        $this->seed();

        $this->assertSame(6, User::count());
        $this->assertSame(5, KategoriAset::count());
        $this->assertSame(5, Lokasi::count());
        $this->assertSame(12, Aset::count());
        $this->assertSame(10, Peminjaman::count());
        $this->assertSame(5, Perawatan::count());

        $user = User::where('email', 'filipo@asetkampus.test')->firstOrFail();
        $this->assertSame('peminjam', $user->role);
        $this->assertSame('251011700677', $user->nim_nip);
    }
}
