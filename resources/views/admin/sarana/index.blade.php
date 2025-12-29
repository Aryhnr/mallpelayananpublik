<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
<!-- Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f5f2ee;
        color: #4e342e;
    }

    h2 {
        font-weight: 700;
        color: #4e342e;
    }

    .card {
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    .btn-primary {
        background-color: #6F4E37;
        border-color: #6F4E37;
    }
    .btn-primary:hover {
        background-color: #A67B5B;
        border-color: #A67B5B;
    }

    .btn-warning {
        background-color: #F5EBDD;
        color: #6F4E37;
        border-color: #F5EBDD;
    }
    .btn-warning:hover {
        background-color: #e0d3c0;
    }

    .btn-danger {
        background-color: #C1440E;
        border-color: #C1440E;
        color: #fff;
    }
    .btn-danger:hover {
        background-color: #9b320a;
        border-color: #9b320a;
    }

    table {
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    table tbody tr {
        background-color: #fff;
        border-radius: 8px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    table tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    }

    table td, table th {
        vertical-align: middle !important;
        border-top: none !important;
    }

    img.table-img {
        max-width: 120px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .alert {
        border-radius: 8px;
    }

    /* Custom Pagination */
    .pagination {
        display: flex;
        list-style: none;
        padding-left: 0;
        margin: 0;
        gap: 4px;
    }

    .pagination li {
        margin: 0;
    }

    .pagination li a,
    .pagination li span {
        display: block;
        padding: 6px 12px;
        color: #6F4E37;
        border-radius: 6px;
        border: 1px solid #ddd;
        text-decoration: none;
        min-width: 36px;
        text-align: center;
        font-size: 0.875rem;
    }

    .pagination li.active span {
        background-color: #6F4E37;
        color: #fff;
        border-color: #6F4E37;
    }

    .pagination li a:hover {
        background-color: #A67B5B;
        color: #fff;
        border-color: #A67B5B;
    }

    .pagination li.disabled span {
        color: #aaa;
        pointer-events: none;
        background-color: #f5f5f5;
        border-color: #ddd;
    }

    @media (max-width: 576px) {
        table thead {
            display: none;
        }
        table tbody td {
            display: block;
            width: 100%;
            text-align: right;
            padding-left: 50%;
            position: relative;
        }
        table tbody td::before {
            content: attr(data-label);
            position: absolute;
            left: 20px;
            width: 45%;
            font-weight: 600;
            text-align: left;
        }
    }
</style>
</head>
<body>

<div class="container py-5">

    <!-- Header & Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">Manage Fasilitas</h2>
        <a href="{{ route('admin.sarana.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Fasilitas
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Card Table -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="table-light">
                        <th width="50">No</th>
                        <th>Nama Fasilitas</th>
                        <th width="200">Gambar</th>
                        <th class="text-center" width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($saranas as $index => $item)
                    <tr>
                        <td data-label="No">{{ $index + 1 }}</td>
                        <td data-label="Nama Fasilitas">{{ $item->nama }}</td>
                        <td data-label="Gambar">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="table-img">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td data-label="Actions" class="text-center">
                            <a href="{{ route('admin.sarana.edit', $item->id) }}" class="btn btn-warning btn-sm me-1 mb-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.sarana.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm mb-1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-3">Belum ada fasilitas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-end">
            {{ $saranas->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
