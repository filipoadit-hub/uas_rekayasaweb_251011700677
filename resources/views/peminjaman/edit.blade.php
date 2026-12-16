@extends('layouts.app')

@section('title', 'Edit Peminjaman - AsetKampus')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Edit Pengajuan: {{ $peminjaman->kode_peminjaman }}</div>
            <div class="card-body">
                <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Aset *</label>
                        <select name="aset_id" class="form-select" required>
                            @foreach($asets as $aset)
                                <option value="{{ $aset->id }}" {{ old('aset_id', $peminjaman->aset_id) == $aset->id ? 'selected' : '' }}>
                                    {{ $aset->kode_aset }} - {{ $aset->nama_aset }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam *</label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Rencana Kembali *</label>
                            <input type="date" name="tanggal_kembali_rencana" value="{{ old('tanggal_kembali_rencana', $peminjaman->tanggal_kembali_rencana) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keperluan *</label>
                        <textarea name="keperluan" rows="3" class="form-control" required>{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection