@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<section class="hero">
    <div class="hero-left">
        <h1>Selamat datang, {{ $user->name }} 👋</h1>
        <p class="muted">SELAMAT DATANG DI WEBSITE</p>
        <div class="stats">
            <div class="stat">
                <span class="stat-title">NIM</span>
                <span class="stat-value">{{ $user->nim }}</span>
            </div>
            <div class="stat">
                <span class="stat-title">Prodi</span>
                <span class="stat-value">{{ $user->prodi ?? '—' }}</span>
            </div>
            
        </div>
        <a class="btn" href="{{ route('profile.show') }}">Lengkapi Profil</a>
    </div>
   
</section>

<section class="cards-grid">
    <div class="card mini">
        <h3>Status Berkas</h3>
        <p class="muted">Belum ada berkas wajib. (Contoh placeholder)</p>
        <button class="btn-outline" disabled>Coming soon</button>
    </div>
    <div class="card mini">
        <h3>Pengumuman</h3>
        <ul class="list">
            <li>Pendaftaran gelombang 1 dibuka.</li>
            <li>Lengkapi profil untuk mempermudah verifikasi.</li>
        </ul>
    </div>
    <div class="card mini">
        <h3>Bantuan</h3>
        <ul class="list">
            <li>Hubungi admin jika ada kendala.</li>
            <li>Pastikan data yang diisi sudah benar.</li>
        </ul>
</section>
@endsection
