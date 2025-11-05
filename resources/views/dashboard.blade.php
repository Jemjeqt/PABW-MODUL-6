@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- Header Selamat Datang (Mengambil nama pengguna yang login) --}}
        <div class="row mb-3">
            <div class="col-12">
                <h2 class="dashboard-welcome">Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</h2>
                <p class="dashboard-subtitle">Atur akun Anda dan lihat riwayat pesanan di sini.</p>
            </div>
        </div>

        <div class="row">

            {{-- ==== KOLOM KIRI: NAVIGASI ==== --}}
            <div class="col-lg-3">
                <div class="dashboard-nav-card">
                    {{-- Navigasi vertikal menggunakan Bootstrap Navs --}}
                    <nav class="nav flex-column">
                        {{-- Tambahkan kelas 'active' pada link halaman yang sedang dibuka --}}
                        <a class="nav-link active" href="{{ route('dashboard') }}">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                        <a class="nav-link" href="#">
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

                        {{-- Link Logout (menggunakan form logout bawaan Laravel) --}}
                        <a class="nav-link text-danger mt-3" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        {{-- Form logout ini diperlukan, biasanya sudah ada di app.blade.php --}}
                        {{-- <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form> --}}
                    </nav>
                </div>
            </div>

            {{-- ==== KOLOM KANAN: KONTEN UTAMA ==== --}}
            <div class="col-lg-9">

                {{-- Alert sukses bawaan Laravel (jika ada) --}}
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Kartu Konten 1: Ringkasan Pesanan --}}
                <div class="dashboard-content-card mb-4">
                    <div class="card-header">
                        📦 Pesanan Terbaru Anda
                    </div>
                    <div class="card-body">

                        {{-- Ini adalah "Empty State" jika pengguna belum punya pesanan --}}
                        {{-- Anda bisa mengganti ini dengan loop data pesanan nanti --}}
                        <div class="empty-state">
                            <i class="fas fa-shopping-basket"></i>
                            <p>Anda belum memiliki riwayat pesanan.</p>
                            <a href="#" class="btn btn-green">Mulai Belanja Sekarang</a>
                        </div>

                        {{-- 
                        CONTOH TAMPILAN JIKA ADA ISI (hapus komentar untuk melihat) 
                        Nanti Anda bisa ganti dengan @foreach ($pesanan as $order)
                    --}}
                        {{--
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>INV/2025/11/05/12345</strong> <br>
                                <small class="text-muted">5 November 2025 - 2 Item</small>
                            </div>
                            <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>INV/2025/11/01/12300</strong> <br>
                                <small class="text-muted">1 November 2025 - 1 Item</small>
                            </div>
                            <span class="badge bg-success">Selesai</span>
                        </li>
                    </ul>
                    --}}
                    </div>
                </div>

                {{-- Kartu Konten 2: Rekomendasi/Info Lain --}}
                <div class="dashboard-content-card">
                    <div class="card-header">
                        🥬 Rekomendasi Untuk Anda
                    </div>
                    <div class="card-body">
                        <p>Fitur rekomendasi produk segar akan segera hadir. Selamat berbelanja!</p>
                        {{-- Di sini bisa ditambahkan carousel produk atau info promo --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
