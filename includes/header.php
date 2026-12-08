<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TKJ Team Community</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- CSS Underline Navigasi Selaras & Rapi Termasuk Menu Login -->
    <style>
        .nav-links a {
            position: relative;
            text-decoration: none !important;
            border-bottom: none !important;
            box-shadow: none !important;
            outline: none !important;
        }

        .nav-links a .nav-text-wrap {
            position: relative;
            display: inline-block;
            line-height: 1.25;
            padding-bottom: 2px;
        }

        .nav-links a .nav-text-wrap::after {
            content: "" !important;
            display: block !important;
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            bottom: -3px !important;
            margin: 0 auto !important;
            width: 0% !important;
            height: 1.2px !important;
            border-radius: 1px !important;
            background-color: currentColor !important;
            opacity: 0 !important;
            pointer-events: none !important;
            transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.22s ease !important;
        }

        .nav-links a:hover .nav-text-wrap::after,
        .nav-links a.active .nav-text-wrap::after,
        .nav-links a.is-current .nav-text-wrap::after {
            width: 100% !important;
            opacity: 0.95 !important;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="brand">
                <div class="brand-logo"><i class="fa-solid fa-wifi"></i></div>
                <span>TKJ Team Community</span>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>"><span>Beranda</span></a>
                <a href="materi.php" class="<?= in_array($current_page, ['materi.php', 'detail_materi.php']) ? 'active' : '' ?>"><span>Materi</span></a>
                <a href="tutorial.php" class="<?= in_array($current_page, ['tutorial.php', 'detail_tutorial.php']) ? 'active' : '' ?>"><span>Tutorial</span></a>
                <a href="perangkat.php" class="<?= $current_page == 'perangkat.php' ? 'active' : '' ?>"><span>Perangkat</span></a>
                <a href="simulasi.php" class="<?= $current_page == 'simulasi.php' ? 'active' : '' ?>"><span>Simulasi</span></a>
                <a href="latihan.php" class="<?= $current_page == 'latihan.php' ? 'active' : '' ?>"><span>Latihan</span></a>
                <a href="tentang.php" class="<?= $current_page == 'tentang.php' ? 'active' : '' ?>"><span>Tentang</span></a>
                <?php if (isset($_SESSION['username'])): ?>
                    <a href="admin.php" class="nav-badge"><span>Kelola Data</span></a>
                    <a href="logout.php" class="nav-badge-out"><span>Keluar (<?= htmlspecialchars($_SESSION['username']) ?>)</span></a>
                <?php else: ?>
                    <a href="login.php" class="nav-badge <?= $current_page == 'login.php' ? 'active' : '' ?>"><span>Login</span></a>
                <?php endif; ?>
            </nav>
        </div>
    </header>