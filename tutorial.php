<?php
require_once 'config/koneksi.php';
include 'includes/header.php';

$tutorial = mysqli_query($conn, "SELECT * FROM tutorial ORDER BY id ASC");
?>

<style>
    /* Reset total underline bawaan, border, shadow & pseudo-element ganda */
    header nav a,
    header nav a:hover,
    header nav a:focus,
    header nav a:active,
    header nav a:visited,
    header nav a.active,
    .navbar a,
    .navbar a:hover,
    .navbar a:focus,
    .navbar a:active,
    .navbar a.active,
    .nav-links a,
    .nav-links a:hover,
    .nav-links a:focus,
    .nav-links a:active,
    .nav-links a.active,
    nav ul li a,
    nav ul li a:hover,
    nav ul li a:focus,
    nav ul li a:active,
    nav ul li a.active {
        position: relative;
        text-decoration: none !important;
        border-bottom: none !important;
        box-shadow: none !important;
        outline: none !important;
        transform: none !important;
        filter: none !important;
        -webkit-font-smoothing: auto;
    }

    /* Matikan ::before dan ::after langsung pada <a> agar garis tidak kepanjangan mengikuti padding */
    header nav a::before,
    header nav a::after,
    .navbar a::before,
    .navbar a::after,
    .nav-links a::before,
    .nav-links a::after,
    nav ul li a::before,
    nav ul li a::after {
        content: none !important;
        display: none !important;
    }

    /* Pembungkus teks menu: lebarnya persis selebar baris huruf saja */
    .nav-text-wrap {
        position: relative;
        display: inline-block;
        line-height: 1.25;
        padding-bottom: 2px;
    }

    /* Garis underline tipis (1.2px) tepat di bawah baris huruf, tidak menabrak & tidak kepanjangan */
    .nav-text-wrap::after {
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

    /* Garis melebar persis selebar baris huruf saat di-hover atau pada menu yang sedang aktif */
    header nav a:hover .nav-text-wrap::after,
    header nav a.active .nav-text-wrap::after,
    header nav a.is-current .nav-text-wrap::after,
    .navbar a:hover .nav-text-wrap::after,
    .navbar a.active .nav-text-wrap::after,
    .navbar a.is-current .nav-text-wrap::after,
    .nav-links a:hover .nav-text-wrap::after,
    .nav-links a.active .nav-text-wrap::after,
    .nav-links a.is-current .nav-text-wrap::after,
    nav ul li a:hover .nav-text-wrap::after,
    nav ul li a.active .nav-text-wrap::after,
    nav ul li a.is-current .nav-text-wrap::after {
        width: 100% !important;
        opacity: 0.95 !important;
    }

    /* Wadah ikon 80x80 latar putih dengan garis tepi biru tipis */
    .card-horizontal .h-icon {
        width: 80px !important;
        height: 80px !important;
        min-width: 80px !important;
        min-height: 80px !important;
        flex-shrink: 0 !important;
        border-radius: 12px !important;
        background-color: #ffffff !important;
        border: 1.5px solid #93c5fd !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 8px !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
    }

    .card-horizontal .h-icon i {
        font-size: 1.8rem;
        color: #0b5394;
    }

    .card-horizontal .h-icon img.tut-custom-icon {
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
        object-position: center !important;
        border-radius: 6px !important;
        display: block !important;
    }
</style>

<main class="container">
    <section class="page-header">
        <div class="page-icon"><i class="fa-solid fa-wrench"></i></div>
        <div>
            <h1>Tutorial Praktik</h1>
            <p>Panduan video praktik dan langkah demi langkah pembelajaran TKJ.</p>
        </div>
    </section>

    <section class="grid-2">
        <?php if ($tutorial instanceof mysqli_result): ?>
            <?php while ($row = mysqli_fetch_assoc($tutorial)): ?>
                <?php $has_img_ikon = (!empty($row['gambar_ikon']) && file_exists('assets/uploads/' . $row['gambar_ikon'])); ?>
                <div class="card-horizontal">
                    <div class="h-icon">
                        <?php if ($has_img_ikon): ?>
                            <img src="assets/uploads/<?= htmlspecialchars($row['gambar_ikon']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" class="tut-custom-icon">
                        <?php else: ?>
                            <i class="fa-solid <?= htmlspecialchars($row['ikon']) ?>"></i>
                        <?php endif; ?>
                    </div>
                    <div class="h-content">
                        <h2><?= htmlspecialchars($row['judul']) ?></h2>
                        <p><?= htmlspecialchars($row['ringkasan']) ?></p>
                        <a href="detail_tutorial.php?id=<?= (int)$row['id'] ?>" class="btn-primary btn-sm">Lihat Tutorial</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'tutorial.php';

    function wrapMenuText(link) {
        if (link.querySelector('.nav-text-wrap')) return;
        const wrap = document.createElement('span');
        wrap.className = 'nav-text-wrap';
        while (link.firstChild) {
            wrap.appendChild(link.firstChild);
        }
        link.appendChild(wrap);
    }

    function setActiveMenu(targetLink) {
        navLinks.forEach(function (item) {
            item.classList.remove('active', 'is-current');
        });
        if (targetLink) {
            targetLink.classList.add('is-current');
        }
    }

    navLinks.forEach(function (link) {
        wrapMenuText(link);
        const href = (link.getAttribute('href') || '').split('?')[0].split('/').pop();
        if (href === currentPage || link.classList.contains('active')) {
            setActiveMenu(link);
        }
        link.addEventListener('click', function () {
            setActiveMenu(this);
            this.blur();
        });
    });
});

window.addEventListener('pageshow', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'tutorial.php';
    navLinks.forEach(function (link) {
        const href = (link.getAttribute('href') || '').split('?')[0].split('/').pop();
        link.classList.remove('active', 'is-current');
        if (href === currentPage) {
            link.classList.add('is-current');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>