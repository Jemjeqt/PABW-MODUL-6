@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Header Selamat Datang --}}
    <div class="row mb-3">
        <div class="col-12">
            <h2 class="dashboard-welcome">Halo, <strong>{{ Auth::user()->name }}</strong>!</h2>
            <p class="dashboard-subtitle">Kelola informasi profil dan kata sandi Anda.</p>
        </div>
    </div>

    <div class="row">
        
        {{-- ==== KOLOM KIRI: NAVIGASI ==== --}}
        <div class="col-lg-3">
            <div class="dashboard-nav-card">
                <nav class="nav flex-column">
                    {{-- Ganti route() menjadi url() --}}
                    <a class="nav-link" href="{{ url('/dashboard') }}">
                        <i class="fas fa-th-large"></i> Dashboard
                    </a>

                    {{-- Ganti # menjadi url() dan beri kelas 'active' --}}
                    <a class="nav-link active" href="{{ url('/profile') }}">
                        <i class="fas fa-user-circle"></i> Profil Saya
                    </a>
                    
                    <a class="nav-link" href="#">
                        <i class="fas fa-box-open"></i> Riwayat Pesanan
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog"></i> Pengaturan Akun
                    </a>
                    
                    {{-- Link Logout (ini BANYAKNYA sudah benar, jadi kita biarkan) --}}
                    <a class="nav-link text-danger mt-3" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </nav>
            </div>
        </div>

        {{-- ==== KOLOM KANAN: KONTEN UTAMA ==== --}}
        <div class="col-lg-9">
            
            {{-- Alert untuk notifikasi sukses --}}
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success" role="alert">
                    Informasi profil berhasil diperbarui!
                </div>
            @endif
             @if (session('status') === 'password-updated')
                <div class="alert alert-success" role="alert">
                    Password berhasil diubah!
                </div>
            @endif

            {{-- Kartu Konten 1: Form Edit Profil --}}
            <div class="dashboard-content-card mb-4">
                <div class="card-header">
                    Informasi Profil
                </div>
                <div class="card-body">
                    {{-- 
                      PERUBAHAN DI SINI:
                      Mengganti 'route('profile.update')' menjadi 'url('/profile')'
                      Ini adalah URL default yang digunakan template Laravel Breeze/UI
                    --}}
                    <form method="POST" action="{{ url('/profile') }}">
                        @csrf
                        @method('PATCH') {{-- JANGAN HAPUS INI: Menandakan ini adalah method PATCH --}}

                        {{-- Input Nama --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name', Auth::user()->name) }}" required autocomplete="name">
                            
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email', Auth::user()->email) }}" required autocomplete="email">
                            
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-green">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            {{-- Kartu Konten 2: Form Ubah Password --}}
            <div class="dashboard-content-card">
                <div class="card-header">
                    Ubah Password
                </div>
                <div class="card-body">
                    {{-- 
                      PERUBAHAN DI SINI:
                      Mengganti 'route('password.update')' menjadi 'url('/password')'
                      Ini adalah URL default yang digunakan template Laravel Breeze/UI
                    --}}
                    <form method="POST" action="{{ url('/password') }}">
                        @csrf
                        @method('PUT') {{-- JANGAN HAPUS INI: Menandakan ini adalah method PUT --}}

                        {{-- Input Password Saat Ini --}}
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input id="current_password" type="password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                name="current_password" required autocomplete="current-password">
                            
                            {{-- Menambahkan 'updatePassword' untuk menangkap grup error password --}}
                            @error('current_password', 'updatePassword')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Input Password Baru --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input id="password" type="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                name="password" required autocomplete="new-password">
                            
                            @error('password', 'updatePassword')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Input Konfirmasi Password Baru --}}
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" type="password" class="form-control"
                                name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-green">Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection