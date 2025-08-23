@extends('layouts.app')

@section('title','Profil')

@section('content')
<div class="grid-2">
    <div>
        <div class="card">
            <div class="card-header"><h2>Data Profil</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="form-profile">
                    @csrf
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" value="{{ $user->nim }}" disabled>
                        <small class="muted">NIM tidak dapat diubah.</small>
                    </div>
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" required value="{{ old('name',$user->name) }}">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Kampus</label>
                        <input type="email" id="email" name="email" required value="{{ old('email',$user->email) }}">
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="prodi">Prodi</label>
                            <input type="text" id="prodi" name="prodi" value="{{ old('prodi',$user->prodi) }}">
                        </div>
                        <div class="form-group">
                            <label for="angkatan">Angkatan</label>
                            <input type="text" id="angkatan" name="angkatan" maxlength="4" value="{{ old('angkatan',$user->angkatan) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat',$user->alamat) }}">
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="password">Password baru (opsional)</label>
                            <div class="password-wrap">
                                <input type="password" id="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ganti">
                                <button type="button" class="btn-icon" data-toggle="password">👁️</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="6">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="foto">Foto Profil (jpg, jpeg, png)</label>
                        <input type="file" id="foto" name="foto" accept="image/*">
                        <div class="preview">
                            @if($user->foto)
                                <img id="preview-img" src="{{ asset('storage/'.$user->foto) }}" alt="Preview">
                            @else
                                <img id="preview-img" style="display:none" alt="Preview">
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <aside>
        <div class="card">
            <div class="card-header"><h2>Ringkasan</h2></div>
            <div class="card-body">
                <ul class="list">
                    <li><strong>Nama:</strong> {{ $user->name }}</li>
                    <li><strong>NIM:</strong> {{ $user->nim }}</li>
                    <li><strong>Email:</strong> {{ $user->email }}</li>
                    <li><strong>Prodi:</strong> {{ $user->prodi ?? '—' }}</li>
                    <li><strong>Angkatan:</strong> {{ $user->angkatan ?? '—' }}</li>
                    <li><strong>Alamat:</strong> {{ $user->alamat ?? '—' }}</li>
                </ul>
            </div>
        </div>
    </aside>
</div>
@endsection
