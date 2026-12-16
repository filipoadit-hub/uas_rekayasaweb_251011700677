@extends('layouts.app')

@section('title', 'Detail Aset - AsetKampus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Detail Aset: {{ $aset->nama_aset }}</h3>
    <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center d-flex align-items-center justify-content-center">
                @if($aset->foto)
                    <img src="{{ asset('storage/'.$aset->foto) }}" alt="{{ $aset->nama_aset }}" class="img-fluid rounded">
                @else
                    <div class="text-muted py-5">Tidak ada foto aset</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="30%">Kode Aset</th><td>{{ $aset->kode_aset }}</td></tr>
                    <tr><th>Kategori</th><td>{{ $aset->kategori->nama_kategori ?? '-' }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $aset->lokasi->nama_lokasi ?? '-' }} ({{ $aset->lokasi->gedung ?? '-' }})</td></tr>
                    <tr><th>Merk / Tahun</th><td>{{ $aset->merk ?? '-' }} / {{ $aset->tahun_perolehan ?? '-' }}</td></tr>
                    <tr><th>Kondisi</th><td><span class="badge bg-info text-dark">{{ strtoupper(str_replace('_', ' ', $aset->kondisi)) }}</span></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-primary">{{ strtoupper($aset->status) }}</span></td></tr>
                    <tr><th>Keterangan</th><td>{{ $aset->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Riwayat Perawatan & Perubahan Kondisi Aset</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kondisi Sebelum</th>
                    <th>Kondisi Sesudah</th>
                    <th>Tindakan / Catatan</th>
                    <th>Dicatat Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aset->perawatan as $prw)
                    <tr>
                        <td>{{ $prw->tanggal_perawatan }}</td>
                        <td>{{ $prw->kondisi_sebelum }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $prw->kondisi_sesudah }}</span></td>
                        <td>{{ $prw->tindakan }}</td>
                        <td>{{ $prw->pencatat->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat perawatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection