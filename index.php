<?php
require_once 'config/koneksi.php';
include 'includes/header.php';

$materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY id ASC LIMIT 4");

// Ambil pengaturan foto wallpaper dashboard
$q_set = mysqli_query($conn, "SELECT bg_dashboard FROM pengaturan WHERE id = 1");
$set = $q_set ? mysqli_fetch_assoc($q_set) : null;
$has_wallpaper = (!empty($set['bg_dashboard']) && file_exists('assets/uploads/' . $set['bg_dashboard']));
$wallpaper_url = $has_wallpaper ? 'assets/uploads/' . htmlspecialchars($set['bg_dashboard']) : '';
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

    /* Efek garis tepi hitam tipis saat cursor memasuki area kotak Selamat Datang */
    .hero-banner {
        border: 1.5px solid transparent;
        transition: border-color 0.2s ease;
    }

    .hero-banner:hover {
        border-color: #1e293b;
    }

    /* Tombol Mulai Belajar mandiri tanpa benturan .btn-primary */
    a.btn-hero-start {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        background-color: #0b5394;
        color: #ffffff;
        border: 1.5px solid #0b5394;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        line-height: 1.2;
        box-shadow: none;
        outline: none;
        user-select: none;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease;
    }

    a.btn-hero-start:hover,
    a.btn-hero-start:focus {
        background-color: #ffffff;
        color: #0b5394;
        border-color: #0b5394;
        box-shadow: none;
    }

    a.btn-hero-start:active {
        background-color: #eaf3fa;
        color: #0b5394;
        border-color: #0b5394;
    }

    a.btn-hero-start span,
    a.btn-hero-start i {
        pointer-events: none;
    }

    a.btn-hero-start .btn-arrow {
        display: inline-block;
        font-size: 0.9em;
        transition: transform 0.2s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    a.btn-hero-start:hover .btn-arrow {
        transform: translateX(5px);
    }

    a.btn-hero-start:active .btn-arrow {
        transform: translateX(8px);
    }

    /* Wadah ikon 80x80 latar putih dengan garis tepi biru tipis (disesuaikan dengan menu Materi) */
    .card-center .icon-lg {
        width: 80px !important;
        height: 80px !important;
        min-width: 80px !important;
        min-height: 80px !important;
        margin: 0 auto 14px auto !important;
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

    .card-center .icon-lg i {
        font-size: 1.8rem;
        color: #0b5394;
    }

    .card-center .icon-lg img.mat-custom-icon {
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
        object-position: center !important;
        border-radius: 6px !important;
        display: block !important;
    }

    /* Tambahan agar tulisan / logo brand / judul di header tidak bisa diklik */
    header .brand,
    header .logo,
    .navbar .brand,
    .navbar .logo,
    header nav a.brand,
    .navbar a.brand,
    .nav-brand {
        pointer-events: none !important;
        cursor: default !important;
        text-decoration: none !important;
    }
</style>

<?php if ($has_wallpaper): ?>
<style>
    body {
        background-image: url('<?= $wallpaper_url ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }
    .hero-banner {
        background: rgba(234, 243, 250, 0.72);
        border: 1.5px solid rgba(255, 255, 255, 0.85);
    }
    .hero-banner:hover {
        border-color: #1e293b;
    }
    .section-title {
        display: inline-block;
        background: rgba(255, 255, 255, 0.9);
        padding: 6px 16px;
        border-radius: 8px;
    }
    .card-center {
        background: rgba(255, 255, 255, 0.92);
    }
    .card-center:hover {
        background: #ffffff;
    }
</style>
<?php endif; ?>

<main class="container">
    <section class="hero-banner">
        <!-- Ilustrasi Topologi Laptop dengan Jaringan -->
        <div class="hero-illustration">
            <svg class="topology-svg" viewBox="0 0 320 230" xmlns="http://www.w3.org/2000/svg">
                <g stroke="#93c5fd" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M 120 95 L 62 95 L 62 54"/>
                    <path d="M 115 135 L 55 135 L 55 176"/>
                    <path d="M 160 148 L 160 190"/>
                    <path d="M 200 95 L 258 95 L 258 54"/>
                    <path d="M 205 135 L 265 135 L 265 176"/>
                </g>

                <g stroke="#0b5394" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="10 14" class="topo-signal-flow">
                    <path d="M 120 95 L 62 95 L 62 54"/>
                    <path d="M 115 135 L 55 135 L 55 176"/>
                    <path d="M 160 148 L 160 190"/>
                    <path d="M 200 95 L 258 95 L 258 54"/>
                    <path d="M 205 135 L 265 135 L 265 176"/>
                </g>

                <!-- Node 1: Router -->
                <g transform="translate(42, 22)">
                    <rect width="40" height="32" rx="7" fill="#0b5394"/>
                    <circle cx="13" cy="16" r="3" fill="#ffffff"/>
                    <circle cx="20" cy="16" r="3" fill="#ffffff"/>
                    <circle cx="27" cy="16" r="3" fill="#ffffff"/>
                </g>

                <!-- Node 2: PC Client -->
                <g transform="translate(35, 176)">
                    <rect width="40" height="32" rx="7" fill="#0b5394"/>
                    <rect x="9" y="8" width="22" height="13" rx="2" fill="#ffffff"/>
                    <line x1="14" y1="25" x2="26" y2="25" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                </g>

                <!-- Node 3: Switch -->
                <g transform="translate(140, 190)">
                    <rect width="40" height="28" rx="7" fill="#0b5394"/>
                    <path d="M12 11 H28 M24 8 L28 11 L24 14 M28 17 H12 M16 14 L12 17 L16 20" stroke="#ffffff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </g>

                <!-- Node 4: Server -->
                <g transform="translate(238, 22)">
                    <rect width="40" height="32" rx="7" fill="#0b5394"/>
                    <line x1="11" y1="11" x2="29" y2="11" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="11" y1="17" x2="29" y2="17" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="11" y1="23" x2="22" y2="23" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                </g>

                <!-- Node 5: Keamanan -->
                <g transform="translate(245, 176)">
                    <rect width="40" height="32" rx="7" fill="#0b5394"/>
                    <path d="M20 7 L29 11 V17 C29 22 20 26 20 26 C20 26 11 22 11 17 V11 Z" fill="#ffffff"/>
                </g>

                <!-- Laptop Utama -->
                <g transform="translate(102, 72)">
                    <rect x="12" y="0" width="92" height="62" rx="7" fill="#0b5394"/>
                    <rect x="19" y="7" width="78" height="47" rx="3" fill="#ffffff"/>
                    <circle cx="58" cy="30" r="5" fill="#0b5394"/>
                    <path d="M48 23 A14 14 0 0 1 68 23" stroke="#0b5394" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    <path d="M43 18 A21 21 0 0 1 73 18" stroke="#93c5fd" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    <path d="M2 64 H114 L108 75 H8 Z" fill="#0b5394"/>
                    <rect x="46" y="66" width="24" height="3" rx="1.5" fill="#bfdbfe"/>
                </g>
            </svg>
        </div>

        <div class="hero-text">
            <h1>Selamat Datang di<br>Website Pembelajaran TKJ</h1>
            <p>Belajar &bull; Praktik &bull; Berbagi Ilmu</p>
            <a href="materi.php" class="btn-hero-start">
                <span>Mulai Belajar</span>
                <i class="fa-solid fa-arrow-right btn-arrow"></i>
            </a>
        </div>
    </section>

    <section class="section-block">
        <h2 class="section-title">Materi Terbaru</h2>
        <div class="grid-4">
            <?php if ($materi instanceof mysqli_result): ?>
                <?php while ($row = mysqli_fetch_assoc($materi)): ?>
                    <?php $has_img_ikon = (!empty($row['gambar_ikon']) && file_exists('assets/uploads/' . $row['gambar_ikon'])); ?>
                    <a href="detail_materi.php?id=<?= (int)$row['id'] ?>" class="card-center">
                        <div class="icon-lg">
                            <?php if ($has_img_ikon): ?>
                                <img src="assets/uploads/<?= htmlspecialchars($row['gambar_ikon']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" class="mat-custom-icon">
                            <?php else: ?>
                                <i class="fa-solid <?= htmlspecialchars($row['ikon']) ?>"></i>
                            <?php endif; ?>
                        </div>
                        <h3><?= htmlspecialchars($row['judul']) ?></h3>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';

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

    // Menonaktifkan fungsi klik pada elemen logo atau brand teks di header
    const brandElements = document.querySelectorAll('header .brand, header .logo, .navbar .brand, .navbar .logo, .nav-brand');
    brandElements.forEach(function (el) {
        el.style.pointerEvents = 'none';
        if (el.tagName === 'A') {
            el.removeAttribute('href');
        }
    });
});

window.addEventListener('pageshow', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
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