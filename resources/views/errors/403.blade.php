@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-danger">403</h1>
    <h4>Akses Ditolak</h4>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-2">Kembali ke Dashboard</a>
</div>
@endsection