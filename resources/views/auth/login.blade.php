@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            {{-- Menggunakan kelas .auth-card dari CSS kustom --}}
            <div class="card auth-card">
                
                {{-- Header kustom dengan tema hijau --}}
                <div class="card-header card-header-green">
                    <h4 class="mb-1 mt-2">🛒 Selamat Datang!</h4>
                    <p>Login ke akun Peukan Rumoh Anda</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf 

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="current-password">
                            
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3 d-flex justify-content-between align-items-center auth-links">
                            {{-- Checkbox "Ingat Saya" --}}
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                            
                            {{-- Tautan Lupa Password --}}
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>

                        {{-- Tombol Login dengan kelas .btn-green --}}
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-green btn-lg">Login</button>
                        </div>
                    </form>
                </div>

                {{-- Footer untuk tautan ke halaman Register --}}
                <div class="card-footer card-footer-links auth-links">
                    <p class="mb-0">Belum punya akun? 
                        <a href="{{ route('register') }}" class="fw-bold">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection