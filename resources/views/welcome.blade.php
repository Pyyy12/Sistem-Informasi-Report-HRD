<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRD Report System - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff; /* Latar belakang konten putih bersih */
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* Area Header dengan Gradien Air Terang */
        .header-wave-section {
            background: linear-gradient(135deg, #e0f7fa 0%, #81d4fa 100%); /* Gradien Aqua ke Biru Langit */
            position: relative;
            padding-top: 50px;
            padding-bottom: 120px; /* Ruang untuk konten hero */
            overflow: hidden;
        }

        /* Styling Gelombang SVG */
        .waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px; /* Tinggi gelombang */
            min-height: 100px;
            max-height: 150px;
        }

        /* Animasi Gelombang */
        .parallax > use {
            animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
        }
        .parallax > use:nth-child(1) {
            animation-delay: -2s;
            animation-duration: 7s;
        }
        .parallax > use:nth-child(2) {
            animation-delay: -3s;
            animation-duration: 10s;
        }
        .parallax > use:nth-child(3) {
            animation-delay: -4s;
            animation-duration: 13s;
        }
        .parallax > use:nth-child(4) {
            animation-delay: -5s;
            animation-duration: 20s;
        }

        @keyframes move-forever {
            0% {
                transform: translate3d(-90px,0,0);
            }
            100% {
                transform: translate3d(85px,0,0);
            }
        }

        /* Menyesuaikan tinggi gelombang di layar kecil */
        @media (max-width: 768px) {
            .waves {
                height: 40px;
                min-height: 40px;
            }
            .header-wave-section {
                padding-top: 30px;
                padding-bottom: 80px;
            }
        }

        /* Styling Kartu Menu */
        .card-menu {
            border: none;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); /* Bayangan super halus */
            position: relative;
            overflow: hidden;
            z-index: 10;
        }

        .card-menu:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 40px rgba(13, 110, 253, 0.15); /* Bayangan biru saat hover */
        }

        .icon-box {
            font-size: 3rem;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .card-menu:hover .icon-box {
            transform: scale(1.2) rotate(5deg);
        }

        .card-title {
            font-weight: 700;
            color: #2c3e50;
        }

        .hero-text {
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Sedikit shadow agar teks putih terbaca jelas */
            z-index: 10;
            position: relative;
        }

        .menu-container {
            margin-top: -80px; /* Membuat kartu "melayang" di atas gelombang */
            position: relative;
            z-index: 20;
            padding-bottom: 60px;
        }

    </style>
</head>
<body>

    <header class="header-wave-section text-center">
        <div class="container hero-text">
            <h1 class="display-4 fw-bold mb-3">Panel Laporan HRD</h1>
            <p class="lead opacity-90">Sistem Backup Data Terintegrasi - Politeknik STMI Jakarta</p>
        </div>

        <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7" />
                <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)" />
                <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)" />
                <use xlink:href="#gentle-wave" x="48" y="7" fill="#fff" />
            </g>
        </svg>
    </header>

    <main class="container menu-container">
        <div class="row g-4 justify-content-center">
            
            <div class="col-6 col-md-3">
                <a href="{{ route('reports.index', 'absensi') }}" class="text-decoration-none">
                    <div class="card card-menu h-100 p-4 text-center">
                        <div class="icon-box">📅</div>
                        <h5 class="card-title">Absensi</h5>
                        <p class="small text-muted d-none d-sm-block">Data kehadiran & jam kerja</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('reports.index', 'payroll') }}" class="text-decoration-none">
                    <div class="card card-menu h-100 p-4 text-center">
                        <div class="icon-box">💰</div>
                        <h5 class="card-title">Payroll</h5>
                        <p class="small text-muted d-none d-sm-block">Slip gaji & pengeluaran</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('reports.index', 'kinerja') }}" class="text-decoration-none">
                    <div class="card card-menu h-100 p-4 text-center">
                        <div class="icon-box">📈</div>
                        <h5 class="card-title">Kinerja</h5>
                        <p class="small text-muted d-none d-sm-block">Raport KPI & evaluasi</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('reports.index', 'rekrutmen') }}" class="text-decoration-none">
                    <div class="card card-menu h-100 p-4 text-center">
                        <div class="icon-box">🤝</div>
                        <h5 class="card-title">Rekrutmen</h5>
                        <p class="small text-muted d-none d-sm-block">Data pelamar & hiring</p>
                    </div>
                </a>
            </div>

        </div>
    </main>

    <footer class="text-center py-4 text-muted border-top bg-white">
        <small>&copy; 2026 Divisi HRD - Sistem Backup Laporan v1.0</small>
    </footer>

</body>
</html>