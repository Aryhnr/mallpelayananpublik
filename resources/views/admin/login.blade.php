<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Admin | Mall Pelayanan Publik</title>
        <link rel="icon" href="{{ asset('images/mpp.png') }}" type="image/png">    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #8B5E3C, #A9746E); /* coklat gradien */
        }

        .login-card {
            background: #fff8f2; /* putih hangat */
            border-radius: 14px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            transition: transform 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #4b2e2a; /* coklat gelap */
            text-align: center;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #d3b8a1;
            background-color: #fff5f0;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #7a4f3b;
            box-shadow: 0 0 0 0.2rem rgba(186, 137, 104, 0.25);
            background-color: #fff5f0;
        }

        .btn-primary {
            width: 100%;
            border-radius: 8px;
            padding: 10px;
            font-weight: 500;
            background: #7a4f3b; /* coklat */
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #5e382a;
        }

        .alert {
            border-radius: 8px;
        }

        .form-label {
            font-weight: 500;
            color: #4b2e2a;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #6b4b3c;
        }

        /* Responsif kecil */
        @media (max-width: 576px) {
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">
        <h2>Administrator</h2>

        @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('admin.login.action') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="footer-text">
            &copy; {{ date('Y') }} Mall Pelayanan Publik
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
