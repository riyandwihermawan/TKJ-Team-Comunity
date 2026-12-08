<?php
require_once 'config/koneksi.php';

// Otomatis membuat tabel pesan_kontak jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pesan_kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Cek apakah yang membuka halaman adalah admin yang sudah login
$is_logged_in = isset($_SESSION['username']);

// Proses Hapus Pesan (Hanya bisa dilakukan jika admin login)
if (isset($_GET['hapus']) && $is_logged_in) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pesan_kontak WHERE id = $id");
    header("Location: tentang.php");
    exit;
}

$query_tentang = mysqli_query($conn, "SELECT * FROM tentang_kami WHERE id=1");
$data_t = ($query_tentang instanceof mysqli_result) ? mysqli_fetch_assoc($query_tentang) : null;

$judul     = $data_t['judul'] ?? 'Tentang Kami';
$deskripsi = $data_t['deskripsi'] ?? 'Website ini dibuat untuk membantu siswa belajar TKJ.';
$profil    = $data_t['profil'] ?? 'Website pembelajaran TKJ dibuat oleh siswa...';

$notif = "";
if (isset($_POST['kirim_pesan'])) {
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));

    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        $simpan = mysqli_query($conn, "INSERT INTO pesan_kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')");
        if ($simpan) {
            $notif = '<div class="alert-success">Pesan berhasil dikirim dan masuk ke Panel Admin!</div>';
        } else {
            $notif = '<div class="alert-error">Gagal mengirim pesan. Silakan coba lagi.</div>';
        }
    }
}

include 'includes/header.php';

// Ambil data pesan masuk jika admin login
$pesan_masuk = $is_logged_in ? mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY tanggal DESC") : null;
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
</style>

<main class="container">
    <section class="page-header">
        <div class="page-icon"><i class="fa-solid fa-user-tie"></i></div>
        <div>
            <h1><?= htmlspecialchars($judul) ?></h1>
            <p><?= htmlspecialchars($deskripsi) ?></p>
        </div>
    </section>

    <!-- KHUSUS ADMIN: TAMPILAN KELOLA PESAN MASUK DI DALAM HALAMAN TENTANG -->
    <?php if ($is_logged_in): ?>
        <section class="card-box" style="margin-bottom: 30px; background: #fff; padding: 24px; border-radius: 12px; border: 1.5px solid #bfdbfe;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                <h2 style="margin: 0; color: #0b5394; font-size: 1.3rem;"><i class="fa-solid fa-envelope-open-text"></i> Kotak Masuk Pesan Pengunjung</h2>
                <span style="background: #eaf3fa; color: #0b5394; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">Panel Admin Aktif</span>
            </div>

            <?php if ($pesan_masuk instanceof mysqli_result && mysqli_num_rows($pesan_masuk) > 0): ?>
                <div class="soal-list">
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($pesan_masuk)): ?>
                        <div class="soal-item" style="margin-bottom: 16px; padding: 18px; background: #f8fafc; border-radius: 10px; border: 1.5px solid #e2e8f0;">
                            <div class="soal-row" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                <div>
                                    <h3 style="margin: 0 0 4px 0; font-size: 1.05rem; color: #0b5394;">
                                        <?= $no++ ?>. <?= htmlspecialchars($row['nama']) ?> 
                                        <span style="font-size: 0.85rem; color: #64748b; font-weight: normal;">(&lt;<?= htmlspecialchars($row['email']) ?>&gt;)</span>
                                    </h3>
                                    <small style="color: #94a3b8; font-size: 0.8rem;"><i class="fa-regular fa-clock"></i> <?= $row['tanggal'] ?></small>
                                </div>
                                <div class="soal-actions">
                                    <a href="tentang.php?hapus=<?= (int)$row['id'] ?>" 
                                       class="btn-danger-outline btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus pesan dari <?= htmlspecialchars($row['nama']) ?>?')">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                            <div style="background: #eaf3fa; padding: 12px 14px; border-radius: 8px; color: #0f172a; font-size: 0.95rem; line-height: 1.5;">
                                <?= nl2br(htmlspecialchars($row['pesan'])) ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #64748b; padding: 20px; margin: 0;">Belum ada pesan masuk dari pengunjung.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="tentang-profil">
        <h2>Profil</h2>
        <p><?= htmlspecialchars($profil) ?></p>
    </section>

    <section class="kontak-grid">
        <div class="kontak-info">
            <h2>Kontak Kami</h2>
            <p class="subtitle-muted">Hubungi kami jika ada pertanyaan atau saran.</p>
            <ul class="kontak-list">
                <li><i class="fa-solid fa-envelope"></i> <span>Email: smkyptpringsewu@gmail.com</span></li>
                <li><i class="fa-brands fa-instagram"></i> <span>Instagram: @smk_yptpringsewu</span></li>
                <li><i class="fa-brands fa-youtube"></i> <span>YouTube: SMK YPT TKJ</span></li>
                <li><i class="fa-solid fa-location-dot"></i> <span>Alamat: Jl. Ahmad Yani No 92C, RT002/RW001, Pringsewu Timur, Pringsewu, Pringsewu, Lampung</span></li>
            </ul>
        </div>

        <div class="kontak-form-box">
            <h3>Kirim Pesanmu</h3>
            <?= $notif ?>
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="pesan" rows="3" placeholder="Pesan" required></textarea>
                <button type="submit" name="kirim_pesan" class="btn-primary btn-full">Kirim</button>
            </form>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'tentang.php';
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