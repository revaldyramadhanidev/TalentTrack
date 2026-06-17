<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data_lamaran = mysqli_query($conn, "
    SELECT lamaran.*, pelamar.nama_pelamar, pelamar.email, pelamar.no_hp, lowongan.posisi
    FROM lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    ORDER BY lamaran.id_lamaran DESC
");

$total_lamaran = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran"));
$total_menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran WHERE status='Menunggu'"));
$total_diproses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran WHERE status='Diproses'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Data Lamaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Data Lamaran Masuk</h3>
            <p>Kelola dan pantau seluruh lamaran pekerjaan dari pelamar.</p>
        </div>

        <div class="hero-user">
            <a href="export_lamaran.php" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <br>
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
            <h5><i class="bi bi-file-earmark-text"></i> Daftar Lamaran</h5>
            <p class="text-muted">Daftar pelamar yang sudah mengirim lamaran.</p>

            <div class="table-responsive mt-3">
                <table id="tabelLamaran" class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Posisi</th>
                            <th>Tanggal Lamar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_lamaran)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['nama_pelamar']; ?></b></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['no_hp']; ?></td>
                            <td><?= $row['posisi']; ?></td>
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

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabelLamaran').DataTable();
});
</script>

</body>
</html>