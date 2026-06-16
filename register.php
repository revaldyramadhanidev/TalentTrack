<?php
include "config/koneksi.php";

if (isset($_POST['daftar'])) {
    $nama_pelamar = trim(mysqli_real_escape_string($conn, $_POST['nama_pelamar']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $no_hp = trim(mysqli_real_escape_string($conn, $_POST['no_hp']));
    $alamat = trim(mysqli_real_escape_string($conn, $_POST['alamat']));
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password_plain = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (
        $nama_pelamar == "" ||
        $email == "" ||
        $no_hp == "" ||
        $alamat == "" ||
        $username == "" ||
        $password_plain == "" ||
        $konfirmasi_password == ""
    ) {
        $error = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (!preg_match("/^[0-9]+$/", $no_hp)) {
        $error = "Nomor HP hanya boleh berisi angka!";
    } elseif (strlen($username) < 4) {
        $error = "Username minimal 4 karakter!";
    } elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        $error = "Username hanya boleh huruf, angka, dan underscore!";
    } elseif (strlen($password_plain) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password_plain != $konfirmasi_password) {
        $error = "Konfirmasi password tidak sama!";
    } else {
        $cek_username = mysqli_query($conn, "
            SELECT * FROM users 
            WHERE username='$username'
        ");

        $cek_email = mysqli_query($conn, "
            SELECT * FROM pelamar 
            WHERE email='$email'
        ");

        if (mysqli_num_rows($cek_username) > 0) {
            $error = "Username sudah digunakan!";
        } elseif (mysqli_num_rows($cek_email) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $password = md5($password_plain);

            mysqli_query($conn, "
                INSERT INTO users (username, password, role)
                VALUES ('$username', '$password', 'pelamar')
            ");

            $id_user = mysqli_insert_id($conn);

            mysqli_query($conn, "
                INSERT INTO pelamar (id_user, nama_pelamar, email, no_hp, alamat)
                VALUES ('$id_user', '$nama_pelamar', '$email', '$no_hp', '$alamat')
            ");

            header("Location: register.php?sukses=daftar");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pelamar | TalentTrack</title>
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

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 35px 0;
        }

        .brand-panel {
            color: white;
            padding-right: 40px;
        }

        .brand-panel h1 {
            font-size: 56px;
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

        .register-card {
            background: rgba(255, 255, 255, .97);
            border: none;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, .35);
            overflow: hidden;
        }

        .register-icon {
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

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 14px;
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

        .btn-register {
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

        @media (max-width: 992px) {
            .brand-panel {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="container register-wrapper">

    <div class="row align-items-center w-100 justify-content-center">

        <div class="col-lg-5 brand-panel">
            <a href="index.php" class="back-home">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>

            <h1 class="mt-4">
                Mulai Kariermu Bersama TalentTrack
            </h1>

            <p class="mt-3">
                Buat akun pelamar untuk melihat lowongan, mengirim lamaran,
                upload CV, dan memantau status seleksi secara online.
            </p>

            <div class="feature-list">
                <div><i class="bi bi-check-circle-fill"></i> Daftar sebagai pelamar</div>
                <div><i class="bi bi-check-circle-fill"></i> Upload CV dalam format PDF</div>
                <div><i class="bi bi-check-circle-fill"></i> Lamar lowongan aktif</div>
                <div><i class="bi bi-check-circle-fill"></i> Pantau hasil seleksi</div>
            </div>
        </div>

        <div class="col-lg-7 col-md-9">

            <div class="card register-card">
                <div class="card-body p-5">

                    <div class="register-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h3 class="text-center fw-bold mb-1">
                        Daftar Pelamar
                    </h3>

                    <p class="text-center text-muted mb-4">
                        Buat akun TalentTrack kamu
                    </p>

                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle"></i>
                            <?= $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="nama_pelamar" class="form-control" placeholder="Nama lengkap" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">No HP</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" name="no_hp" class="form-control" placeholder="08123456789" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-at"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control" placeholder="Minimal 4 karakter" required>
                                </div>
                                <small class="text-muted">Huruf, angka, dan underscore.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'eyeIcon1')">
                                        <i class="bi bi-eye" id="eyeIcon1"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-semibold mb-1">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-shield-lock"></i>
                                    </span>
                                    <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('konfirmasi_password', 'eyeIcon2')">
                                        <i class="bi bi-eye" id="eyeIcon2"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="fw-semibold mb-1">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                            </div>

                        </div>

                        <button type="submit" name="daftar" class="btn btn-primary w-100 btn-register mt-2">
                            <i class="bi bi-person-plus"></i>
                            Daftar Sekarang
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0 small-link">
                        Sudah punya akun?
                        <a href="login.php">Login</a>
                    </p>

                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['sukses']) && $_GET['sukses'] == 'daftar') : ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Registrasi Berhasil!',
    text: 'Silakan login menggunakan akun yang sudah dibuat.',
    confirmButtonColor: '#2563eb'
}).then(() => {
    window.location = 'login.php';
});
</script>
<?php endif; ?>

<script>
function togglePassword(inputId, iconId) {
    let input = document.getElementById(inputId);
    let icon = document.getElementById(iconId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>