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
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f2ee;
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
        .btn-secondary {
            background-color: #ddd;
            color: #333;
        }
        .form-control {
            border-radius: 8px;
        }
        .alert {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container py-5" style="max-width:520px;">

    <!-- Header -->
    <div class="mb-4">
        <h2>Edit Bidang</h2>
        <p class="text-muted">Perbarui data bidang layanan</p>
    </div>

    <!-- Error -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="card">
        <div class="card-body p-4">

            <form action="{{ route('admin.bidang.update', $bidang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Bidang</label>
                    <input type="text"
                           name="bidang"
                           class="form-control"
                           value="{{ old('bidang', $bidang->bidang) }}"
                           required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.bidang.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Bidang
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
