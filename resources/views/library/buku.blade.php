<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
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
            background: radial-gradient(circle at top left, #dbeafe 0%, transparent 40%), linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%);
            color: #0f172a;
        }
        .page-shell {
            max-width: 1140px;
            margin: 0 auto;
            padding: 2.5rem 1.25rem 3rem;
        }
        .header-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .page-title {
            margin: 0;
            font-size: clamp(2rem, 2.5vw, 2.8rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }
        .page-subtitle {
            margin: 0.65rem 0 0;
            color: #475569;
            max-width: 36rem;
            line-height: 1.6;
        }
        .button-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.4rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            background: white;
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .button-back:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 40px rgba(59,130,246,0.16);
        }
        .stats-panel {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .stats-card {
            border-radius: 28px;
            background: white;
            padding: 1.5rem 1.6rem;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }
        .stats-card h6 {
            margin: 0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #475569;
        }
        .stats-card p {
            margin: 0.8rem 0 0;
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
        }
        .table-card {
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 35px 90px rgba(15, 23, 42, 0.12);
            background: white;
            border: 1px solid #e2e8f0;
        }
        .table-card table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 640px;
        }
        .table-card thead {
            background: #eff6ff;
        }
        .table-card th,
        .table-card td {
            padding: 1.15rem 1.2rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }
        .table-card tbody tr:last-child td {
            border-bottom: 0;
        }
        .table-card tbody tr:hover {
            background: #f8fbff;
        }
        .table-card th {
            font-weight: 700;
            font-size: 0.92rem;
            color: #334155;
        }
        .table-card td {
            color: #334155;
            font-size: 0.96rem;
        }
        @media (max-width: 920px) {
            .stats-panel {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 680px) {
            .stats-panel {
                grid-template-columns: 1fr;
            }
            .table-card table {
                min-width: 0;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="header-row">
        <div>
            <h1 class="page-title">Data Buku</h1>
            <p class="page-subtitle">Semua buku tersedia di perpustakaan, lengkap dengan informasi penulis, tahun terbit, kategori, dan stok.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="button-back">Kembali</a>
    </div>

    <div class="stats-panel">
        <div class="stats-card">
            <h6>Total Buku</h6>
            <p>{{ $bukus->count() }}</p>
        </div>
        <div class="stats-card">
            <h6>Kategori Terpopuler</h6>
            <p>{{ $bukus->groupBy('kategori')->sortByDesc(fn($group) => $group->count())->keys()->first() ?? 'Tidak ada' }}</p>
        </div>
        <div class="stats-card">
            <h6>Stok Total</h6>
            <p>{{ $bukus->sum('stok') }}</p>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukus as $buku)
                        <tr>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                            <td>{{ $buku->kategori }}</td>
                            <td>{{ $buku->stok }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
