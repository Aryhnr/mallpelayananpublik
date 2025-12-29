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
    </style>
</head>

<body>

    <div class="container py-5" style="max-width: 960px;">

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1">Tambah Persyaratan</h2>
            <p class="text-muted mb-0">
                Form penambahan persyaratan layanan
            </p>
        </div>

        <!-- Card -->
        <div class="card">
            <div class="card-body p-4">

                <form action="{{ route('admin.persyaratan.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <!-- KIRI -->
                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Layanan</label>
                                <select name="layanan_id" class="form-select" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    @foreach ($layanans as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Durasi</label>
                                <input type="text" name="durasi" class="form-control"
                                    placeholder="Contoh: 3 Hari Kerja">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Biaya</label>
                                <input type="text" name="biaya" class="form-control"
                                    placeholder="Contoh: Gratis / Rp 50.000">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Produk Layanan</label>
                                <input type="text" name="produk_layanan" class="form-control"
                                    placeholder="Contoh: Surat Izin / Sertifikat">
                            </div>

                        </div>

                        <!-- KANAN -->
                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">persyaratan</label>
                                <textarea name="prosedur" class="form-control" rows="6"
                                    placeholder="Masukkan prosedur layanan..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mekanisme</label>
                                <textarea name="mekanisme" class="form-control" rows="6"
                                    placeholder="Masukkan mekanisme layanan..."></textarea>
                            </div>

                        </div>

                    </div>

                    <!-- Action -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.persyaratan.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                        <button class="btn btn-primary">
                            Simpan Persyaratan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>