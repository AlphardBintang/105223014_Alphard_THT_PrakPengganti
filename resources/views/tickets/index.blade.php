<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Pak! - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('tickets.index') }}">
            <i class="bi bi-megaphone-fill me-2"></i>Lapor Pak!
        </a>
        
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">
                Halo, <strong>{{ auth()->user()->name }}</strong> 
                <span class="badge bg-white text-primary ms-1">
                    {{ auth()->user()->is_admin ? 'Admin' : 'Mahasiswa' }}
                </span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm fw-bold">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">Daftar Laporan Kampus</h5>
            
            @if(!auth()->user()->is_admin)
                <a href="{{ route('tickets.create') }}" class="btn btn-success btn-sm shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
                </a>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-4">Judul Keluhan</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $ticket->title }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $ticket->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $ticket->location }}
                                </small>
                            </td>
                            <td>
                                @if($ticket->status == 'Pending')
                                    <span class="badge rounded-pill bg-danger">Pending</span>
                                @elseif($ticket->status == 'In Progress')
                                    <span class="badge rounded-pill bg-warning text-dark">In Progress</span>
                                @else
                                    <span class="badge rounded-pill bg-success">Resolved</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada laporan yang tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5 py-4 text-center text-muted border-top bg-white">
    <small>&copy; {{ date('Y') }} Sistem Pengaduan Kampus — <strong>Universitas Pertamina</strong></small>
</footer>

</body>
</html>