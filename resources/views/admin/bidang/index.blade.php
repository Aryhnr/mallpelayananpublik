<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f2ee;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
        }
        .btn-primary {
            background-color: #6F4E37;
            border-color: #6F4E37;
        }
        .btn-primary:hover {
            background-color: #A67B5B;
        }
        .btn-warning {
            background-color: #F5EBDD;
            color: #6F4E37;
        }
        .btn-danger {
            background-color: #C1440E;
        }
        .table-hover tbody tr:hover {
            background-color: #fdf5f0;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Bidang</h2>
        <a href="{{ route('admin.bidang.create') }}" class="btn btn-primary">
            + Tambah Bidang
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Bidang</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bidangs as $index => $bidang)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $bidang->bidang }}</td>
                                <td class="text-center">

                                    <!-- EDIT -->
                                    <a href="{{ route('admin.bidang.edit', $bidang->id) }}"
                                       class="btn btn-warning btn-sm me-1">
                                        Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.bidang.destroy', $bidang->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus bidang ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-3">
                                    Data bidang belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
