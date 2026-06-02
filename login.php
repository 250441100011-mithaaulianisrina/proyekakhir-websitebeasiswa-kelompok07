<?php

include 'config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// VARIABLE
// ======================================

$errors = [];

$success = "";

$email = "";

// ======================================
// SUCCESS REGISTER
// ======================================

if (isset($_SESSION['success'])) {

    $success = $_SESSION['success'];

    unset($_SESSION['success']);
}

// ======================================
// LOGIN
// ======================================

if (isset($_POST['login'])) {

    // ======================================
    // AMBIL DATA
    // ======================================

    $email =
        trim($_POST['email']);

    $password =
        trim($_POST['password']);


    // ======================================
    // VALIDASI EMAIL
    // ======================================

    if (empty($email)) {

        $errors['email'] =
            "Email wajib diisi.";

    } elseif (preg_match('/\s/', $email)) {

        $errors['email'] =
            "Email tidak boleh mengandung spasi.";

    } elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errors['email'] =
            "Format email tidak valid.";

    } elseif (strlen($email) > 100) {

        $errors['email'] =
            "Email maksimal 100 karakter.";

    }

    // ======================================
    // VALIDASI PASSWORD
    // ======================================

    if (empty($password)) {

        $errors['password'] =
            "Password wajib diisi.";

    } elseif (strlen($password) < 8) {

        $errors['password'] =
            "Password minimal 8 karakter.";

    } elseif (preg_match('/\s/', $password)) {

        $errors['password'] =
            "Password tidak boleh mengandung spasi.";

    } elseif (!preg_match('/[A-Z]/', $password)) {

        $errors['password'] =
            "Password wajib ada huruf besar.";

    } elseif (!preg_match('/[a-z]/', $password)) {

        $errors['password'] =
            "Password wajib ada huruf kecil.";

    } elseif (!preg_match('/[0-9]/', $password)) {

        $errors['password'] =
            "Password wajib ada angka.";

    } elseif (!preg_match('/[\W]/', $password)) {

        $errors['password'] =
            "Password wajib ada simbol.";

    }

    // ======================================
    // JIKA VALIDASI LOLOS
    // ======================================

    if (empty($errors)) {

        // ======================================
        // CEK USER
        // ======================================

        $query = $conn->prepare("
        SELECT *
        FROM users
        WHERE email = :email
    ");

        $query->execute([
            'email' => $email,
        ]);
        $user = $query->fetch();

        // ======================================
        // CEK EMAIL
        // ======================================

        if (!$user) {

            $errors['login'] =
                "Email tidak ditemukan.";

        } else {

            // ======================================
            // CEK STATUS AKUN
            // ======================================

            if ($user['status'] != 'Aktif') {

                $errors['login'] =
                    "Akun anda tidak aktif.";

            }

            // ======================================
            // CEK PASSWORD
            // ======================================
            elseif (
                !password_verify(
                    $password,
                    $user['password']
                )
            ) {

                $errors['password'] =
                    "Password yang anda masukkan salah.";

            }

        }

        // ======================================
        // LOGIN BERHASIL
        // ======================================

        if (empty($errors)) {

            // ======================================
            // SESSION LOGIN
            // ======================================

            $_SESSION['login'] = true;

            $_SESSION['id_user'] =
                $user['id'];

            $_SESSION['nama_lengkap'] =
                $user['nama_lengkap'];

            $_SESSION['username'] =
                $user['username'];

            $_SESSION['email'] =
                $user['email'];

            $_SESSION['role'] =
                $user['role'];

            $_SESSION['foto'] =
                $user['foto'];

            $_SESSION['id'] =
                $user['id'];

            // ======================================
            // UPDATE LAST LOGIN
            // ======================================

            $updateLogin = $conn->prepare("
                UPDATE users
                SET last_login = NOW()
                WHERE id = :id
            ");

            $updateLogin->execute([
                'id' => $user['id']
            ]);

            // ======================================
            // REDIRECT
            // ======================================

            if ($user['role'] == 'admin') {

                $_SESSION['login_success'] =
                    "Login admin berhasil.";

                header("Refresh:2; url=admin/dashboard.php");

            } else {

                $_SESSION['login_success'] =
                    "Login berhasil.";

                if (isset($_SESSION['redirect_after_login'])) {

                    $redirect =
                        $_SESSION['redirect_after_login'];

                    unset($_SESSION['redirect_after_login']);

                    header("Refresh:2; url=" . $redirect);

                } else {

                    header("Refresh:2; url=user/dashboard.php");

                }

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Login | ScholarWorld
    </title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    fontFamily: {

                        poppins: ['Poppins', 'sans-serif']

                    }

                }

            }

        }

    </script>

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #42EAFF;
            border-radius: 999px;
        }

        .glass-card {

            background:
                rgba(255, 255, 255, .08);

            border:
                1px solid rgba(255, 255, 255, .12);

            backdrop-filter: blur(25px);

            box-shadow:
                0 20px 80px rgba(0, 0, 0, .35);

        }

        .input-premium {

            width: 100%;

            background:
                rgba(255, 255, 255, .08);

            border:
                1px solid rgba(255, 255, 255, .15);

            padding:
                18px 20px;

            border-radius:
                20px;

            color: white;

            outline: none;

            transition: .35s ease;

            backdrop-filter: blur(10px);

        }

        .input-premium::placeholder {

            color: #bfdbfe;

        }

        .input-premium:focus {

            border-color: #42EAFF;

            box-shadow:
                0 0 0 4px rgba(66, 234, 255, .15);

            background:
                rgba(255, 255, 255, .12);

        }

        .input-premium:hover {

            border-color:
                rgba(66, 234, 255, .5);

            transform:
                translateY(-2px);

        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .3;

        }

        .floating {

            animation:
                floating 5s ease-in-out infinite;

        }

        @keyframes floating {

            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }

        }
    </style>

