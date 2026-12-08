<?php
require_once 'config/koneksi.php';
include 'includes/header.php';

$perangkat = mysqli_query($conn, "SELECT * FROM perangkat ORDER BY id ASC");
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
</style>

<main class="container">
    <section class="page-header">
        <div class="page-icon"><i class="fa-solid fa-server"></i></div>
        <div>
            <h1>Perangkat TKJ</h1>
            <p>Kenali perangkat yang digunakan dalam jaringan komputer.</p>
        </div>
    </section>

    <section class="grid-3-center">
        <?php if ($perangkat instanceof mysqli_result): ?>
            <?php while ($row = mysqli_fetch_assoc($perangkat)): ?>
                <div class="card-center">
                    <div class="icon-lg"><i class="fa-solid <?= htmlspecialchars($row['ikon']) ?>"></i></div>
                    <h3><?= htmlspecialchars($row['nama']) ?></h3>
                    <p><?= htmlspecialchars($row['fungsi']) ?></p>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'perangkat.php';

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
    const currentPage = window.location.pathname.split('/').pop() || 'perangkat.php';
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