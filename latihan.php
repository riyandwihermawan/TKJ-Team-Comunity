<?php
require_once 'config/koneksi.php';

$is_logged_in = isset($_SESSION['username']);

if (isset($_GET['hapus']) && $is_logged_in) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM latihan WHERE id = $id");
    header("Location: latihan.php");
    exit;
}

if (isset($_POST['tambah_soal']) && $is_logged_in) {
    $tipe_soal  = ($_POST['tipe_soal'] === 'pilihan_ganda') ? 'pilihan_ganda' : 'essai';
    $pertanyaan = mysqli_real_escape_string($conn, trim($_POST['pertanyaan']));

    if ($tipe_soal === 'pilihan_ganda') {
        $opsi_a  = mysqli_real_escape_string($conn, trim($_POST['opsi_a']));
        $opsi_b  = mysqli_real_escape_string($conn, trim($_POST['opsi_b']));
        $opsi_c  = mysqli_real_escape_string($conn, trim($_POST['opsi_c']));
        $opsi_d  = mysqli_real_escape_string($conn, trim($_POST['opsi_d']));
        $jawaban = mysqli_real_escape_string($conn, strtoupper(trim($_POST['jawaban_pg'])));

        $query = "INSERT INTO latihan (tipe_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban) 
                  VALUES ('$tipe_soal', '$pertanyaan', '$opsi_a', '$opsi_b', '$opsi_c', '$opsi_d', '$jawaban')";
    } else {
        $jawaban = mysqli_real_escape_string($conn, trim($_POST['jawaban_essai']));

        $query = "INSERT INTO latihan (tipe_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban) 
                  VALUES ('$tipe_soal', '$pertanyaan', NULL, NULL, NULL, NULL, '$jawaban')";
    }

    mysqli_query($conn, $query);
    header("Location: latihan.php");
    exit;
}

