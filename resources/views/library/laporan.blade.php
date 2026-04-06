<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            font-family: Inter, system-ui, sans-serif;
            color-scheme: light;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #f8fafc 0%, #eff6ff 100%);
            color: #0f172a;
        }
        .page-shell {
            max-width: 1120px;
            margin: 0 auto;
            padding: 2.5rem 1.25rem 3rem;
        }
        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .page-title {
            margin: 0;
            font-size: clamp(2rem, 2.4vw, 2.6rem);
            font-weight: 800;
        }
        .page-subtitle {
            margin: 0.65rem 0 0;
            color: #475569;
            line-height: 1.6;
        }
        .button-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 1.3rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.25);
            background: white;
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .button-back:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.12);
        }
        .summary-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 1.75rem;
        }
        .stat-card {
            border-radius: 24px;
            padding: 1.6rem;
            background: white;
            border: 1px solid rgba(219, 234, 254, 1);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        }
        .stat-card h5 {
            margin: 0 0 0.8rem;
            font-size: 1rem;
            color: #475569;
            font-weight: 700;
        }
        .stat-card .stat-value {
            font-size: 2.4rem;
            font-weight: 800;
            margin: 0;
            color: #0f172a;
        }
        .report-card {
            border-radius: 30px;
            background: white;
            border: 1px solid rgba(219, 234, 254, 1);
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }
        .report-card-header {
            padding: 1.6rem 2rem;
            border-bottom: 1px solid rgba(226, 232, 240, 1);
            background: #eff6ff;
        }
        .report-card-header h4 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
        }
        .report-card table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .report-card th,
        .report-card td {
            padding: 1.25rem 1.4rem;
            border-bottom: 1px solid rgba(226, 232, 240, 1);
            text-align: left;
        }
        .report-card thead th {
            color: #475569;
            font-weight: 700;
        }
        .report-card tbody tr:last-child td {
            border-bottom: 0;
        }
        .report-card tbody tr:hover {
            background: #f8fbff;
        }
        @media (max-width: 940px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .page-shell {
                padding: 1.5rem 1rem 2rem;
            }
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="header-row">
        <div>
            <h1 class="page-title">Laporan Perpustakaan</h1>
            <p class="page-subtitle">Ringkasan aktivitas peminjaman dan koleksi buku secara cepat.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="button-back">Kembali</a>
    </div>

    <div class="summary-grid">
        <div class="stat-card">
            <h5>Total Buku</h5>
            <p class="stat-value">{{ $summary['total_buku'] }}</p>
        </div>
        <div class="stat-card">
            <h5>Sedang Dipinjam</h5>
            <p class="stat-value">{{ $summary['dipinjam'] }}</p>
        </div>
        <div class="stat-card">
            <h5>Sudah Kembali</h5>
            <p class="stat-value">{{ $summary['kembali'] }}</p>
        </div>
        <div class="stat-card">
            <h5>Anggota Aktif</h5>
            <p class="stat-value">{{ $summary['anggota_aktif'] }}</p>
        </div>
    </div>

    <div class="report-card">
        <div class="report-card-header">
            <h4>Detail Laporan</h4>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td>{{ $report['judul'] }}</td>
                            <td>{{ $report['nilai'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
