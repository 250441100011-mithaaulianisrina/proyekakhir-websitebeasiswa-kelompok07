<?php

include '../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// CEK LOGIN
// ======================================

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;

}

// ======================================
// CEK ROLE ADMIN
// ======================================

if ($_SESSION['role'] != 'admin') {

    header("Location: ../index.php");
    exit;

}

// ======================================
// AMBIL DATA ADMIN
// ======================================

$id_admin = $_SESSION['id_user'];

$queryAdmin = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$queryAdmin->execute([
    'id' => $id_admin
]);

$admin = $queryAdmin->fetch();

// ======================================
// TOTAL USER
// ======================================

$totalUser = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE role = 'user'
")->fetch();

// ======================================
// TOTAL BEASISWA
// ======================================

$totalBeasiswa = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
")->fetch();

// ======================================
// TOTAL UNIVERSITAS
// ======================================

$totalUniversitas = $conn->query("
    SELECT COUNT(DISTINCT universitas) as total
    FROM scholarships
")->fetch();

// ======================================
// USER TERBARU
// ======================================

$userTerbaru = $conn->query("
    SELECT *
    FROM users
    WHERE role = 'user'
    ORDER BY created_at DESC
    LIMIT 5
");

// ======================================
// BEASISWA TERBARU
// ======================================

$beasiswaTerbaru = $conn->query("
    SELECT *
    FROM scholarships
    ORDER BY created_at DESC
    LIMIT 5
");

// ======================================
// STATISTIK TAMBAHAN
// ======================================

$totalBuka = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE status = 'Buka'
")->fetch();

$totalTutup = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE status = 'Tutup'
")->fetch();

$totalFullyFunded = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE tipe = 'Fully Funded'
")->fetch();

$totalLuarNegeri = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE negara = 'Luar Negeri'
")->fetch();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Dashboard Admin | ScholarWorld
    </title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

            font-family: 'Poppins', sans-serif;

            background:
                linear-gradient(135deg,
                    #0F0E47 0%,
                    #272757 25%,
                    #384959 60%,
                    #517891 100%);

            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #57B9FF,
                    #8686AC,
                    #0047AB);

            border-radius: 999px;
        }

        .glass {

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .10),
                    rgba(255, 255, 255, .04));

            backdrop-filter: blur(18px);

            border:
                1px solid rgba(173, 216, 230, .15);

            box-shadow:
                0 10px 40px rgba(0, 0, 0, .18);

        }

        .card-hover {

            transition: .35s ease;

        }

        .card-hover:hover {

            transform:
                translateY(-8px) scale(1.01);

            border-color:
                rgba(173, 216, 230, .35);

            box-shadow:
                0 20px 40px rgba(87, 185, 255, .15);

        }

        .glow {

            position: absolute;

            width: 350px;
            height: 350px;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .18;

        }
    </style>

</head>

<body class="text-white">

    <!-- GLOW -->
    <div class="glow bg-[#57B9FF] top-0 left-0">
    </div>

    <div class="glow bg-[#8686AC] bottom-0 right-0">
    </div>

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- CONTENT -->
    <main class="relative z-10 px-6 lg:px-12 py-10">

        <!-- HEADER -->
        <div class="grid xl:grid-cols-[1.5fr_.8fr] gap-8 items-stretch">

            <!-- WELCOME -->
            <div
                class="relative overflow-hidden rounded-[35px] border border-white/10 bg-gradient-to-br from-[#272757]/70 via-[#0047AB]/40 to-[#6A89A7]/40 p-8 md:p-10 h-full">

                <!-- GLOW -->
                <div class="absolute -top-16 -right-16 w-52 h-52 bg-cyan-400/20 blur-3xl rounded-full"></div>

                <div class="absolute -bottom-20 -left-10 w-52 h-52 bg-purple-500/20 blur-3xl rounded-full"></div>

                <div class="relative z-10">

                    <div
                        class="inline-flex items-center gap-3 bg-cyan-400/10 border border-cyan-400/20 px-5 py-3 rounded-full text-cyan-300 text-sm font-semibold">

                        <i class="bi bi-stars"></i>

                        Admin Control Panel

                    </div>

                    <h1 class="text-4xl md:text-5xl font-black mt-7 leading-tight">

                        Dashboard Admin

                    </h1>

                    <p class="text-slate-300 mt-5 text-lg leading-8 max-w-3xl">

                        Selamat datang kembali,
                        <span class="text-cyan-300 font-bold">
                            <?= $admin['nama_lengkap']; ?> !
                        </span>
                        </br>
                        Kelola seluruh data user, beasiswa,
                        universitas, dan sistem ScholarWorld
                        dengan lebih mudah dan modern.

                    </p>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-4 mt-8">

                        <a href="profile.php"
                            class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#90D5FF] to-[#57B9FF] text-slate-900 font-bold hover:scale-105 duration-300 shadow-lg shadow-cyan-500/20">

                            <i class="bi bi-person-circle mr-2"></i>
                            Profile Saya

                        </a>

                        <a href="edit_profile.php"
                            class="px-6 py-3 rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 duration-300 font-semibold">

                            <i class="bi bi-pencil-square mr-2"></i>
                            Edit Profile

                        </a>

                    </div>

                    <!-- MINI INFO -->
                    <div class="grid grid-cols-2 gap-5 mt-8">

                        <!-- SYSTEM -->
                        <div
                            class="rounded-3xl p-5 bg-gradient-to-br from-pink-500/20 via-purple-500/20 to-indigo-500/20 border border-pink-400/20 shadow-lg shadow-pink-500/10 hover:-translate-y-1 duration-300">

                            <div
                                class="w-14 h-14 rounded-2xl bg-pink-400/20 flex items-center justify-center text-pink-300 text-2xl mb-4">

                                <i class="bi bi-stars"></i>

                            </div>

                            <p class="text-pink-100 text-sm">
                                System Mode
                            </p>

                            <h3 class="text-xl font-black text-white mt-1">
                                Premium Admin
                            </h3>

                        </div>

                        <!-- SECURITY -->
                        <div
                            class="rounded-3xl p-5 bg-gradient-to-br from-amber-400/20 via-orange-500/20 to-red-500/20 border border-orange-400/20 shadow-lg shadow-orange-500/10 hover:-translate-y-1 duration-300">

                            <div
                                class="w-14 h-14 rounded-2xl bg-orange-400/20 flex items-center justify-center text-orange-200 text-2xl mb-4">

                                <i class="bi bi-shield-lock-fill"></i>

                            </div>

                            <p class="text-orange-100 text-sm">
                                Security Level
                            </p>

                            <h3 class="text-xl font-black text-white mt-1">
                                High Protected
                            </h3>

                        </div>

                    </div>

                    <!-- ADMIN NOTE -->
                    <div
                        class="mt-5 rounded-3xl border border-cyan-400/10 bg-gradient-to-r from-cyan-500/10 via-sky-500/10 to-blue-500/10 p-5">

                        <div class="flex items-start gap-4">


                            <div>

                                <h3 class="text-lg font-bold text-white">
                                    ScholarWorld Administration Center
                                </h3>

                                <p class="text-slate-300 text-sm leading-7 mt-2 text-justify">

                                    Kelola seluruh sistem platform ScholarWorld mulai dari data pengguna,
                                    informasi beasiswa, data universitas, hingga pengaturan website secara
                                    menyeluruh. Pantau aktivitas sistem, lakukan pengelolaan data dengan
                                    lebih efisien, serta pastikan seluruh layanan berjalan optimal melalui
                                    dashboard yang modern, aman, responsif, dan terintegrasi dalam satu
                                    pusat kendali administrasi.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- PROFILE CARD -->
            <div
                class="relative overflow-hidden rounded-[35px] border border-white/10 bg-gradient-to-br from-[#272757] via-[#384959] to-[#0F0E47] p-8 h-full flex flex-col justify-between">

                <!-- GLOW -->
                <div class="absolute top-0 right-0 w-44 h-44 bg-pink-500/10 rounded-full blur-3xl"></div>

                <div class="relative z-10">

                    <div class="flex items-center gap-5">

                        <img src="../assets/images/<?= $admin['foto']; ?>"
                            class="w-28 h-28 rounded-3xl object-cover border-4 border-cyan-400/30 shadow-2xl shadow-cyan-500/20">

                        <div>

                            <h2 class="text-2xl font-black">

                                <?= $admin['nama_lengkap']; ?>

                            </h2>

                            <p class="text-cyan-300 mt-1">

                                <?= $admin['username']; ?>

                            </p>

                            <div
                                class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-full bg-emerald-400/10 text-emerald-300 text-sm font-semibold">

                                <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>

                                <?= $admin['status']; ?>

                            </div>

                        </div>

                    </div>

                    <!-- INFO -->
                    <div class="grid grid-cols-2 gap-4 mt-8">

                        <div class="rounded-2xl bg-cyan-400/10 border border-cyan-400/10 p-4">

                            <p class="text-slate-400 text-sm">
                                Role
                            </p>

                            <h3 class="font-bold text-cyan-300 mt-1 uppercase">
                                <?= $admin['role']; ?>
                            </h3>

                        </div>

                        <div class="rounded-2xl bg-pink-400/10 border border-pink-400/10 p-4">

                            <p class="text-slate-400 text-sm">
                                Last Login
                            </p>

                            <h3 class="font-bold text-pink-300 mt-1 text-sm">

                                <?= $admin['last_login']
                                    ? date('d M Y H:i', strtotime($admin['last_login']))
                                    : 'Belum Ada'; ?>

                            </h3>

                        </div>

                    </div>

                    <!-- ADMIN DESCRIPTION -->
                    <div class="mt-7 rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div class="flex items-start gap-4">

                            <div>

                                <h3 class="font-bold text-lg text-white text-center">
                                    Administrator ScholarWorld
                                </h3>

                                <p class="text-slate-300 leading-8 text-sm mt-4 text-justify">

                                    Anda memiliki akses penuh untuk mengelola seluruh sistem
                                    ScholarWorld mulai dari data user, beasiswa, universitas,
                                    hingga pengaturan platform secara aman dan terintegrasi.

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- ACCESS -->
                    <div
                        class="mt-5 rounded-2xl bg-gradient-to-r from-purple-500/10 via-pink-500/10 to-orange-500/10 border border-pink-400/10 p-5">

                        <div class="flex items-center gap-4">

                            <div
                                class="w-12 h-12 min-w-[48px] rounded-2xl bg-pink-400/20 flex items-center justify-center text-pink-300 text-xl">

                                <i class="bi bi-shield-check"></i>

                            </div>

                            <div class="leading-tight">

                                <p class="text-sm text-slate-300">
                                    Access
                                </p>

                                <h4 class="font-bold text-white mt-1">
                                    Full Control
                                </h4>

                            </div>

                        </div>

                    </div>

                    <!-- ACTIVITY -->
                    <div
                        class="mt-5 rounded-2xl bg-gradient-to-r from-purple-500/10 via-pink-500/10 to-orange-500/10 border border-pink-400/10 p-5">

                        <div class="flex items-center gap-4">

                            <div
                                class="w-12 h-12 min-w-[48px] rounded-2xl bg-pink-400/20 flex items-center justify-center text-pink-300 text-xl">

                                <i class="bi bi-lightning-charge-fill"></i>

                            </div>

                            <div class="leading-tight">

                                <p class="text-sm text-slate-300">
                                    Administrator Activity
                                </p>

                                <h4 class="font-bold text-white mt-1">
                                    System Monitoring Active 24/7
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        </div>

        </div>

        <!-- MAIN STAT -->
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-7 mt-12">

            <!-- USER -->
            <div class="glass rounded-[32px] p-8 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Total User
                        </p>

                        <h2 class="text-5xl font-black mt-5">

                            <?php echo $totalUser['total']; ?>

                        </h2>

                    </div>

                    <div
                        class="w-20 h-20 rounded-3xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-3xl">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

            </div>

            <!-- BEASISWA -->
            <div class="glass rounded-[32px] p-8 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Total Beasiswa
                        </p>

                        <h2 class="text-5xl font-black mt-5">

                            <?php echo $totalBeasiswa['total']; ?>

                        </h2>

                    </div>

                    <div
                        class="w-20 h-20 rounded-3xl bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-3xl">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>

                </div>

            </div>

            <!-- UNIVERSITAS -->
            <div class="glass rounded-[32px] p-8 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Total Universitas
                        </p>

                        <h2 class="text-5xl font-black mt-5">

                            <?php echo $totalUniversitas['total']; ?>

                        </h2>

                    </div>

                    <div
                        class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center text-3xl">

                        <i class="fa-solid fa-building-columns"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- EXTRA STAT -->
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-7 mt-10">

            <div class="glass rounded-[30px] p-7 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Beasiswa Buka
                        </p>

                        <h2 class="text-4xl font-black text-green-400 mt-4">

                            <?php echo $totalBuka['total']; ?>

                        </h2>

                    </div>

                    <i class="bi bi-check-circle-fill text-4xl text-green-400">
                    </i>

                </div>

            </div>

            <div class="glass rounded-[30px] p-7 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Beasiswa Tutup
                        </p>

                        <h2 class="text-4xl font-black text-red-400 mt-4">

                            <?php echo $totalTutup['total']; ?>

                        </h2>

                    </div>

                    <i class="bi bi-x-circle-fill text-4xl text-red-400">
                    </i>

                </div>

            </div>

            <div class="glass rounded-[30px] p-7 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Fully Funded
                        </p>

                        <h2 class="text-4xl font-black text-cyan-400 mt-4">

                            <?php echo $totalFullyFunded['total']; ?>

                        </h2>

                    </div>

                    <i class="bi bi-award-fill text-4xl text-cyan-400">
                    </i>

                </div>

            </div>

            <div class="glass rounded-[30px] p-7 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-300">
                            Luar Negeri
                        </p>

                        <h2 class="text-4xl font-black text-purple-400 mt-4">

                            <?php echo $totalLuarNegeri['total']; ?>

                        </h2>

                    </div>

                    <i class="bi bi-airplane-fill text-4xl text-purple-400">
                    </i>

                </div>

            </div>

        </div>

        <!-- QUICK INFO -->
        <div class="mt-14">

            <h2 class="text-3xl font-black mb-8">

                Quick Info Admin
            </h2>

            <div class="grid lg:grid-cols-3 gap-7">

                <div class="glass rounded-[30px] p-8">

                    <div
                        class="w-16 h-16 rounded-2xl bg-cyan-400/20 flex items-center justify-center text-cyan-300 text-3xl mb-6">

                        <i class="bi bi-person-badge-fill"></i>

                    </div>

                    <h3 class="text-2xl font-bold">

                        Data Admin
                    </h3>

                    <div class="space-y-3 mt-6 text-slate-300">

                        <p>
                            Username :
                            <span class="text-white">
                                <?php echo $admin['username']; ?>
                            </span>
                        </p>

                        <p>
                            Email :
                            <span class="text-white">
                                <?php echo $admin['email']; ?>
                            </span>
                        </p>

                        <p>
                            Universitas :
                            <span class="text-white">
                                <?php echo $admin['universitas']; ?>
                            </span>
                        </p>

                    </div>

                </div>

                <div class="glass rounded-[30px] p-8">

                    <div
                        class="w-16 h-16 rounded-2xl bg-purple-400/20 flex items-center justify-center text-purple-300 text-3xl mb-6">

                        <i class="bi bi-graph-up-arrow"></i>

                    </div>

                    <h3 class="text-2xl font-bold">

                        Aktivitas Sistem
                    </h3>

                    <div class="space-y-4 mt-6 text-slate-300 leading-7">

                        <p>
                            Total user aktif saat ini mencapai
                            <span class="text-cyan-300 font-bold">
                                <?php echo $totalUser['total']; ?>
                            </span>
                            pengguna.
                        </p>

                        <p>
                            Terdapat
                            <span class="text-cyan-300 font-bold">
                                <?php echo $totalBeasiswa['total']; ?>
                            </span>
                            program beasiswa yang tersedia.
                        </p>

                    </div>

                </div>

                <div class="glass rounded-[30px] p-8">

                    <div
                        class="w-16 h-16 rounded-2xl bg-orange-400/20 flex items-center justify-center text-orange-300 text-3xl mb-6">

                        <i class="bi bi-lightning-charge-fill"></i>

                    </div>

                    <h3 class="text-2xl font-bold">

                        Quick Action
                    </h3>

                    <div class="grid grid-cols-2 gap-4 mt-7">

                        <a href="users.php"
                            class="bg-white/5 hover:bg-cyan-400/10 border border-white/10 rounded-2xl p-4 text-center duration-300">

                            <i class="bi bi-people-fill text-cyan-300 text-2xl">
                            </i>

                            <p class="mt-3 text-sm">
                                Manage User
                            </p>

                        </a>

                        <a href="beasiswa.php"
                            class="bg-white/5 hover:bg-purple-400/10 border border-white/10 rounded-2xl p-4 text-center duration-300">

                            <i class="bi bi-mortarboard-fill text-purple-300 text-2xl">
                            </i>

                            <p class="mt-3 text-sm">
                                Beasiswa
                            </p>

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- DATA -->
        <div class="grid xl:grid-cols-2 gap-10 mt-14">

            <!-- USER -->
            <div class="glass rounded-[35px] p-10">

                <div class="flex items-center justify-between mb-8">

                    <h2 class="text-3xl font-black">

                        User Terbaru

                    </h2>

                    <a href="users.php" class="text-cyan-300 font-semibold">

                        Lihat Semua

                    </a>

                </div>

                <div class="space-y-5">

                    <?php foreach ($userTerbaru as $user): ?>

                        <div class="bg-white/5 rounded-2xl p-5 flex items-center justify-between">

                            <div class="flex items-center gap-4">

                                <img src="../assets/images/<?php echo $user['foto']; ?>"
                                    class="w-14 h-14 rounded-full object-cover object-top">

                                <div>

                                    <h3 class="font-bold">

                                        <?php echo $user['nama_lengkap']; ?>

                                    </h3>

                                    <p class="text-slate-400 text-sm mt-1">

                                        <?php echo $user['universitas']; ?>

                                    </p>

                                </div>

                            </div>

                            <span class="bg-cyan-400/10 text-cyan-300 px-4 py-2 rounded-xl text-sm">

                                <?php echo $user['jenjang']; ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- BEASISWA -->
            <div class="glass rounded-[35px] p-10">

                <div class="flex items-center justify-between mb-8">

                    <h2 class="text-3xl font-black">

                        Beasiswa Terbaru

                    </h2>

                    <a href="beasiswa.php" class="text-cyan-300 font-semibold">

                        Lihat Semua

                    </a>

                </div>

                <div class="space-y-5">

                    <?php foreach ($beasiswaTerbaru as $beasiswa): ?>

                        <div class="bg-white/5 rounded-2xl p-5">

                            <div class="flex items-start justify-between gap-5">

                                <div>

                                    <h3 class="font-bold text-lg">

                                        <?php echo $beasiswa['judul']; ?>

                                    </h3>

                                    <p class="text-slate-400 mt-2">

                                        <?php echo $beasiswa['negara']; ?>

                                    </p>

                                </div>

                                <span
                                    class="bg-purple-400/10 text-purple-300 px-4 py-2 rounded-xl text-sm whitespace-nowrap">

                                    <?php echo $beasiswa['jenjang']; ?>

                                </span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>