include 'includes/header.php';
$soal = mysqli_query($conn, "SELECT * FROM latihan ORDER BY id ASC");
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

    .nav-text-wrap {
        position: relative;
        display: inline-block;
        line-height: 1.25;
        padding-bottom: 2px;
    }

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

    /* Header Halaman Ukuran Proporsional */
    main.container .page-header {
        margin: 24px 0 20px;
        gap: 15px;
    }

    main.container .page-icon {
        font-size: 2.25rem;
    }

    main.container .page-header h1 {
        font-size: 1.45rem;
    }

    main.container .page-header p {
        font-size: 0.88rem;
        margin-top: 2px;
    }

    /* Form Admin - Lebar dibatasi & rata tengah */
    #formTambahSoal {
        max-width: 720px;
        margin-left: auto;
        margin-right: auto;
    }

    .admin-select,
    .admin-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.88rem;
        font-family: inherit;
        background: #ffffff;
        outline: none;
    }

    .admin-select:focus,
    .admin-input:focus {
        border-color: #2563eb;
    }

    .opsi-grid-admin {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 9px;
    }

    /* Lembar Pengerjaan Kuis - Lebih Pendek & Rata Tengah */
    #formLatihanKuis {
        max-width: 720px;
        width: 100%;
        margin: 0 auto 44px;
    }

    .soal-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
        width: 100%;
    }

    .soal-item {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 10px;
        transition: border-color 0.2s ease, background-color 0.2s ease;
        width: 100%;
    }

    .soal-text {
        font-size: 0.91rem;
        line-height: 1.45;
    }

    .soal-item.belum-diisi {
        border: 1px solid #ef4444 !important;
        background-color: #fffafa;
    }

    /* Opsi Pilihan Ganda Siswa - Grid 2 Kolom Rapi */
    .pg-options-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .pg-option-label {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        cursor: pointer;
        font-size: 0.87rem;
        line-height: 1.4;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .pg-option-label:hover {
        border-color: #93c5fd;
        background: #f8fafc;
    }

    .pg-option-label input[type="radio"] {
        accent-color: #2563eb;
        width: 15px;
        height: 15px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .pg-option-huruf {
        font-weight: 600;
        color: #334155;
        min-width: 18px;
    }

    /* Input Esai Siswa */
    .input-jawaban-siswa {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.87rem;
        font-family: inherit;
        outline: none;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .input-jawaban-siswa:focus {
        border-color: #2563eb;
    }

    .input-jawaban-siswa:disabled {
        background-color: #f8fafc;
        color: #334155;
        cursor: not-allowed;
    }

    /* Kotak Hasil Per Soal */
    .hasil-per-soal {
        display: none;
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 0.86rem;
        line-height: 1.45;
        border-left: 3.5px solid transparent;
    }

    .hasil-per-soal.benar {
        background-color: #ecfdf5;
        border-left-color: #10b981;
        color: #065f46;
    }

    .hasil-per-soal.salah {
        background-color: #fef2f2;
        border-left-color: #ef4444;
        color: #991b1b;
    }

    .status-label {
        font-weight: 600;
        margin-bottom: 2px;
    }

    .kunci-label {
        color: #1e293b;
    }

    /* Area Tombol Kirim Clear Tanpa Kolom Abu-Abu */
    .quiz-footer-bar {
        margin-top: 6px;
        padding: 0;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        width: 100%;
    }

    .quiz-footer-info {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
    }

    .quiz-footer-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        margin-left: auto;
    }

    .quiz-footer-actions .btn-primary {
        padding: 9px 20px;
        font-size: 0.88rem;
        white-space: nowrap;
        width: auto !important;
        margin: 0;
    }

    .quiz-footer-actions .btn-reset-kuis {
        white-space: nowrap;
        width: auto !important;
        margin: 0;
    }

    .peringatan-kosong {
        color: #dc2626;
        font-size: 0.86rem;
        font-weight: 500;
        display: none;
        line-height: 1.4;
    }

    .ringkasan-skor {
        display: none;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .skor-badge {
        background: #2563eb;
        color: #ffffff;
        padding: 6px 13px;
        border-radius: 7px;
        font-weight: 600;
        font-size: 0.88rem;
        white-space: nowrap;
    }

    .skor-keterangan {
        font-size: 0.86rem;
        color: #475569;
        line-height: 1.4;
    }

    .btn-reset-kuis {
        background: #ffffff;
        border: 1px solid #94a3b8;
        color: #475569;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 0.86rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-reset-kuis:hover {
        border-color: #334155;
        color: #0f172a;
    }

    @media (max-width: 600px) {
        .pg-options-list {
            grid-template-columns: 1fr;
        }
        .quiz-footer-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .quiz-footer-actions {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>

<main class="container">
    <section class="page-header" style="justify-content: space-between; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="page-icon"><i class="fa-solid fa-list-check"></i></div>
            <div>
                <h1>Latihan Soal</h1>
                <p>Kerjakan semua soal pilihan ganda dan esai, lalu klik Kirim untuk melihat nilai dan kunci jawaban.</p>
            </div>
        </div>

        <?php if ($is_logged_in): ?>
            <button type="button" class="btn-primary btn-sm" onclick="toggleFormSoal()">
                + Tambah Soal Baru
            </button>
        <?php endif; ?>
    </section>

    <?php if ($is_logged_in): ?>
        <section id="formTambahSoal" class="card-box" style="display: none; margin-bottom: 20px; padding: 20px; background: var(--blue-soft);">
            <h3 style="margin-bottom: 12px; font-size: 1rem;">Tambah Soal Latihan Baru</h3>
            <form method="POST" class="admin-form">
                <div>
                    <label style="display:block; font-size:0.86rem; font-weight:600; margin-bottom:5px;">Tipe Soal</label>
                    <select name="tipe_soal" id="selectTipeSoal" class="admin-select" onchange="ubahTipeFormAdmin()">
                        <option value="pilihan_ganda">Pilihan Ganda (A, B, C, D)</option>
                        <option value="essai">Esai / Isian Singkat</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:0.86rem; font-weight:600; margin-bottom:5px;">Pertanyaan</label>
                    <textarea name="pertanyaan" rows="2" placeholder="Tuliskan pertanyaan soal..." required></textarea>
                </div>

                <!-- Area khusus Pilihan Ganda -->
                <div id="areaFormPG" style="display: flex; flex-direction: column; gap: 10px;">
                    <div class="opsi-grid-admin">
                        <input type="text" name="opsi_a" id="inputOpsiA" class="admin-input" placeholder="Pilihan A..." required>
                        <input type="text" name="opsi_b" id="inputOpsiB" class="admin-input" placeholder="Pilihan B..." required>
                        <input type="text" name="opsi_c" id="inputOpsiC" class="admin-input" placeholder="Pilihan C..." required>
                        <input type="text" name="opsi_d" id="inputOpsiD" class="admin-input" placeholder="Pilihan D..." required>
                    </div>
                    <div>
                        <label style="display:block; font-size:0.86rem; font-weight:600; margin-bottom:5px;">Kunci Jawaban Benar</label>
                        <select name="jawaban_pg" id="selectJawabanPG" class="admin-select">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                </div>

                <!-- Area khusus Esai -->
                <div id="areaFormEssai" style="display: none;">
                    <label style="display:block; font-size:0.86rem; font-weight:600; margin-bottom:5px;">Kunci Jawaban Esai</label>
                    <textarea name="jawaban_essai" id="inputJawabanEssai" rows="3" placeholder="Tuliskan kunci jawaban esai..."></textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 4px;">
                    <button type="submit" name="tambah_soal" class="btn-primary btn-sm">Simpan Soal</button>
                    <button type="button" class="btn-danger-outline btn-sm" onclick="toggleFormSoal()">Batal</button>
                </div>
            </form>
        </section>
    <?php endif; ?>

    <?php if ($soal instanceof mysqli_result && mysqli_num_rows($soal) > 0): ?>
        <form id="formLatihanKuis" onsubmit="kirimSemuaJawaban(event)">
            <section class="soal-list">
                <?php $no = 1; while ($row = mysqli_fetch_assoc($soal)): ?>
                    <?php
                        $id_soal = (int)$row['id'];
                        $tipe    = isset($row['tipe_soal']) && $row['tipe_soal'] === 'pilihan_ganda' ? 'pilihan_ganda' : 'essai';
                        
                        $kunci_huruf   = strtoupper(trim($row['jawaban']));
                        $kunci_lengkap = $row['jawaban'];
                        if ($tipe === 'pilihan_ganda') {
                            $map_opsi = [
                                'A' => $row['opsi_a'] ?? '',
                                'B' => $row['opsi_b'] ?? '',
                                'C' => $row['opsi_c'] ?? '',
                                'D' => $row['opsi_d'] ?? ''
                            ];
                            if (isset($map_opsi[$kunci_huruf]) && $map_opsi[$kunci_huruf] !== '') {
                                $kunci_lengkap = $kunci_huruf . '. ' . $map_opsi[$kunci_huruf];
                            }
                        }
                    ?>
                    <div class="soal-item" data-soal-id="<?= $id_soal ?>" data-tipe="<?= $tipe ?>">
                        <div class="soal-row">
                            <span class="soal-text"><?= $no++ ?>. <?= htmlspecialchars($row['pertanyaan']) ?></span>
                            
                            <?php if ($is_logged_in): ?>
                                <div class="soal-actions">
                                    <a href="latihan.php?hapus=<?= $id_soal ?>" 
                                       class="btn-danger-outline btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus soal ini?')">
                                        Hapus
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($tipe === 'pilihan_ganda'): ?>
                            <div class="pg-options-list">
                                <?php
                                    $opsi_list = [
                                        'A' => $row['opsi_a'] ?? '',
                                        'B' => $row['opsi_b'] ?? '',
                                        'C' => $row['opsi_c'] ?? '',
                                        'D' => $row['opsi_d'] ?? ''
                                    ];
                                    foreach ($opsi_list as $huruf => $teks_opsi):
                                ?>
                                    <label class="pg-option-label">
                                        <input type="radio" 
                                               name="jawaban_pg_<?= $id_soal ?>" 
                                               value="<?= $huruf ?>"
                                               onchange="hapusTandaKosong(this)">
                                        <span class="pg-option-huruf"><?= $huruf ?>.</span>
                                        <span><?= htmlspecialchars($teks_opsi) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div>
                                <input type="text" 
                                       class="input-jawaban-siswa" 
                                       placeholder="Tulis jawaban esai di sini..."
                                       oninput="hapusTandaKosong(this)">
                            </div>
                        <?php endif; ?>

                        <!-- Kunci jawaban tersimpan tersembunyi sampai tombol Kirim ditekan -->
                        <div class="hasil-per-soal" 
                             data-kunci-kode="<?= htmlspecialchars($row['jawaban'], ENT_QUOTES, 'UTF-8') ?>"
                             data-kunci-tampil="<?= htmlspecialchars($kunci_lengkap, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>
                <?php endwhile; ?>
            </section>

            <!-- Tombol Kirim Clear Tanpa Kolom Abu-Abu -->
            <div class="quiz-footer-bar">
                <div class="quiz-footer-info">
                    <span id="pesanPeringatan" class="peringatan-kosong">
                        Harap lengkapi semua jawaban sebelum mengirim.
                    </span>
                    <div id="ringkasanSkor" class="ringkasan-skor">
                        <span id="teksSkor" class="skor-badge"></span>
                        <span class="skor-keterangan">
                            Kunci jawaban setiap soal sudah ditampilkan di atas.
                        </span>
                    </div>
                </div>

                <div class="quiz-footer-actions">
                    <button type="submit" id="btnKirimSemua" class="btn-primary">
                        Kirim
                    </button>
                    <button type="button" id="btnUlangiSemua" class="btn-reset-kuis" style="display: none;" onclick="ulangiLatihan()">
                        Kerjakan Ulang
                    </button>
                </div>
            </div>
        </form>
    <?php else: ?>
        <p style="text-align: center; color: var(--muted); padding: 20px;">Belum ada soal latihan tersimpan.</p>
    <?php endif; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'latihan.php';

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
    const currentPage = window.location.pathname.split('/').pop() || 'latihan.php';
    navLinks.forEach(function (link) {
        const href = (link.getAttribute('href') || '').split('?')[0].split('/').pop();
        link.classList.remove('active', 'is-current');
        if (href === currentPage) {
            link.classList.add('is-current');
        }
    });
});

function ubahTipeFormAdmin() {
    const tipe = document.getElementById('selectTipeSoal').value;
    const areaPG = document.getElementById('areaFormPG');
    const areaEssai = document.getElementById('areaFormEssai');

    const opsiInputs = [
        document.getElementById('inputOpsiA'),
        document.getElementById('inputOpsiB'),
        document.getElementById('inputOpsiC'),
        document.getElementById('inputOpsiD')
    ];
    const inputEssai = document.getElementById('inputJawabanEssai');

    if (tipe === 'pilihan_ganda') {
        areaPG.style.display = 'flex';
        areaEssai.style.display = 'none';
        opsiInputs.forEach(el => el.required = true);
        inputEssai.required = false;
    } else {
        areaPG.style.display = 'none';
        areaEssai.style.display = 'block';
        opsiInputs.forEach(el => el.required = false);
        inputEssai.required = true;
    }
}

function hapusTandaKosong(el) {
    const card = el.closest('.soal-item');
    if (card) {
        card.classList.remove('belum-diisi');
    }
}

function normalisasiTeks(teks) {
    return teks.toLowerCase().trim().replace(/\s+/g, ' ');
}

function kirimSemuaJawaban(event) {
    event.preventDefault();

    const semuaItem = document.querySelectorAll('.soal-item');
    const peringatanEl = document.getElementById('pesanPeringatan');
    let itemPertamaKosong = null;

    semuaItem.forEach(function (item) {
        const tipe = item.getAttribute('data-tipe');
        let terisi = false;

        if (tipe === 'pilihan_ganda') {
            const radioTerpilih = item.querySelector('input[type="radio"]:checked');
            terisi = Boolean(radioTerpilih);
        } else {
            const inputTeks = item.querySelector('.input-jawaban-siswa');
            terisi = Boolean(inputTeks && inputTeks.value.trim());
        }

        if (!terisi) {
            item.classList.add('belum-diisi');
            if (!itemPertamaKosong) {
                itemPertamaKosong = item;
            }
        } else {
            item.classList.remove('belum-diisi');
        }
    });

    if (itemPertamaKosong) {
        peringatanEl.style.display = 'inline-block';
        itemPertamaKosong.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const inputFokus = itemPertamaKosong.querySelector('input');
        if (inputFokus) inputFokus.focus();
        return;
    }

    peringatanEl.style.display = 'none';

    let jumlahBenar = 0;
    const totalSoal = semuaItem.length;

    semuaItem.forEach(function (item) {
        const tipe = item.getAttribute('data-tipe');
        const hasilBox = item.querySelector('.hasil-per-soal');
        const kunciKode = hasilBox.getAttribute('data-kunci-kode') || '';
        const kunciTampil = hasilBox.getAttribute('data-kunci-tampil') || '';

        let isBenar = false;

        if (tipe === 'pilihan_ganda') {
            const radioTerpilih = item.querySelector('input[type="radio"]:checked');
            const jawabanUser = radioTerpilih ? radioTerpilih.value : '';
            isBenar = normalisasiTeks(jawabanUser) === normalisasiTeks(kunciKode);

            item.querySelectorAll('input[type="radio"]').forEach(r => r.disabled = true);
        } else {
            const inputTeks = item.querySelector('.input-jawaban-siswa');
            const jawabanUser = inputTeks ? inputTeks.value : '';
            isBenar = normalisasiTeks(jawabanUser) === normalisasiTeks(kunciKode);

            if (inputTeks) inputTeks.disabled = true;
        }

        if (isBenar) {
            jumlahBenar++;
        }

        hasilBox.classList.remove('benar', 'salah');
        hasilBox.innerHTML = '';

        const statusDiv = document.createElement('div');
        statusDiv.className = 'status-label';
        if (isBenar) {
            hasilBox.classList.add('benar');
            statusDiv.textContent = '✓ Jawaban Benar';
        } else {
            hasilBox.classList.add('salah');
            statusDiv.textContent = '✕ Jawaban Kurang Tepat';
        }

        const kunciDiv = document.createElement('div');
        kunciDiv.className = 'kunci-label';
        const strongLabel = document.createElement('strong');
        strongLabel.textContent = 'Kunci Jawaban: ';
        kunciDiv.appendChild(strongLabel);
        kunciDiv.appendChild(document.createTextNode(kunciTampil));

        hasilBox.appendChild(statusDiv);
        hasilBox.appendChild(kunciDiv);
        hasilBox.style.display = 'block';
    });

    const nilaiAkhir = Math.round((jumlahBenar / totalSoal) * 100);
    document.getElementById('teksSkor').textContent = `Nilai: ${nilaiAkhir} (${jumlahBenar}/${totalSoal} Benar)`;
    document.getElementById('ringkasanSkor').style.display = 'flex';

    document.getElementById('btnKirimSemua').style.display = 'none';
    document.getElementById('btnUlangiSemua').style.display = 'inline-block';
}

function ulangiLatihan() {
    const semuaItem = document.querySelectorAll('.soal-item');
    semuaItem.forEach(function (item) {
        const tipe = item.getAttribute('data-tipe');
        const hasilBox = item.querySelector('.hasil-per-soal');

        item.classList.remove('belum-diisi');

        if (tipe === 'pilihan_ganda') {
            item.querySelectorAll('input[type="radio"]').forEach(function (radio) {
                radio.checked = false;
                radio.disabled = false;
            });
        } else {
            const inputTeks = item.querySelector('.input-jawaban-siswa');
            if (inputTeks) {
                inputTeks.value = '';
                inputTeks.disabled = false;
            }
        }

        hasilBox.style.display = 'none';
        hasilBox.innerHTML = '';
    });

    document.getElementById('ringkasanSkor').style.display = 'none';
    document.getElementById('pesanPeringatan').style.display = 'none';
    document.getElementById('btnUlangiSemua').style.display = 'none';
    document.getElementById('btnKirimSemua').style.display = 'inline-block';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function toggleFormSoal() {
    const form = document.getElementById('formTambahSoal');
    if (form) {
        form.style.display = (form.style.display === 'none') ? 'block' : 'none';
    }
}
</script>
<?php include 'includes/footer.php'; ?>