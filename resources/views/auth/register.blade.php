@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="card card-auth">
    <div class="card-header">
        <h1>Daftar Mahasiswa Baru</h1>
        <p class="muted">Isi data diri dengan benar.</p>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('register.post') }}" novalidate>
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 23.11.1234">
                </div>
                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input type="text" id="angkatan" name="angkatan" value="{{ old('angkatan') }}" placeholder="2025" maxlength="4">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <input type="text" id="prodi" name="prodi" value="{{ old('prodi') }}" placeholder="Informatika">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Kampus</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" required minlength="6" placeholder="Minimal 6 karakter">
                        <button type="button" class="btn-icon" data-toggle="password">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Ulangi password">
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat (opsional)</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Jalan, Kota, Provinsi">
            </div>

            <button type="submit" class="btn btn-primary w-100">Buat Akun</button>
            <p class="mt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </div>
</div>
@endsection
