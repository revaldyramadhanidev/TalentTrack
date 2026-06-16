<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h4 class="brand">💼 TalentTrack</h4>

    <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="lowongan.php" class="<?= in_array($current_page, ['lowongan.php', 'lowongan_edit.php']) ? 'active' : ''; ?>">
        <i class="bi bi-briefcase"></i> Data Lowongan
    </a>

    <a href="pelamar.php" class="<?= $current_page == 'pelamar.php' ? 'active' : ''; ?>">
        <i class="bi bi-people"></i> Data Pelamar
    </a>

    <a href="lamaran.php" class="<?= $current_page == 'lamaran.php' ? 'active' : ''; ?>">
        <i class="bi bi-file-earmark-text"></i> Data Lamaran
    </a>

    <a href="interview.php" class="<?= $current_page == 'interview.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar-event"></i> Interview
    </a>

    <a href="hasil.php" class="<?= $current_page == 'hasil.php' ? 'active' : ''; ?>">
        <i class="bi bi-check-circle"></i> Hasil Seleksi
    </a>

    <a href="admin_user.php"
   class="<?= basename($_SERVER['PHP_SELF']) == 'admin_user.php' ? 'active' : ''; ?>">
    <i class="bi bi-person-gear"></i>
    Kelola Admin
</a>

    <a href="../logout.php" class="logout">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>