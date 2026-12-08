<?php
require_once 'config/koneksi.php';
include 'includes/header.php';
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

    /* Kunci perataan atas agar kotak diagram tidak ikut meregang saat panduan dibuka */
    .simulasi-wrapper {
        align-items: flex-start !important;
    }

    .simulasi-diagram {
        position: relative;
        background: #f8fbff;
        border: 1.5px solid #dbeafe;
        border-radius: 14px;
        padding: 24px 20px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        align-self: flex-start;
        overflow: hidden;
    }

    .cpt-stage {
        position: relative;
        width: 340px;
        max-width: 100%;
        height: 265px;
        min-height: 265px;
        max-height: 265px;
        flex-shrink: 0;
    }

    .cpt-cables-svg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        pointer-events: none;
    }

    .cable-base {
        stroke: #93c5fd;
        stroke-width: 2.5;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .cable-flow-down {
        stroke: #0b5394;
        stroke-width: 2.5;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 8 14;
        will-change: stroke-dashoffset;
        animation: flowDown 1.6s linear infinite;
    }

    .cable-flow-up {
        stroke: #16a34a;
        stroke-width: 2.2;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 6 18;
        will-change: stroke-dashoffset;
        animation: flowUp 2s linear infinite;
    }

    @keyframes flowDown {
        from { stroke-dashoffset: 44; }
        to { stroke-dashoffset: 0; }
    }

    @keyframes flowUp {
        from { stroke-dashoffset: 0; }
        to { stroke-dashoffset: 48; }
    }

    .link-dot {
        fill: #22c55e;
        animation: linkBlink 1.2s ease-in-out infinite alternate;
    }

    @keyframes linkBlink {
        0% { opacity: 0.45; }
        100% { opacity: 1; }
    }

    .cpt-node {
        position: absolute;
        z-index: 2;
        transform: translate(-50%, -50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .cpt-node .sim-device {
        position: relative;
        background: #ffffff;
        border: 1.5px solid #bfdbfe;
        border-radius: 10px;
        padding: 8px 12px;
        min-width: 74px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: #0b5394;
        font-weight: 600;
        font-size: 0.8rem;
        user-select: none;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .cpt-node .sim-device i {
        font-size: 1.25rem;
        color: #0b5394;
        pointer-events: none;
    }

    .cpt-node .sim-device span {
        pointer-events: none;
    }

    .cpt-node:hover .sim-device {
        background: #0b5394;
        color: #ffffff;
        border-color: #0b5394;
    }

    .cpt-node:hover .sim-device i {
        color: #ffffff;
    }

    .device-led {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #22c55e;
        animation: ledPulse 1.4s infinite ease-in-out;
    }

    .cpt-node.delay-1 .device-led { animation-delay: 0.3s; }
    .cpt-node.delay-2 .device-led { animation-delay: 0.6s; }
    .cpt-node.delay-3 .device-led { animation-delay: 0.9s; }

    @keyframes ledPulse {
        0%, 100% { opacity: 0.35; transform: scale(0.9); }
        50% { opacity: 1; transform: scale(1.15); }
    }

    .node-router { top: 42px; left: 50%; }
    .node-switch { top: 132px; left: 50%; }
    .node-pc1    { top: 222px; left: 17%; }
    .node-pc2    { top: 222px; left: 50%; }
    .node-pc3    { top: 222px; left: 83%; }

    .sim-caption-wrap {
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #dbeafe;
        padding: 5px 14px;
        border-radius: 999px;
    }

    .sim-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        animation: ledPulse 1.2s infinite ease-in-out;
    }

    .sim-caption {
        margin: 0 !important;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0b5394;
    }

    .simulasi-info {
        flex: 1;
        min-width: 0;
    }

    .panduan-box {
        display: none;
        margin-top: 16px;
        background: #f0f7ff;
        border-left: 4px solid #0b5394;
        padding: 14px 16px;
        border-radius: 8px;
        line-height: 1.6;
    }

    .panduan-box.is-open {
        display: block;
    }
</style>

<main class="container">
    <section class="page-header">
        <div class="page-icon"><i class="fa-solid fa-diagram-project"></i></div>
        <div>
            <h1>Simulasi Jaringan</h1>
            <p>Latihan simulasi jaringan menggunakan Cisco Packet Tracer.</p>
        </div>
    </section>

    <section class="simulasi-wrapper">
        <div class="simulasi-diagram">
            <div class="cpt-stage">
                <svg class="cpt-cables-svg" viewBox="0 0 360 265" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <g class="cable-base">
                        <path d="M 180 56 L 180 116"/>
                        <path d="M 164 148 L 61 206"/>
                        <path d="M 180 148 L 180 206"/>
                        <path d="M 196 148 L 299 206"/>
                    </g>

                    <g class="cable-flow-down">
                        <path d="M 180 56 L 180 116"/>
                        <path d="M 164 148 L 61 206"/>
                        <path d="M 180 148 L 180 206"/>
                        <path d="M 196 148 L 299 206"/>
                    </g>

                    <g class="cable-flow-up">
                        <path d="M 180 56 L 180 116"/>
                        <path d="M 164 148 L 61 206"/>
                        <path d="M 196 148 L 299 206"/>
                    </g>

                    <circle cx="180" cy="65" r="3.2" class="link-dot"/>
                    <circle cx="180" cy="107" r="3.2" class="link-dot"/>
                    <circle cx="155" cy="153" r="3.2" class="link-dot"/>
                    <circle cx="180" cy="156" r="3.2" class="link-dot"/>
                    <circle cx="205" cy="153" r="3.2" class="link-dot"/>
                    <circle cx="71" cy="200" r="3.2" class="link-dot"/>
                    <circle cx="180" cy="197" r="3.2" class="link-dot"/>
                    <circle cx="289" cy="200" r="3.2" class="link-dot"/>
                </svg>

                <div class="cpt-node node-router">
                    <div class="sim-device">
                        <span class="device-led"></span>
                        <i class="fa-solid fa-wifi"></i>
                        <span>Router</span>
                    </div>
                </div>

                <div class="cpt-node node-switch delay-1">
                    <div class="sim-device">
                        <span class="device-led"></span>
                        <i class="fa-solid fa-network-wired"></i>
                        <span>Switch</span>
                    </div>
                </div>

                <div class="cpt-node node-pc1 delay-1">
                    <div class="sim-device">
                        <span class="device-led"></span>
                        <i class="fa-solid fa-desktop"></i>
                        <span>PC 1</span>
                    </div>
                </div>

                <div class="cpt-node node-pc2 delay-2">
                    <div class="sim-device">
                        <span class="device-led"></span>
                        <i class="fa-solid fa-desktop"></i>
                        <span>PC 2</span>
                    </div>
                </div>

                <div class="cpt-node node-pc3 delay-3">
                    <div class="sim-device">
                        <span class="device-led"></span>
                        <i class="fa-solid fa-desktop"></i>
                        <span>PC 3</span>
                    </div>
                </div>
            </div>

            <div class="sim-caption-wrap">
                <span class="sim-live-dot"></span>
                <p class="sim-caption">Cisco Packet Tracer &bull; Realtime Simulation</p>
            </div>
        </div>

        <div class="simulasi-info">
            <h2>Contoh Simulasi:</h2>
            <ul>
                <li>Hubungkan 2 PC dengan switch</li>
                <li>Atur IP address</li>
                <li>Uji koneksi dengan ping</li>
            </ul>
            <button type="button" id="btnTogglePanduan" class="btn-primary">
                Lihat Panduan
            </button>

            <div id="panduanBox" class="panduan-box">
                <strong>Langkah Uji Koneksi Packet Tracer:</strong>
                <p>1. Set IP PC1: <code>192.168.10.2</code> (Subnet: <code>255.255.255.0</code>)</p>
                <p>2. Set IP PC2: <code>192.168.10.3</code> (Subnet: <code>255.255.255.0</code>)</p>
                <p>3. Buka Command Prompt di PC1 lalu ketik: <code>ping 192.168.10.3</code> (Hasil: <em>Reply from...</em>)</p>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'simulasi.php';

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

    const btnPanduan = document.getElementById('btnTogglePanduan');
    const boxPanduan = document.getElementById('panduanBox');

    if (btnPanduan && boxPanduan) {
        btnPanduan.addEventListener('click', function () {
            const isOpen = boxPanduan.classList.toggle('is-open');
            btnPanduan.textContent = isOpen ? 'Tutup Panduan' : 'Lihat Panduan';
        });
    }
});

window.addEventListener('pageshow', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'simulasi.php';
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