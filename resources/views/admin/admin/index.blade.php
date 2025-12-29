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

        .table th, .table td {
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
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Kelola Admin</h2>
        <a href="{{ route('admin.kelola-admin.create') }}" class="btn btn-primary">Tambah Admin</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Username</th>
                            <th scope="col">Role</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $index => $admin)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $admin->username }}</td>
                                <td>{{ ucfirst($admin->role) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.kelola-admin.edit', $admin->id) }}" class="btn btn-warning btn-sm me-1">
                                        Edit
                                    </a>
                                    <form class="d-inline" action="{{ route('admin.kelola-admin.destroy', $admin->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus admin ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">Belum ada admin</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
