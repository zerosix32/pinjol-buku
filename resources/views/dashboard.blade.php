<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Library App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, sans-serif;
            background-color: #eef2ff;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(59,130,246,0.12), transparent 28%),
                        radial-gradient(circle at bottom right, rgba(99,102,241,0.16), transparent 25%),
                        linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
            color: #0f172a;
        }
        .app-shell {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #3b82f6 0%, #312e81 100%);
            color: white;
            padding: 2rem 1.5rem;
            box-shadow: 12px 0 50px rgba(15, 23, 42, 0.18);
        }
        .sidebar h4 {
            font-size: 1.95rem;
            margin-bottom: 1.75rem;
            letter-spacing: 0.02em;
        }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255,255,255,0.95);
            text-decoration: none;
            margin: 0.85rem 0;
            padding: 0.95rem 1rem;
            border-radius: 18px;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .sidebar nav a.active,
        .sidebar nav a:hover {
            background: rgba(255,255,255,0.12);
            transform: translateX(4px);
        }
        .sidebar .section-title {
            margin-top: 2.5rem;
            margin-bottom: 0.75rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: rgba(255,255,255,0.72);
        }
        .sidebar form button {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 0.95rem 1.15rem;
            background: white;
            color: #2563eb;
            font-weight: 700;
            cursor: pointer;
        }
        main {
            padding: 2.5rem;
        }
        .topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .topbar h1 {
            margin: 0;
            font-size: clamp(2rem, 2.5vw, 2.8rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }
        .topbar p {
            margin: 0.4rem 0 0;
            color: #475569;
        }
        .user-card {
            background: white;
            padding: 1rem 1.3rem;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            min-width: 220px;
            text-align: center;
        }
        .user-card strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 0.35rem;
        }
        .hero-panel {
            position: relative;
            overflow: hidden;
            border-radius: 32px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 2.5rem;
            box-shadow: 0 35px 90px rgba(15, 23, 42, 0.12);
            margin-bottom: 2rem;
        }
        .hero-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(255,255,255,0.25), transparent 30%),
                        radial-gradient(circle at bottom right, rgba(14,165,233,0.18), transparent 25%);
            mix-blend-mode: screen;
            opacity: 0.85;
        }
        .hero-panel > * { position: relative; z-index: 1; }
        .hero-panel h2 {
            margin: 0 0 1rem;
            font-size: clamp(2.4rem, 3vw, 3.3rem);
            line-height: 1.05;
        }
        .hero-panel p {
            margin: 0 0 1.5rem;
            color: rgba(255,255,255,0.9);
            max-width: 44rem;
            line-height: 1.75;
        }
        .hero-panel .btn {
            border-radius: 999px;
            padding: 1rem 2rem;
            font-weight: 700;
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.24);
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .metric-card {
            background: white;
            border-radius: 28px;
            padding: 1.6rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.12);
            position: relative;
            overflow: hidden;
        }
        .metric-card::after {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: rgba(59,130,246,0.12);
            border-radius: 50%;
        }
        .metric-card h5 {
            margin: 0 0 0.75rem;
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .metric-card .value {
            font-size: 2.4rem;
            font-weight: 800;
            margin: 0;
        }
        .metric-label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.85rem;
            padding: 0.42rem 0.95rem;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
        }
        .table-card {
            border-radius: 28px;
            background: white;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(15, 23, 42, 0.08);
        }
        .table-card .card-body { padding: 1.75rem; }
        .table-card thead { background: #eff6ff; }
        .table-card th,
        .table-card td { padding: 1rem 1rem; vertical-align: middle; }
        .table-card tbody tr:hover { background: #f8fbff; }
        .badge-status { border-radius: 999px; padding: 0.5rem 0.85rem; font-size: 0.85rem; font-weight: 700; }
        .badge-status.bg-warning { background: #fef3c7; color: #92400e; }
        .badge-status.bg-success { background: #dcfce7; color: #166534; }
        @media (max-width: 1024px) {
            .app-shell { grid-template-columns: 1fr; }
            .metrics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .metrics-grid { grid-template-columns: 1fr; }
            .hero-panel { padding: 2rem; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <h4>📚 Library App</h4>
        <nav>
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
            @endif
            <a href="{{ route('data.buku') }}">Data Buku</a>
            <a href="{{ route('peminjaman') }}">Peminjaman</a>
            <a href="{{ route('pengembalian') }}">Pengembalian</a>
            <a href="{{ route('laporan') }}">Laporan</a>
        </nav>
        <div class="section-title">Akun</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main>
        <div class="topbar">
            <div>
                <p class="text-uppercase text-secondary small mb-2">Selamat datang</p>
                <h1>Dashboard Peminjaman Buku</h1>
            </div>
            <div class="user-card">
                <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                <div class="text-muted">Online sekarang</div>
            </div>
        </div>

        <section class="hero-panel">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2>Manajemen pinjaman buku jadi lebih menarik.</h2>
                    <p>Kelola koleksi, pantau peminjaman aktif, dan lihat riwayat pengembalian dalam satu tampilan modern yang tidak polos.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('data.buku') }}" class="btn btn-light text-indigo-900">Lihat Buku</a>
                </div>
            </div>
        </section>

        <section class="metrics-grid">
            <div class="metric-card">
                <h5>Total Buku</h5>
                <p class="value">120</p>
                <span class="metric-label">Buku tersedia</span>
            </div>
            <div class="metric-card">
                <h5>Total Anggota</h5>
                <p class="value">80</p>
                <span class="metric-label">Aktif</span>
            </div>
            <div class="metric-card">
                <h5>Sedang Dipinjam</h5>
                <p class="value">25</p>
                <span class="metric-label">Dalam proses</span>
            </div>
            <div class="metric-card">
                <h5>Sudah Kembali</h5>
                <p class="value">60</p>
                <span class="metric-label">Riwayat</span>
            </div>
        </section>

        <section class="table-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">Aktivitas Terbaru</h5>
                        <small class="text-muted">Transaksi peminjaman terakhir</small>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Buku</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Andi</td>
                                <td>Laravel Dasar</td>
                                <td><span class="badge-status bg-warning">Dipinjam</span></td>
                                <td>01 Feb 2026</td>
                            </tr>
                            <tr>
                                <td>Siti</td>
                                <td>PHP Lanjutan</td>
                                <td><span class="badge-status bg-success">Kembali</span></td>
                                <td>30 Jan 2026</td>
                            </tr>
                            <tr>
                                <td>Rina</td>
                                <td>Desain UI</td>
                                <td><span class="badge-status bg-warning">Dipinjam</span></td>
                                <td>04 Apr 2026</td>
                            </tr>
                            <tr>
                                <td>Budi</td>
                                <td>Manajemen Buku</td>
                                <td><span class="badge-status bg-success">Kembali</span></td>
                                <td>29 Mar 2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
