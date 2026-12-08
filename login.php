<?php
require_once 'config/koneksi.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
    $password = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
        $success = "Akun berhasil dibuat! Silakan masuk.";
    }
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            // Langsung terhubung ke Panel Kelola Data
            header("Location: admin.php");
            exit;
        }
    }
    $error = "Username atau Password salah!";
}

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

    .auth-card .input-icon-group {
        position: relative; display: flex; align-items: center; width: 100%;
        background-color: #eaf3fa !important; border: 1.5px solid #bfdbfe !important;
        border-radius: 10px !important; overflow: hidden;
    }
    .auth-card .input-icon-group:focus-within { border-color: #0b5394 !important; background-color: #e0effb !important; }
    .auth-card .input-icon-group > i:first-child { color: #0b5394 !important; z-index: 2; }
    .auth-card .input-icon-group input {
        width: 100% !important; flex: 1 1 auto !important; background-color: transparent !important;
        color: #0f172a !important; border: none !important; outline: none !important; box-shadow: none !important; margin: 0 !important;
    }

    /* Tombol Ikon Mata Lebar & Tajam Tanpa Zoom */
    .auth-card .input-icon-group .toggle-password {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #0b5394 !important;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border: none;
        background: transparent;
        outline: none;
        -webkit-tap-highlight-color: transparent;
    }

    .eye-svg {
        width: 28px;
        height: 28px;
        display: block;
        overflow: visible;
        shape-rendering: geometricPrecision;
    }
</style>

<main class="container auth-container">
    <div class="auth-card" id="loginForm">
        <div class="auth-header">
            <div class="auth-icon"><i class="fa-solid fa-user-lock"></i></div>
            <div>
                <h1>Login</h1>
                <p>Masuk untuk mengakses fitur lengkap</p>
            </div>
        </div>

        <?php if ($error): ?><div class="alert-error"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert-success"><?= $success ?></div><?php endif; ?>

        <form method="POST">
            <div class="input-icon-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-icon-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" id="loginPassword" placeholder="Password" required style="padding-right: 48px;">
                <button type="button" class="toggle-password is-closed" id="toggleLogin" onclick="togglePassword('loginPassword', 'toggleLogin')" aria-label="Tampilkan atau sembunyikan password">
                    <svg class="eye-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <defs>
                            <clipPath id="eyeClipLogin">
                                <path class="eye-clip-path" d="M 1 12 Q 12 13.6 23 12 Q 12 13.6 1 12 Z"></path>
                            </clipPath>
                        </defs>

                        <!-- Bagian dalam mata (terlihat lebar saat kelopak terbuka) -->
                        <g clip-path="url(#eyeClipLogin)">
                            <path d="M 1.5 12 Q 12 1.8 22.5 12 Q 12 22.2 1.5 12 Z" fill="#eaf3fa" stroke="currentColor" stroke-width="1.9"></path>
                            <circle cx="12" cy="12" r="4.3" fill="currentColor" stroke="none"></circle>
                            <circle cx="13.4" cy="10.6" r="1.3" fill="#eaf3fa" stroke="none"></circle>
                        </g>

                        <!-- Garis Kelopak Atas -->
                        <path class="eye-upper-lid" d="M 1.5 12 Q 12 15.2 22.5 12"></path>

                        <!-- Garis Kelopak Bawah -->
                        <path class="eye-lower-lid" d="M 1.5 12 Q 12 15.2 22.5 12"></path>

                        <!-- Bulu mata halus saat tertutup -->
                        <g class="eye-lashes">
                            <path class="lash-1" d="M 5.8 13.6 L 4.6 15.6"></path>
                            <path class="lash-2" d="M 10.0 14.3 L 9.5 16.6"></path>
                            <path class="lash-3" d="M 14.0 14.3 L 14.5 16.6"></path>
                            <path class="lash-4" d="M 18.2 13.6 L 19.4 15.6"></path>
                        </g>
                    </svg>
                </button>
            </div>
            <button type="submit" name="login" class="btn-primary btn-full">Masuk</button>
        </form>
        <p class="auth-switch">Belum punya akun? <a href="javascript:void(0)" onclick="toggleAuth()">Daftar</a></p>
    </div>

    <div class="auth-card" id="registerForm" style="display:none;">
        <div class="auth-header">
            <div class="auth-icon"><i class="fa-solid fa-user-plus"></i></div>
            <div>
                <h1>Daftar Akun</h1>
                <p>Buat akun baru siswa TKJ</p>
            </div>
        </div>
        <form method="POST">
            <div class="input-icon-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="reg_username" placeholder="Username Baru" required>
            </div>
            <div class="input-icon-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="reg_password" id="regPassword" placeholder="Password Baru" required style="padding-right: 48px;">
                <button type="button" class="toggle-password is-closed" id="toggleReg" onclick="togglePassword('regPassword', 'toggleReg')" aria-label="Tampilkan atau sembunyikan password">
                    <svg class="eye-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <defs>
                            <clipPath id="eyeClipReg">
                                <path class="eye-clip-path" d="M 1 12 Q 12 13.6 23 12 Q 12 13.6 1 12 Z"></path>
                            </clipPath>
                        </defs>

                        <g clip-path="url(#eyeClipReg)">
                            <path d="M 1.5 12 Q 12 1.8 22.5 12 Q 12 22.2 1.5 12 Z" fill="#eaf3fa" stroke="currentColor" stroke-width="1.9"></path>
                            <circle cx="12" cy="12" r="4.3" fill="currentColor" stroke="none"></circle>
                            <circle cx="13.4" cy="10.6" r="1.3" fill="#eaf3fa" stroke="none"></circle>
                        </g>

                        <path class="eye-upper-lid" d="M 1.5 12 Q 12 15.2 22.5 12"></path>
                        <path class="eye-lower-lid" d="M 1.5 12 Q 12 15.2 22.5 12"></path>

                        <g class="eye-lashes">
                            <path class="lash-1" d="M 5.8 13.6 L 4.6 15.6"></path>
                            <path class="lash-2" d="M 10.0 14.3 L 9.5 16.6"></path>
                            <path class="lash-3" d="M 14.0 14.3 L 14.5 16.6"></path>
                            <path class="lash-4" d="M 18.2 13.6 L 19.4 15.6"></path>
                        </g>
                    </svg>
                </button>
            </div>
            <button type="submit" name="register" class="btn-primary btn-full">Daftar Sekarang</button>
        </form>
        <p class="auth-switch">Sudah punya akun? <a href="javascript:void(0)" onclick="toggleAuth()">Login</a></p>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('header nav a:not(.logo):not(.brand), .navbar a:not(.logo):not(.brand), .nav-links a:not(.logo):not(.brand), nav ul li a:not(.logo):not(.brand)');
    const currentPage = window.location.pathname.split('/').pop() || 'login.php';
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

function toggleAuth() {
    const l = document.getElementById('loginForm');
    const r = document.getElementById('registerForm');
    l.style.display = (l.style.display === 'none') ? 'block' : 'none';
    r.style.display = (r.style.display === 'none') ? 'block' : 'none';
}

const eyeAnimations = {};

function animateEye(btn, open) {
    const id = btn.id;
    if (eyeAnimations[id]) {
        cancelAnimationFrame(eyeAnimations[id].raf);
    }

    const upperLid = btn.querySelector('.eye-upper-lid');
    const lowerLid = btn.querySelector('.eye-lower-lid');
    const clipPath = btn.querySelector('.eye-clip-path');
    const lashes = [
        { el: btn.querySelector('.lash-1'), x1: 5.8, y1: 13.6, x2: 4.6, y2: 15.6 },
        { el: btn.querySelector('.lash-2'), x1: 10.0, y1: 14.3, x2: 9.5, y2: 16.6 },
        { el: btn.querySelector('.lash-3'), x1: 14.0, y1: 14.3, x2: 14.5, y2: 16.6 },
        { el: btn.querySelector('.lash-4'), x1: 18.2, y1: 13.6, x2: 19.4, y2: 15.6 }
    ];

    const startProgress = eyeAnimations[id] ? eyeAnimations[id].progress : (open ? 0 : 1);
    const targetProgress = open ? 1 : 0;
    const duration = open ? 320 : 230;
    const startTime = performance.now();

    function easeNatural(t) {
        return 1 - Math.pow(1 - t, 3.2);
    }

    function render(now) {
        const elapsed = now - startTime;
        const rawT = Math.min(elapsed / duration, 1);
        const easedT = easeNatural(rawT);
        const p = startProgress + (targetProgress - startProgress) * easedT;

        eyeAnimations[id] = { progress: p, raf: null };

        // Bukaan vertikal kelopak mata dibuat lebih lebar (Y=1.8 atas dan Y=22.2 bawah)
        const upperCtrlY = 15.2 + (1.8 - 15.2) * p;
        const lowerCtrlY = 15.2 + (22.2 - 15.2) * p;
        const clipTopY = 13.6 + (1.2 - 13.6) * p;
        const clipBottomY = 13.6 + (22.8 - 13.6) * p;

        upperLid.setAttribute('d', `M 1.5 12 Q 12 ${upperCtrlY.toFixed(2)} 22.5 12`);
        lowerLid.setAttribute('d', `M 1.5 12 Q 12 ${lowerCtrlY.toFixed(2)} 22.5 12`);
        clipPath.setAttribute('d', `M 1 12 Q 12 ${clipTopY.toFixed(2)} 23 12 Q 12 ${clipBottomY.toFixed(2)} 1 12 Z`);

        const lashScale = Math.max(0, 1 - p * 1.45);
        lashes.forEach(l => {
            const ex = l.x1 + (l.x2 - l.x1) * lashScale;
            const ey = l.y1 + (l.y2 - l.y1) * lashScale;
            l.el.setAttribute('d', `M ${l.x1} ${l.y1} L ${ex.toFixed(2)} ${ey.toFixed(2)}`);
            l.el.style.opacity = lashScale > 0.05 ? '1' : '0';
        });

        if (rawT < 1) {
            eyeAnimations[id].raf = requestAnimationFrame(render);
        }
    }

    eyeAnimations[id] = { progress: startProgress, raf: requestAnimationFrame(render) };
}

function togglePassword(fieldId, btnId) {
    const f = document.getElementById(fieldId);
    const btn = document.getElementById(btnId);
    const isOpening = f.type === "password";

    f.type = isOpening ? "text" : "password";
    btn.classList.toggle("is-open", isOpening);
    btn.classList.toggle("is-closed", !isOpening);

    animateEye(btn, isOpening);
}
</script>
<?php include 'includes/footer.php'; ?>