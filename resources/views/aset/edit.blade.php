@extends('layouts.app')

@section('title', 'Edit Aset - AsetKampus')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Edit Data Aset: {{ $aset->kode_aset }}</div>
            <div class="card-body">
                <form action="{{ route('aset.update', $aset) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kode Aset *</label>
                            <input type="text" name="kode_aset" value="{{ old('kode_aset', $aset->kode_aset) }}" class="form-control" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Aset *</label>
                            <input type="text" name="nama_aset" value="{{ old('nama_aset', $aset->nama_aset) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori Aset *</label>
                            <select name="kategori_aset_id" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_aset_id', $aset->kategori_aset_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi Penyimpanan *</label>
                            <select name="lokasi_id" class="form-select" required>
                                @foreach($lokasis as $lok)
                                    <option value="{{ $lok->id }}" {{ old('lokasi_id', $aset->lokasi_id) == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }} ({{ $lok->gedung }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Merk</label>
                            <input type="text" name="merk" value="{{ old('merk', $aset->merk) }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Perolehan</label>
                            <input type="number" name="tahun_perolehan" value="{{ old('tahun_perolehan', $aset->tahun_perolehan) }}" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi * <small class="text-primary">(Perubahan otomatis dicatat ke riwayat perawatan)</small></label>
                            <select name="kondisi" class="form-select" required>
                                <option value="baik" {{ old('kondisi', $aset->kondisi) === 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak_ringan" {{ old('kondisi', $aset->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="rusak_berat" {{ old('kondisi', $aset->kondisi) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="tersedia" {{ old('status', $aset->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="dipinjam" {{ old('status', $aset->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="rusak" {{ old('status', $aset->status) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="perawatan" {{ old('status', $aset->status) === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Perawatan (Opsional jika kondisi berubah)</label>
                        <input type="text" name="catatan_perawatan" value="{{ old('catatan_perawatan') }}" class="form-control" placeholder="Contoh: Perbaikan layar atau penggantian komponen">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Aset (JPG/PNG, maks. 2 MB)</label>
                        @if($aset->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$aset->foto) }}" alt="Foto saat ini" class="rounded" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan', $aset->keterangan) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('aset.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Perbarui Aset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection