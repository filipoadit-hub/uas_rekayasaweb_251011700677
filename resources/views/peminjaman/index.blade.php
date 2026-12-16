@extends('layouts.app')

@section('title', 'Daftar Peminjaman - AsetKampus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">{{ auth()->user()->role === 'admin' ? 'Kelola Persetujuan Peminjaman' : 'Riwayat Peminjaman Saya' }}</h3>
        <p class="text-muted small mb-0">Pengajuan, persetujuan admin, dan status pengembalian aset</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Ajukan Peminjaman</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari kode peminjaman, nama aset, atau peminjam...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    @foreach(['menunggu', 'disetujui', 'ditolak', 'dikembalikan'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Aset</th>
                    <th>Peminjam</th>
                    <th>Jadwal Pinjam</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $pjm)
                    <tr>
                        <td class="fw-semibold">{{ $pjm->kode_peminjaman }}</td>
                        <td>
                            <div>{{ $pjm->aset->nama_aset ?? '-' }}</div>
                            <div class="text-muted small">{{ $pjm->aset->kode_aset ?? '-' }}</div>
                        </td>
                        <td>{{ $pjm->peminjam->name ?? '-' }}</td>
                        <td>
                            <div class="small">{{ $pjm->tanggal_pinjam }} s/d {{ $pjm->tanggal_kembali_rencana }}</div>
                        </td>
                        <td>
                            @php
                                $badge = match($pjm->status) {
                                    'menunggu' => 'bg-warning text-dark',
                                    'disetujui' => 'bg-primary',
                                    'ditolak' => 'bg-danger',
                                    default => 'bg-success',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ strtoupper($pjm->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $pjm) }}" class="btn btn-sm btn-outline-info">Detail / Proses</a>
                            @if($pjm->status === 'menunggu')
                                <a href="{{ route('peminjaman.edit', $pjm) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('peminjaman.destroy', $pjm) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan/hapus pengajuan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $peminjamans->links() }}
    </div>
</div>
@endsection