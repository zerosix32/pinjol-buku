<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle at top, #172554 0%, #0f172a 40%, #020617 100%); color: #e2e8f0; font-family: Inter, system-ui, sans-serif; }
        .admin-panel { min-height: 100vh; padding: 2rem; }
        .panel-card { border-radius: 28px; background: rgba(15,23,42,0.96); border: 1px solid rgba(148,163,184,0.2); box-shadow: 0 35px 90px rgba(15,23,42,0.18); }
        .form-control { background: rgba(15,23,42,0.82); border: 1px solid rgba(148,163,184,0.3); color: #e2e8f0; }
        .form-control:focus { background: rgba(15,23,42,0.95); border-color: #3b82f6; color: #e2e8f0; box-shadow: 0 0 0 0.2rem rgba(59,130,246,0.15); }
        .btn-custom { border-radius: 999px; padding: 0.9rem 1.8rem; }
        .form-label { color: #cbd5e1; }
        .card-custom p { color: rgba(226,232,240,0.78); }
        .btn-outline-light, .btn-primary { border-radius: 999px; }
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
            <h1>Edit Buku</h1>
            <p class="text-muted">Perbarui informasi buku.</p>
        </div>
        <div>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-light">Kembali</a>
        </div>
    </div>

    <div class="card panel-card p-4">
        <form method="POST" action="{{ route('admin.buku.update', $buku) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" class="form-control" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1000" max="{{ date('Y') + 1 }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" class="form-control" id="kategori" name="kategori" value="{{ old('kategori', $buku->kategori) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                </div>
                <div class="col-12 mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-custom">Perbarui Buku</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>