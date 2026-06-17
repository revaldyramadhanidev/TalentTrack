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

$id_pelamar = $pelamar['id_pelamar'];

$data_lamaran = mysqli_query($conn, "
    SELECT lamaran.*, lowongan.posisi
    FROM lamaran
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    WHERE lamaran.id_pelamar='$id_pelamar'
    ORDER BY lamaran.id_lamaran DESC
");

$total_lamaran = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lamaran
    WHERE id_pelamar='$id_pelamar'
"));

$total_menunggu = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lamaran
    WHERE id_pelamar='$id_pelamar'
    AND status='Menunggu'
"));

$total_diproses = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lamaran
    WHERE id_pelamar='$id_pelamar'
    AND status='Diproses'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Lamaran Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Lamaran Saya</h3>
            <p>Riwayat lamaran pekerjaan yang sudah kamu kirim.</p>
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
                <h6>Total Lamaran</h6>
                <h2><?= $total_lamaran; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-yellow">
                <h6>Menunggu</h6>
                <h2><?= $total_menunggu; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-purple">
                <h6>Diproses</h6>
                <h2><?= $total_diproses; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-file-earmark-text"></i> Riwayat Lamaran</h5>
            <p class="text-muted">Pantau status lamaran pekerjaan kamu di sini.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Posisi</th>
                            <th>Tanggal Lamar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_lamaran)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['posisi']; ?></b></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_lamar'])); ?></td>
                            <td>
                                <?php if ($row['status'] == 'Menunggu') : ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($row['status'] == 'Diproses') : ?>
                                    <span class="badge bg-info">Diproses</span>
                                <?php elseif ($row['status'] == 'Diterima') : ?>
                                    <span class="badge bg-success">Diterima</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if ($total_lamaran == 0) : ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada lamaran yang dikirim.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="lowongan.php" class="btn btn-primary mt-3">
                <i class="bi bi-briefcase"></i> Cari Lowongan
            </a>
        </div>
    </div>

    <footer class="text-center mt-5 text-muted">
        <hr>
        TalentTrack © 2026 | Developed by Revaldy Ramadhani
    </footer>
</div>

</body>
</html>