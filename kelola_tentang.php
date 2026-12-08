<?php
session_start();
// Proteksi: Cek apakah user sudah login
if (!isset($_SESSION['status_login'])) {
    header("Location: login.php"); // Sesuaikan dengan halaman login Anda
    exit;
}

require_once 'config/koneksi.php';
include 'includes/header.php'; // Atau header khusus admin jika ada

$notif = "";

// Proses update data ketika form disubmit
if (isset($_POST['update_tentang'])) {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $profil    = mysqli_real_escape_string($conn, $_POST['profil']);

    $update = mysqli_query($conn, "UPDATE tentang_kami SET judul='$judul', deskripsi='$deskripsi', profil='$profil' WHERE id=1");
    
    if ($update) {
        $notif = "Informasi Tentang Kami berhasil diperbarui!";
    } else {
        $notif = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

// Ambil data terbaru dari database
$query = mysqli_query($conn, "SELECT * FROM tentang_kami WHERE id=1");
$data = mysqli_fetch_assoc($query);
?>

<main class="container" style="padding-top: 30px; padding-bottom: 30px;">
    <h2>Kelola Data: Halaman Tentang Kami</h2>
    <p class="subtitle-muted">Ubah informasi profil dan deskripsi website di sini.</p>

    <?php if ($notif): ?>
        <div class="alert-success" style="padding: 12px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px;">
            <?= $notif ?>
        </div>
    <?php endif; ?>

    <div class="card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <form method="POST">
            <div style="margin-bottom: 15px;">
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">Judul Halaman:</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($data['judul'] ?? '') ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">Deskripsi Singkat (Header):</label>
                <textarea name="deskripsi" rows="3" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;"><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">Isi Profil Lengkap:</label>
                <textarea name="profil" rows="6" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;"><?= htmlspecialchars($data['profil'] ?? '') ?></textarea>
            </div>

            <button type="submit" name="update_tentang" class="btn-primary" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Simpan Perubahan
            </button>
            <a href="tentang.php" class="btn-secondary" style="margin-left: 10px; text-decoration: none; color: #555;">Lihat Halaman Publik</a>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>