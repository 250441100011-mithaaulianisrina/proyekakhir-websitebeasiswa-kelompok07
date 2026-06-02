<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../config/app.php';

// ======================================
// CEK LOGIN ADMIN
// ======================================

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;
}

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
    LIMIT 1
");

$queryAdmin->execute([
    'id' => $id_admin
]);

$admin = $queryAdmin->fetch();

// ======================================
// HALAMAN AKTIF
// ======================================

$currentPage = basename($_SERVER['PHP_SELF']);

function activeMenu($page, $currentPage)
{
    return $page == $currentPage
        ? 'bg-cyan-400/15 text-cyan-300 border border-cyan-400/20 shadow-lg shadow-cyan-500/10'
        : 'text-slate-300 hover:bg-white/5 hover:text-white';
}

?>

<!-- ====================================== -->
<!-- TAILWIND -->
<!-- ====================================== -->

<script src="https://cdn.tailwindcss.com"></script>

<!-- ====================================== -->
<!-- GOOGLE FONT -->
<!-- ====================================== -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

<!-- ====================================== -->
<!-- ICON -->
<!-- ====================================== -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    html {
        scroll-behavior: smooth;
    }

    .admin-navbar {

        backdrop-filter: blur(24px);

        background:
            linear-gradient(135deg,
                rgba(2, 6, 23, 0.92),
                rgba(15, 23, 42, 0.90),
                rgba(30, 41, 59, 0.88));

        border-bottom: 1px solid rgba(255, 255, 255, 0.08);

        box-shadow:
            0 8px 40px rgba(0, 0, 0, 0.35),
            inset 0 -1px 0 rgba(255, 255, 255, 0.04);

    }

    .menu-item {
        position: relative;
        overflow: hidden;
    }

    .menu-item::before {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 0%;
        height: 2px;
        background: #22d3ee;
        transform: translateX(-50%);
        transition: .3s;
        border-radius: 50px;
    }

    .menu-item:hover::before {
        width: 65%;
    }

    .menu-item:hover {

        transform: translateY(-1px);

        background: rgba(255, 255, 255, 0.05);

    }

    .profile-dropdown {
        transform: translateY(15px);
        opacity: 0;
        visibility: hidden;
        transition: .3s ease;
        backdrop-filter: blur(30px);

        box-shadow:
            0 20px 60px rgba(0, 0, 0, 0.45),
            0 0 40px rgba(34, 211, 238, 0.08);
    }

    .profile-group:hover .profile-dropdown {
        transform: translateY(0px);
        opacity: 1;
        visibility: visible;
    }

    .mobileMenuAnimate {
        animation: mobileFade .3s ease;
    }

    @keyframes mobileFade {

        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0px);
        }

    }
</style>

<!-- ====================================== -->
<!-- NAVBAR -->
<!-- ====================================== -->

