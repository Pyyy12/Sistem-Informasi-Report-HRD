<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRD Report System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Latar belakang putih dengan gradien biru-abu sangat tipis agar tidak membosankan */
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            color: #333;
        }

        /* Navbar Putih Terang dengan efek blur (Glassmorphism) */
        .navbar {
            background-color: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
            letter-spacing: 1px;
        }

        .nav-link {
            font-weight: 500;
            color: #555 !important;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #0d6efd !important;
            transform: translateY(-2px);
        }

        /* Styling untuk konten utama agar berada di dalam kartu putih yang bersih */
        .main-content {
            margin-top: 30px;
            margin-bottom: 50px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        footer {
            margin-top: auto;
            color: #888;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="d-flex flex-column">

    <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="me-2">📊</span> HRD DASHBOARD
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('reports/absensi') ? 'text-primary fw-bold' : '' }}" 
                           href="{{ route('reports.index', 'absensi') }}">Absensi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('reports/payroll') ? 'text-primary fw-bold' : '' }}" 
                           href="{{ route('reports.index', 'payroll') }}">Gaji</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('reports/kinerja') ? 'text-primary fw-bold' : '' }}" 
                           href="{{ route('reports.index', 'kinerja') }}">Kinerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('reports/rekrutmen') ? 'text-primary fw-bold' : '' }}" 
                           href="{{ route('reports.index', 'rekrutmen') }}">Rekrutmen</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container main-content">
        @yield('content')
    </main>

    <footer class="text-center py-4">
        <div class="container">
            <p>&copy; 2026 Divisi HRD - Politeknik STMI Jakarta</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>