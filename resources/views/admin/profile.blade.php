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
            background-color: #f5f2ee;
            color: #4e342e;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 2rem;
        }

        .btn-primary {
            background-color: #6F4E37;
            border-color: #6F4E37;
        }

        .btn-primary:hover {
            background-color: #A67B5B;
            border-color: #A67B5B;
        }

        .form-label {
            font-weight: 600;
        }

        img.profile-img {
            width: 100%;
            max-width: 240px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #ddd;
        }

        .image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .row-horizontal {
                flex-direction: column;
            }

            img.profile-img {
                width: 180px;
                height: 90px;
            }
        }

        .card::-webkit-scrollbar {
            width: 6px;
        }

        .card::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2 class="mb-4 text-center">Edit Profil Admin</h2>

        <!-- Flash message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="d-flex row-horizontal gap-4 flex-wrap">
                <!-- Kiri: Input Form -->
                <div class="flex-grow-1">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ $admin->name }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" value="{{ $admin->username }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru <span class="text-muted">(opsional)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ganti password">
                    </div>

                    <div class="d-grid mt-2">
                        <button class="btn btn-primary btn-lg">Simpan Perubahan</button>
                    </div>
                </div>

                <!-- Kanan: Foto Profil -->
                <div class="d-flex flex-column align-items-center justify-content-start" style="min-width: 240px;">
                    <label class="form-label">Foto Profil</label>
                    <div class="image-container">
                        @if($admin->foto)
                            <img src="{{ asset('storage/admin/' . $admin->foto) }}" class="profile-img" id="preview">
                        @else
                            <img src="https://via.placeholder.com/240x120" class="profile-img" id="preview">
                        @endif
                    </div>
                    <input type="file" name="foto" class="form-control" onchange="previewImage(event)">
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview gambar saat pilih file baru
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>
