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

        .alert {
            border-radius: 8px;
        }

        .img-preview {
            max-width: 200px;
            display: none;
        }
    </style>
</head>

<body>

<div class="container py-5" style="max-width: 520px;">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-1">Tambah Instansi</h2>
        <p class="text-muted mb-0">Form penambahan data instansi</p>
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

    <!-- Card Form -->
    <div class="card">
        <div class="card-body p-4">

            <form action="{{ route('admin.instansi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Instansi</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama instansi"
                           value="{{ old('nama') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tautan Instansi
                        <small class="text-muted">(Opsional)</small>
                    </label>
                    <input type="url"
                           name="tautan"
                           class="form-control"
                           placeholder="https://contoh.go.id"
                           value="{{ old('tautan') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Gambar Instansi</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*"
                           onchange="previewImage(event)"
                           required>

                    <img id="preview"
                         class="img-preview mt-3 rounded shadow">
                </div>

                <!-- Action -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.instansi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Instansi
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('preview');
        preview.src = e.target.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>

</body>
</html>
