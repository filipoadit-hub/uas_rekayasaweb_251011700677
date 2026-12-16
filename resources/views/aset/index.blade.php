@extends('layouts.app')

@section('title', 'Daftar Aset - AsetKampus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Daftar Aset Kampus</h3>
        <p class="text-muted small mb-0">Inventaris peralatan dan ketersediaan peminjaman</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('aset.create') }}" class="btn btn-primary">+ Tambah Aset</a>
    @endif
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('aset.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari kode, nama, atau merk aset...">
            </div>
            <div class="col-md-3">
                <select name="kategori_aset_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ (string)$kategoriId === (string)$kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    @foreach(['tersedia', 'dipinjam', 'rusak', 'perawatan'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Cari</button>
                <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Kode & Nama Aset</th>
                    <th>Kategori / Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asets as $aset)
                    <tr>
                        <td>
                            @if($aset->foto)
                                <img src="{{ asset('storage/'.$aset->foto) }}" alt="{{ $aset->nama_aset }}" class="rounded" style="width: 56px; height: 42px; object-fit: cover;">
                            @else
                                <span class="badge bg-secondary">Tanpa Foto</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $aset->nama_aset }}</div>
                            <div class="text-muted small">{{ $aset->kode_aset }} {{ $aset->merk ? '• '.$aset->merk : '' }}</div>
                        </td>
                        <td>
                            <div>{{ $aset->kategori->nama_kategori ?? '-' }}</div>
                            <div class="text-muted small">{{ $aset->lokasi->nama_lokasi ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $aset->kondisi === 'baik' ? 'bg-info text-dark' : 'bg-warning text-dark' }}">
                                {{ str_replace('_', ' ', strtoupper($aset->kondisi)) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $badge = match($aset->status) {
                                    'tersedia' => 'bg-success',
                                    'dipinjam' => 'bg-warning text-dark',
                                    'rusak' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ strtoupper($aset->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('aset.show', $aset) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('aset.edit', $aset) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('aset.destroy', $aset) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @elseif($aset->status === 'tersedia')
                                <a href="{{ route('peminjaman.create', ['aset_id' => $aset->id]) }}" class="btn btn-sm btn-primary">Pinjam</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada data aset ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $asets->links() }}
    </div>
</div>
@endsection