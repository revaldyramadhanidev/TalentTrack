<?php
include "config/koneksi.php";

if (isset($_POST['login'])) {
    $login_input = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "
        SELECT users.*
        FROM users
        LEFT JOIN pelamar ON users.id_user = pelamar.id_user
        WHERE 
        (
            users.username='$login_input'
            OR pelamar.email='$login_input'
        )
        AND users.password='$password'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: pelamar/dashboard.php");
        }
        exit;
    } else {
        $error = "Username/email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | TalentTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, .35), transparent 30%),
                linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            font-family: "Segoe UI", sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .brand-panel {
            color: white;
            padding-right: 40px;
        }

        .brand-panel h1 {
            font-size: 58px;
            font-weight: 850;
            line-height: 1.1;
        }

        .brand-panel p {
            font-size: 19px;
            color: #dbeafe;
            line-height: 1.8;
        }

        .feature-list {
            margin-top: 32px;
        }

        .feature-list div {
            margin-bottom: 15px;
            font-size: 18px;
            color: #eff6ff;
        }

        .feature-list i {
            color: #22c55e;
            margin-right: 8px;
        }

        .login-card {
            background: rgba(255, 255, 255, .97);
            border: none;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, .35);
            overflow: hidden;
        }

        .login-icon {
            width: 72px;
            height: 72px;
            background: #2563eb;
            color: white;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 18px;
            box-shadow: 0 15px 30px rgba(37, 99, 235, .35);
        }

        .form-control {
            border-radius: 14px;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .14);
        }

        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group .btn {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
        }

        .btn-login {
            border-radius: 14px;
            padding: 12px;
            font-weight: 700;
        }

        .small-link a {
            text-decoration: none;
            font-weight: 700;
        }

        .back-home {
            color: #dbeafe;
            text-decoration: none;
            font-weight: 600;
        }

        .back-home:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .brand-panel {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="container login-wrapper">

    <div class="row align-items-center w-100 justify-content-center">

        <div class="col-lg-6 brand-panel">
            <a href="index.php" class="back-home">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>

            <h1 class="mt-4">
                TalentTrack Recruitment System
            </h1>

            <p class="mt-3">
                Masuk ke sistem untuk mengelola proses rekrutmen, memantau lamaran,
                menjadwalkan interview, dan melihat hasil seleksi secara digital.
            </p>

            <div class="feature-list">
                <div><i class="bi bi-check-circle-fill"></i> Manajemen lowongan pekerjaan</div>
                <div><i class="bi bi-check-circle-fill"></i> Upload dan pantau CV pelamar</div>
                <div><i class="bi bi-check-circle-fill"></i> Jadwal interview terintegrasi</div>
                <div><i class="bi bi-check-circle-fill"></i> Dashboard statistik rekrutmen</div>
            </div>
        </div>

        <div class="col-lg-5 col-md-7">

            <div class="card login-card">
                <div class="card-body p-5">

                    <div class="login-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>

                    <h3 class="text-center fw-bold mb-1">
                        Welcome Back
                    </h3>

                    <p class="text-center text-muted mb-4">
                        Login ke akun TalentTrack kamu
                    </p>

                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle"></i>
                            <?= $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="fw-semibold mb-1">Username / Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username atau email" required>
                            </div>
                            <small class="text-muted">
                                Admin dapat login dengan username, pelamar dapat login dengan username atau email.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold mb-1">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100 btn-login mt-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0 small-link">
                        Belum punya akun?
                        <a href="register.php">Daftar Pelamar</a>
                    </p>

                </div>
            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    let password = document.getElementById("password");
    let eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>