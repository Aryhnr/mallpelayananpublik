<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kelola persyaratan layanan publik">
    <title>Admin | Mall Pelayanan Publik</title>
    <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f2ee;
        }

        h2 {
            color: #4e342e;
            font-weight: bold;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #6F4E37;
            border-color: #6F4E37;
        }

        .btn-warning {
            background-color: #F5EBDD;
            color: #6F4E37;
        }

        .btn-danger {
            background-color: #C1440E;
            border-color: #C1440E;
        }

        .table-hover tbody tr:hover {
            background-color: #fdf5f0;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- Header & Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Kelola Persyaratan</h2>
            <a href="{{ route('admin.persyaratan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Persyaratan
            </a>
        </div>

        <!-- SEARCH BAR -->
        <form method="GET" action="{{ route('admin.persyaratan.index') }}" class="mb-3">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                class="form-control rounded-pill shadow-sm"
                placeholder="  Cari layanan">
        </form>


        <!-- Success Alert -->
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Card Table -->
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="persyaratanTable">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Produk Layanan</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($persyaratans as $p)
                        <tr>
                            <td>{{ $p->layanan->name ?? '-' }}</td>
                            <td>{{ $p->durasi ?? '-' }}</td>
                            <td>{{ $p->biaya ?? '-' }}</td>
                            <td>{{ $p->produk_layanan ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.persyaratan.edit', $p->id) }}" class="btn btn-warning btn-sm me-1">
                                    Edit
                                </a>
                                <form action="{{ route('admin.persyaratan.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-3">Belum ada persyaratan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $persyaratans->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>