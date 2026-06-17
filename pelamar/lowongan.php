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

if (isset($_GET['lamar'])) {

    $id_lowongan = $_GET['lamar'];
    $id_pelamar = $pelamar['id_pelamar'];
    $tanggal = date('Y-m-d');

    $cek = mysqli_query($conn, "
        SELECT *
        FROM lamaran
        WHERE id_pelamar='$id_pelamar'
        AND id_lowongan='$id_lowongan'
    ");

    if (mysqli_num_rows($cek) > 0) {

        echo "
        <script>
            alert('Kamu sudah melamar lowongan ini!');
            window.location='lowongan.php';
        </script>";
        exit;

    } else {

        mysqli_query($conn, "
            INSERT INTO lamaran
            (id_pelamar,id_lowongan,tanggal_lamar,status)
            VALUES
            ('$id_pelamar','$id_lowongan','$tanggal','Menunggu')
        ");

        echo "
        <script>
            alert('Lamaran berhasil dikirim!');
            window.location='lamaran_saya.php';
        </script>";
        exit;
    }
}

$data_lowongan = mysqli_query($conn, "
    SELECT *
    FROM lowongan
    WHERE status='Aktif'
    ORDER BY id_lowongan DESC
");

$total_lowongan = mysqli_num_rows(mysqli_query($conn, "
    SELECT *
    FROM lowongan
    WHERE status='Aktif'
"));

$total_lamaran_saya = mysqli_num_rows(mysqli_query($conn, "
    SELECT *
    FROM lamaran
    WHERE id_pelamar='{$pelamar['id_pelamar']}'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Lowongan Tersedia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Lowongan Tersedia</h3>
            <p>
                Temukan pekerjaan yang sesuai dengan kemampuan dan minat kamu.
            </p>
        </div>

        <div class="hero-user">
            <h5><?= $pelamar['nama_pelamar']; ?></h5>
            <span>Pelamar</span><br>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
        </div>
    </div>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="stat-card stat-blue">
                <h6>Lowongan Aktif</h6>
                <h2><?= $total_lowongan; ?></h2>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="stat-card stat-green">
                <h6>Lamaran Saya</h6>
                <h2><?= $total_lamaran_saya; ?></h2>
            </div>
        </div>

    </div>

    <div class="row">

        <?php while ($row = mysqli_fetch_assoc($data_lowongan)) : ?>

        <div class="col-md-6 mb-4">

            <div class="card card-stat h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <h4 class="fw-bold">
                            <?= $row['posisi']; ?>
                        </h4>

                        <span class="badge bg-success">
                            Aktif
                        </span>

                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong>Deskripsi Pekerjaan</strong>
                        <p class="mt-2 mb-0">
                            <?= $row['deskripsi']; ?>
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>Kualifikasi</strong>
                        <p class="mt-2 mb-0">
                            <?= $row['kualifikasi']; ?>
                        </p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="badge bg-warning text-dark">
                            Deadline :
                            <?= date('d-m-Y', strtotime($row['deadline'])); ?>
                        </span>

                        <a href="lowongan.php?lamar=<?= $row['id_lowongan']; ?>"
                           class="btn btn-primary"
                           onclick="return confirm('Yakin ingin melamar posisi ini?')">

                            <i class="bi bi-send"></i>
                            Lamar Sekarang

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php endwhile; ?>

        <?php if ($total_lowongan == 0) : ?>

        <div class="col-12">

            <div class="card card-stat">
                <div class="card-body text-center">

                    <i class="bi bi-briefcase"
                       style="font-size:60px;color:#94a3b8;"></i>

                    <h4 class="mt-3">
                        Belum Ada Lowongan
                    </h4>

                    <p class="text-muted">
                        Saat ini belum ada lowongan pekerjaan yang tersedia.
                    </p>

                </div>
            </div>

        </div>

        <?php endif; ?>

    </div>

    <footer class="text-center mt-5 text-muted">
        <hr>
        TalentTrack © 2026 | Developed by Revaldy Ramadhani
    </footer>

</div>

</body>
</html>