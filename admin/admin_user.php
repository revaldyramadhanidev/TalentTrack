<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($username == "" || $password == "" || $konfirmasi == "") {
        header("Location: admin_user.php?error=kosong");
        exit;
    }

    if (strlen($username) < 4) {
        header("Location: admin_user.php?error=username_pendek");
        exit;
    }

    if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        header("Location: admin_user.php?error=username_format");
        exit;
    }

    if (strlen($password) < 6) {
        header("Location: admin_user.php?error=password_pendek");
        exit;
    }

    if ($password != $konfirmasi) {
        header("Location: admin_user.php?error=password_tidak_sama");
        exit;
    }

    $cek = mysqli_query($conn, "
        SELECT * FROM users
        WHERE username='$username'
    ");

    if (mysqli_num_rows($cek) > 0) {
        header("Location: admin_user.php?error=username_ada");
        exit;
    }

    $password_hash = md5($password);

    mysqli_query($conn, "
        INSERT INTO users (username, password, role)
        VALUES ('$username', '$password_hash', 'admin')
    ");

    header("Location: admin_user.php?sukses=tambah");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    if ($id == $_SESSION['id_user']) {
        header("Location: admin_user.php?error=hapus_diri");
        exit;
    }

    mysqli_query($conn, "
        DELETE FROM users
        WHERE id_user='$id'
        AND role='admin'
    ");

    header("Location: admin_user.php?sukses=hapus");
    exit;
}

$data_admin = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE role='admin'
    ORDER BY id_user DESC
");

$total_admin = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM users
    WHERE role='admin'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TalentTrack | Kelola Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="../assets/css/admin.css" rel="stylesheet">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Kelola Admin</h3>
            <p>Kelola akun administrator TalentTrack.</p>
        </div>

        <div class="hero-user">
            <h5><i class="bi bi-person-gear"></i> Administrator</h5>
            <span>Total Admin : <?= $total_admin; ?></span>
        </div>
    </div>

    <div class="card card-stat mb-4">
        <div class="card-body">

            <h5><i class="bi bi-plus-circle"></i> Tambah Admin</h5>
            <p class="text-muted">Tambahkan akun admin baru yang dapat mengelola sistem TalentTrack.</p>

            <form method="POST">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                               placeholder="Minimal 4 karakter" required>
                        <small class="text-muted">Hanya huruf, angka, dan underscore.</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="konfirmasi_password" class="form-control"
                               placeholder="Ulangi password" required>
                    </div>

                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Admin
                </button>
            </form>

        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">

            <h5><i class="bi bi-people"></i> Daftar Admin</h5>
            <p class="text-muted">Daftar akun admin yang terdaftar pada sistem.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data_admin)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['username']; ?></b></td>
                            <td><span class="badge bg-success">Admin</span></td>
                            <td>
                                <?php if ($row['id_user'] == $_SESSION['id_user']) : ?>
                                    <span class="badge bg-primary">Akun Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Admin Lain</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['id_user'] != $_SESSION['id_user']) : ?>
                                    <a href="#"
                                       class="btn btn-danger btn-sm btn-hapus"
                                       data-id="<?= $row['id_user']; ?>">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                <?php else : ?>
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        <i class="bi bi-lock"></i> Aktif
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <footer class="text-center mt-5 text-muted">
        <hr>
        TalentTrack © 2026 | Developed by Revaldy Ramadhani
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['sukses']) && $_GET['sukses'] == 'tambah') : ?>
<script>
Swal.fire('Berhasil!', 'Admin baru berhasil ditambahkan.', 'success');
</script>
<?php endif; ?>

<?php if (isset($_GET['sukses']) && $_GET['sukses'] == 'hapus') : ?>
<script>
Swal.fire('Terhapus!', 'Akun admin berhasil dihapus.', 'success');
</script>
<?php endif; ?>

<?php if (isset($_GET['error'])) : ?>
<script>
let pesan = {
    kosong: 'Semua field wajib diisi.',
    username_pendek: 'Username minimal 4 karakter.',
    username_format: 'Username hanya boleh huruf, angka, dan underscore.',
    password_pendek: 'Password minimal 6 karakter.',
    password_tidak_sama: 'Konfirmasi password tidak sama.',
    username_ada: 'Username sudah digunakan.',
    hapus_diri: 'Admin tidak bisa menghapus akun yang sedang digunakan.'
};

Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: pesan['<?= $_GET['error']; ?>'] || 'Terjadi kesalahan.'
});
</script>
<?php endif; ?>

<script>
document.querySelectorAll('.btn-hapus').forEach(function(button) {
    button.addEventListener('click', function() {
        let id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Yakin hapus admin?',
            text: 'Akun admin akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'admin_user.php?hapus=' + id;
            }
        });
    });
});
</script>

</body>
</html>