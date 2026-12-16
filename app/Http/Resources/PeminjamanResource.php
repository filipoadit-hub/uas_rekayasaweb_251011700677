<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_peminjaman' => $this->kode_peminjaman,
            'tanggal_pinjam' => $this->tanggal_pinjam,
            'tanggal_kembali_rencana' => $this->tanggal_kembali_rencana,
            'tanggal_kembali_aktual' => $this->tanggal_kembali_aktual,
            'keperluan' => $this->keperluan,
            'status' => $this->status,
            'catatan_admin' => $this->catatan_admin,
            'aset' => [
                'id' => $this->aset?->id,
                'kode_aset' => $this->aset?->kode_aset,
                'nama_aset' => $this->aset?->nama_aset,
                'status' => $this->aset?->status,
            ],
            'peminjam' => [
                'id' => $this->peminjam?->id,
                'name' => $this->peminjam?->name,
                'nim_nip' => $this->peminjam?->nim_nip,
            ],
            'penyetuju' => $this->penyetuju?->name,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}