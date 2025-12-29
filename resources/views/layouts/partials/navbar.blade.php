<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
    <div class="container">
        <!-- Logo & Brand -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('images/mpp.png') }}" alt="Logo MPP" width="50" class="me-2">
            <span class="fw-bold text-primary">MPP Bangkalan</span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'home' ? 'active' : '' }}" 
                       href="{{ route('home') }}">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'layanan.index' ? 'active' : '' }}" 
                       href="{{ route('layanan.index') }}">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'sarana.index' ? 'active' : '' }}" 
                       href="{{ route('sarana.index') }}">Fasilitas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'kontak.index' ? 'active' : '' }}" 
                       href="{{ route('kontak.index') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>

    <style>
        /* Navbar link styling */
        .navbar-nav .nav-link {
            color: #3E2C20; /* coklat gelap profesional */
            position: relative;
            padding-bottom: 4px;
            transition: color 0.3s, border-color 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: #6F4E37; /* highlight coklat */
        }
        .navbar-nav .nav-link.active::after {
            content: '';
            display: block;
            width: 100%;
            height: 2px;
            background-color: #6F4E37;
            position: absolute;
            bottom: 0;
            left: 0;
            border-radius: 2px;
        }
        .navbar-nav .nav-link.active {
            color: #6F4E37;
        }
    </style>
</nav>
