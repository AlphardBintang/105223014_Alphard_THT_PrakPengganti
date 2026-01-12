<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Pak! - Buat Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">Kirim Laporan Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Keluhan</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Listrik ruang 5206 mati" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lokasi</label>
                                <input type="text" name="location" class="form-control" placeholder="Gedung/Lantai/Ruang" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Detail</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan masalah secara rinci..." required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Bukti Foto</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            <div class="form-text text-danger">Maksimal 2MB (JPG/PNG)</div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">Kirim Laporan</button>
                            <a href="{{ route('tickets.index') }}" class="btn btn-light border py-2 text-muted">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>