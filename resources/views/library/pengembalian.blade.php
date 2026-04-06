<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian</title>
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
            background: linear-gradient(180deg, #f8fafc 0%, #eff6ff 100%);
            color: #0f172a;
        }
        .page-shell {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2.5rem 1.25rem 3rem;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            padding: 0.9rem 1.4rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.25);
            background: white;
            color: #1d4ed8;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
        }
        .button-back:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15);
        }
        .table-card {
            border-radius: 30px;
            background: white;
            overflow: hidden;
            border: 1px solid #dbeafe;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.1);
        }
        .table-card table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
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
            background: #f0f9ff;
        }
        @media (max-width: 680px) {
            .table-card table {
                font-size: 0.94rem;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="header-row">
        <div>
            <h1 class="page-title">Pengembalian</h1>
            <p class="page-subtitle">Lihat riwayat pengembalian buku dan kondisi terakhir saat dikembalikan.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="button-back">Kembali</a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Buku</th>
                        <th>Tanggal Kembali</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returns as $item)
                        <tr>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['buku'] }}</td>
                            <td>{{ $item['tanggal_kembali'] }}</td>
                            <td>{{ $item['kondisi'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
