<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id_lamaran = $_POST['id_lamaran'];
    $nilai = $_POST['nilai'];
    $keputusan = $_POST['keputusan'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($conn, "
        INSERT INTO hasil_seleksi (id_lamaran, nilai, keputusan, keterangan)
        VALUES ('$id_lamaran', '$nilai', '$keputusan', '$keterangan')
    ");

    mysqli_query($conn, "
        UPDATE lamaran 
        SET status='$keputusan'
        WHERE id_lamaran='$id_lamaran'
    ");

    header("Location: hasil.php?sukses=simpan");
    exit;
}

$data_lamaran = mysqli_query($conn, "
    SELECT lamaran.*, pelamar.nama_pelamar, lowongan.posisi
    FROM lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    WHERE lamaran.status='Diproses'
    ORDER BY lamaran.id_lamaran DESC
");

$data_hasil = mysqli_query($conn, "
    SELECT hasil_seleksi.*, pelamar.nama_pelamar, lowongan.posisi
    FROM hasil_seleksi
    JOIN lamaran ON hasil_seleksi.id_lamaran = lamaran.id_lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    ORDER BY hasil_seleksi.id_hasil DESC
");

$total_hasil = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM hasil_seleksi"));
$total_diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM hasil_seleksi WHERE keputusan='Diterima'"));
$total_ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM hasil_seleksi WHERE keputusan='Ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Hasil Seleksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Hasil Seleksi</h3>
            <p>Kelola hasil akhir seleksi pelamar berdasarkan proses interview.</p>
        </div>

        <div class="hero-user">
            <h5><i class="bi bi-check-circle"></i> Seleksi</h5>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-blue">
                <h6>Total Hasil</h6>
                <h2><?= $total_hasil; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-green">
                <h6>Diterima</h6>
                <h2><?= $total_diterima; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-red">
                <h6>Ditolak</h6>
                <h2><?= $total_ditolak; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat mb-4">
        <div class="card-body">
            <h5><i class="bi bi-pencil-square"></i> Input Hasil Seleksi</h5>
            <p class="text-muted">Pilih pelamar yang sudah melalui proses interview untuk diberikan hasil seleksi.</p>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Pilih Lamaran</label>
                        <select name="id_lamaran" class="form-control" required>
                            <option value="">-- Pilih Pelamar --</option>

                            <?php while ($row = mysqli_fetch_assoc($data_lamaran)) : ?>
                                <option value="<?= $row['id_lamaran']; ?>">
                                    <?= $row['nama_pelamar']; ?> - <?= $row['posisi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Nilai Seleksi</label>
                        <input type="number" name="nilai" class="form-control" min="0" max="100" placeholder="0 - 100" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Keputusan</label>
                        <select name="keputusan" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Memenuhi kualifikasi / Belum sesuai kebutuhan"></textarea>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Hasil
                </button>
            </form>
        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-list-check"></i> Daftar Hasil Seleksi</h5>
            <p class="text-muted">Daftar hasil seleksi akhir pelamar.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Posisi</th>
                            <th>Nilai</th>
                            <th>Keputusan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_hasil)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['nama_pelamar']; ?></b></td>
                            <td><?= $row['posisi']; ?></td>
                            <td>
                                <span class="badge bg-primary">
                                    <?= $row['nilai']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['keputusan'] == 'Diterima') : ?>
                                    <span class="badge bg-success">Diterima</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['keterangan']; ?></td>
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