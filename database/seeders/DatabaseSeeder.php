<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use App\Models\Perawatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin & Peminjam)
        $admin = User::create([
            'name' => 'Admin Sarpras UNPAM',
            'email' => 'admin@asetkampus.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nim_nip' => '19920416001',
            'no_hp' => '081234567890',
        ]);

        $filipo = User::create([
            'name' => 'Filipo Aditia Sudar',
            'email' => 'filipo@asetkampus.test',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
            'nim_nip' => '251011700677',
            'no_hp' => '081298765432',
        ]);

        $peminjamIds = [$filipo->id];
        for ($i = 2; $i <= 5; $i++) {
            $u = User::create([
                'name' => "Mahasiswa Peminjam {$i}",
                'email' => "peminjam{$i}@asetkampus.test",
                'password' => Hash::make('password123'),
                'role' => 'peminjam',
                'nim_nip' => "25101170068{$i}",
                'no_hp' => "08130000000{$i}",
            ]);
            $peminjamIds[] = $u->id;
        }

        // 2. Kategori Aset (5 data)
        $kategoris = [
            ['kode_kategori' => 'KAT-ELK', 'nama_kategori' => 'Elektronik & Komputer', 'deskripsi' => 'Laptop, PC, dan perangkat komputasi'],
            ['kode_kategori' => 'KAT-PRY', 'nama_kategori' => 'Proyektor & Display', 'deskripsi' => 'LCD Proyektor, layar, dan smart TV'],
            ['kode_kategori' => 'KAT-AUD', 'nama_kategori' => 'Audio & Multimedia', 'deskripsi' => 'Kamera, mikrofon, dan sound system'],
            ['kode_kategori' => 'KAT-JAR', 'nama_kategori' => 'Perangkat Jaringan', 'deskripsi' => 'Router, switch, dan access point'],
            ['kode_kategori' => 'KAT-FRN', 'nama_kategori' => 'Furnitur Kampus', 'deskripsi' => 'Meja rapat, kursi, dan podium'],
        ];
        foreach ($kategoris as $k) {
            KategoriAset::create($k);
        }

        // 3. Lokasi (5 data)
        $lokasis = [
            ['kode_lokasi' => 'LOK-LAB1', 'nama_lokasi' => 'Lab Komputer 1', 'gedung' => 'Gedung Viktor', 'lantai' => 'Lantai 4'],
            ['kode_lokasi' => 'LOK-LAB2', 'nama_lokasi' => 'Lab Jaringan', 'gedung' => 'Gedung Viktor', 'lantai' => 'Lantai 4'],
            ['kode_lokasi' => 'LOK-AUDI', 'nama_lokasi' => 'Auditorium Utama', 'gedung' => 'Gedung Viktor', 'lantai' => 'Lantai 1'],
            ['kode_lokasi' => 'LOK-R201', 'nama_lokasi' => 'Ruang Kelas V.201', 'gedung' => 'Gedung Viktor', 'lantai' => 'Lantai 2'],
            ['kode_lokasi' => 'LOK-GDG1', 'nama_lokasi' => 'Gudang Sarpras', 'gedung' => 'Gedung Pusat', 'lantai' => 'Lantai 1'],
        ];
        foreach ($lokasis as $l) {
            Lokasi::create($l);
        }

        // 4. Aset (12 data)
        $daftarAset = [
            ['kode_aset' => 'AST-2026-001', 'nama_aset' => 'Laptop ASUS ROG Zephyrus', 'kategori_aset_id' => 1, 'lokasi_id' => 1, 'merk' => 'ASUS', 'tahun_perolehan' => 2025, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-002', 'nama_aset' => 'Laptop Lenovo ThinkPad T14', 'kategori_aset_id' => 1, 'lokasi_id' => 1, 'merk' => 'Lenovo', 'tahun_perolehan' => 2024, 'kondisi' => 'baik', 'status' => 'dipinjam'],
            ['kode_aset' => 'AST-2026-003', 'nama_aset' => 'Proyektor Epson EB-X500', 'kategori_aset_id' => 2, 'lokasi_id' => 4, 'merk' => 'Epson', 'tahun_perolehan' => 2024, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-004', 'nama_aset' => 'Proyektor BenQ MS550', 'kategori_aset_id' => 2, 'lokasi_id' => 5, 'merk' => 'BenQ', 'tahun_perolehan' => 2023, 'kondisi' => 'rusak_ringan', 'status' => 'rusak'],
            ['kode_aset' => 'AST-2026-005', 'nama_aset' => 'Kamera Sony Alpha A6400', 'kategori_aset_id' => 3, 'lokasi_id' => 3, 'merk' => 'Sony', 'tahun_perolehan' => 2025, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-006', 'nama_aset' => 'Wireless Mic Shure BLX24', 'kategori_aset_id' => 3, 'lokasi_id' => 3, 'merk' => 'Shure', 'tahun_perolehan' => 2024, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-007', 'nama_aset' => 'Router MikroTik RB4011', 'kategori_aset_id' => 4, 'lokasi_id' => 2, 'merk' => 'MikroTik', 'tahun_perolehan' => 2024, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-008', 'nama_aset' => 'Switch Cisco Catalyst 2960', 'kategori_aset_id' => 4, 'lokasi_id' => 2, 'merk' => 'Cisco', 'tahun_perolehan' => 2023, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-009', 'nama_aset' => 'Smart TV LG 65 Inch', 'kategori_aset_id' => 2, 'lokasi_id' => 3, 'merk' => 'LG', 'tahun_perolehan' => 2025, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-010', 'nama_aset' => 'Sound System Portable JBL', 'kategori_aset_id' => 3, 'lokasi_id' => 5, 'merk' => 'JBL', 'tahun_perolehan' => 2024, 'kondisi' => 'rusak_ringan', 'status' => 'perawatan'],
            ['kode_aset' => 'AST-2026-011', 'nama_aset' => 'Podium Kayu Jati Kampus', 'kategori_aset_id' => 5, 'lokasi_id' => 3, 'merk' => 'Custom', 'tahun_perolehan' => 2022, 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['kode_aset' => 'AST-2026-012', 'nama_aset' => 'Laptop MacBook Air M2', 'kategori_aset_id' => 1, 'lokasi_id' => 1, 'merk' => 'Apple', 'tahun_perolehan' => 2025, 'kondisi' => 'baik', 'status' => 'tersedia'],
        ];
        foreach ($daftarAset as $a) {
            Aset::create($a);
        }

        // 5. Peminjaman (10 data)
        for ($i = 1; $i <= 10; $i++) {
            $status = match (true) {
                $i === 1 => 'disetujui',
                $i <= 4 => 'menunggu',
                $i === 5 => 'ditolak',
                default => 'dikembalikan',
            };

            Peminjaman::create([
                'kode_peminjaman' => sprintf('PJM-2026-%04d', $i),
                'aset_id' => $i === 1 ? 2 : (($i % 10) + 1),
                'user_id' => $peminjamIds[$i % count($peminjamIds)],
                'disetujui_oleh' => $status === 'menunggu' ? null : $admin->id,
                'tanggal_pinjam' => now()->subDays(12 - $i)->toDateString(),
                'tanggal_kembali_rencana' => now()->subDays(9 - $i)->toDateString(),
                'tanggal_kembali_aktual' => $status === 'dikembalikan' ? now()->subDays(9 - $i)->toDateString() : null,
                'keperluan' => "Keperluan praktikum dan kegiatan kemahasiswaan ke-{$i}",
                'status' => $status,
                'catatan_admin' => $status === 'ditolak' ? 'Jadwal bentrok dengan kegiatan prodi' : null,
            ]);
        }

        // 6. Perawatan (5 data riwayat perubahan kondisi aset)
        $perawatans = [
            ['aset_id' => 4, 'user_id' => $admin->id, 'tanggal_perawatan' => now()->subDays(5)->toDateString(), 'kondisi_sebelum' => 'baik', 'kondisi_sesudah' => 'rusak_ringan', 'tindakan' => 'Lampu proyektor redup dan kipas berisik, ditandai rusak', 'biaya' => 0],
            ['aset_id' => 10, 'user_id' => $admin->id, 'tanggal_perawatan' => now()->subDays(3)->toDateString(), 'kondisi_sebelum' => 'baik', 'kondisi_sesudah' => 'rusak_ringan', 'tindakan' => 'Baterai speaker drop, masuk unit perawatan teknis', 'biaya' => 350000],
            ['aset_id' => 1, 'user_id' => $admin->id, 'tanggal_perawatan' => now()->subDays(15)->toDateString(), 'kondisi_sebelum' => 'rusak_ringan', 'kondisi_sesudah' => 'baik', 'tindakan' => 'Pembersihan kipas dan penggantian thermal paste', 'biaya' => 150000],
            ['aset_id' => 3, 'user_id' => $admin->id, 'tanggal_perawatan' => now()->subDays(20)->toDateString(), 'kondisi_sebelum' => 'rusak_ringan', 'kondisi_sesudah' => 'baik', 'tindakan' => 'Pembersihan filter debu dan kalibrasi lensa', 'biaya' => 100000],
            ['aset_id' => 7, 'user_id' => $admin->id, 'tanggal_perawatan' => now()->subDays(10)->toDateString(), 'kondisi_sebelum' => 'baik', 'kondisi_sesudah' => 'baik', 'tindakan' => 'Pembaruan firmware RouterOS rutin', 'biaya' => 0],
        ];
        foreach ($perawatans as $p) {
            Perawatan::create($p);
        }
    }
}