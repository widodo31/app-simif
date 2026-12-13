<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIMIF</title>
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="../assets/vendor/adminlte/css/adminlte.min.css">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Google Font -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        
        
        body {
            font-family: 'Source Sans 3', sans-serif;
            background-color: #f1f5f9;
        }

        /* Login box */
        .login-box {
            width: 480px;
            max-width: calc(100% - 30px);
        }

        /* Logo */
        .login-logo {
            margin-bottom: 25px;
        }

        .login-logo a {
            color: #172554;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .login-logo span {
            color: #0f766e;
        }

        /* Card */
        .login-card-body {
            padding: 40px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
        }

        /* Heading */
        .login-card-body h5 {
            font-size: 25px;
            color: #172554;
        }

        .login-card-body p {
            font-size: 16px;
            color: #64748b;
        }

        .login-box-msg {
            padding: 0;
            margin-bottom: 24px;
            color: #64748b;
        }

        /* Input */
        .login-card-body .form-control {
            height: 52px;
            font-size: 16px;
            padding: 12px 15px;
            background-color: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }

        .login-card-body .form-control:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.15rem rgba(15, 118, 110, 0.15);
        }

        .login-card-body .input-group-text {
            padding: 0 17px;
            font-size: 18px;
            background-color: #f8fafc;
            color: #64748b;
            border-color: #cbd5e1;
        }

        /* Button */
        .btn-simif {
            min-height: 52px;
            background-color: #0f766e;
            border-color: #0f766e;
            color: #ffffff;
            font-size: 17px;
            font-weight: 600;
        }

        .btn-simif:hover {
            background-color: #115e59;
            border-color: #115e59;
            color: #ffffff;
        }

        /* Footer */
        .login-card-body hr {
            border-color: #e2e8f0;
        }

        .login-card-body small {
            color: #94a3b8;
        }


        /* Warna teks placeholder */
        .login-card-body .form-control::placeholder {
            color: #475569;
            opacity: 1;
        }

        /* Warna ikon username dan password */
        .login-card-body .input-group-text {
            color: #334155;
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }

        /* Warna ikon Bootstrap */
        .login-card-body .input-group-text .bi {
            color: #334155;
        }

        /* Warna teks saat input diisi */
        .login-card-body .form-control {
            color: #1e293b;
        }


        /* Responsive */
        @media (max-width: 576px) {
            .login-card-body {
                padding: 28px 22px;
            }

            .login-logo a {
                font-size: 36px;
            }
        }


    </style>
</head>
<body class="login-page">
    <div class="login-box">
        <!-- Brand -->
        <div class="login-logo">
            <a href="#">
                <span>SIM</span>IF
            </a>
        </div>

        <!-- Logo Card -->
        <div class="card">
            <div class="card-body login-card-body">
                <div class="text-center mb-4">
                    <h5 class="fw-bold mb-1">Selamat Datang</h5>
                    <p class="text-secondary mb-0">
                        Sistem Informasi Manajemen Instalasi Farmasi
                    </p>
                </div>

                <?php
                // Penanganan error saat login
                if(isset($_SESSION['login_error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($_SESSION['login_error'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php
                    unset($_SESSION['login_error']);
                endif;
                ?>

                <form action="index.php" method="post">
                    <!-- username -->
                    <div class="input-group mb-3">
                        <input type="username" name="username" id="username" class="form-control" placeholder="Username" autocomplete="username" required>
                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>
                    </div>

                    <!-- password -->
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" placeholder="Password" autocomplete="current-password" required class="form-control">
                        <div class="input-group-text">
                            <span class="bi bi-lock"></span>
                        </div>
                    </div>

                    <!-- Login Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-simif">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Login
                        </button>
                    </div>
                </form>

                <hr>
                <div class="text-center">
                    <small class="text-secondary">UPTD. Instalasi Farmasi Kota Semarang</small>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <small class="text-secondary">
                &copy; 2026 SIMIF
            </small>
        </div>
    </div>

    <!-- admin LTE JS -->
    <script src="../assets/vendor/adminlte/js/adminlte.min.js"></script>
    
</body>
</html>