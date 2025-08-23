@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="card card-auth">
    <div class="card-header">
        <h1>Masuk</h1>
        <p class="muted">Gunakan NIM atau Email dan password.</p>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('login.post') }}" novalidate>
            @csrf
            <div class="form-group">
                <label for="nim">NIM atau Email</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required autofocus placeholder="Contoh: 23.11.1234 atau email@kampus.ac.id">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" required minlength="6" placeholder="••••••••">
                    <button type="button" class="btn-icon" data-toggle="password" aria-label="toggle password">👁️</button>
                </div>
            </div>
            <div class="form-group inline">
                <label class="checkbox">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
</div>
@endsection
