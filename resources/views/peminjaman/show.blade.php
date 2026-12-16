@extends('layouts.app')

@section('title', 'Detail Peminjaman - AsetKampus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Detail Peminjaman: {{ $peminjaman->kode_peminjaman }}</h3>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="35%">Kode Peminjaman</th><td>{{ $peminjaman->kode_peminjaman }}</td></tr>
                    <tr><th>Aset</th><td>{{ $peminjaman->aset->kode_aset ?? '-' }} - {{ $peminjaman->aset->nama_aset ?? '-' }}</td></tr>
                    <tr><th>Peminjam</th><td>{{ $peminjaman->peminjam->name ?? '-' }} ({{ $peminjaman->peminjam->nim_nip ?? '-' }})</td></tr>
                    <tr><th>Tanggal Pinjam</th><td>{{ $peminjaman->tanggal_pinjam }}</td></tr>
                    <tr><th>Rencana Kembali</th><td>{{ $peminjaman->tanggal_kembali_rencana }}</td></tr>
                    <tr><th>Aktual Kembali</th><td>{{ $peminjaman->tanggal_kembali_aktual ?? '-' }}</td></tr>
                    <tr><th>Keperluan</th><td>{{ $peminjaman->keperluan }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-primary">{{ strtoupper($peminjaman->status) }}</span></td></tr>
                    <tr><th>Diproses Oleh</th><td>{{ $peminjaman->penyetuju->name ?? '-' }}</td></tr>
                    <tr><th>Catatan Admin</th><td>{{ $peminjaman->catatan_admin ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="col-md-5">
            @if($peminjaman->status === 'menunggu')
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white fw-bold">Persetujuan Admin</div>
                    <div class="card-body">
                        <form action="{{ route('peminjaman.setujui', $peminjaman) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <div class="mb-2">
                                <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Catatan persetujuan (opsional)">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Setujui Peminjaman</button>
                        </form>
                        <form action="{{ route('peminjaman.tolak', $peminjaman) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-2">
                                <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Alasan penolakan (opsional)">
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Tolak Peminjaman</button>
                        </form>
                    </div>
                </div>
            @elseif($peminjaman->status === 'disetujui')
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">Proses Pengembalian Aset</div>
                    <div class="card-body">
                        <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-2">
                                <label class="form-label small">Kondisi Aset Saat Kembali</label>
                                <select name="kondisi_kembali" class="form-select form-select-sm" required>
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Catatan Kondisi / Perawatan</label>
                                <input type="text" name="catatan_kembali" class="form-control form-control-sm" placeholder="Isi jika ada kerusakan saat kembali">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Konfirmasi Pengembalian</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection