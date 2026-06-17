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

$total_lowongan = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lowongan
    WHERE status='Aktif'
"));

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

$total_diterima = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lamaran
    WHERE id_pelamar='$id_pelamar'
    AND status='Diterima'
"));

$total_ditolak = mysqli_num_rows(mysqli_query($conn, "
    SELECT * FROM lamaran
    WHERE id_pelamar='$id_pelamar'
    AND status='Ditolak'
"));

$total_interview = mysqli_num_rows(mysqli_query($conn, "
    SELECT interview.*
    FROM interview
    JOIN lamaran ON interview.id_lamaran = lamaran.id_lamaran
    WHERE lamaran.id_pelamar='$id_pelamar'
"));

$hasil_terbaru = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT hasil_seleksi.*, lowongan.posisi
    FROM hasil_seleksi
    JOIN lamaran ON hasil_seleksi.id_lamaran = lamaran.id_lamaran
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    WHERE lamaran.id_pelamar='$id_pelamar'
    ORDER BY hasil_seleksi.id_hasil DESC
    LIMIT 1
"));

$interview_terbaru = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT interview.*, lowongan.posisi
    FROM interview
    JOIN lamaran ON interview.id_lamaran = lamaran.id_lamaran
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    WHERE lamaran.id_pelamar='$id_pelamar'
    ORDER BY interview.id_interview DESC
    LIMIT 1
"));

$tanggal_sekarang = date('d-m-Y, H:i') . " WIB";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Dashboard Pelamar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Dashboard Pelamar</h3>
            <p>Pantau status lamaran, jadwal interview, dan hasil seleksi kamu.</p>
        </div>

        <div class="hero-user">
            <h5>Welcome, <?= $pelamar['nama_pelamar']; ?></h5>
            <span>Pelamar</span><br>
            <span><?= $tanggal_sekarang; ?></span>
        </div>
    </div>

    <?php if ($hasil_terbaru) : ?>
        <?php if ($hasil_terbaru['keputusan'] == 'Diterima') : ?>
            <div class="alert alert-success shadow-sm mb-4">
                <h5 class="mb-1"><i class="bi bi-check-circle"></i> Selamat, kamu diterima!</h5>
                <p class="mb-0">
                    Kamu dinyatakan <b>Diterima</b> untuk posisi
                    <b><?= $hasil_terbaru['posisi']; ?></b>.
                </p>
            </div>
        <?php else : ?>
            <div class="alert alert-danger shadow-sm mb-4">
                <h5 class="mb-1"><i class="bi bi-x-circle"></i> Mohon maaf, kamu belum lolos.</h5>
                <p class="mb-0">
                    Kamu dinyatakan <b>Ditolak</b> untuk posisi
                    <b><?= $hasil_terbaru['posisi']; ?></b>.
                </p>
            </div>
        <?php endif; ?>
    <?php elseif ($interview_terbaru) : ?>
        <div class="alert alert-info shadow-sm mb-4">
            <h5 class="mb-1"><i class="bi bi-calendar-event"></i> Jadwal Interview Tersedia</h5>
            <p class="mb-0">
                Posisi <b><?= $interview_terbaru['posisi']; ?></b>,
                tanggal <b><?= date('d-m-Y', strtotime($interview_terbaru['tanggal_interview'])); ?></b>,
                jam <b><?= date('H:i', strtotime($interview_terbaru['jam_interview'])); ?> WIB</b>,
                lokasi <b><?= $interview_terbaru['lokasi']; ?></b>.
            </p>
        </div>
    <?php else : ?>
        <div class="alert alert-warning shadow-sm mb-4">
            <h5 class="mb-1"><i class="bi bi-hourglass-split"></i> Lamaran sedang diproses</h5>
            <p class="mb-0">Silakan pantau dashboard ini untuk informasi interview atau hasil seleksi.</p>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Lowongan Aktif</h6>
                <h2><?= $total_lowongan; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-green">
                <h6>Total Lamaran</h6>
                <h2><?= $total_lamaran; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-purple">
                <h6>Interview Saya</h6>
                <h2><?= $total_interview; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card stat-yellow">
                <h6>Menunggu</h6>
                <h2><?= $total_menunggu; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card stat-blue">
                <h6>Diproses</h6>
                <h2><?= $total_diproses; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card stat-green">
                <h6>Diterima</h6>
                <h2><?= $total_diterima; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="stat-card stat-red">
                <h6>Ditolak</h6>
                <h2><?= $total_ditolak; ?></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <h5><i class="bi bi-pie-chart"></i> Status Lamaran Saya</h5>
                    <p class="text-muted">Ringkasan status seluruh lamaran yang kamu kirim.</p>

                    <canvas id="chartStatusLamaran" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <h5><i class="bi bi-info-circle"></i> Ringkasan Pelamar</h5>
                    <p class="text-muted">
                        Lengkapi profil dan CV kamu agar proses seleksi berjalan lebih lancar.
                    </p>

                    <?php if ($interview_terbaru) : ?>
                        <div class="alert alert-light border">
                            <b>Interview Terbaru</b><br>
                            Posisi: <?= $interview_terbaru['posisi']; ?><br>
                            Tanggal: <?= date('d-m-Y', strtotime($interview_terbaru['tanggal_interview'])); ?><br>
                            Jam: <?= date('H:i', strtotime($interview_terbaru['jam_interview'])); ?> WIB
                        </div>
                    <?php else : ?>
                        <div class="alert alert-light border">
                            Belum ada jadwal interview terbaru.
                        </div>
                    <?php endif; ?>

                    <div class="mt-3">
                        <a href="lowongan.php" class="btn btn-primary">
                            <i class="bi bi-briefcase"></i> Lihat Lowongan
                        </a>

                        <a href="profil.php" class="btn btn-outline-primary">
                            <i class="bi bi-person-circle"></i> Lengkapi Profil
                        </a>
                    </div>
                </div>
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
const ctxStatus = document.getElementById('chartStatusLamaran');

new Chart(ctxStatus, {
    type: 'doughnut',
    data: {
        labels: ['Menunggu', 'Diproses', 'Diterima', 'Ditolak'],
        datasets: [{
            data: [
                <?= $total_menunggu; ?>,
                <?= $total_diproses; ?>,
                <?= $total_diterima; ?>,
                <?= $total_ditolak; ?>
            ],
            backgroundColor: [
                '#f59e0b',
                '#2563eb',
                '#16a34a',
                '#ef4444'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

</body>
</html>