</head>

<body class="bg-[#020617] font-poppins">

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-400 w-[350px] h-[350px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <!-- SECTION -->
    <section class="min-h-screen py-20 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-start">

                <!-- ======================= -->
                <!-- LEFT -->
                <!-- ======================= -->

                <div class="lg:sticky lg:top-10">

                    <!-- BADGE -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/20 px-5 py-3 rounded-full text-white backdrop-blur-xl mb-8 shadow-lg">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse">
                        </span>

                        <span class="text-sm font-medium tracking-wide">

                            Welcome Back to ScholarWorld

                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        Wujudkan
                        <br>

                        Impian
                        <br>

                        Beasiswamu

                    </h1>

                    <h2
                        class="bg-gradient-to-r from-[#42EAFF] to-[#90D5FF] bg-clip-text text-transparent text-5xl font-black mt-3">

                        <span class="text-[#42EAFF]">Bersama</span>
                        <span class="text-[#FFBF00]">ScholarWorld</span>

                    </h2>

                    <!-- DESCRIPTION -->
                    <p class="text-blue-100 leading-9 text-lg mt-8 text-justify">

                        Login untuk mengakses dashboard personal,
                        menyimpan beasiswa favorit, melihat detail
                        pendaftaran, dan melanjutkan perjalanan
                        akademikmu menuju masa depan global.

                    </p>

                    <!-- FEATURE -->
                    <div class="space-y-6 mt-12">

                        <!-- ITEM -->
                        <div
                            class="group flex gap-5 items-start bg-white/10 border border-white/10 hover:border-cyan-400/50 rounded-3xl p-6 backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-[#020617] text-2xl shadow-xl">

                                <i class="bi bi-bookmark-heart-fill">
                                </i>

                            </div>

                            <div>

                                <h3 class="text-white font-bold text-xl mb-2">

                                    Simpan Beasiswa

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Bookmark berbagai program
                                    beasiswa favoritmu dan akses
                                    kembali kapan saja.

                                </p>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div
                            class="group flex gap-5 items-start bg-white/10 border border-white/10 hover:border-cyan-400/50 rounded-3xl p-6 backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-400 to-cyan-300 flex items-center justify-center text-[#020617] text-2xl shadow-xl">

                                <i class="bi bi-send-check-fill">
                                </i>

                            </div>

                            <div>

                                <h3 class="text-white font-bold text-xl mb-2">

                                    Daftar Beasiswa

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Akses langsung link pendaftaran
                                    resmi setelah login ke akunmu.

                                </p>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div
                            class="group flex gap-5 items-start bg-white/10 border border-white/10 hover:border-cyan-400/50 rounded-3xl p-6 backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-300 to-cyan-500 flex items-center justify-center text-[#020617] text-2xl shadow-xl">

                                <i class="bi bi-speedometer2">
                                </i>

                            </div>

                            <div>

                                <h3 class="text-white font-bold text-xl mb-2">

                                    Dashboard Personal

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Kelola profile, aktivitas,
                                    riwayat bookmark, dan akunmu
                                    dengan mudah.

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- STATS -->
                    <div class="grid grid-cols-3 gap-5 mt-12">

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 text-center backdrop-blur-xl hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                40+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">

                                Beasiswa

                            </p>

                        </div>

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 text-center backdrop-blur-xl hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                40+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">

                                Negara

                            </p>

                        </div>

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 text-center backdrop-blur-xl hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                10K+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">

                                Mahasiswa

                            </p>

                        </div>

                    </div>

                </div>

                <!-- ======================= -->
                <!-- RIGHT -->
                <!-- ======================= -->

                <div>

                    <div class="relative glass-card rounded-[40px] p-10 overflow-hidden">

                        <!-- GLOW -->
                        <div class="absolute -top-20 -right-20 w-72 h-72 bg-cyan-400/20 blur-3xl rounded-full">
                        </div>

                        <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-blue-500/20 blur-3xl rounded-full">
                        </div>

                        <div class="relative z-10">

                            <!-- HEADER -->
                            <div class="text-center mb-10">

                                <div
                                    class="inline-flex items-center gap-2 bg-cyan-400/10 border border-cyan-400/20 px-5 py-2 rounded-full text-cyan-300 text-sm font-semibold mb-5">

                                    <i class="bi bi-stars"></i>

                                    Premium Scholarship Platform

                                </div>

                                <div
                                    class="w-24 h-24 rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center mx-auto mb-6 floating shadow-[0_15px_50px_rgba(66,234,255,.35)]">

                                    <i class="bi bi-person-circle text-[#020617] text-5xl">
                                    </i>

                                </div>

                                <h2 class="text-4xl font-black text-white">

                                    Login Account

                                </h2>

                                <p class="text-blue-100 mt-4 leading-8">

                                    Silahkan login menggunakan
                                    email dan password anda untuk
                                    mengakses akun ScholarWorld.

                                </p>

                            </div>

                            <!-- ERROR LOGIN -->
                            <?php if (isset($errors['login'])): ?>

                                <div class="bg-red-500/10 border border-red-400/30 text-red-200 p-5 rounded-2xl mb-8">

                                    <div class="flex items-center gap-3">

                                        <i class="bi bi-exclamation-triangle-fill text-xl">
                                        </i>

                                        <span>

                                            <?php echo $errors['login']; ?>

                                        </span>

                                    </div>

                                </div>

                            <?php endif; ?>

                            <!-- FORM -->
                            <form action="" method="POST" class="space-y-8 mt-10">

                                <!-- EMAIL -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Email

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-envelope-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="email" name="email" autocomplete="off" placeholder="Masukkan email"
                                            value="<?php echo htmlspecialchars($email); ?>" class="input-premium pl-14">

                                    </div>

                                    <?php if (isset($errors['email'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['email']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- PASSWORD -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Password

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-lock-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="password" name="password" id="password"
                                            placeholder="Masukkan password" class="input-premium pl-14 pr-14">

                                        <button type="button" id="togglePassword"
                                            class="absolute right-5 top-1/2 -translate-y-1/2 text-white text-xl">

                                            <i class="bi bi-eye-fill" id="iconPassword">
                                            </i>

                                        </button>

                                    </div>

                                    <?php if (isset($errors['password'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['password']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- BUTTON -->
                                <button type="submit" name="login" id="loginButton"
                                    class="w-full bg-gradient-to-r from-cyan-400 to-blue-500 hover:scale-[1.02] duration-300 py-5 rounded-2xl text-[#020617] font-black text-lg shadow-[0_15px_40px_rgba(66,234,255,.35)]">

                                    <i class="bi bi-box-arrow-in-right mr-2">
                                    </i>

                                    Login Sekarang

                                </button>

                                <!-- REGISTER -->
                                <div class="text-center">

                                    <p class="text-blue-100 leading-8">

                                        Belum punya akun?

                                        <a href="register.php" class="text-cyan-300 font-bold hover:underline">

                                            Daftar sekarang

                                        </a>

                                    </p>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- SCRIPT -->
    <script>

        // ======================================
        // SHOW PASSWORD
        // ======================================

        const passwordInput =
            document.getElementById(
                'password'
            );

        const togglePassword =
            document.getElementById(
                'togglePassword'
            );

        const iconPassword =
            document.getElementById(
                'iconPassword'
            );

        togglePassword.addEventListener(
            'click',
            () => {

                const type =
                    passwordInput.getAttribute(
                        'type'
                    ) === 'password'
                        ? 'text'
                        : 'password';

                passwordInput.setAttribute(
                    'type',
                    type
                );

                if (type === 'text') {

                    iconPassword.classList.remove(
                        'bi-eye-fill'
                    );

                    iconPassword.classList.add(
                        'bi-eye-slash-fill'
                    );

                } else {

                    iconPassword.classList.remove(
                        'bi-eye-slash-fill'
                    );

                    iconPassword.classList.add(
                        'bi-eye-fill'
                    );

                }

            }
        );

        // ======================================
        // LOADING BUTTON
        // ======================================

        const loginForm =
            document.querySelector('form');

        const loginButton =
            document.getElementById(
                'loginButton'
            );

        loginForm.addEventListener(
            'submit',
            () => {

                loginButton.innerHTML =
                    `
                    <i class="bi bi-hourglass-split mr-2 animate-spin"></i>
                    Please Wait...
                    `;

            }
        );

    </script>

    <!-- SWEET ALERT -->
    <?php if ($success): ?>

        <script>

            Swal.fire({

                icon: 'success',

                title: 'Berhasil',

                text: '<?php echo $success; ?>',

                background: '#0f172a',

                color: '#ffffff',

                confirmButtonColor: '#06b6d4'

            });

        </script>

    <?php endif; ?>

    <!-- LOGIN SUCCESS -->
    <?php if (
        isset($_SESSION['login_success'])
        && empty($errors)
        && isset($_POST['login'])
    ): ?>

        <script>

            Swal.fire({

                icon: 'success',

                title: 'Login Berhasil',

                text: <?php echo json_encode($_SESSION['login_success']); ?>,

                timer: 2000,

                showConfirmButton: false,

                background: '#0f172a',

                color: '#ffffff'

            });

        </script>

        <?php unset($_SESSION['login_success']); ?>

    <?php endif; ?>

</body>

</html>