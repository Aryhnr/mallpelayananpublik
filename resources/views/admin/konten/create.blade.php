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

        .form-control,
        .form-select {
            border-radius: 8px;
        }

        .alert {
            border-radius: 8px;
        }

        .form-text {
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

<div class="container py-5" style="max-width: 720px;">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-1">Tambah Konten</h2>
        <p class="text-muted mb-0">
            Form penambahan konten instansi / website
        </p>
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

            <form action="{{ route('admin.konten.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Key -->
                <div class="mb-3">
                    <label for="key" class="form-label fw-semibold">Key Konten</label>
                    <select name="key" id="key" class="form-select" required>
                        <option value="" disabled selected>Pilih key konten</option>
                        <option value="carousel">Carousel</option>
                        <option value="banner_layanan">Banner Layanan</option>
                        <option value="banner_kontak">Banner Kontak</option>
                        <option value="banner_sarana">Banner Sarana</option>
                        <option value="latar_belakang">Latar Belakang</option>
                        <option value="visi">Visi</option>
                        <option value="misi">Misi</option>
                        <option value="kode_etik">Kode Etik</option>
                        <option value="maklumat_pelayanan">Maklumat Pelayanan</option>
                    </select>
                    <div class="form-text">
                        Pilih key konten sesuai dengan bagian website.
                    </div>
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label for="type" class="form-label fw-semibold">Tipe Konten</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="mixed">Text & Image</option>
                    </select>
                </div>

                <!-- Text -->
                <div class="mb-3" id="textValueDiv">
                    <label for="value" class="form-label fw-semibold">
                        Isi Konten (Text)
                    </label>
                    <textarea name="value"
                              id="value"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan isi konten teks..."></textarea>
                </div>

                <!-- Image -->
                <div class="mb-4" id="imageDiv" style="display:none;">
                    <label for="images" class="form-label fw-semibold">
                        Upload Gambar
                    </label>
                    <input type="file"
                           name="images[]"
                           id="images"
                           class="form-control"
                           multiple>
                    <div class="form-text">
                        Bisa upload lebih dari satu gambar (carousel / banner).
                    </div>
                </div>

                <!-- Action -->
                <div class="d-flex justify-content-between">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Konten
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const typeSelect = document.getElementById('type');
    const textDiv = document.getElementById('textValueDiv');
    const imageDiv = document.getElementById('imageDiv');

    typeSelect.addEventListener('change', function () {
        if (this.value === 'text') {
            textDiv.style.display = 'block';
            imageDiv.style.display = 'none';
        } else if (this.value === 'image') {
            textDiv.style.display = 'none';
            imageDiv.style.display = 'block';
        } else {
            textDiv.style.display = 'block';
            imageDiv.style.display = 'block';
        }
    });
</script>

</body>
</html>
