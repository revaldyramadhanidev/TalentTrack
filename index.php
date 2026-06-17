<?php
include "config/koneksi.php";

$total_lowongan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lowongan WHERE status='Aktif'"));
$total_pelamar = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelamar"));
$total_interview = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM interview"));
$total_diterima = mysqli_num_rows(mysqli_query($conn, "
SELECT * FROM hasil_seleksi
WHERE keputusan='Diterima'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TalentTrack | Recruitment Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f8fafc;
    font-family:'Segoe UI',sans-serif;
}

html{
    scroll-behavior:smooth;
}

section{
    scroll-margin-top:100px;
}

/* NAVBAR */

.navbar{
    background:white;
    box-shadow:0 2px 15px rgba(0,0,0,.06);
    padding:18px 0;
}

.logo{
    font-size:22px;
    font-weight:700;
    color:#0f172a;
}

/* HERO */

.hero-section{
    min-height:100vh;
    display:flex;
    align-items:center;
    padding-top:130px;
    padding-bottom:70px;
    background:#f1f5f9;
}

.badge-custom{
    background:#2563eb;
    color:white;
    font-size:14px;
    padding:10px 18px;
    border-radius:10px;
}

.hero-title{
    font-size:72px;
    font-weight:800;
    line-height:1.05;
    color:#0f172a;
}

.hero-title span{
    color:#2563eb;
}

.hero-desc{
    font-size:20px;
    color:#64748b;
    line-height:1.8;
    margin-top:25px;
}

.dashboard-card{
    background:white;
    border-radius:35px;
    padding:40px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
}

.stat-box{
    color:white;
    border-radius:25px;
    padding:25px;
    margin-bottom:20px;
}

.stat-box h4{
    font-size:20px;
}

.stat-box h2{
    font-size:52px;
    font-weight:bold;
}

.blue{
    background:#2563eb;
}

.dark{
    background:#0f172a;
}

.green{
    background:#16a34a;
}

.orange{
    background:#f59e0b;
}

/* SECTION */

.section{
    padding:90px 0;
}

.section-title{
    text-align:center;
    margin-bottom:60px;
}

.section-title h2{
    font-size:56px;
    font-weight:800;
    color:#0f172a;
}

.section-title p{
    color:#64748b;
    font-size:20px;
}

.feature-card{
    background:white;
    border-radius:25px;
    padding:35px;
    height:100%;
    transition:.3s;
    border:1px solid #e2e8f0;
}

.feature-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.08);
}

.feature-icon{
    font-size:48px;
    color:#2563eb;
}

/* ABOUT */

.about-box{
    background:white;
    border-radius:30px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
}

.about-box ul{
    list-style:none;
    padding:0;
}

.about-box li{
    margin-bottom:18px;
    font-size:20px;
}

.about-box i{
    color:#16a34a;
}

/* FOOTER */

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:30px;
}

