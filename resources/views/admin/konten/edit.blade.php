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

        img.thumb {
            width: 80px;
            height: auto;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

    <div class="container py-5" style="max-width: 720px;">

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1">Edit Konten</h2>
            <p class="text-muted mb-0">
                Key Konten: <strong>{{ $konten->key }}</strong>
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

        <!-- Card -->
        <div class="card">
            <div class="card-body p-4">

                <form action="{{ route('admin.konten.update', $konten->id) }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Type -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type Konten</label>
                        <select name="type" id="type" class="form-select">
                            <option value="text" @selected($konten->type == 'text')>Text</option>
                            <option value="image" @selected($konten->type == 'image')>Image</option>
                            <option value="mixed" @selected($konten->type == 'mixed')>Mixed</option>
                        </select>
                    </div>

                    <!-- Text -->
                    <div class="mb-3"
                        id="textValueDiv"
                        style="display: {{ $konten->isText() || $konten->type == 'mixed' ? 'block' : 'none' }};">
                        <label class="form-label fw-semibold">Value (Text)</label>
                        <textarea name="value"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan teks konten...">{{ is_array($konten->value) ? implode("\n", $konten->value) : $konten->value }}</textarea>
                    </div>

                    <!-- Image -->
                    <div class="mb-4"
                        id="imageDiv"
                        style="display: {{ $konten->isImage() || $konten->type == 'mixed' ? 'block' : 'none' }};">
                        <label class="form-label fw-semibold">Gambar</label>
                        <input type="file" name="images[]" class="form-control" multiple>

                        <small class="text-muted d-block mt-1">
                            Upload gambar baru untuk mengganti atau menambah gambar lama
                        </small>

                        @if ($konten->isImage() && is_array($konten->value))
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @foreach ($konten->value as $img)
                            <img src="{{ asset('storage/' . $img) }}"
                                alt="image"
                                class="thumb">
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Action -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.konten.index') }}"
                            class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Konten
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

        typeSelect.addEventListener('change', function() {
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