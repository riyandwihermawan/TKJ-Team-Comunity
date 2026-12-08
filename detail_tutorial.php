<?php
require_once 'config/koneksi.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM tutorial WHERE id = $id LIMIT 1");
$data = ($query && mysqli_num_rows($query) > 0) ? mysqli_fetch_assoc($query) : null;

$q_set = mysqli_query($conn, "SELECT video_tutorial FROM pengaturan WHERE id = 1");
$set = ($q_set && mysqli_num_rows($q_set) > 0) ? mysqli_fetch_assoc($q_set) : null;

$video_src = '';
if ($data && !empty($data['video_mp4']) && file_exists('assets/videos/' .$data['video_mp4'])) {
    $video_src = 'assets/videos/' .$data['video_mp4'];
} elseif ($set && !empty($set['video_tutorial']) && file_exists('assets/videos/' .$set['video_tutorial'])) {
    $video_src = 'assets/videos/' .$set['video_tutorial'];
}

$has_img_ikon = ($data && !empty($data['gambar_ikon']) && file_exists('assets/uploads/' .$data['gambar_ikon']));
?>

<style>
    /* Reset total underline bawaan, border, shadow & pseudo-element ganda di menu navigasi */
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

    .detail-top-bar {
        margin-top: 28px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        position: relative;
        z-index: 20;
        isolation: isolate;
    }
    a.btn-back-clean {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        background-color: #0b5394;
        color: #ffffff;
        border: 1.5px solid #0b5394;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        line-height: 1.2;
        box-shadow: none;
        outline: none;
        user-select: none;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease;
    }
    a.btn-back-clean:hover,
    a.btn-back-clean:focus {
        background-color: #ffffff;
        color: #0b5394;
        border-color: #0b5394;
        box-shadow: none;
    }
    a.btn-back-clean:active {
        background-color: #eaf3fa;
        color: #0b5394;
        border-color: #0b5394;
    }
    a.btn-back-clean i,
    a.btn-back-clean span {
        pointer-events: none;
    }
    .detail-card {
        background: #ffffff;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 32px;
    }
    /* Wadah ikon detail 80x80 latar putih dengan garis tepi biru tipis */
    .detail-card .page-icon {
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
    .detail-card .page-icon i {
        font-size: 1.8rem;
        color: #0b5394;
    }
    /* Gambar ikon utuh tanpa terpotong */
    .detail-card .page-icon img.tut-custom-icon {
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
        object-position: center !important;
        border-radius: 6px !important;
        display: block !important;
    }
    
    /* Tampilan pemutar video kotak presisi simetris dengan garis tepi hitam sama rata */
    .detail-video-container {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        margin: 0 auto 24px auto;
        padding: 0;
        background-color: #000000;
        border: 2px solid #000000;
        border-radius: 0px !important;
        box-sizing: border-box;
        overflow: hidden;
        box-shadow: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-video-container video {
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        border: none;
        border-radius: 0px !important;
        outline: none;
        display: block;
        object-fit: contain;
        object-position: center center;
        background-color: #000000;
    }
    
    .btn-unmute-overlay {
        position: absolute;
        bottom: 54px;
        right: 16px;
        z-index: 10;
        display: none;
        align-items: center;
        gap: 8px;
        background: rgba(11, 83, 148, 0.92);
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.85);
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    .btn-unmute-overlay:hover {
        background: #ffffff;
        color: #0b5394;
        border-color: #0b5394;
    }
    .video-empty {
        width: 100%;
        height: 100%;
        background: #0f172a;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #94a3b8;
    }
    .detail-content {
        line-height: 1.7;
        color: #334155;
        margin-top: 16px;
    }
</style>

<main class="container">
    <div class="detail-top-bar">
        <a href="tutorial.php" class="btn-back-clean">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Menu Tutorial</span>
        </a>
    </div>

    <?php if ($data): ?>
        <section class="detail-card">
            <div class="page-header" style="margin-bottom: 20px;">
                <div class="page-icon">
                    <?php if ($has_img_ikon): ?>
                        <img src="assets/uploads/<?= htmlspecialchars($data['gambar_ikon']) ?>" alt="<?= htmlspecialchars($data['judul']) ?>" class="tut-custom-icon">
                    <?php else: ?>
                        <i class="fa-solid <?= htmlspecialchars($data['ikon']) ?>"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <h1><?= htmlspecialchars($data['judul']) ?></h1>
                    <p><?= htmlspecialchars($data['ringkasan']) ?></p>
                </div>
            </div>

            <div class="detail-video-container">
                <?php if (!empty($video_src)): ?>
                    <video 
                        id="tutorialVideo" 
                        src="<?= htmlspecialchars($video_src) ?>" 
                        controls 
                        autoplay 
                        loop 
                        playsinline 
                        preload="auto">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>
                    <button type="button" id="unmuteBtn" class="btn-unmute-overlay">
                        <i class="fa-solid fa-volume-xmark"></i>
                        <span>Nyalakan Suara</span>
                    </button>
                <?php else: ?>
                    <div class="video-empty">
                        <i class="fa-solid fa-video-slash fa-2x"></i>
                        <span>Video MP4 belum diunggah di Admin untuk tutorial ini.</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($data['langkah'])): ?>
                <div class="detail-content">
                    <h3>Langkah-Langkah Praktik:</h3>
                    <p><?= nl2br(htmlspecialchars($data['langkah'])) ?></p>
                </div>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="detail-card">
            <p>Tutorial tidak ditemukan.</p>
        </section>
    <?php endif; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Rapikan underline menu navigasi agar pas sesuai baris huruf dan aktif di menu Tutorial
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');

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
        if (href === 'tutorial.php' || link.classList.contains('active')) {
            setActiveMenu(link);
        }
        link.addEventListener('click', function () {
            setActiveMenu(this);
            this.blur();
        });
    });

    // 2. Pengaturan pemutar video tutorial
    const video = document.getElementById('tutorialVideo');
    const unmuteBtn = document.getElementById('unmuteBtn');

    if (video) {
        video.loop = true;

        const enableAudio = () => {
            video.muted = false;
            video.volume = 1.0;
            if (unmuteBtn) unmuteBtn.style.display = 'none';
        };

        const startWithSound = () => {
            video.muted = false;
            video.volume = 1.0;
            const playPromise = video.play();

            if (playPromise !== undefined) {
                playPromise.then(() => {
                    if (unmuteBtn) unmuteBtn.style.display = 'none';
                }).catch(() => {
                    video.muted = true;
                    video.play();
                    if (unmuteBtn) unmuteBtn.style.display = 'inline-flex';

                    const unlockAudioOnFirstInteract = () => {
                        enableAudio();
                        video.play();
                        document.removeEventListener('click', unlockAudioOnFirstInteract);
                        document.removeEventListener('touchstart', unlockAudioOnFirstInteract);
                        document.removeEventListener('keydown', unlockAudioOnFirstInteract);
                    };

                    document.addEventListener('click', unlockAudioOnFirstInteract);
                    document.addEventListener('touchstart', unlockAudioOnFirstInteract);
                    document.addEventListener('keydown', unlockAudioOnFirstInteract);
                });
            }
        };

        startWithSound();

        video.addEventListener('ended', function () {
            video.currentTime = 0;
            video.play();
        });

        if (unmuteBtn) {
            unmuteBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                enableAudio();
                video.play();
            });
        }

        video.addEventListener('volumechange', function () {
            if (!video.muted && video.volume > 0 && unmuteBtn) {
                unmuteBtn.style.display = 'none';
            }
        });
    }
});

window.addEventListener('pageshow', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    navLinks.forEach(function (link) {
        const href = (link.getAttribute('href') || '').split('?')[0].split('/').pop();
        link.classList.remove('active', 'is-current');
        if (href === 'tutorial.php') {
            link.classList.add('is-current');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>