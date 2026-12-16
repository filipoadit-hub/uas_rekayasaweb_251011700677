@extends('layouts.app')

@section('title', 'Ajukan Peminjaman - AsetKampus')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Form Pengajuan Peminjaman Aset</div>
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Aset Tersedia *</label>
                        <select name="aset_id" class="form-select" required>
                            <option value="">-- Pilih Aset --</option>
                            @foreach($asets as $aset)
                                <option value="{{ $aset->id }}" {{ (string)old('aset_id', $selectedAsetId) === (string)$aset->id ? 'selected' : '' }}>
                                    {{ $aset->kode_aset }} - {{ $aset->nama_aset }} ({{ $aset->lokasi->nama_lokasi ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Hanya aset berstatus tersedia yang dapat diajukan.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam *</label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Rencana Kembali *</label>
                            <input type="date" name="tanggal_kembali_rencana" value="{{ old('tanggal_kembali_rencana', date('Y-m-d', strtotime('+1 day'))) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keperluan Peminjaman *</label>
                        <textarea name="keperluan" rows="3" class="form-control" placeholder="Jelaskan kegiatan atau keperluan penggunaan aset..." required>{{ old('keperluan') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection