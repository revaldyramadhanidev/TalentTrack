<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_rekrutmen.xls");

echo "No\tNama Pelamar\tEmail\tNo HP\tPosisi\tTanggal Lamar\tStatus\n";

$data = mysqli_query($conn, "
    SELECT lamaran.*, pelamar.nama_pelamar, pelamar.email, pelamar.no_hp, lowongan.posisi
    FROM lamaran
    JOIN pelamar ON lamaran.id_pelamar = pelamar.id_pelamar
    JOIN lowongan ON lamaran.id_lowongan = lowongan.id_lowongan
    ORDER BY lamaran.id_lamaran DESC
");

$no = 1;
while ($row = mysqli_fetch_assoc($data)) {
    echo $no++ . "\t";
    echo $row['nama_pelamar'] . "\t";
    echo $row['email'] . "\t";
    echo $row['no_hp'] . "\t";
    echo $row['posisi'] . "\t";
    echo $row['tanggal_lamar'] . "\t";
    echo $row['status'] . "\n";
}
?>