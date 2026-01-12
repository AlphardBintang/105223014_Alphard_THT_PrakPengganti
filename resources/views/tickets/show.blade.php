<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Pak! - Detail Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary mb-3">&larr; Kembali ke Daftar</a>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ $ticket->title }}</h4>
                    @if($ticket->status == 'Pending')
                        <span class="badge bg-danger p-2">PENDING</span>
                    @elseif($ticket->status == 'In Progress')
                        <span class="badge bg-warning text-dark p-2">IN PROGRESS</span>
                    @else
                        <span class="badge bg-success p-2">RESOLVED</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Kategori</div>
                        <div class="col-sm-8">{{ $ticket->category->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Lokasi</div>
                        <div class="col-sm-8">{{ $ticket->location }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Deskripsi</div>
                        <div class="col-sm-8">{{ $ticket->description }}</div>
                    </div>
                    <div class="mb-3">
                        <p class="fw-bold">Bukti Foto:</p>
                        <img src="{{ asset('storage/' . $ticket->image_path) }}" class="img-fluid rounded border" alt="Bukti Laporan">
                    </div>

                    @if(auth()->user()->is_admin)
                    <hr>
                    <form action="{{ route('tickets.status', $ticket->id) }}" method="POST" class="bg-light p-3 border rounded">
                        @csrf
                        <label class="fw-bold mb-2">Update Status Laporan (Admin Only):</label>
                        <div class="input-group">
                            <select name="status" class="form-select">
                                <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Diskusi / Tanggapan</div>
                <div class="card-body">
                    <div class="mb-4" style="max-height: 400px; overflow-y: auto;">
                        @forelse($ticket->comments as $comment)
                            <div class="mb-3 p-3 rounded {{ $comment->user->is_admin ? 'bg-info bg-opacity-10 border-start border-info border-4' : 'bg-light border-start border-secondary border-4' }}">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $comment->user->name }} 
                                        @if($comment->user->is_admin) <span class="badge bg-info text-dark small">Admin</span> @endif
                                    </strong>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 mt-1">{{ $comment->message }}</p>
                            </div>
                        @empty
                            <p class="text-center text-muted">Belum ada tanggapan.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('comments.store', $ticket->id) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <select name="status" class="form-select">
                                <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>