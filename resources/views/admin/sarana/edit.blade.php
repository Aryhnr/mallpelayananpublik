<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f2ee;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background-color: #6F4E37;
            border-color: #6F4E37;
        }

        .btn-primary:hover {
            background-color: #A67B5B;
            border-color: #A67B5B;
        }

        .btn-secondary {
            background-color: #ddd;
            border-color: #ddd;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #cfcfcf;
            border-color: #cfcfcf;
        }

        .form-control {
            border-radius: 8px;
        }

        .preview-img {
            max-width: 220px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        .alert {
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container py-5" style="max-width: 800px;">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-1">Edit Fasilitas</h2>
        <p class="text-muted mb-0">
            Perbarui data fasilitas yang tersedia
        </p>
    </div>

    <!-- Error -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card -->
    <div class="card">
        <div class="card-body p-4">

            <form action="{{ route('admin.sarana.update', $sarana->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Nama Fasilitas -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Fasilitas</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $sarana->nama) }}"
                           required>
                </div>

                <!-- Gambar -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Fasilitas</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar
                    </small>

                    @if($sarana->gambar)
                        <div class="mt-3">
                            <p class="mb-2 text-muted">Gambar saat ini:</p>
                            <img src="{{ asset('storage/sarana/' . $sarana->gambar) }}"
                                 alt="Gambar Fasilitas"
                                 class="preview-img">
                        </div>
                    @endif
                </div>

                <!-- Action -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.sarana.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Update Fasilitas
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
