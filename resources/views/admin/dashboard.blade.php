<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Mall Pelayanan Publik</title>

    <!-- Vendor CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- App CSS -->
    <link rel="icon" href="{{ asset('images/mpp.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div>
            <div class="text-center mb-4">
                <img src="{{ asset('images/mpp.png') }}" alt="Mall Pelayanan Publik" class="img-fluid" style="max-height: 80px;">
            </div>

            <nav class="menu">
                <a href="{{ route('admin.kelola-admin.index') }}"
                    class="{{ request()->routeIs('admin.kelola-admin.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-2"></i> Admin
                </a>

                <a href="{{ route('admin.bidang.index') }}"
                    class="{{ request()->routeIs('admin.bidang.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill me-2"></i> Bidang
                </a>

                <a href="{{ route('admin.instansi.index') }}"
                    class="{{ request()->routeIs('admin.instansi.*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Instansi
                </a>

                <a href="{{ route('admin.layanan.index') }}"
                    class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-2"></i> Layanan
                </a>

                <a href="{{ route('admin.persyaratan.index') }}"
                    class="{{ request()->routeIs('admin.persyaratan.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i> Persyaratan
                </a>

                <a href="{{ route('admin.konten.index') }}"
                    class="{{ request()->routeIs('admin.konten.*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper me-2"></i> Konten
                </a>

                <a href="{{ route('admin.sarana.index') }}"
                    class="{{ request()->routeIs('admin.sarana.*') ? 'active' : '' }}">
                    <i class="bi bi-house-fill me-2"></i> Sarana
                </a>

                <a href="{{ route('admin.profile') }}"
                    class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle me-2"></i> Profil
                </a>
            </nav>
        </div>

        <div class="profile-box">
            <img src="{{ auth('admin')->user()->foto
            ? asset('uploads/admin/' . auth('admin')->user()->foto)
            : asset('images/profil.jpeg') }}">
            <div class="mt-2">
                <strong>{{ auth('admin')->user()->username }}</strong><br>
                <small>Administrator</small>
            </div>
        </div>
    </aside>

    <div class="sidebar-overlay"></div>

    <!-- Main -->
    <main class="main-content">

        <!-- Navbar -->
        <header class="navbar-custom d-flex justify-content-between align-items-center">
            <button class="btn btn-outline-secondary d-md-none" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </header>

        <!-- Dashboard Cards -->
        <section class="row g-3">
            @php
            $cards = [
            ['Admin', 'bi-person-lines-fill', $total_admin, 'admin.kelola-admin.index'],
            ['Bidang', 'bi-diagram-3-fill', $total_bidang, 'admin.bidang.index'],
            ['Instansi', 'bi-building', $total_instansi, 'admin.instansi.index'],
            ['Layanan', 'bi-gear-fill', $total_layanan, 'admin.layanan.index'],
            ['Persyaratan', 'bi-list-check', $total_syarat, 'admin.persyaratan.index'],
            ['Konten', 'bi-newspaper', $total_konten, 'admin.konten.index'],
            ['Sarana', 'bi-house-fill', $total_sarana, 'admin.sarana.index'],
            ];
            @endphp

            @foreach ($cards as [$title, $icon, $total, $route])
            <div class="col-md-4">
                <div class="dashboard-card dashboard-card-brown">
                    <h5><i class="bi {{ $icon }} me-2"></i>{{ $title }}</h5>
                    <p class="mb-1">Total {{ $title }}</p>
                    <h3>{{ $total }}</h3>
                    <a href="{{ route($route) }}" class="btn btn-light btn-sm mt-2">Kelola</a>
                </div>
            </div>
            @endforeach
        </section>

    </main>

    <!-- Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        document.getElementById('toggleSidebar')?.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>

</body>

</html>