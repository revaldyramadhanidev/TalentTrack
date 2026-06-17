<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id_lamaran = $_POST['id_lamaran'];
    $tanggal = $_POST['tanggal_interview'];
    $jam = $_POST['jam_interview'];
    $lokasi = $_POST['lokasi'];
    $catatan = $_POST['catatan'];

    mysqli_query($conn, "
        INSERT INTO interview (id_lamaran, tanggal_interview, jam_interview, lokasi, catatan)
        VALUES ('$id_lamaran', '$tanggal', '$jam', '$lokasi', '$catatan')
    ");

    mysqli_query($conn, "
        UPDATE lamaran 
        SET status='Diproses'
        WHERE id_lamaran='$id_lamaran'
    ");

    header("Location: interview.php?sukses=jadwal");
    exit;
}

$data_lamaran = mysqli_query($conn, "
    SELECT lamaran.*, pelamar.nama_pelamar, lowongan.posisi
    FROM lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    WHERE lamaran.status='Menunggu'
    ORDER BY lamaran.id_lamaran DESC
");

$data_interview = mysqli_query($conn, "
    SELECT interview.*, pelamar.nama_pelamar, lowongan.posisi
    FROM interview
    JOIN lamaran ON interview.id_lamaran = lamaran.id_lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    ORDER BY interview.id_interview DESC
");

$total_interview = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM interview"));
$total_menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran WHERE status='Menunggu'"));
$total_diproses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lamaran WHERE status='Diproses'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Jadwal Interview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Jadwal Interview</h3>
            <p>Kelola jadwal interview untuk pelamar yang telah masuk tahap seleksi.</p>
        </div>

        <div class="hero-user">
            <h5><i class="bi bi-calendar-event"></i> Interview</h5>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Total Interview</h6>
                <h2><?= $total_interview; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-yellow">
                <h6>Lamaran Menunggu</h6>
                <h2><?= $total_menunggu; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-purple">
                <h6>Lamaran Diproses</h6>
                <h2><?= $total_diproses; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat mb-4">
        <div class="card-body">
            <h5><i class="bi bi-plus-circle"></i> Tambah Jadwal Interview</h5>
            <p class="text-muted">Pilih pelamar yang masih berstatus menunggu untuk dijadwalkan interview.</p>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Pilih Lamaran</label>
                        <select name="id_lamaran" class="form-control" required>
                            <option value="">-- Pilih Lamaran --</option>
                            <?php while ($row = mysqli_fetch_assoc($data_lamaran)) : ?>
                                <option value="<?= $row['id_lamaran']; ?>">
                                    <?= $row['nama_pelamar']; ?> - <?= $row['posisi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Tanggal Interview</label>
                        <input type="date" name="tanggal_interview" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Jam Interview</label>
                        <input type="time" name="jam_interview" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Online / Kantor Pusat" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan tambahan untuk interview"></textarea>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Jadwal
                </button>
            </form>
        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-list-ul"></i> Daftar Jadwal Interview</h5>
            <p class="text-muted">Daftar seluruh jadwal interview yang sudah dibuat.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Posisi</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Lokasi</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_interview)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['nama_pelamar']; ?></b></td>
                            <td><?= $row['posisi']; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_interview'])); ?></td>
                            <td><?= date('H:i', strtotime($row['jam_interview'])); ?> WIB</td>
                            <td><?= $row['lokasi']; ?></td>
                            <td><?= $row['catatan']; ?></td>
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