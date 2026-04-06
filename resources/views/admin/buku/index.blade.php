<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle at top, #172554 0%, #0f172a 40%, #020617 100%); color: #e2e8f0; font-family: Inter, system-ui, sans-serif; }
        .admin-panel { min-height: 100vh; padding: 2rem; }
        .panel-card { border-radius: 28px; background: rgba(15,23,42,0.95); border: 1px solid rgba(148,163,184,0.18); box-shadow: 0 35px 85px rgba(15,23,42,0.18); }
        .panel-card h1 { font-size: 2.4rem; margin-bottom: 0.4rem; }
        .panel-card p { color: rgba(226,232,240,0.78); }
        .btn-custom { border-radius: 999px; padding: 0.85rem 1.6rem; }
        .table { background: rgba(15,23,42,0.88); border-radius: 20px; overflow: hidden; border: 1px solid rgba(148,163,184,0.15); }
        .table thead { background: rgba(30,41,59,0.9); color: #e2e8f0; }
        .table th, .table td { padding: 1rem 1rem; vertical-align: middle; }
        .table tbody tr { border-bottom: 1px solid rgba(148,163,184,0.12); }
        .table tbody tr:hover { background: rgba(148,163,184,0.12); }
        .btn-outline-light, .btn-primary { border-radius: 999px; padding: 0.85rem 1.25rem; }
        @media (max-width: 900px) {
            .admin-panel { padding: 1.25rem; }
        }
    </style>
</head>
<body>
<div class="container-fluid admin-panel">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <p class="text-uppercase text-secondary small mb-1">Admin Panel</p>
            <h1>Data Buku</h1>
            <p class="text-muted">Kelola koleksi buku perpustakaan.</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-2">Kembali ke Dashboard</a>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary">Tambah Buku</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card panel-card p-4">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $buku)
                        <tr>
                            <td>{{ $buku->id }}</td>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                            <td>{{ $buku->kategori }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td>
                                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.buku.destroy', $buku) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus buku ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>