<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f2ee;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .table th,
        .table td {
            vertical-align: middle;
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
            color: #6F4E37;
        }

        .btn-danger {
            background-color: #C1440E;
            border-color: #C1440E;
        }

        .btn-danger:hover {
            background-color: #9b320a;
            border-color: #9b320a;
        }

        .alert {
            border-radius: 8px;
        }

        img.thumb {
            width: 50px;
            height: auto;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Kelola Konten</h2>
        <a href="{{ route('admin.konten.create') }}" class="btn btn-primary">
            Tambah Konten
        </a>
    </div>

    <!-- Flash Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Card -->
    <div class="card">
        <div class="card-body p-3">

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Key</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($kontens as $konten)
                            <tr>
                                <td>{{ $konten->key }}</td>
                                <td>{{ ucfirst($konten->type) }}</td>

                                <td>
                                    @if ($konten->isImage())
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($konten->value ?? [] as $img)
                                                <img
                                                    src="{{ asset('storage/' . $img) }}"
                                                    alt="image"
                                                    class="thumb"
                                                >
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">
                                            {{ is_array($konten->value)
                                                ? implode(', ', $konten->value)
                                                : $konten->value }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.konten.edit', $konten->id) }}"
                                       class="btn btn-warning btn-sm me-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.konten.destroy', $konten->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin hapus konten ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    Belum ada konten
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
