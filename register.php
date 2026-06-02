<?php

include 'config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// VARIABLE
// ======================================

$errors = [];

if (isset($_POST['register'])) {

    // ======================================
    // AMBIL DATA
    // ======================================

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $no_hp = trim($_POST['no_hp']);
    $universitas = trim($_POST['universitas']);
    $jurusan = trim($_POST['jurusan']);
    $jenjang = trim($_POST['jenjang']);
    $alamat = trim($_POST['alamat']);
    $bio = trim($_POST['bio']);

    // ======================================
    // VALIDASI NAMA LENGKAP
    // ======================================

    if (empty($nama_lengkap)) {

        $errors['nama_lengkap'] =
            "Nama lengkap wajib diisi.";

    } elseif (strlen($nama_lengkap) < 3) {

        $errors['nama_lengkap'] =
            "Nama lengkap minimal 3 karakter.";

    } elseif (!preg_match("/^[a-zA-Z\s.'-]+$/", $nama_lengkap)) {

        $errors['nama_lengkap'] =
            "Nama lengkap hanya boleh huruf.";

    }

    // ======================================
    // VALIDASI USERNAME
    // ======================================

    if (empty($username)) {

        $errors['username'] =
            "Username wajib diisi.";

    } elseif (preg_match('/\s/', $username)) {

        $errors['username'] =
            "Username tidak boleh mengandung spasi.";

    } elseif (strlen($username) < 4) {

        $errors['username'] =
            "Username minimal 4 karakter.";

    } elseif (strlen($username) > 30) {

        $errors['username'] =
            "Username maksimal 30 karakter.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {

        $errors['username'] =
            "Username hanya boleh huruf, angka, dan underscore.";

    }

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
    // VALIDASI CONFIRM PASSWORD
    // ======================================

    if (empty($confirm_password)) {

        $errors['confirm_password'] =
            "Konfirmasi password wajib diisi.";

    } elseif ($password != $confirm_password) {

        $errors['confirm_password'] =
            "Konfirmasi password tidak sama.";

    }

    // ======================================
    // VALIDASI JENIS KELAMIN
    // ======================================

    if (empty($jenis_kelamin)) {

        $errors['jenis_kelamin'] =
            "Jenis kelamin wajib dipilih.";

    }

    // ======================================
    // VALIDASI TANGGAL LAHIR
    // ======================================

    if (empty($tanggal_lahir)) {

        $errors['tanggal_lahir'] =
            "Tanggal lahir wajib diisi.";

    } else {

        $today = date('Y-m-d');

        if ($tanggal_lahir > $today) {

            $errors['tanggal_lahir'] =
                "Tanggal lahir tidak valid, melebihi waktu saat ini.";

        } else {

            $umur = date_diff(
                date_create($tanggal_lahir),
                date_create($today)
            )->y;

            if ($umur < 15) {

                $errors['tanggal_lahir'] =
                    "Umur minimal 15 tahun.";

            }

        }

    }

    // ======================================
    // VALIDASI NOMOR HP
    // ======================================

    if (empty($no_hp)) {

        $errors['no_hp'] =
            "Nomor HP wajib diisi.";

    } elseif (!preg_match('/^[0-9]+$/', $no_hp)) {

        $errors['no_hp'] =
            "Nomor HP hanya boleh angka.";

    } elseif (strlen($no_hp) < 10) {

        $errors['no_hp'] =
            "Nomor HP minimal 10 digit.";

    }

    // ======================================
    // VALIDASI UNIVERSITAS
    // ======================================

    if (empty($universitas)) {

        $errors['universitas'] =
            "Universitas wajib diisi.";

    }

    // ======================================
    // VALIDASI JURUSAN
    // ======================================

    if (empty($jurusan)) {

        $errors['jurusan'] =
            "Jurusan wajib diisi.";

    }

    // ======================================
    // VALIDASI JENJANG
    // ======================================

    if (empty($jenjang)) {

        $errors['jenjang'] =
            "Jenjang wajib dipilih.";

    }

    // ======================================
    // VALIDASI ALAMAT
    // ======================================

    if (empty($alamat)) {

        $errors['alamat'] =
            "Alamat wajib diisi.";

    }

    // ======================================
    // VALIDASI BIO
    // ======================================

    if (empty($bio)) {

        $errors['bio'] =
            "Bio singkat wajib diisi.";

    } elseif (strlen($bio) < 20) {

        $errors['bio'] =
            "Bio minimal 20 karakter.";

    }

    // ======================================
    // CEK EMAIL DUPLICATE
    // ======================================

    $cekEmail = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = :email
    ");

    $cekEmail->execute([
        'email' => $email
    ]);

    if ($cekEmail->fetch()) {
        $errors['email'] = "Email sudah digunakan.";
    }

    // ======================================
    // CEK USERNAME DUPLICATE
    // ======================================

    $cekUsername = $conn->prepare("
        SELECT id
        FROM users
        WHERE username = :username
    ");

    $cekUsername->execute([
        'username' => $username
    ]);

    if ($cekUsername->fetch()) {
        $errors['username'] = "Username sudah digunakan.";
    }

    // ======================================
    // JIKA TIDAK ADA ERROR
    // ======================================

    if (empty($errors)) {

        $hashPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $insert = $conn->prepare("
            INSERT INTO users
            (
                nama_lengkap,
                username,
                email,
                password,
                role,
                foto,
                jenis_kelamin,
                tanggal_lahir,
                no_hp,
                universitas,
                jurusan,
                jenjang,
                alamat,
                bio,
                status,
                created_at
            )
            VALUES
            (
                :nama_lengkap,
                :username,
                :email,
                :password,
                'user',
                'default.png',
                :jenis_kelamin,
                :tanggal_lahir,
                :no_hp,
                :universitas,
                :jurusan,
                :jenjang,
                :alamat,
                :bio,
                'Aktif',
                NOW()
            )
        ");

        $insert->execute([

            'nama_lengkap' => $nama_lengkap,
            'username' => $username,
            'email' => $email,
            'password' => $hashPassword,
            'jenis_kelamin' => $jenis_kelamin,
            'tanggal_lahir' => $tanggal_lahir,
            'no_hp' => $no_hp,
            'universitas' => $universitas,
            'jurusan' => $jurusan,
            'jenjang' => $jenjang,
            'alamat' => $alamat,
            'bio' => $bio

        ]);

        $_SESSION['success'] =
            "Registrasi berhasil.";

        header("Location: login.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Register | ScholarWorld
    </title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
            border-radius: 50px;
        }

        .input-premium {

            width: 100%;

            background: rgba(255, 255, 255, 0.08);

            border: 1px solid rgba(255, 255, 255, 0.15);

            color: white;

            padding: 18px 20px;

            border-radius: 20px;

            outline: none;

            transition: .35s ease;

            backdrop-filter: blur(10px);

        }

        .input-premium::placeholder {

            color: #bfdbfe;

        }

        .input-premium:hover {

            border-color: rgba(66, 234, 255, .6);

            transform: translateY(-2px);

            box-shadow:
                0 10px 30px rgba(66, 234, 255, .15);

        }

        .input-premium:focus {

            border-color: #42EAFF;

            box-shadow:
                0 0 0 4px rgba(66, 234, 255, .2);

            background: rgba(255, 255, 255, .12);

        }

        select option {

            color: #111827;
            background: white;

        }

        .glass-card {

            background: rgba(255, 255, 255, .08);

            border: 1px solid rgba(255, 255, 255, .1);

            backdrop-filter: blur(20px);

            box-shadow:
                0 20px 80px rgba(0, 0, 0, .35);

        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(100px);

            opacity: .3;

        }
    </style>

</head>

<body class="font-poppins bg-[#020617]">

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-400 w-[350px] h-[350px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <section class="min-h-screen py-20 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-start">

                <!-- ========================= -->
                <!-- LEFT CONTENT -->
                <!-- ========================= -->

                <div class="lg:sticky lg:top-10">

                    <!-- BADGE -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/20 px-5 py-3 rounded-full text-white backdrop-blur-xl mb-8 shadow-lg">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                        <span class="font-medium text-sm tracking-wide">
                            Join ScholarWorld Platform
                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        Bangun
                        <br>
                        <span class="text-[#42EAFF]">
                            Masa Depanmu
                        </span>
                        <br>

                        Bersama

                        <span class="text-[#FFBF00]">

                            ScholarWorld

                        </span>

                    </h1>

                    <!-- DESCRIPTION -->
                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify">

                        Daftarkan akunmu sekarang untuk mendapatkan akses penuh
                        ke berbagai program beasiswa terbaik dari universitas,
                        pemerintah, dan organisasi internasional dunia.

                    </p>

                    <!-- STATS -->
                    <div class="grid grid-cols-3 gap-5 mt-10">

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 backdrop-blur-xl text-center hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                40+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">
                                Beasiswa
                            </p>

                        </div>

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 backdrop-blur-xl text-center hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                40+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">
                                Negara
                            </p>

                        </div>

                        <div
                            class="bg-white/10 border border-white/10 rounded-3xl p-5 backdrop-blur-xl text-center hover:-translate-y-2 duration-300">

                            <h3 class="text-3xl font-black text-white">
                                10K+
                            </h3>

                            <p class="text-blue-100 text-sm mt-2">
                                Mahasiswa
                            </p>

                        </div>

                    </div>

                    <!-- BENEFIT -->
                    <div class="space-y-6 mt-12">

                        <!-- ITEM 1 -->
                        <div
                            class="group flex items-start gap-5 bg-white/10 border border-white/10 hover:border-[#42EAFF]/50 p-6 rounded-3xl backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#42EAFF] to-[#57B9FF] flex items-center justify-center text-[#0F0E47] text-2xl shadow-xl">

                                <i class="bi bi-bookmark-heart-fill"></i>

                            </div>

                            <div>

                                <h3 class="font-bold text-xl text-white mb-2">

                                    Simpan Beasiswa Favorit

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Bookmark beasiswa impianmu dan akses kembali kapan saja
                                    melalui dashboard personal ScholarWorld.

                                </p>

                            </div>

                        </div>

                        <!-- ITEM 2 -->
                        <div
                            class="group flex items-start gap-5 bg-white/10 border border-white/10 hover:border-[#42EAFF]/50 p-6 rounded-3xl backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#57B9FF] to-[#90D5FF] flex items-center justify-center text-[#0F0E47] text-2xl shadow-xl">

                                <i class="bi bi-send-check-fill"></i>

                            </div>

                            <div>

                                <h3 class="font-bold text-xl text-white mb-2">

                                    Akses Pendaftaran

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Daftar langsung ke website resmi penyedia beasiswa
                                    dengan proses cepat dan mudah.

                                </p>

                            </div>

                        </div>

                        <!-- ITEM 3 -->
                        <div
                            class="group flex items-start gap-5 bg-white/10 border border-white/10 hover:border-[#42EAFF]/50 p-6 rounded-3xl backdrop-blur-xl duration-300 hover:-translate-y-1">

                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#90D5FF] to-[#42EAFF] flex items-center justify-center text-[#0F0E47] text-2xl shadow-xl">

                                <i class="bi bi-stars"></i>

                            </div>

                            <div>

                                <h3 class="font-bold text-xl text-white mb-2">

                                    Dashboard Personal

                                </h3>

                                <p class="text-blue-100 leading-7">

                                    Kelola akun, aktivitas, riwayat simpan beasiswa,
                                    dan data personalmu dengan mudah.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- RIGHT FORM -->
                <!-- ========================= -->

                <div>

                    <div class="relative glass-card rounded-[40px] p-10 overflow-hidden">

                        <!-- GLOW -->
                        <div class="absolute -top-20 -right-20 w-72 h-72 bg-cyan-400/20 blur-3xl rounded-full">
                        </div>

                        <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-blue-500/20 blur-3xl rounded-full">
                        </div>

                        <div class="relative z-10">

                            <!-- TITLE -->
                            <div class="text-center mb-10">

                                <div
                                    class="inline-flex items-center gap-2 bg-cyan-400/10 border border-cyan-400/20 px-5 py-2 rounded-full text-cyan-300 text-sm font-semibold mb-5">

                                    <i class="bi bi-stars"></i>

                                    Premium Scholarship Platform

                                </div>

                                <h2 class="text-4xl font-black text-white">

                                    Register
                                    Account

                                </h2>

                                <p class="text-blue-100 mt-4 leading-8">

                                    Lengkapi data diri dengan benar.

                                </p>

                            </div>

                            <!-- FORM -->
                            <form action="" method="POST" class="space-y-7">

                                <!-- NAMA -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Nama Lengkap

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-person-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="text" name="nama_lengkap" autocomplete="off"
                                            placeholder="Masukkan nama lengkap"
                                            value="<?php echo htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>"
                                            class="input-premium pl-14">

                                    </div>

                                    <?php if (isset($errors['nama_lengkap'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['nama_lengkap']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- USERNAME -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Username

                                    </label>

                                    <div class="relative">

                                        <i class="bi bi-at absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="text" name="username" autocomplete="off"
                                            placeholder="Minimal 4 karakter"
                                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                                            class="input-premium pl-14">

                                    </div>

                                    <?php if (isset($errors['username'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['username']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- EMAIL -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Email

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-envelope-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="email" name="email" autocomplete="off"
                                            placeholder="contoh@gmail.com"
                                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                            class="input-premium pl-14">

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
                                            placeholder="Minimal 8 karakter" class="input-premium pl-14 pr-14">

                                        <button type="button" id="togglePassword"
                                            class="absolute right-5 top-1/2 -translate-y-1/2 text-white text-xl">

                                            <i class="bi bi-eye-fill"></i>

                                        </button>

                                    </div>

                                    <!-- PASSWORD RULE -->
                                    <div class="bg-white/5 border border-white/10 rounded-3xl p-5 mt-5">

                                        <h3 class="text-white font-bold mb-3">

                                            Password harus memiliki:

                                        </h3>

                                        <ul class="space-y-2 text-blue-100 text-sm">

                                            <li>• Minimal 8 karakter</li>
                                            <li>• Minimal 1 huruf besar</li>
                                            <li>• Minimal 1 huruf kecil</li>
                                            <li>• Minimal 1 angka</li>
                                            <li>• Minimal 1 simbol</li>

                                        </ul>

                                    </div>

                                    <?php if (isset($errors['password'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['password']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- CONFIRM PASSWORD -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Konfirmasi Password

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-shield-lock-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="password" name="confirm_password" placeholder="Ulangi password"
                                            class="input-premium pl-14">

                                    </div>

                                    <?php if (isset($errors['confirm_password'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['confirm_password']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- GRID -->
                                <div class="grid md:grid-cols-2 gap-6">

                                    <!-- JENIS KELAMIN -->
                                    <div>

                                        <label class="text-white font-semibold block mb-3">

                                            Jenis Kelamin

                                        </label>

                                        <div class="relative">

                                            <i
                                                class="bi bi-gender-ambiguous absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                            </i>

                                            <select name="jenis_kelamin" class="input-premium pl-14 appearance-none">

                                                <option value="">
                                                    Pilih Jenis Kelamin
                                                </option>

                                                <option value="Laki-Laki" <?php echo (($_POST['jenis_kelamin'] ?? '') == 'Laki-Laki') ? 'selected' : ''; ?>>
                                                    Laki-Laki
                                                </option>

                                                <option value="Perempuan" <?php echo (($_POST['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : ''; ?>>
                                                    Perempuan
                                                </option>

                                            </select>

                                            <i
                                                class="bi bi-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-blue-100 pointer-events-none">
                                            </i>

                                        </div>

                                        <?php if (isset($errors['jenis_kelamin'])): ?>

                                            <p class="text-red-300 text-sm mt-2">

                                                <?php echo $errors['jenis_kelamin']; ?>

                                            </p>

                                        <?php endif; ?>

                                    </div>

                                    <!-- TANGGAL -->
                                    <div>

                                        <label class="text-white font-semibold block mb-3">

                                            Tanggal Lahir

                                        </label>

                                        <input type="date" name="tanggal_lahir"
                                            value="<?php echo htmlspecialchars($_POST['tanggal_lahir'] ?? ''); ?>"
                                            class="input-premium">

                                        <?php if (isset($errors['tanggal_lahir'])): ?>

                                            <p class="text-red-300 text-sm mt-2">

                                                <?php echo $errors['tanggal_lahir']; ?>

                                            </p>

                                        <?php endif; ?>

                                    </div>

                                </div>

                                <!-- NO HP -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Nomor HP

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-telephone-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                                            value="<?php echo htmlspecialchars($_POST['no_hp'] ?? ''); ?>"
                                            class="input-premium pl-14">

                                    </div>

                                    <?php if (isset($errors['no_hp'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['no_hp']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- UNIVERSITAS -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Universitas

                                    </label>

                                    <input type="text" name="universitas" placeholder="Nama universitas"
                                        value="<?php echo htmlspecialchars($_POST['universitas'] ?? ''); ?>"
                                        class="input-premium">

                                    <?php if (isset($errors['universitas'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['universitas']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- JURUSAN -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Jurusan

                                    </label>

                                    <input type="text" name="jurusan" placeholder="Nama jurusan"
                                        value="<?php echo htmlspecialchars($_POST['jurusan'] ?? ''); ?>"
                                        class="input-premium">

                                    <?php if (isset($errors['jurusan'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['jurusan']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- JENJANG -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Jenjang

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="bi bi-mortarboard-fill absolute left-5 top-1/2 -translate-y-1/2 text-blue-100">
                                        </i>

                                        <select name="jenjang" class="input-premium pl-14 appearance-none">

                                            <option value="">
                                                Pilih Jenjang
                                            </option>

                                            <option value="D2" <?php echo (($_POST['jenjang'] ?? '') == 'D2') ? 'selected' : ''; ?>>
                                                D2
                                            </option>

                                            <option value="D3" <?php echo (($_POST['jenjang'] ?? '') == 'D3') ? 'selected' : ''; ?>>
                                                D3
                                            </option>

                                            <option value="D4" <?php echo (($_POST['jenjang'] ?? '') == 'D4') ? 'selected' : ''; ?>>
                                                D4
                                            </option>

                                            <option value="S1" <?php echo (($_POST['jenjang'] ?? '') == 'S1') ? 'selected' : ''; ?>>
                                                S1
                                            </option>

                                            <option value="S2" <?php echo (($_POST['jenjang'] ?? '') == 'S2') ? 'selected' : ''; ?>>
                                                S2
                                            </option>

                                            <option value="S3" <?php echo (($_POST['jenjang'] ?? '') == 'S3') ? 'selected' : ''; ?>>
                                                S3
                                            </option>

                                            <option value="Non-Degree" <?php echo (($_POST['jenjang'] ?? '') == 'Non-Degree') ? 'selected' : ''; ?>>
                                                Non-Degree
                                            </option>

                                        </select>

                                        <i
                                            class="bi bi-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-blue-100 pointer-events-none">
                                        </i>

                                    </div>

                                    <?php if (isset($errors['jenjang'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['jenjang']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- ALAMAT -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Alamat

                                    </label>

                                    <textarea name="alamat" rows="4" placeholder="Alamat lengkap"
                                        class="input-premium resize-none"><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>

                                    <?php if (isset($errors['alamat'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['alamat']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- BIO -->
                                <div>

                                    <label class="text-white font-semibold block mb-3">

                                        Bio Singkat

                                    </label>

                                    <textarea name="bio" rows="4" maxlength="300" placeholder="Ceritakan tentang dirimu"
                                        class="input-premium resize-none"><?php echo htmlspecialchars($_POST['bio'] ?? ''); ?></textarea>

                                    <?php if (isset($errors['bio'])): ?>

                                        <p class="text-red-300 text-sm mt-2">

                                            <?php echo $errors['bio']; ?>

                                        </p>

                                    <?php endif; ?>

                                </div>

                                <!-- BUTTON -->
                                <button type="submit" name="register"
                                    class="w-full bg-gradient-to-r from-cyan-400 to-blue-500 hover:scale-[1.02] duration-300 py-5 rounded-2xl text-[#020617] font-black text-lg shadow-[0_15px_40px_rgba(66,234,255,.35)]">

                                    <i class="bi bi-person-plus-fill mr-2"></i>

                                    Daftar Sekarang

                                </button>

                                <!-- LOGIN -->
                                <div class="text-center">

                                    <p class="text-blue-100">

                                        Sudah punya akun?

                                        <a href="login.php" class="text-cyan-300 font-bold hover:underline">

                                            Login sekarang

                                        </a>

                                    </p>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

                <!-- SCRIPT -->
                <script>

                    // SHOW PASSWORD

                    const passwordInput =
                        document.getElementById("password");

                    const togglePassword =
                        document.getElementById("togglePassword");

                    togglePassword.addEventListener(
                        "click",
                        () => {

                            const type =
                                passwordInput.getAttribute("type")
                                    === "password"
                                    ? "text"
                                    : "password";

                            passwordInput.setAttribute(
                                "type",
                                type
                            );

                        }
                    );

                </script>

</body>

</html>