<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h4 class="brand">💼 TalentTrack</h4>

    <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="lowongan.php" class="<?= $current_page == 'lowongan.php' ? 'active' : ''; ?>">
        <i class="bi bi-briefcase"></i> Lowongan Tersedia
    </a>

    <a href="lamaran_saya.php" class="<?= $current_page == 'lamaran_saya.php' ? 'active' : ''; ?>">
        <i class="bi bi-file-earmark-text"></i> Lamaran Saya
    </a>

    <a href="profil.php" class="<?= $current_page == 'profil.php' ? 'active' : ''; ?>">
        <i class="bi bi-person-circle"></i> Profil Saya
    </a>

    <a href="../logout.php" class="logout">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>