<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Mall Pelayanan Publik</title>
    <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">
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
    </style>
</head>

<body>

    <div class="container py-5" style="max-width: 900px;">

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1">Edit Persyaratan</h2>
            <p class="text-muted mb-0">
                Perbarui informasi persyaratan layanan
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

                <form action="{{ route('admin.persyaratan.update', $persyaratan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- Layanan -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Layanan</label>
                            <select name="layanan_id" class="form-select" required>
                                @foreach ($layanans as $l)
                                <option value="{{ $l->id }}"
                                    @selected($persyaratan->layanan_id == $l->id)>
                                    {{ $l->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Durasi -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Durasi</label>
                            <input type="text"
                                name="durasi"
                                class="form-control"
                                value="{{ old('durasi', $persyaratan->durasi) }}"
                                placeholder="Contoh: 3 Hari Kerja">
                        </div>

                        <!-- Prosedur -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prosedur</label>
                            <textarea name="prosedur"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan prosedur layanan">{{ old('prosedur', $persyaratan->prosedur) }}</textarea>
                        </div>

                        <!-- Mekanisme -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mekanisme</label>
                            <textarea name="mekanisme"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan mekanisme layanan">{{ old('mekanisme', $persyaratan->mekanisme) }}</textarea>
                        </div>

                        <!-- Biaya -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Biaya</label>
                            <input type="text"
                                name="biaya"
                                class="form-control"
                                value="{{ old('biaya', $persyaratan->biaya) }}"
                                placeholder="Contoh: Gratis / Rp 50.000">
                        </div>

                        <!-- Produk Layanan -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Produk Layanan</label>
                            <input type="text"
                                name="produk_layanan"
                                class="form-control"
                                value="{{ old('produk_layanan', $persyaratan->produk_layanan) }}"
                                placeholder="Contoh: Surat Izin / Sertifikat">
                        </div>

                    </div>

                    <!-- Action -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.persyaratan.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Perbarui Persyaratan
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