@media (max-width: 768px) {
    .navbar {
        padding: 14px 0;
    }

    .navbar .container {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .hero-section {
        min-height: auto;
        padding-top: 120px;
        padding-bottom: 50px;
    }

    .hero-title {
        font-size: 46px;
        line-height: 1.12;
    }

    .hero-desc {
        font-size: 17px;
        line-height: 1.7;
    }

    .badge-custom {
        font-size: 13px;
        padding: 9px 14px;
    }

    .dashboard-card {
        margin-top: 35px;
        padding: 26px;
        border-radius: 24px;
    }

    .stat-box {
        padding: 20px;
        border-radius: 20px;
    }

    .stat-box h4 {
        font-size: 16px;
    }

    .stat-box h2 {
        font-size: 34px;
    }

    .section {
        padding: 60px 0;
    }

    .section-title h2 {
        font-size: 36px;
    }

    .section-title p {
        font-size: 16px;
    }

    .feature-card {
        padding: 26px;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 40px;
    }

    .hero-desc {
        font-size: 16px;
    }

    .btn-lg {
        width: 100%;
        margin-bottom: 10px;
    }

    .dashboard-card h2 {
        font-size: 26px;
    }

    .stat-box {
        min-height: 120px;
    }
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand logo" href="#">
            <i class="bi bi-briefcase-fill me-2"></i>
            TalentTrack
        </a>

        <div>
            <a href="#fitur" class="btn btn-light me-2">
                Fitur
            </a>

            <a href="#tentang" class="btn btn-light me-2">
                Tentang
            </a>

            <a href="login.php" class="btn btn-primary">
                Login
            </a>
        </div>

    </div>
</nav>

<section class="hero-section">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="badge-custom">
Recruitment Management System
</span>

<h1 class="hero-title mt-4">
Kelola Rekrutmen
<span>Lebih Cepat</span>
</h1>

<p class="hero-desc">
TalentTrack membantu proses rekrutmen karyawan mulai dari
pengelolaan lowongan, pendaftaran pelamar, upload CV,
jadwal interview hingga hasil seleksi.
</p>

<div class="mt-4">
<a href="login.php" class="btn btn-primary btn-lg">
<i class="bi bi-box-arrow-in-right"></i>
Login
</a>

<a href="register.php" class="btn btn-outline-primary btn-lg">
<i class="bi bi-person-plus"></i>
Daftar Pelamar
</a>
</div>

</div>

<div class="col-lg-6">

<div class="dashboard-card">

<h2 class="mb-4">
Dashboard Rekrutmen
</h2>

<div class="row">

<div class="col-6">
<div class="stat-box dark">
<h4>Total Pelamar</h4>
<h2><?= $total_pelamar ?></h2>
</div>
</div>

<div class="col-6">
<div class="stat-box blue">
<h4>Lowongan</h4>
<h2><?= $total_lowongan ?></h2>
</div>
</div>

<div class="col-6">
<div class="stat-box green">
<h4>Diterima</h4>
<h2><?= $total_diterima ?></h2>
</div>
</div>

<div class="col-6">
<div class="stat-box orange">
<h4>Interview</h4>
<h2><?= $total_interview ?></h2>
</div>
</div>

</div>

<p class="text-muted mt-3">
Pantau seluruh aktivitas rekrutmen dalam satu dashboard.
</p>

</div>

</div>

</div>
</div>

</section>

<section class="section" id="fitur">

<div class="container">

<div class="section-title">
<h2>Fitur Utama</h2>
<p>
Fitur yang dirancang untuk membantu proses rekrutmen dan seleksi karyawan.
</p>
</div>

<div class="row g-4">

<div class="col-md-3">
<div class="feature-card">
<i class="bi bi-briefcase feature-icon"></i>
<h3 class="mt-3">Lowongan</h3>
<p>Kelola data lowongan pekerjaan secara digital.</p>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<i class="bi bi-people feature-icon"></i>
<h3 class="mt-3">Pelamar</h3>
<p>Kelola data pelamar dan CV dalam satu sistem.</p>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<i class="bi bi-calendar-event feature-icon"></i>
<h3 class="mt-3">Interview</h3>
<p>Atur jadwal interview pelamar dengan mudah.</p>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<i class="bi bi-check-circle feature-icon"></i>
<h3 class="mt-3">Seleksi</h3>
<p>Tentukan hasil akhir seleksi diterima atau ditolak.</p>
</div>
</div>

</div>

</div>

</section>

<section class="section bg-light" id="tentang">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">
<h2 class="hero-title" style="font-size:55px;">
Mengapa Memilih TalentTrack?
</h2>

<p class="hero-desc">
TalentTrack membantu proses rekrutmen menjadi lebih
terstruktur, transparan, dan mudah dipantau oleh admin
maupun pelamar.
</p>
</div>

<div class="col-lg-6">

<div class="about-box">

<ul>
<li><i class="bi bi-check-circle-fill"></i> Alur rekrutmen jelas dari lowongan sampai hasil seleksi.</li>
<li><i class="bi bi-check-circle-fill"></i> Pelamar dapat upload CV dan memantau status lamaran.</li>
<li><i class="bi bi-check-circle-fill"></i> Admin dapat mengelola interview dan hasil seleksi.</li>
<li><i class="bi bi-check-circle-fill"></i> Dashboard statistik rekrutmen real-time.</li>
</ul>

</div>

</div>

</div>

</div>

</section>

<footer>
TalentTrack © 2026 | Developed by Revaldy Ramadhani
</footer>

</body>
</html>