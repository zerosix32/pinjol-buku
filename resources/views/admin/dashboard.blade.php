<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, sans-serif;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #eef2ff 0%, #e2e8f0 100%);
            color: #0f172a;
        }
        .admin-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        .admin-header h1 {
            margin: 0;
            font-size: clamp(2.2rem, 2.8vw, 3rem);
            font-weight: 800;
        }
        .admin-header p {
            margin: 0.65rem 0 0;
            color: #475569;
            max-width: 42rem;
            line-height: 1.7;
        }
        .admin-header .btn {
            border-radius: 999px;
            padding: 0.95rem 1.5rem;
            font-weight: 700;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .stats-card {
            border-radius: 28px;
            background: white;
            padding: 1.75rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.16);
            position: relative;
            overflow: hidden;
        }
        .stats-card::after {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            background: rgba(59, 130, 246, 0.15);
            border-radius: 50%;
        }
        .stats-card h5 {
            margin: 0 0 0.85rem;
            font-size: 0.9rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .stats-card .value {
            font-size: 2.6rem;
            font-weight: 800;
            margin: 0;
        }
        .action-panel {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .action-card {
            border-radius: 28px;
            background: white;
            padding: 1.75rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }
        .action-card h4 {
            margin-bottom: 1rem;
            font-size: 1.25rem;
            font-weight: 700;
        }
        .action-card p {
            color: #475569;
            line-height: 1.75;
            margin-bottom: 1.25rem;
        }
        .report-card {
            border-radius: 28px;
            background: white;
            padding: 1.75rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }
        @media (max-width: 900px) {
            .stats-grid,
            .action-panel {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <div class="admin-header">
        <div>
            <p class="text-uppercase text-primary small mb-2">Admin Panel</p>
            <h1>Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h1>
            <p>Kelola data perpustakaan dengan tampilan yang lebih dinamis, informatif, dan tidak polos.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Kembali ke Dashboard</a>
    </div>

    <div class="stats-grid">
        <div class="stats-card">
            <h5>Total Pengguna</h5>
            <p class="value">{{ $totalUsers }}</p>
        </div>
        <div class="stats-card">
            <h5>Peran</h5>
            <p class="value">Admin</p>
        </div>
        <div class="stats-card">
            <h5>Akses</h5>
            <p class="value">Penuh</p>
        </div>
    </div>

    <div class="action-panel">
        <div class="action-card">
            <h4>Kelola Buku</h4>
            <p>Tambahkan, edit, atau hapus buku dari koleksi perpustakaan menggunakan panel admin yang mudah.</p>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-primary w-100">Buka Manajemen Buku</a>
        </div>
        <div class="action-card">
            <h4>Laporan & Statistik</h4>
            <p>Perluas informasi ini untuk melihat trend peminjaman dan performa pengguna di masa depan.</p>
            <button class="btn btn-outline-secondary w-100" disabled>Segera Hadir</button>
        </div>
    </div>

    <div class="report-card">
        <h4 class="mb-3">Ringkasan Admin</h4>
        <p>Halaman admin ini sudah diperbarui dengan desain yang lebih menarik agar tidak terlihat polos. Tambahkan modul pengguna, laporan, dan pengaturan sistem selanjutnya.</p>
    </div>
</div>
</body>
</html>
