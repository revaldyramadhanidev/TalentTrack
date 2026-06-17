<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$total_lowongan  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lowongan"));
$total_pelamar   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelamar"));
$total_lamaran   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran"));
$total_interview = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM interview"));

$total_diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM hasil_seleksi WHERE keputusan='Diterima'"));
$total_ditolak  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM hasil_seleksi WHERE keputusan='Ditolak'"));

$recent_lamaran = mysqli_query($conn, "
    SELECT lamaran.*, pelamar.nama_pelamar, lowongan.posisi
    FROM lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    ORDER BY lamaran.id_lamaran DESC
    LIMIT 5
");

$tanggal_sekarang = date('d-m-Y, H:i') . " WIB";
$nama_admin = ucfirst($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Dashboard Admin</h3>
            <p>Monitoring utama proses rekrutmen dan seleksi karyawan.</p>
        </div>

        <div class="hero-user">
            <h5>Welcome, <?= $nama_admin; ?></h5>
            <span>Administrator</span><br>
            <span><?= $tanggal_sekarang; ?></span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Total Lowongan</h6>
                <h2><?= $total_lowongan; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-green">
                <h6>Total Pelamar</h6>
                <h2><?= $total_pelamar; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-yellow">
                <h6>Total Lamaran</h6>
                <h2><?= $total_lamaran; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-purple">
                <h6>Total Interview</h6>
                <h2><?= $total_interview; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-green">
                <h6>Total Diterima</h6>
                <h2><?= $total_diterima; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-red">
                <h6>Total Ditolak</h6>
                <h2><?= $total_ditolak; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat mt-2">
        <div class="card-body">
            <h5>Statistik Rekrutmen</h5>
            <canvas id="chartRekrutmen" height="90"></canvas>
        </div>
    </div>

    <div class="card card-stat mt-4">
        <div class="card-body">
            <h5>Lamaran Terbaru</h5>
            <p class="text-muted">5 lamaran terbaru yang masuk ke sistem.</p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Posisi</th>
                            <th>Tanggal Lamar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($recent_lamaran)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_pelamar']; ?></td>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartRekrutmen');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Lowongan', 'Pelamar', 'Lamaran', 'Interview', 'Diterima', 'Ditolak'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $total_lowongan; ?>,
                <?= $total_pelamar; ?>,
                <?= $total_lamaran; ?>,
                <?= $total_interview; ?>,
                <?= $total_diterima; ?>,
                <?= $total_ditolak; ?>
            ],
            backgroundColor: [
                '#2563eb',
                '#16a34a',
                '#f59e0b',
                '#7c3aed',
                '#15803d',
                '#ef4444'
            ],
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

</body>
</html>