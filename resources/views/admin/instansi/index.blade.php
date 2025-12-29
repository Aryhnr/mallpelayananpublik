<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">    <meta name="viewport" content="width=device-width, initial-scale=1">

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
        .btn-warning {
            background-color: #F5EBDD;
            color: #6F4E37;
        }
        .btn-danger {
            background-color: #C1440E;
        }
        img {
            max-width: 120px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Instansi</h2>
        <a href="{{ route('admin.instansi.create') }}" class="btn btn-primary">
            + Tambah Instansi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Instansi</th>
                            <th width="150">Gambar</th>
                            <th>Tautan</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instansis as $index => $instansi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $instansi->nama }}</td>
                                <td>
                                    @if($instansi->gambar)
                                        <img src="{{ asset('storage/'.$instansi->gambar) }}">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ $instansi->tautan }}" target="_blank">
                                        {{ $instansi->tautan }}
                                    </a>
                                </td>
                                <td class="text-center">

                                    <!-- EDIT (INI YANG PENTING) -->
                                    <a href="{{ route('admin.instansi.edit', $instansi->id) }}"
                                       class="btn btn-warning btn-sm me-1">
                                        Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.instansi.destroy', $instansi->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus instansi ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3">
                                    Data instansi belum tersedia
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
