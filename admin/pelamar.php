<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data_pelamar = mysqli_query($conn, "
    SELECT * FROM pelamar
    ORDER BY id_pelamar DESC
");

$total_pelamar = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelamar"));
$total_upload_cv = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM pelamar
    WHERE cv IS NOT NULL AND cv != ''
"));
$total_belum_cv = $total_pelamar - $total_upload_cv;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Data Pelamar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Data Pelamar</h3>
            <p>Kelola dan pantau data pelamar yang telah terdaftar.</p>
        </div>

        <div class="hero-user">
            <h5><i class="bi bi-people"></i> Pelamar</h5>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Total Pelamar</h6>
                <h2><?= $total_pelamar; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-green">
                <h6>Sudah Upload CV</h6>
                <h2><?= $total_upload_cv; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-red">
                <h6>Belum Upload CV</h6>
                <h2><?= $total_belum_cv; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-person-lines-fill"></i> Daftar Pelamar</h5>
            <p class="text-muted">Daftar akun pelamar yang terdaftar di sistem.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>CV</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_pelamar)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['nama_pelamar']; ?></b></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['no_hp']; ?></td>
                            <td><?= $row['alamat']; ?></td>
                            <td>
                                <?php if (!empty($row['cv'])) : ?>
                                    <a href="../uploads/cv/<?= $row['cv']; ?>"
                                       target="_blank"
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat CV
                                    </a>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Belum Upload</span>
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

</body>
</html>