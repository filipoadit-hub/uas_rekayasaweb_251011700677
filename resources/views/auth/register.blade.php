@extends('layouts.app')

@section('title', 'Registrasi Peminjam - AsetKampus')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Registrasi Akun Peminjam</h4>
                <p class="text-muted small mb-4">Daftarkan akun mahasiswa/dosen untuk mengajukan peminjaman aset.</p>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nim_nip" class="form-label">NIM / NIP</label>
                            <input type="text" id="nim_nip" name="nim_nip" value="{{ old('nim_nip') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Daftar Akun</button>
                </form>

                <hr>
                <p class="text-center small mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection