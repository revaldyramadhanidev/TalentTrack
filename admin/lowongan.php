<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $posisi = $_POST['posisi'];
    $deskripsi = $_POST['deskripsi'];
    $kualifikasi = $_POST['kualifikasi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        INSERT INTO lowongan (posisi, deskripsi, kualifikasi, deadline, status)
        VALUES ('$posisi', '$deskripsi', '$kualifikasi', '$deadline', '$status')
    ");

    header("Location: lowongan.php?sukses=tambah");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM lowongan WHERE id_lowongan='$id'");

    header("Location: lowongan.php?sukses=hapus");
    exit;
}

$data_lowongan = mysqli_query($conn, "SELECT * FROM lowongan ORDER BY id_lowongan DESC");

$total_lowongan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lowongan"));
$total_aktif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lowongan WHERE status='Aktif'"));
$total_nonaktif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lowongan WHERE status='Nonaktif'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentTrack | Data Lowongan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="hero-card">
        <div>
            <h3>Data Lowongan</h3>
            <p>Kelola informasi lowongan pekerjaan yang tersedia untuk pelamar.</p>
        </div>

        <div class="hero-user">
            <h5><i class="bi bi-briefcase"></i> Lowongan</h5>
            <span><?= date('d-m-Y, H:i'); ?> WIB</span>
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
                <h6>Lowongan Aktif</h6>
                <h2><?= $total_aktif; ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card stat-red">
                <h6>Lowongan Nonaktif</h6>
                <h2><?= $total_nonaktif; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat mb-4">
        <div class="card-body">
            <h5><i class="bi bi-plus-circle"></i> Tambah Lowongan</h5>
            <p class="text-muted">Isi form berikut untuk menambahkan lowongan baru.</p>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Posisi</label>
                        <input type="text" name="posisi" class="form-control" placeholder="Contoh: Fullstack Developer" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Deadline</label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi pekerjaan" required></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Kualifikasi</label>
                        <textarea name="kualifikasi" class="form-control" rows="4" placeholder="Kualifikasi pelamar" required></textarea>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Lowongan
                </button>
            </form>
        </div>
    </div>

    <div class="card card-stat">
        <div class="card-body">
            <h5><i class="bi bi-list-ul"></i> Daftar Lowongan</h5>
            <p class="text-muted">Daftar seluruh lowongan yang tersedia di sistem.</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Posisi</th>
                            <th>Deskripsi</th>
                            <th>Kualifikasi</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_lowongan)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= $row['posisi']; ?></b></td>
                            <td><?= $row['deskripsi']; ?></td>
                            <td><?= $row['kualifikasi']; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['deadline'])); ?></td>
                            <td>
                                <?php if ($row['status'] == 'Aktif') : ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="lowongan_edit.php?id=<?= $row['id_lowongan']; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="#"
                                   class="btn btn-danger btn-sm btn-hapus"
                                   data-id="<?= $row['id_lowongan']; ?>">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if ($total_lowongan == 0) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data lowongan.
                            </td>
                        </tr>
                        <?php endif; ?>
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
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data lowongan berhasil ditambahkan.',
    confirmButtonColor: '#2563eb'
});
</script>
<?php endif; ?>

<?php if (isset($_GET['sukses']) && $_GET['sukses'] == 'hapus') : ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Terhapus!',
    text: 'Data lowongan berhasil dihapus.',
    confirmButtonColor: '#2563eb'
});
</script>
<?php endif; ?>

<script>
document.querySelectorAll('.btn-hapus').forEach(function(button) {
    button.addEventListener('click', function() {
        let id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data lowongan akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'lowongan.php?hapus=' + id;
            }
        });
    });
});
</script>

</body>
</html>