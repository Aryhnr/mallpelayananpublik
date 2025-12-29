<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
            <meta name="viewport" content="width=device-width, initial-scale=1">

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
        }
        .btn-secondary {
            background-color: #ddd;
        }
        img {
            max-width: 200px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container py-5" style="max-width:520px">

    <div class="mb-4">
        <h2>Edit Instansi</h2>
        <p class="text-muted">Perbarui data instansi</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-4">

            <form action="{{ route('admin.instansi.update', $instansi->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Instansi</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $instansi->nama) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tautan</label>
                    <input type="url"
                           name="tautan"
                           class="form-control"
                           value="{{ old('tautan', $instansi->tautan) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           onchange="previewImage(event)">
                    @if($instansi->gambar)
                        <img id="preview" src="{{ asset('storage/'.$instansi->gambar) }}" class="mt-2">
                    @else
                        <img id="preview" class="mt-2 d-none">
                    @endif
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.instansi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = () => {
        const img = document.getElementById('preview');
        img.src = reader.result;
        img.classList.remove('d-none');
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
