@extends('layouts.app')

@section('title', 'Dashboard Peminjam - AsetKampus')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-0">Dashboard Peminjam</h3>
    <p class="text-muted mb-0">Halo, {{ auth()->user()->name }} (NIM/NIP: {{ auth()->user()->nim_nip }})</p>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Aset Siap Dipinjam</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['aset_tersedia'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Pengajuan Saya</div>
                <div class="fs-3 fw-bold">{{ $stats['pinjaman_saya'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Menunggu Persetujuan Admin</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['menunggu_persetujuan'] }}</div>
            </div>
        </div>
    </div>
</div>
@endsection