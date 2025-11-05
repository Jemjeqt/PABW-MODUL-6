<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Auth Project')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Tema Hijau Kustom untuk E-commerce Pasar */
        body {
            background-color: #f4f8f5;
            /* Latar belakang hijau sangat muda */
        }

        .auth-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            /* Agar card-header menyatu dengan border-radius */
        }

        .card-header-green {
            background-color: #4CAF50;
            /* Hijau Primer */
            color: white;
            text-align: center;
            padding: 2rem 1.5rem;
            border-bottom: none;
        }

        .card-header-green h4 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .card-header-green p {
            font-size: 0.95rem;
            color: #e8f5e9;
            /* Putih kehijauan */
            margin-bottom: 0;
        }

        .btn-green {
            background-color: #4CAF50;
            border-color: #4CAF50;
            color: white;
            font-weight: bold;
            padding: 0.75rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-green:hover {
            background-color: #45a049;
            /* Hijau sedikit lebih gelap saat hover */
            border-color: #45a049;
            color: white;
        }

        .auth-links a {
            color: #4CAF50;
            /* Tautan menggunakan warna hijau primer */
            text-decoration: none;
            font-size: 0.9rem;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .card-footer-links {
            text-align: center;
            padding: 1.5rem;
            background-color: #fdfdfd;
            border-top: 1px solid #eee;
        }

        .form-check-input:checked {
            background-color: #4CAF50;
            border-color: #4CAF50;
        }

        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25);
        }

        .dashboard-welcome {
            font-size: 2.2rem;
            font-weight: 300;
            margin-bottom: 0.25rem;
        }

        .dashboard-welcome strong {
            font-weight: 600;
            color: #2c5a2e;
            /* Hijau tua */
        }

        .dashboard-subtitle {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 2rem;
        }

        /* Kartu Navigasi Sidebar */
        .dashboard-nav-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 1rem;
        }

        .dashboard-nav-card .nav-link {
            padding: 0.85rem 1rem;
            color: #333;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease-in-out;
        }

        .dashboard-nav-card .nav-link.active {
            background-color: #e8f5e9;
            /* Hijau sangat muda */
            color: #4CAF50;
            /* Hijau primer */
            font-weight: 700;
        }

        .dashboard-nav-card .nav-link:hover {
            background-color: #f7f7f7;
            color: #333;
        }

        /* Style untuk ikon di navigasi */
        .dashboard-nav-card .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: #888;
        }

        .dashboard-nav-card .nav-link.active i {
            color: #4CAF50;
        }

        .dashboard-nav-card .nav-link.text-danger i {
            color: #dc3545;
        }

        /* Kartu Konten Utama */
        .dashboard-content-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .dashboard-content-card .card-header {
            background-color: transparent;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1.25rem 1.5rem;
            color: #2c5a2e;
        }

        .dashboard-content-card .card-body {
            padding: 1.5rem;
        }

        /* Tampilan untuk "Konten Kosong" */
        .empty-state {
            text-align: center;
            padding: 2.5rem;
            color: #777;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #e0e0e0;
            margin-bottom: 1rem;
        }

        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <!-- Navbar (menu bagian atas website) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Peukan Rumoh</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                </ul>
                <!-- Bagian kanan navbar -->
                <ul class="navbar-nav ms-auto">
                    @auth
                        <!-- Jika pengguna sudah login, tampilkan menu berikut -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile') }}">
                                <i class="fas fa-user me-1"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- Tombol logout dengan form (POST) untuk keluar dari akun -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <!-- Jika pengguna belum login, tampilkan menu Login dan Register -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
