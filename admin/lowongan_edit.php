<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT * FROM lowongan
        WHERE id_lowongan='$id'
    ")
);

if (!$data) {
    die("Data tidak ditemukan");
}

if (isset($_POST['update'])) {

    $posisi = $_POST['posisi'];
    $deskripsi = $_POST['deskripsi'];
    $kualifikasi = $_POST['kualifikasi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE lowongan SET
        posisi='$posisi',
        deskripsi='$deskripsi',
        kualifikasi='$kualifikasi',
        deadline='$deadline',
        status='$status'
        WHERE id_lowongan='$id'
    ");

    header("Location: lowongan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Lowongan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="card card-stat">
        <div class="card-body">

            <h4>Edit Lowongan</h4>

            <form method="POST">

                <div class="mb-3">
                    <label>Posisi</label>
                    <input
                        type="text"
                        name="posisi"
                        class="form-control"
                        value="<?= $data['posisi']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4"
                        required><?= $data['deskripsi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Kualifikasi</label>
                    <textarea
                        name="kualifikasi"
                        class="form-control"
                        rows="4"
                        required><?= $data['kualifikasi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Deadline</label>
                    <input
                        type="date"
                        name="deadline"
                        class="form-control"
                        value="<?= $data['deadline']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Status</label>

                    <select
                        name="status"
                        class="form-control">

                        <option value="Aktif"
                            <?= $data['status'] == 'Aktif' ? 'selected' : ''; ?>>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            <?= $data['status'] == 'Nonaktif' ? 'selected' : ''; ?>>
                            Nonaktif
                        </option>

                    </select>
                </div>

                <button
                    type="submit"
                    name="update"
                    class="btn btn-primary">
                    Update
                </button>

                <a
                    href="lowongan.php"
                    class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>