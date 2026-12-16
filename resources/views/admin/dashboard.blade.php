@extends('layouts.app')

@section('title', 'Dashboard Admin - AsetKampus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Admin Sarpras</h3>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Aset</div>
                <div class="fs-3 fw-bold">{{ $stats['total_aset'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Aset Tersedia</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['aset_tersedia'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Menunggu Persetujuan</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['peminjaman_menunggu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Riwayat Perawatan</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['total_perawatan'] }}</div>
            </div>
        </div>
    </div>
</div>
@endsection