<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pelamar') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$pelamar = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM pelamar
    WHERE id_user='$id_user'
"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelamar'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $cv_lama = $pelamar['cv'];
    $cv_baru = $cv_lama;

    if (!empty($_FILES['cv']['name'])) {
        $nama_file = $_FILES['cv']['name'];
        $tmp_file = $_FILES['cv']['tmp_name'];
        $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        if ($ext != 'pdf') {
            echo "<script>alert('CV harus berupa file PDF!'); window.location='profil.php';</script>";
            exit;
        }

        $cv_baru = time() . "_" . $nama_file;
        move_uploaded_file($tmp_file, "../uploads/cv/" . $cv_baru);
    }

    mysqli_query($conn, "
        UPDATE pelamar SET
        nama_pelamar='$nama',
        email='$email',
        no_hp='$no_hp',
        alamat='$alamat',
        cv='$cv_baru'
        WHERE id_user='$id_user'
    ");

    echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    exit;
}

$status_cv = !empty($pelamar['cv']) ? "Sudah Upload" : "Belum Upload";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Profil Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Profil Saya</h3>
            <p>Lengkapi data diri dan upload CV agar proses seleksi lebih mudah.</p>
        </div>

        <div class="hero-user">
            <h5><?= $pelamar['nama_pelamar']; ?></h5>
            <span>Pelamar</span><br>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
        </div>
    </div>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Status Profil</h6>
                <h2><i class="bi bi-person-check"></i></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card <?= !empty($pelamar['cv']) ? 'stat-green' : 'stat-red'; ?>">
                <h6>Status CV</h6>
                <h2 style="font-size:28px;"><?= $status_cv; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-purple">
                <h6>Akun Pelamar</h6>
                <h2><i class="bi bi-shield-check"></i></h2>
            </div>
        </div>

    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-person-circle"></i> Data Profil</h5>
            <p class="text-muted">Pastikan data yang kamu isi sudah benar dan CV dalam format PDF.</p>

            <form method="POST" enctype="multipart/form-data">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_pelamar" class="form-control"
                               value="<?= $pelamar['nama_pelamar']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= $pelamar['email']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="<?= $pelamar['no_hp']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Upload CV PDF</label>
                        <input type="file" name="cv" class="form-control" accept="application/pdf">

                        <?php if (!empty($pelamar['cv'])) : ?>
                            <small class="d-block mt-2">
                                CV saat ini:
                                <a href="../uploads/cv/<?= $pelamar['cv']; ?>" target="_blank">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat CV
                                </a>
                            </small>
                        <?php else : ?>
                            <small class="d-block mt-2 text-muted">
                                Belum ada CV yang diupload.
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="4" required><?= $pelamar['alamat']; ?></textarea>
                    </div>

                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Profil
                </button>

                <?php if (!empty($pelamar['cv'])) : ?>
                    <a href="../uploads/cv/<?= $pelamar['cv']; ?>" target="_blank" class="btn btn-outline-primary">
                        <i class="bi bi-eye"></i> Lihat CV
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <footer class="text-center mt-5 text-muted">
        <hr>
        TalentTrack © 2026 | Developed by Revaldy Ramadhani
    </footer>
</div>

</body>
</html>