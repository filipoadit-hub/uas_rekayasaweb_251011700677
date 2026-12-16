<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kode_aset' => ['required', 'string', 'max:30', 'unique:aset,kode_aset'],
            'nama_aset' => ['required', 'string', 'max:150'],
            'kategori_aset_id' => ['required', 'exists:kategori_aset,id'],
            'lokasi_id' => ['required', 'exists:lokasi,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'tahun_perolehan' => ['nullable', 'integer', 'min:2000', 'max:'.date('Y')],
            'kondisi' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'status' => ['required', 'in:tersedia,dipinjam,rusak,perawatan'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_aset.required' => 'Kode aset wajib diisi.',
            'kode_aset.unique' => 'Kode aset sudah digunakan.',
            'nama_aset.required' => 'Nama aset wajib diisi.',
            'kategori_aset_id.required' => 'Kategori aset wajib dipilih.',
            'kategori_aset_id.exists' => 'Kategori aset tidak valid.',
            'lokasi_id.required' => 'Lokasi aset wajib dipilih.',
            'lokasi_id.exists' => 'Lokasi aset tidak valid.',
            'kondisi.required' => 'Kondisi aset wajib dipilih.',
            'status.required' => 'Status aset wajib dipilih.',
            'foto.image' => 'Berkas unggahan harus berupa gambar.',
            'foto.mimes' => 'Format foto aset harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto aset maksimal 2 MB.',
        ];
    }
}