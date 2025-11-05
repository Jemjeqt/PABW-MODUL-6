@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            {{-- Menggunakan kelas .auth-card dari CSS kustom --}}
            <div class="card auth-card">

                {{-- Header kustom dengan tema hijau --}}
                <div class="card-header card-header-green">
                    <h4 class="mb-1 mt-2">🌱 Buat Akun Baru</h4>
                    <p>Bergabung dengan Peukan Rumoh kami</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Input Nama --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email">
                            
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Input Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password">
                            
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Input Konfirmasi Password --}}
                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                            <input id="password-confirm" type="password" class="form-control"
                                name="password_confirmation" required autocomplete="new-password">
                        </div>

                        {{-- Tombol Daftar dengan kelas .btn-green --}}
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-green btn-lg">Daftar</button>
                        </div>
                    </form>
                </div>

                {{-- Footer untuk tautan ke halaman Login --}}
                <div class="card-footer card-footer-links auth-links">
                    <p class="mb-0">Sudah punya akun? 
                        <a href="{{ route('login') }}" class="fw-bold">Login di Sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection