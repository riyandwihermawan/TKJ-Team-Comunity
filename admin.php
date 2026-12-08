<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id']) && !isset($_SESSION['username']) && !isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Otomatis siapkan tabel & kolom database
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pengaturan (
    id INT PRIMARY KEY,
    bg_dashboard VARCHAR(255) DEFAULT NULL
)");
mysqli_query($conn, "INSERT IGNORE INTO pengaturan (id, bg_dashboard) VALUES (1, NULL)");

// Kolom baru untuk gambar ikon materi
$cek_kolom_ikon_mat = mysqli_query($conn, "SHOW COLUMNS FROM materi LIKE 'gambar_ikon'");
if ($cek_kolom_ikon_mat && mysqli_num_rows($cek_kolom_ikon_mat) == 0) {
    mysqli_query($conn, "ALTER TABLE materi ADD COLUMN gambar_ikon VARCHAR(255) DEFAULT NULL");
}

$cek_kolom_tut = mysqli_query($conn, "SHOW COLUMNS FROM tutorial LIKE 'video_mp4'");
if ($cek_kolom_tut && mysqli_num_rows($cek_kolom_tut) == 0) {
    mysqli_query($conn, "ALTER TABLE tutorial ADD COLUMN video_mp4 VARCHAR(255) DEFAULT NULL");
}

// Kolom baru untuk gambar ikon tutorial
$cek_kolom_ikon = mysqli_query($conn, "SHOW COLUMNS FROM tutorial LIKE 'gambar_ikon'");
if ($cek_kolom_ikon && mysqli_num_rows($cek_kolom_ikon) == 0) {
    mysqli_query($conn, "ALTER TABLE tutorial ADD COLUMN gambar_ikon VARCHAR(255) DEFAULT NULL");
}

// Deteksi otomatis nama tabel soal
$tabel_soal = 'latihan_soal';
$cek_tabel = mysqli_query($conn, "SHOW TABLES LIKE 'soal'");
if ($cek_tabel && mysqli_num_rows($cek_tabel) > 0) {
    $tabel_soal = 'soal';
}

$pesan = '';

// ==========================================
// 1. PENGATURAN WALLPAPER DASHBOARD
// ==========================================
if (isset($_POST['simpan_bg'])) {
    if (!empty($_FILES['foto_bg']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto_bg']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            if (!is_dir('assets/uploads')) {
                mkdir('assets/uploads', 0777, true);
            }

            $q_old = mysqli_query($conn, "SELECT bg_dashboard FROM pengaturan WHERE id = 1");
            $old = ($q_old instanceof mysqli_result) ? mysqli_fetch_assoc($q_old) : null;
            if (!empty($old['bg_dashboard']) && file_exists('assets/uploads/' . $old['bg_dashboard'])) {
                unlink('assets/uploads/' . $old['bg_dashboard']);
            }

            $nama_file = 'bg_dashboard_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto_bg']['tmp_name'], 'assets/uploads/' . $nama_file)) {
                mysqli_query($conn, "UPDATE pengaturan SET bg_dashboard = '$nama_file' WHERE id = 1");
                $pesan = '<div class="alert-success">Wallpaper dashboard berhasil diperbarui!</div>';
            } else {
                $pesan = '<div class="alert-error">Gagal mengunggah gambar.</div>';
            }
        } else {
            $pesan = '<div class="alert-error">Format file harus JPG, JPEG, PNG, atau WEBP.</div>';
        }
    }
}

if (isset($_POST['hapus_bg'])) {
    $q_old = mysqli_query($conn, "SELECT bg_dashboard FROM pengaturan WHERE id = 1");
    $old = ($q_old instanceof mysqli_result) ? mysqli_fetch_assoc($q_old) : null;
    if (!empty($old['bg_dashboard']) && file_exists('assets/uploads/' . $old['bg_dashboard'])) {
        unlink('assets/uploads/' . $old['bg_dashboard']);
    }
    mysqli_query($conn, "UPDATE pengaturan SET bg_dashboard = NULL WHERE id = 1");
    $pesan = '<div class="alert-success">Wallpaper dashboard dikembalikan ke tampilan default.</div>';
}

// ==========================================
// 2. KELOLA MATERI TKJ (+ UPLOAD IKON GAMBAR)
// ==========================================
if (isset($_POST['tambah_materi'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $ikon = mysqli_real_escape_string($conn, $_POST['ikon']);
    $ringkasan = mysqli_real_escape_string($conn, $_POST['ringkasan']);
    $sub_materi = mysqli_real_escape_string($conn, $_POST['sub_materi']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi_lengkap']);
    $nama_ikon_mat = '';

    if (!empty($_FILES['gambar_ikon_mat']['name'])) {
        $ext_img = strtolower(pathinfo($_FILES['gambar_ikon_mat']['name'], PATHINFO_EXTENSION));
        $allowed_img = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        if (in_array($ext_img, $allowed_img)) {
            if (!is_dir('assets/uploads')) {
                mkdir('assets/uploads', 0777, true);
            }
            $nama_ikon_mat = 'ikon_mat_' . time() . '.' . $ext_img;
            move_uploaded_file($_FILES['gambar_ikon_mat']['tmp_name'], 'assets/uploads/' . $nama_ikon_mat);
        }
    }

    $val_ikon_mat = !empty($nama_ikon_mat) ? "'$nama_ikon_mat'" : "NULL";
    mysqli_query($conn, "INSERT INTO materi (judul, ikon, gambar_ikon, ringkasan, sub_materi, isi_lengkap) VALUES ('$judul', '$ikon', $val_ikon_mat, '$ringkasan', '$sub_materi', '$isi')");
    $pesan = '<div class="alert-success">Materi baru berhasil ditambahkan!</div>';
}

if (isset($_POST['upload_ikon_mat'])) {
    $id_mat = (int)$_POST['id_materi'];

    if (!empty($_FILES['file_ikon_mat']['name'])) {
        $ext_img = strtolower(pathinfo($_FILES['file_ikon_mat']['name'], PATHINFO_EXTENSION));
        $allowed_img = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if (in_array($ext_img, $allowed_img)) {
            if (!is_dir('assets/uploads')) {
                mkdir('assets/uploads', 0777, true);
            }

            $q_old_im = mysqli_query($conn, "SELECT gambar_ikon FROM materi WHERE id = $id_mat");
            $old_im = ($q_old_im instanceof mysqli_result) ? mysqli_fetch_assoc($q_old_im) : null;
            if (!empty($old_im['gambar_ikon']) && file_exists('assets/uploads/' . $old_im['gambar_ikon'])) {
                unlink('assets/uploads/' . $old_im['gambar_ikon']);
            }

            $nama_ikon_baru = 'ikon_mat_' . $id_mat . '_' . time() . '.' . $ext_img;
            if (move_uploaded_file($_FILES['file_ikon_mat']['tmp_name'], 'assets/uploads/' . $nama_ikon_baru)) {
                mysqli_query($conn, "UPDATE materi SET gambar_ikon = '$nama_ikon_baru' WHERE id = $id_mat");
                $pesan = '<div class="alert-success">Gambar ikon materi berhasil diperbarui!</div>';
            } else {
                $pesan = '<div class="alert-error">Gagal mengunggah gambar ikon materi.</div>';
            }
        } else {
            $pesan = '<div class="alert-error">Format ikon gambar harus PNG, JPG, JPEG, WEBP, atau SVG.</div>';
        }
    }
}

if (isset($_GET['hapus_ikon_mat'])) {
    $id_mat = (int)$_GET['hapus_ikon_mat'];
    $q_im = mysqli_query($conn, "SELECT gambar_ikon FROM materi WHERE id = $id_mat");
    $im_old = ($q_im instanceof mysqli_result) ? mysqli_fetch_assoc($q_im) : null;
    if (!empty($im_old['gambar_ikon']) && file_exists('assets/uploads/' . $im_old['gambar_ikon'])) {
        unlink('assets/uploads/' . $im_old['gambar_ikon']);
    }
    mysqli_query($conn, "UPDATE materi SET gambar_ikon = NULL WHERE id = $id_mat");
    header("Location: admin.php");
    exit;
}

if (isset($_GET['hapus_materi'])) {
    $id = (int)$_GET['hapus_materi'];
    $q_im = mysqli_query($conn, "SELECT gambar_ikon FROM materi WHERE id = $id");
    $im_old = ($q_im instanceof mysqli_result) ? mysqli_fetch_assoc($q_im) : null;
    if (!empty($im_old['gambar_ikon']) && file_exists('assets/uploads/' . $im_old['gambar_ikon'])) {
        unlink('assets/uploads/' . $im_old['gambar_ikon']);
    }
    mysqli_query($conn, "DELETE FROM materi WHERE id = $id");
    header("Location: admin.php");
    exit;
}

// ==========================================
// 3. KELOLA TUTORIAL PRAKTIK (+ IKON GAMBAR & VIDEO MP4)
// ==========================================
if (isset($_POST['tambah_tutorial'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul_tut']);
    $ikon = mysqli_real_escape_string($conn, $_POST['ikon_tut']);
    $ringkasan = mysqli_real_escape_string($conn, $_POST['ringkasan_tut']);
    $langkah = mysqli_real_escape_string($conn, $_POST['langkah']);
    $nama_vid_tut = '';
    $nama_ikon_tut = '';

    if (!empty($_FILES['gambar_ikon_tut']['name'])) {
        $ext_img = strtolower(pathinfo($_FILES['gambar_ikon_tut']['name'], PATHINFO_EXTENSION));
        $allowed_img = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        if (in_array($ext_img, $allowed_img)) {
            if (!is_dir('assets/uploads')) {
                mkdir('assets/uploads', 0777, true);
            }
            $nama_ikon_tut = 'ikon_tut_' . time() . '.' . $ext_img;
            move_uploaded_file($_FILES['gambar_ikon_tut']['tmp_name'], 'assets/uploads/' . $nama_ikon_tut);
        }
    }

    if (!empty($_FILES['video_tut']['name'])) {
        $ext = strtolower(pathinfo($_FILES['video_tut']['name'], PATHINFO_EXTENSION));
        if ($ext === 'mp4') {
            if (!is_dir('assets/videos')) {
                mkdir('assets/videos', 0777, true);
            }
            $nama_vid_tut = 'tut_' . time() . '.mp4';
            move_uploaded_file($_FILES['video_tut']['tmp_name'], 'assets/videos/' . $nama_vid_tut);
        }
    }

    $val_vid = !empty($nama_vid_tut) ? "'$nama_vid_tut'" : "NULL";
    $val_ikon = !empty($nama_ikon_tut) ? "'$nama_ikon_tut'" : "NULL";
    mysqli_query($conn, "INSERT INTO tutorial (judul, ikon, gambar_ikon, ringkasan, langkah, video_mp4) VALUES ('$judul', '$ikon', $val_ikon, '$ringkasan', '$langkah', $val_vid)");
    $pesan = '<div class="alert-success">Tutorial praktik berhasil ditambahkan!</div>';
}

if (isset($_POST['upload_ikon_tut'])) {
    $id_tut = (int)$_POST['id_tutorial'];

    if (!empty($_FILES['file_ikon_tut']['name'])) {
        $ext_img = strtolower(pathinfo($_FILES['file_ikon_tut']['name'], PATHINFO_EXTENSION));
        $allowed_img = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if (in_array($ext_img, $allowed_img)) {
            if (!is_dir('assets/uploads')) {
                mkdir('assets/uploads', 0777, true);
            }

            $q_old_i = mysqli_query($conn, "SELECT gambar_ikon FROM tutorial WHERE id = $id_tut");
            $old_i = ($q_old_i instanceof mysqli_result) ? mysqli_fetch_assoc($q_old_i) : null;
            if (!empty($old_i['gambar_ikon']) && file_exists('assets/uploads/' . $old_i['gambar_ikon'])) {
                unlink('assets/uploads/' . $old_i['gambar_ikon']);
            }

            $nama_ikon_baru = 'ikon_tut_' . $id_tut . '_' . time() . '.' . $ext_img;
            if (move_uploaded_file($_FILES['file_ikon_tut']['tmp_name'], 'assets/uploads/' . $nama_ikon_baru)) {
                mysqli_query($conn, "UPDATE tutorial SET gambar_ikon = '$nama_ikon_baru' WHERE id = $id_tut");
                $pesan = '<div class="alert-success">Gambar ikon tutorial berhasil diperbarui!</div>';
            } else {
                $pesan = '<div class="alert-error">Gagal mengunggah gambar ikon.</div>';
            }
        } else {
            $pesan = '<div class="alert-error">Format ikon gambar harus PNG, JPG, JPEG, WEBP, atau SVG.</div>';
        }
    }
}

if (isset($_GET['hapus_ikon_tut'])) {
    $id_tut = (int)$_GET['hapus_ikon_tut'];
    $q_i = mysqli_query($conn, "SELECT gambar_ikon FROM tutorial WHERE id = $id_tut");
    $i_old = ($q_i instanceof mysqli_result) ? mysqli_fetch_assoc($q_i) : null;
    if (!empty($i_old['gambar_ikon']) && file_exists('assets/uploads/' . $i_old['gambar_ikon'])) {
        unlink('assets/uploads/' . $i_old['gambar_ikon']);
    }
    mysqli_query($conn, "UPDATE tutorial SET gambar_ikon = NULL WHERE id = $id_tut");
    header("Location: admin.php");
    exit;
}

if (isset($_POST['upload_video_tut'])) {
    $id_tut = (int)$_POST['id_tutorial'];

    if (!empty($_FILES['file_video_tut']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file_video_tut']['name'], PATHINFO_EXTENSION));
        if ($ext === 'mp4') {
            if (!is_dir('assets/videos')) {
                mkdir('assets/videos', 0777, true);
            }

            $q_old_v = mysqli_query($conn, "SELECT video_mp4 FROM tutorial WHERE id = $id_tut");
            $old_v = ($q_old_v instanceof mysqli_result) ? mysqli_fetch_assoc($q_old_v) : null;
            if (!empty($old_v['video_mp4']) && file_exists('assets/videos/' . $old_v['video_mp4'])) {
                unlink('assets/videos/' . $old_v['video_mp4']);
            }

            $nama_vid_baru = 'tut_' . $id_tut . '_' . time() . '.mp4';
            if (move_uploaded_file($_FILES['file_video_tut']['tmp_name'], 'assets/videos/' . $nama_vid_baru)) {
                mysqli_query($conn, "UPDATE tutorial SET video_mp4 = '$nama_vid_baru' WHERE id = $id_tut");
                $pesan = '<div class="alert-success">Video tutorial berhasil diunggah dan ditautkan!</div>';
            } else {
                $pesan = '<div class="alert-error">Gagal mengunggah video. Periksa batas ukuran upload di php.ini XAMPP.</div>';
            }
        } else {
            $pesan = '<div class="alert-error">Format video harus MP4 (.mp4).</div>';
        }
    }
}

if (isset($_GET['hapus_video_tut'])) {
    $id_tut = (int)$_GET['hapus_video_tut'];
    $q_v = mysqli_query($conn, "SELECT video_mp4 FROM tutorial WHERE id = $id_tut");
    $v_old = ($q_v instanceof mysqli_result) ? mysqli_fetch_assoc($q_v) : null;
    if (!empty($v_old['video_mp4']) && file_exists('assets/videos/' . $v_old['video_mp4'])) {
        unlink('assets/videos/' . $v_old['video_mp4']);
    }
    mysqli_query($conn, "UPDATE tutorial SET video_mp4 = NULL WHERE id = $id_tut");
    header("Location: admin.php");
    exit;
}

if (isset($_GET['hapus_tutorial'])) {
    $id = (int)$_GET['hapus_tutorial'];
    $q_v = mysqli_query($conn, "SELECT video_mp4, gambar_ikon FROM tutorial WHERE id = $id");
    $v_old = ($q_v instanceof mysqli_result) ? mysqli_fetch_assoc($q_v) : null;
    if (!empty($v_old['video_mp4']) && file_exists('assets/videos/' . $v_old['video_mp4'])) {
        unlink('assets/videos/' . $v_old['video_mp4']);
    }
    if (!empty($v_old['gambar_ikon']) && file_exists('assets/uploads/' . $v_old['gambar_ikon'])) {
        unlink('assets/uploads/' . $v_old['gambar_ikon']);
    }
    mysqli_query($conn, "DELETE FROM tutorial WHERE id = $id");
    header("Location: admin.php");
    exit;
}

// ==========================================
// 4. KELOLA LATIHAN SOAL
// ==========================================
if (isset($_POST['tambah_soal'])) {
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $jawaban = mysqli_real_escape_string($conn, $_POST['jawaban']);

    mysqli_query($conn, "INSERT INTO $tabel_soal (pertanyaan, jawaban) VALUES ('$pertanyaan', '$jawaban')");
    $pesan = '<div class="alert-success">Latihan soal baru berhasil ditambahkan!</div>';
}

if (isset($_GET['hapus_soal'])) {
    $id = (int)$_GET['hapus_soal'];
    mysqli_query($conn, "DELETE FROM $tabel_soal WHERE id = $id");
    header("Location: admin.php");
    exit;
}

// Ambil seluruh data
$q_set = mysqli_query($conn, "SELECT bg_dashboard FROM pengaturan WHERE id = 1");
$data_set = ($q_set instanceof mysqli_result) ? mysqli_fetch_assoc($q_set) : ['bg_dashboard' => null];

$list_materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");
$list_tutorial = mysqli_query($conn, "SELECT * FROM tutorial ORDER BY id ASC");
$list_soal = mysqli_query($conn, "SELECT * FROM $tabel_soal ORDER BY id DESC");

include 'includes/header.php';
?>

<style>
    header nav a, header nav a:hover, header nav a:focus, header nav a:active,
    .navbar a, .navbar a:hover, .navbar a:focus, .navbar a:active,
    .nav-links a, .nav-links a:hover, .nav-links a:focus, .nav-links a:active,
    nav ul li a, nav ul li a:hover, nav ul li a:focus, nav ul li a:active {
        position: relative; text-decoration: none !important; border-bottom: none !important; box-shadow: none !important;
    }
    header nav a::before, header nav a::after, .navbar a::before, .navbar a::after,
    .nav-links a::before, .nav-links a::after, nav ul li a::before, nav ul li a::after {
        content: none !important; display: none !important;
    }
    .nav-text-wrap { position: relative; display: inline-block; line-height: 1.25; padding-bottom: 2px; }
    .nav-text-wrap::after {
        content: "" !important; display: block !important; position: absolute !important;
        left: 0 !important; right: 0 !important; bottom: -3px !important; margin: 0 auto !important;
        width: 0% !important; height: 1.2px !important; border-radius: 1px !important;
        background-color: currentColor !important; opacity: 0 !important;
        transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease !important;
    }
    header nav a:hover .nav-text-wrap::after, header nav a.active .nav-text-wrap::after, header nav a.is-current .nav-text-wrap::after,
    .navbar a:hover .nav-text-wrap::after, .navbar a.active .nav-text-wrap::after, .navbar a.is-current .nav-text-wrap::after,
    .nav-links a:hover .nav-text-wrap::after, .nav-links a.active .nav-text-wrap::after, .nav-links a.is-current .nav-text-wrap::after,
    nav ul li a:hover .nav-text-wrap::after, nav ul li a.active .nav-text-wrap::after, nav ul li a.is-current .nav-text-wrap::after {
        width: 100% !important; opacity: 0.95 !important;
    }

    /* Perapihan tombol Ganti / Upload & Reset di dalam tabel Panel Admin */
    .table-action-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0;
    }
    .table-file-input {
        font-size: 0.8rem;
        max-width: 185px;
        margin: 0 !important;
        padding: 4px 6px !important;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
    }
    .btn-table-action {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        min-width: 84px !important;
        height: 32px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        letter-spacing: 0.01em !important;
        white-space: nowrap !important;
        border-radius: 7px !important;
        box-sizing: border-box !important;
        vertical-align: middle !important;
    }
    .btn-table-action i {
        font-size: 0.78rem !important;
        line-height: 1 !important;
        margin: 0 !important;
    }
    .btn-table-action span {
        display: inline-block;
        line-height: 1 !important;
        margin: 0 !important;
    }
    .btn-table-reset {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 32px !important;
        padding: 0 11px !important;
        margin: 0 !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        border-radius: 7px !important;
        box-sizing: border-box !important;
        vertical-align: middle !important;
    }
</style>

<main class="container">
    <section class="page-header">
        <div class="page-icon"><i class="fa-solid fa-user-shield"></i></div>
        <div>
            <h1>Panel Admin TKJ</h1>
            <p>Kelola wallpaper dashboard, video MP4 tutorial, materi pembelajaran, dan latihan soal.</p>
        </div>
    </section>

    <?= $pesan ?>

    <!-- BOX 1: PENGATURAN WALLPAPER DASHBOARD -->
    <div class="card-box" style="margin-bottom: 24px;">
        <h2 style="font-size: 1.15rem; margin-bottom: 12px;">
            <i class="fa-solid fa-image" style="color: var(--blue); margin-right: 8px;"></i>
            Pengaturan Wallpaper Dashboard
        </h2>

        <?php if (!empty($data_set['bg_dashboard']) && file_exists('assets/uploads/' . $data_set['bg_dashboard'])): ?>
            <div style="margin-bottom: 14px;">
                <p style="font-size: 0.85rem; color: var(--muted); margin-bottom: 8px;">Wallpaper Aktif Saat Ini:</p>
                <img src="assets/uploads/<?= htmlspecialchars($data_set['bg_dashboard']) ?>" alt="Preview Wallpaper" style="width: 100%; max-width: 360px; height: 140px; object-fit: cover; border-radius: 10px; border: 1.5px solid var(--border);">
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="file" name="foto_bg" accept=".jpg,.jpeg,.png,.webp" required>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" name="simpan_bg" class="btn-primary btn-sm">
                    <i class="fa-solid fa-upload"></i> Simpan Wallpaper
                </button>
                <?php if (!empty($data_set['bg_dashboard'])): ?>
                    <button type="submit" name="hapus_bg" formnovalidate class="btn-danger-outline btn-sm" onclick="return confirm('Hapus wallpaper dashboard?')">
                        <i class="fa-solid fa-trash"></i> Hapus Wallpaper
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- BOX 2: TAMBAH & DAFTAR MATERI (+ UPLOAD GAMBAR IKON) -->
    <div class="card-box" style="margin-bottom: 24px;">
        <h2 style="font-size: 1.15rem; margin-bottom: 12px;">
            <i class="fa-solid fa-book" style="color: var(--blue); margin-right: 8px;"></i>
            Kelola Materi TKJ
        </h2>
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="text" name="judul" placeholder="Judul Materi (contoh: Jaringan Dasar)" required>
            <input type="text" name="ikon" placeholder="Kode Ikon FontAwesome Cadangan (contoh: fa-network-wired)" value="fa-network-wired" required>
            <label style="display:block; font-size:0.83rem; color:var(--muted); margin-bottom:6px;">Upload Gambar Ikon Materi (Opsional - PNG/JPG/WEBP/SVG):</label>
            <input type="file" name="gambar_ikon_mat" accept=".jpg,.jpeg,.png,.webp,.svg">
            <input type="text" name="ringkasan" placeholder="Ringkasan singkat materi" required>
            <input type="text" name="sub_materi" placeholder="Sub Materi (pisahkan dengan tanda | contoh: Pengertian LAN|Topologi|IP Address)" required>
            <textarea name="isi_lengkap" rows="4" placeholder="Isi lengkap materi pembelajaran..." required></textarea>
            <button type="submit" name="tambah_materi" class="btn-primary btn-sm">Tambah Materi</button>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Ikon & Judul Materi</th>
                    <th>Ringkasan</th>
                    <th>Ubah Gambar Ikon</th>
                    <th style="width: 90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($list_materi instanceof mysqli_result): ?>
                    <?php while ($m = mysqli_fetch_assoc($list_materi)): ?>
                        <?php $has_img_ikon_mat = (!empty($m['gambar_ikon']) && file_exists('assets/uploads/' . $m['gambar_ikon'])); ?>
                        <tr>
                            <td style="vertical-align: middle;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: #ffffff; color: #0b5394; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; border: 1.5px solid #93c5fd; padding: 4px;">
                                        <?php if ($has_img_ikon_mat): ?>
                                            <img src="assets/uploads/<?= htmlspecialchars($m['gambar_ikon']) ?>" alt="Ikon Materi" style="width: 100%; height: 100%; object-fit: contain;">
                                        <?php else: ?>
                                            <i class="fa-solid <?= htmlspecialchars($m['ikon']) ?>"></i>
                                        <?php endif; ?>
                                    </div>
                                    <strong><?= htmlspecialchars($m['judul']) ?></strong>
                                </div>
                            </td>
                            <td style="vertical-align: middle;"><?= htmlspecialchars($m['ringkasan']) ?></td>
                            <td style="vertical-align: middle;">
                                <form method="POST" enctype="multipart/form-data" class="table-action-form">
                                    <input type="hidden" name="id_materi" value="<?= (int)$m['id'] ?>">
                                    <input type="file" name="file_ikon_mat" accept=".jpg,.jpeg,.png,.webp,.svg" required class="table-file-input">
                                    <button type="submit" name="upload_ikon_mat" class="btn-primary btn-sm btn-table-action">
                                        <i class="fa-solid fa-image"></i>
                                        <span><?= $has_img_ikon_mat ? 'Ganti' : 'Upload' ?></span>
                                    </button>
                                    <?php if ($has_img_ikon_mat): ?>
                                        <a href="admin.php?hapus_ikon_mat=<?= (int)$m['id'] ?>" class="btn-del btn-table-reset" onclick="return confirm('Hapus gambar ikon dan kembali ke ikon bawaan?')">Reset</a>
                                    <?php endif; ?>
                                </form>
                            </td>
                            <td style="vertical-align: middle;">
                                <a href="admin.php?hapus_materi=<?= (int)$m['id'] ?>" class="btn-del" onclick="return confirm('Hapus materi ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- BOX 3: TAMBAH & DAFTAR TUTORIAL (+ UPLOAD IKON GAMBAR & VIDEO PER BARIS) -->
    <div class="card-box" style="margin-bottom: 24px;">
        <h2 style="font-size: 1.15rem; margin-bottom: 12px;">
            <i class="fa-solid fa-wrench" style="color: var(--blue); margin-right: 8px;"></i>
            Kelola Tutorial Praktik
        </h2>
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="text" name="judul_tut" placeholder="Judul Tutorial (contoh: Crimping Kabel UTP)" required>
            <input type="text" name="ikon_tut" placeholder="Kode Ikon FontAwesome Cadangan (contoh: fa-ethernet)" value="fa-ethernet" required>
            <label style="display:block; font-size:0.83rem; color:var(--muted); margin-bottom:6px;">Upload Gambar Ikon Tutorial (Opsional - PNG/JPG/WEBP/SVG):</label>
            <input type="file" name="gambar_ikon_tut" accept=".jpg,.jpeg,.png,.webp,.svg">
            <input type="text" name="ringkasan_tut" placeholder="Ringkasan singkat tutorial" required>
            <label style="display:block; font-size:0.83rem; color:var(--muted); margin-bottom:6px;">Upload Video MP4 Tutorial (Opsional):</label>
            <input type="file" name="video_tut" accept=".mp4,video/mp4">
            <textarea name="langkah" rows="4" placeholder="Langkah-langkah praktik..." required></textarea>
            <button type="submit" name="tambah_tutorial" class="btn-primary btn-sm">Tambah Tutorial</button>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Ikon & Judul Tutorial</th>
                    <th>Ubah Gambar Ikon</th>
                    <th>Upload / Ganti Video MP4</th>
                    <th style="width: 90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($list_tutorial instanceof mysqli_result): ?>
                    <?php while ($t = mysqli_fetch_assoc($list_tutorial)): ?>
                        <?php
                            $has_vid = (!empty($t['video_mp4']) && file_exists('assets/videos/' . $t['video_mp4']));
                            $has_img_ikon = (!empty($t['gambar_ikon']) && file_exists('assets/uploads/' . $t['gambar_ikon']));
                        ?>
                        <tr>
                            <td style="vertical-align: middle;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: #eaf3fa; color: #0b5394; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; border: 1px solid #cbd5e1;">
                                        <?php if ($has_img_ikon): ?>
                                            <img src="assets/uploads/<?= htmlspecialchars($t['gambar_ikon']) ?>" alt="Ikon" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <i class="fa-solid <?= htmlspecialchars($t['ikon']) ?>"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <strong><?= htmlspecialchars($t['judul']) ?></strong>
                                        <div style="font-size: 0.78rem; color: var(--muted); margin-top: 2px;">
                                            <?php if ($has_vid): ?>
                                                <span style="color: #16a34a; font-weight: 500;">
                                                    <i class="fa-solid fa-video"></i> <?= htmlspecialchars($t['video_mp4']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span>Belum ada video MP4 khusus</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Kolom Upload / Ubah Gambar Ikon -->
                            <td style="vertical-align: middle;">
                                <form method="POST" enctype="multipart/form-data" class="table-action-form">
                                    <input type="hidden" name="id_tutorial" value="<?= (int)$t['id'] ?>">
                                    <input type="file" name="file_ikon_tut" accept=".jpg,.jpeg,.png,.webp,.svg" required class="table-file-input">
                                    <button type="submit" name="upload_ikon_tut" class="btn-primary btn-sm btn-table-action">
                                        <i class="fa-solid fa-image"></i>
                                        <span><?= $has_img_ikon ? 'Ganti' : 'Upload' ?></span>
                                    </button>
                                    <?php if ($has_img_ikon): ?>
                                        <a href="admin.php?hapus_ikon_tut=<?= (int)$t['id'] ?>" class="btn-del btn-table-reset" onclick="return confirm('Hapus gambar ikon dan kembali ke ikon bawaan?')">Reset</a>
                                    <?php endif; ?>
                                </form>
                            </td>

                            <!-- Kolom Upload / Ganti Video MP4 -->
                            <td style="vertical-align: middle;">
                                <form method="POST" enctype="multipart/form-data" class="table-action-form">
                                    <input type="hidden" name="id_tutorial" value="<?= (int)$t['id'] ?>">
                                    <input type="file" name="file_video_tut" accept=".mp4,video/mp4" required class="table-file-input">
                                    <button type="submit" name="upload_video_tut" class="btn-primary btn-sm btn-table-action">
                                        <i class="fa-solid fa-upload"></i>
                                        <span><?= $has_vid ? 'Ganti' : 'Upload' ?></span>
                                    </button>
                                    <?php if ($has_vid): ?>
                                        <a href="admin.php?hapus_video_tut=<?= (int)$t['id'] ?>" class="btn-del btn-table-reset" onclick="return confirm('Hapus video MP4 dari tutorial ini?')">Hapus Video</a>
                                    <?php endif; ?>
                                </form>
                            </td>

                            <td style="vertical-align: middle;">
                                <a href="admin.php?hapus_tutorial=<?= (int)$t['id'] ?>" class="btn-del" onclick="return confirm('Hapus tutorial ini beserta video & ikonnya?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- BOX 4: TAMBAH & DAFTAR LATIHAN SOAL -->
    <div class="card-box" style="margin-bottom: 48px;">
        <h2 style="font-size: 1.15rem; margin-bottom: 12px;">
            <i class="fa-solid fa-circle-question" style="color: var(--blue); margin-right: 8px;"></i>
            Kelola Latihan Soal
        </h2>
        <form method="POST" class="admin-form">
            <input type="text" name="pertanyaan" placeholder="Tulis pertanyaan soal..." required>
            <textarea name="jawaban" rows="3" placeholder="Tulis kunci jawaban & pembahasan..." required></textarea>
            <button type="submit" name="tambah_soal" class="btn-primary btn-sm">Tambah Soal</button>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($list_soal instanceof mysqli_result): ?>
                    <?php while ($s = mysqli_fetch_assoc($list_soal)): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['pertanyaan']) ?></td>
                            <td><?= htmlspecialchars($s['jawaban']) ?></td>
                            <td>
                                <a href="admin.php?hapus_soal=<?= $s['id'] ?>" class="btn-del" onclick="return confirm('Hapus soal ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'admin.php';
    navLinks.forEach(function (link) {
        if (!link.querySelector('.nav-text-wrap')) {
            const wrap = document.createElement('span');
            wrap.className = 'nav-text-wrap';
            while (link.firstChild) wrap.appendChild(link.firstChild);
            link.appendChild(wrap);
        }
        const href = (link.getAttribute('href') || '').split('?')[0].split('/').pop();
        if (href === currentPage || link.classList.contains('active')) link.classList.add('is-current');
    });
});
</script>

<?php include 'includes/footer.php'; ?>