<nav class="sticky top-0 z-50 w-full admin-navbar">

    <!-- GLOW -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">

        <div class="absolute -top-10 left-20 w-52 h-52 bg-cyan-500/10 blur-3xl rounded-full">
        </div>

        <div class="absolute top-0 right-20 w-52 h-52 bg-blue-500/10 blur-3xl rounded-full">
        </div>

    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="h-20 flex items-center justify-between gap-4">

            <!-- ====================================== -->
            <!-- LEFT -->
            <!-- ====================================== -->

            <div class="flex items-center gap-5 min-w-0">

                <!-- LOGO -->
                <a href="dashboard.php" class="flex items-center gap-3 shrink-0">

                    <div
                        class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-400 via-blue-500 to-cyan-300 flex items-center justify-center shadow-xl shadow-cyan-500/20 animate-pulse">
                        <i class="fa-solid fa-user-shield text-slate-900 text-lg">
                        </i>

                    </div>

                    <div class="hidden sm:block leading-tight">

                        <h1 class="text-white font-black text-xl tracking-wide">
                            ScholarWorld
                        </h1>

                        <p class="text-[11px] text-cyan-300 mt-0.5 tracking-wide">
                            Admin Control Panel
                        </p>

                    </div>

                </a>

                <!-- MENU -->
                <div class="hidden xl:flex items-center gap-1">

                    <!-- DASHBOARD -->
                    <a href="dashboard.php"
                        class="menu-item px-4 py-2.5 rounded-2xl text-sm font-semibold duration-300 flex items-center gap-2 <?= activeMenu('dashboard.php', $currentPage); ?>">

                        <i class="fa-solid fa-chart-line text-[13px]"></i>

                        Dashboard

                    </a>

                    <!-- USERS -->
                    <a href="users.php"
                        class="menu-item px-4 py-2.5 rounded-2xl text-sm font-semibold duration-300 flex items-center gap-2 <?= activeMenu('users.php', $currentPage); ?>">

                        <i class="fa-solid fa-users text-[13px]"></i>

                        Users

                    </a>

                    <!-- BEASISWA -->
                    <a href="beasiswa.php"
                        class="menu-item px-4 py-2.5 rounded-2xl text-sm font-semibold duration-300 flex items-center gap-2 <?= activeMenu('beasiswa.php', $currentPage); ?>">

                        <i class="fa-solid fa-graduation-cap text-[13px]"></i>

                        Beasiswa

                    </a>

                    <!-- NEGARA -->
                    <a href="negara.php"
                        class="menu-item px-4 py-2.5 rounded-2xl text-sm font-semibold duration-300 flex items-center gap-2 <?= activeMenu('negara.php', $currentPage); ?>">

                        <i class="fa-solid fa-earth-asia text-[13px]"></i>

                        Negara

                    </a>

                    <!-- PERTANYAAN -->
                    <a href="pertanyaan.php"
                        class="menu-item px-4 py-2.5 rounded-2xl text-sm font-semibold duration-300 flex items-center gap-2 <?= activeMenu('pertanyaan.php', $currentPage); ?>">

                        <i class="fa-solid fa-comments text-[13px]"></i>

                        Pertanyaan

                    </a>

                </div>

            </div>

            <!-- ====================================== -->
            <!-- RIGHT -->
            <!-- ====================================== -->

            <div class="flex items-center gap-3 shrink-0">

                <!-- STATUS -->
                <div
                    class="hidden md:flex items-center gap-3 px-4 py-2 rounded-2xl bg-emerald-500/10 border border-emerald-400/20 backdrop-blur-xl">

                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse">
                    </div>

                    <div class="leading-tight">

                        <p class="text-[11px] text-emerald-200">
                            Status
                        </p>

                        <h4 class="text-sm font-semibold text-emerald-300">
                            <?= $admin['status']; ?>
                        </h4>

                    </div>

                </div>

                <!-- PROFILE -->
                <div class="relative profile-group">

                    <button
                        class="flex items-center gap-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl px-3 py-2.5 duration-300 backdrop-blur-xl">

                        <!-- ICON -->
                        <div
                            class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-400 via-blue-500 to-cyan-300 flex items-center justify-center shadow-lg shadow-cyan-500/20 shrink-0">

                            <i class="fa-solid fa-user-shield text-slate-900 text-sm">
                            </i>

                        </div>

                        <!-- INFO -->
                        <div class="hidden lg:block text-left max-w-[150px]">

                            <h3 class="text-white font-bold text-sm truncate">

                                <?= $admin['nama_lengkap']; ?>

                            </h3>

                            <p class="text-cyan-300 text-[11px] mt-1 uppercase tracking-wide">

                                <?= $admin['role']; ?>

                            </p>

                        </div>

                        <!-- ICON -->
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs hidden lg:block">
                        </i>

                    </button>

                    <!-- ====================================== -->
                    <!-- DROPDOWN -->
                    <!-- ====================================== -->

                    <div
                        class="profile-dropdown absolute right-0 mt-4 w-[340px] rounded-3xl border border-white/10 bg-[#0f172a]/95 backdrop-blur-2xl shadow-2xl overflow-hidden">

                        <!-- TOP -->
                        <div
                            class="p-6 bg-gradient-to-br from-cyan-500/10 via-blue-500/5 to-purple-500/10 border-b border-white/10">

                            <div class="flex items-center gap-4">

                                <div
                                    class="w-16 h-16 rounded-3xl bg-gradient-to-br from-cyan-400 via-blue-500 to-cyan-300 flex items-center justify-center shadow-xl shadow-cyan-500/20">

                                    <i class="fa-solid fa-user-shield text-slate-900 text-2xl">
                                    </i>

                                </div>

                                <div class="min-w-0">

                                    <h2 class="text-white text-lg font-bold truncate">

                                        <?= $admin['nama_lengkap']; ?>

                                    </h2>

                                    <p class="text-cyan-300 text-sm truncate mt-1">

                                        <?= $admin['email']; ?>

                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- CONTENT -->
                        <div class="p-6 space-y-5">

                            <!-- UNIVERSITAS -->
                            <div class="flex items-start gap-4">

                                <div
                                    class="w-11 h-11 rounded-2xl bg-cyan-400/10 text-cyan-300 flex items-center justify-center shrink-0">

                                    <i class="fa-solid fa-building-columns">
                                    </i>

                                </div>

                                <div class="min-w-0">

                                    <p class="text-slate-400 text-xs uppercase tracking-wide">
                                        Universitas
                                    </p>

                                    <h4 class="text-white font-semibold truncate">

                                        <?= $admin['universitas']; ?>

                                    </h4>

                                </div>

                            </div>

                            <!-- JURUSAN -->
                            <div class="flex items-start gap-4">

                                <div
                                    class="w-11 h-11 rounded-2xl bg-cyan-400/10 text-cyan-300 flex items-center justify-center shrink-0">

                                    <i class="fa-solid fa-book">
                                    </i>

                                </div>

                                <div class="min-w-0">

                                    <p class="text-slate-400 text-xs uppercase tracking-wide">
                                        Jurusan
                                    </p>

                                    <h4 class="text-white font-semibold truncate">

                                        <?= $admin['jurusan']; ?>

                                    </h4>

                                </div>

                            </div>

                            <!-- JENJANG -->
                            <div class="flex items-start gap-4">

                                <div
                                    class="w-11 h-11 rounded-2xl bg-cyan-400/10 text-cyan-300 flex items-center justify-center shrink-0">

                                    <i class="fa-solid fa-layer-group">
                                    </i>

                                </div>

                                <div>

                                    <p class="text-slate-400 text-xs uppercase tracking-wide">
                                        Jenjang
                                    </p>

                                    <h4 class="text-white font-semibold">

                                        <?= $admin['jenjang']; ?>

                                    </h4>

                                </div>

                            </div>

                            <!-- LOGIN -->
                            <div class="flex items-start gap-4">

                                <div
                                    class="w-11 h-11 rounded-2xl bg-cyan-400/10 text-cyan-300 flex items-center justify-center shrink-0">

                                    <i class="fa-solid fa-clock-rotate-left">
                                    </i>

                                </div>

                                <div>

                                    <p class="text-slate-400 text-xs uppercase tracking-wide">
                                        Last Login
                                    </p>

                                    <h4 class="text-white font-semibold">

                                        <?= $admin['last_login']; ?>

                                    </h4>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="p-6 pt-0">

                            <a href="../logout.php" onclick="return confirmLogout(event)"
                                class="w-full flex items-center justify-center gap-3 bg-gradient-to-r from-red-500 via-pink-500 to-rose-500 hover:scale-[1.02] hover:shadow-2xl hover:shadow-red-500/30 text-white font-bold py-4 rounded-2xl duration-300 relative overflow-hidden group">

                                <i class="fa-solid fa-right-from-bracket">
                                </i>

                                Logout Administrator

                            </a>

                        </div>

                    </div>

                </div>

                <!-- MOBILE BUTTON -->
                <button id="mobileMenuButton"
                    class="xl:hidden w-11 h-11 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-white flex items-center justify-center duration-300">

                    <i class="fa-solid fa-bars text-lg">
                    </i>

                </button>

            </div>

        </div>

    </div>

    <!-- ====================================== -->
    <!-- MOBILE MENU -->
    <!-- ====================================== -->

    <div id="mobileMenu"
        class="hidden xl:hidden border-t border-white/10 bg-[#020617]/95 backdrop-blur-2xl mobileMenuAnimate">

        <div class="px-6 py-6 space-y-3">

            <!-- DASHBOARD -->
            <a href="dashboard.php"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl font-semibold duration-300 <?= activeMenu('dashboard.php', $currentPage); ?>">

                <i class="fa-solid fa-chart-line">
                </i>

                Dashboard

            </a>

            <!-- USERS -->
            <a href="users.php"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl font-semibold duration-300 <?= activeMenu('users.php', $currentPage); ?>">

                <i class="fa-solid fa-users">
                </i>

                Users

            </a>

            <!-- BEASISWA -->
            <a href="beasiswa.php"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl font-semibold duration-300 <?= activeMenu('beasiswa.php', $currentPage); ?>">

                <i class="fa-solid fa-graduation-cap">
                </i>

                Beasiswa

            </a>

            <!-- NEGARA -->
            <a href="negara.php"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl font-semibold duration-300 <?= activeMenu('negara.php', $currentPage); ?>">

                <i class="fa-solid fa-earth-asia">
                </i>

                Negara

            </a>

            <!-- PERTANYAAN -->
            <a href="pertanyaan.php"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl font-semibold duration-300 <?= activeMenu('pertanyaan.php', $currentPage); ?>">

                <i class="fa-solid fa-comments">
                </i>

                Pertanyaan

            </a>

            </a>

            <!-- STATUS -->
            <div
                class="flex items-center justify-between px-5 py-4 rounded-2xl bg-emerald-500/10 border border-emerald-400/20 mt-5">

                <div class="flex items-center gap-3">

                    <div class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse">
                    </div>

                    <span class="text-emerald-300 font-medium">
                        <?= $admin['status']; ?>
                    </span>

                </div>

                <span class="text-xs text-emerald-200">
                    System Active
                </span>

            </div>

            <!-- LOGOUT -->
            <a href="../logout.php" onclick="return confirmLogout(event)"
                class="flex items-center justify-center gap-3 px-5 py-4 rounded-2xl bg-gradient-to-r from-red-500 via-pink-500 to-rose-500 text-white font-bold mt-4 hover:shadow-2xl hover:shadow-red-500/30 duration-300">
                <i class="fa-solid fa-right-from-bracket">
                </i>

                Logout

            </a>

        </div>

    </div>

</nav>

<!-- ====================================== -->
<!-- SCRIPT MOBILE MENU -->
<!-- ====================================== -->

<script>

    const mobileMenuButton =
        document.getElementById(
            'mobileMenuButton'
        );

    const mobileMenu =
        document.getElementById(
            'mobileMenu'
        );

    mobileMenuButton.addEventListener(
        'click',
        () => {

            mobileMenu.classList.toggle(
                'hidden'
            );

        }
    );

</script>

<script>

    function confirmLogout(event) {

        event.preventDefault();

        const confirmAction = confirm(
            "Apakah Anda yakin ingin logout dari Administrator ScholarWorld?"
        );

        if (confirmAction) {

            window.location.href = "../logout.php";

        }

        return false;
    }

</script>