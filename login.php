<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookHouse</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1507842217121-9e96e4765949?q=80&w=1920&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Overlay Gelap agar tulisan terbaca */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        /* Kartu Login Glassmorphism */
        .login-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            background: #4e73df;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 15px;
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
        }

        .form-floating .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }
        
        .form-floating .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }

        .btn-login {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        .captcha-box {
            background: #f8f9fc;
            padding: 10px;
            border-radius: 10px;
            border: 1px dashed #d1d3e2;
        }
    </style>
</head>
<body>

    <div class="overlay"></div>

    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-logo">
                <i class="bi bi-book-half"></i>
            </div>
            <h3 class="fw-bold text-dark">Welcome Back!</h3>
            <p class="text-muted small">Masuk ke BookHouse Library</p>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert alert-dismissible fade show p-2 mb-4 shadow-sm" role="alert" 
                 style="font-size: 0.85rem; border-radius: 8px; border:none; 
                 <?php 
                    if($_GET['pesan'] == "gagal") echo 'background:#ffebee; color:#c62828;';
                    elseif($_GET['pesan'] == "logout") echo 'background:#e8f5e9; color:#2e7d32;';
                    else echo 'background:#fff3e0; color:#ef6c00;';
                 ?>">
                
                <div class="d-flex align-items-center">
                    <?php if ($_GET['pesan'] == "gagal"): ?>
                        <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                        <div><strong>Login Gagal!</strong><br>Email atau Password salah.</div>
                    <?php elseif ($_GET['pesan'] == "belum_login"): ?>
                        <i class="bi bi-lock-fill me-2 fs-5"></i>
                        <div><strong>Akses Ditolak!</strong><br>Silakan login terlebih dahulu.</div>
                    <?php elseif ($_GET['pesan'] == "logout"): ?>
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div><strong>Berhasil Logout.</strong><br>Sampai jumpa lagi!</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                <label for="floatingInput" class="text-secondary"><i class="bi bi-envelope me-2"></i>Email Address</label>
            </div>
            
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword" class="text-secondary"><i class="bi bi-key me-2"></i>Password</label>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">KEAMANAN</label>
                <div class="captcha-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <img src="captcha.php" alt="Captcha" id="captchaImg" class="rounded border" style="height: 40px;">
                        <button type="button" class="btn btn-sm btn-light text-primary border shadow-sm" 
                                onclick="document.getElementById('captchaImg').src='captcha.php?'+Date.now()"
                                data-bs-toggle="tooltip" title="Ganti Kode">
                            <i class="bi bi-arrow-repeat fs-6"></i> Refresh
                        </button>
                    </div>
                    <input type="text" name="kode_captcha" class="form-control form-control-sm text-center fw-bold" 
                           placeholder="Ketik kode di atas" required autocomplete="off" style="letter-spacing: 2px;">
                </div>
            </div>

            <button type="submit" class="btn btn-login btn-primary w-100 py-3 mb-3 shadow">
                MASUK <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>