<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_aset' => $this->kode_aset,
            'nama_aset' => $this->nama_aset,
            'merk' => $this->merk,
            'tahun_perolehan' => $this->tahun_perolehan,
            'kondisi' => $this->kondisi,
            'status' => $this->status,
            'foto_url' => $this->foto ? asset('storage/'.$this->foto) : null,
            'keterangan' => $this->keterangan,
            'kategori' => [
                'id' => $this->kategori?->id,
                'nama_kategori' => $this->kategori?->nama_kategori,
            ],
            'lokasi' => [
                'id' => $this->lokasi?->id,
                'nama_lokasi' => $this->lokasi?->nama_lokasi,
                'gedung' => $this->lokasi?->gedung,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}