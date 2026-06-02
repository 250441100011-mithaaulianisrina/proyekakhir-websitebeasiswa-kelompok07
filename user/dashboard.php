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
// CEK ROLE
// ======================================

if ($_SESSION['role'] != 'user') {

    header("Location: ../login.php");
    exit;
}

// ======================================
// DATA USER
// ======================================

$nama = $_SESSION['nama_lengkap'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
$foto = $_SESSION['foto'];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Dashboard User | ScholarWorld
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

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
            background: #020617;
        }

        .navbar-blur {

            backdrop-filter: blur(18px);

            background:
                rgba(15, 23, 42, .88);

            border-bottom:
                1px solid rgba(255, 255, 255, .08);

        }

        .menu-link {

            position: relative;

            transition: .3s;

        }

        .menu-link::after {

            content: '';

            position: absolute;

            left: 0;

            bottom: -6px;

            width: 0%;

            height: 3px;

            background: #42EAFF;

            border-radius: 999px;

            transition: .3s;

        }

        .menu-link:hover::after {

            width: 100%;

        }

        .menu-link:hover {

            color: #90D5FF;

        }

        .glass {

            background:
                rgba(255, 255, 255, .07);

            border:
                1px solid rgba(255, 255, 255, .08);

            backdrop-filter: blur(18px);

        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .25;

        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background: #42EAFF;

            border-radius: 999px;

        }
    </style>

</head>

<body>

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-400 w-[300px] h-[300px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full z-50 navbar-blur">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="flex items-center justify-between h-20">

                <!-- LOGO -->
                <a href="../index.php" class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br
                    from-cyan-400 to-blue-600
                    flex items-center justify-center
                    text-white text-2xl shadow-xl">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>

                    <div>

                        <h1 class="text-2xl font-black text-white">

                            ScholarWorld

                        </h1>

                        <p class="text-xs text-cyan-200 -mt-1">

                            User Dashboard

                        </p>

                    </div>

                </a>

                <!-- MENU -->
                <div class="hidden lg:flex items-center justify-center flex-1 gap-8">

                    <a href="../index.php" class="menu-link text-white font-medium">

                        Home

                    </a>

                    <a href="../beasiswa.php" class="menu-link text-white font-medium">

                        Beasiswa

                    </a>

                    <a href="../negara.php" class="menu-link text-white font-medium">

                        Negara

                    </a>

                    <a href="../universitas.php" class="menu-link text-white font-medium">

                        Universitas

                    </a>

                    <a href="../tentang.php" class="menu-link text-white font-medium">

                        Tentang

                    </a>

                    <a href="#kontak" class="menu-link text-white font-medium">
                        Kontak
                    </a>

                </div>

                <!-- PROFILE -->
                <div class="flex items-center gap-5">

                    <div class="hidden md:block text-right">

                        <h3 class="text-white font-bold">

                            <?php echo $nama; ?>

                        </h3>

                        <p class="text-cyan-200 text-sm">

                            <?php echo $username; ?>

                        </p>

                    </div>

                    <img src="../assets/images/<?php echo $foto; ?>"
                        class="w-12 h-12 rounded-full object-cover object-top border-2 border-cyan-400">

                    <a href="#" onclick="confirmLogout(event)" class="bg-gradient-to-r from-cyan-400 to-blue-500
                        px-5 py-3 rounded-2xl text-[#020617]
                        font-bold hover:scale-105 duration-300">

                        Logout

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- HERO -->
    <section class="pt-36 pb-20 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT -->
                <div>

                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-cyan-200 mb-8">

                        <span class="w-3 h-3 bg-green-400 rounded-full animate-pulse">
                        </span>

                        Welcome Back,
                        <?php echo $username; ?>!

                    </div>

                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        <span class="text-[#FFBF00]">Selamat Datang</span>,
                        <br>

                        di

                        <span class="text-cyan-300">

                            ScholarWorld

                        </span>

                        !

                    </h1>

                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify">

                        Temukan berbagai program beasiswa terbaik
                        dari universitas dunia, pemerintah,
                        dan organisasi internasional untuk
                        masa depan akademikmu.

                    </p>

                    <div class="flex flex-wrap gap-5 mt-10">

                        <a href="../beasiswa.php" class="bg-gradient-to-r from-cyan-400 to-blue-500
                            px-8 py-4 rounded-2xl text-[#020617]
                            font-bold hover:scale-105 duration-300 shadow-xl">

                            Jelajahi Beasiswa

                        </a>

                        <a href="profile.php" class="border border-cyan-300
                            px-8 py-4 rounded-2xl text-cyan-200
                            font-semibold hover:bg-cyan-300
                            hover:text-[#020617]
                            duration-300">

                            Lihat Profil

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="glass rounded-[35px] p-10">

                    <div class="flex items-center gap-6">

                        <img src="../assets/images/<?php echo $foto; ?>"
                            class="w-28 h-28 rounded-full object-cover object-top border-4 border-cyan-400">

                        <div>

                            <h2 class="text-3xl font-black text-white">

                                <?php echo $nama; ?>

                            </h2>

                            <p class="text-cyan-200 mt-2">

                                <?php echo $email; ?>

                            </p>

                            <span
                                class="inline-block mt-4 bg-cyan-400/20 text-cyan-300 px-4 py-2 rounded-full text-sm font-semibold">

                                USER ACCOUNT

                            </span>

                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-5 mt-10">

                        <div class="glass rounded-3xl p-6">

                            <h3 class="text-white text-lg font-semibold">

                                Beasiswa

                            </h3>

                            <p class="text-4xl font-black text-cyan-300 mt-3">

                                41+

                            </p>

                        </div>

                        <div class="glass rounded-3xl p-6">

                            <h3 class="text-white text-lg font-semibold">

                                Universitas

                            </h3>

                            <p class="text-4xl font-black text-cyan-300 mt-3">

                                33+

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FEATURE -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <h2 class="text-4xl font-black text-white">

                    Fitur ScholarWorld

                </h2>

                <p class="text-blue-100 mt-4 text-lg">

                    Nikmati berbagai fitur premium untuk
                    perjalanan akademikmu.

                </p>

            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <!-- CARD 1 -->
                <div class="glass rounded-[35px] p-8 hover:-translate-y-2 
                hover:shadow-cyan-500/20 hover:shadow-2xl
                duration-300 border border-cyan-400/10">

                    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br
                    from-cyan-300 to-cyan-500
                    flex items-center justify-center
                    text-[#020617] text-3xl shadow-xl mb-7">

                        <i class="fa-solid fa-bookmark"></i>

                    </div>

                    <h3 class="text-2xl font-bold text-white mb-4">

                        Simpan Beasiswa

                    </h3>

                    <p class="text-blue-100 leading-8">

                        Bookmark beasiswa favoritmu
                        dan akses kapan saja melalui dashboard.

                    </p>

                </div>

                <!-- CARD 2 -->
                <div class="glass rounded-[35px] p-8 hover:-translate-y-2 
                hover:shadow-blue-500/20 hover:shadow-2xl
                duration-300 border border-blue-400/10">

                    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br
                    from-blue-400 to-blue-600
                    flex items-center justify-center
                    text-white text-3xl shadow-xl mb-7">

                        <i class="fa-solid fa-globe"></i>

                    </div>

                    <h3 class="text-2xl font-bold text-white mb-4">

                        Universitas Dunia

                    </h3>

                    <p class="text-blue-100 leading-8">

                        Temukan universitas terbaik
                        dari berbagai negara dengan informasi lengkap.

                    </p>

                </div>

                <!-- CARD 3 -->
                <div class="glass rounded-[35px] p-8 hover:-translate-y-2 
                hover:shadow-purple-500/20 hover:shadow-2xl
                duration-300 border border-purple-400/10">

                    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br
                    from-purple-400 to-purple-600
                    flex items-center justify-center
                    text-white text-3xl shadow-xl mb-7">

                        <i class="fa-solid fa-user-graduate"></i>

                    </div>

                    <h3 class="text-2xl font-bold text-white mb-4">

                        Dashboard Personal

                    </h3>

                    <p class="text-blue-100 leading-8">

                        Kelola profile, akun,
                        dan aktivitasmu dengan mudah.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- ====================================== -->
    <!-- QUICK ACCESS -->
    <!-- ====================================== -->

    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="text-center mb-14">

                <h2 class="text-4xl font-black text-white">

                    Quick Access

                </h2>

                <p class="text-blue-100 mt-4 text-lg">

                    Akses cepat berbagai fitur ScholarWorld.

                </p>

            </div>

            <!-- GRID -->
            <div class="grid md:grid-cols-5 gap-7">

                <!-- CARD -->
                <a href="../beasiswa.php"
                    class="glass rounded-[30px] p-8 hover:-translate-y-2 hover:shadow-cyan-500/20 hover:shadow-2xl duration-300 block border border-cyan-400/10">

                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br
                    from-cyan-300 to-cyan-500
                    flex items-center justify-center
                    text-[#020617] text-2xl mb-6 shadow-lg shadow-cyan-500/30">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>

                    <h3 class="text-white font-bold text-xl mb-3">

                        Semua Beasiswa

                    </h3>

                    <p class="text-blue-100 leading-7">

                        Jelajahi seluruh program beasiswa dunia.

                    </p>

                </a>

                <!-- CARD -->
                <a href="../negara.php"
                    class="glass rounded-[30px] p-8 hover:-translate-y-2 hover:shadow-blue-500/20 hover:shadow-2xl duration-300 block border border-blue-400/10">

                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br
                    from-blue-400 to-blue-600
                    flex items-center justify-center
                    text-white text-2xl mb-6 shadow-lg shadow-blue-500/30">

                        <i class="fa-solid fa-earth-asia"></i>

                    </div>

                    <h3 class="text-white font-bold text-xl mb-3">

                        Negara Tujuan

                    </h3>

                    <p class="text-blue-100 leading-7">

                        Cari negara terbaik untuk studi impianmu.

                    </p>

                </a>

                <!-- CARD -->
                <a href="../universitas.php"
                    class="glass rounded-[30px] p-8 hover:-translate-y-2 hover:shadow-indigo-500/20 hover:shadow-2xl duration-300 block border border-indigo-400/10">

                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br
                    from-indigo-400 to-indigo-600
                    flex items-center justify-center
                    text-white text-2xl mb-6 shadow-lg shadow-indigo-500/30">

                        <i class="fa-solid fa-building-columns"></i>

                    </div>

                    <h3 class="text-white font-bold text-xl mb-3">

                        Universitas

                    </h3>

                    <p class="text-blue-100 leading-7">

                        Temukan universitas top dunia terbaik.

                    </p>

                </a>

                <!-- CARD -->
                <a href="profile.php"
                    class="glass rounded-[30px] p-8 hover:-translate-y-2 hover:shadow-purple-500/20 hover:shadow-2xl duration-300 block border border-purple-400/10">

                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br
                    from-purple-400 to-purple-600
                    flex items-center justify-center
                    text-white text-2xl mb-6 shadow-lg shadow-purple-500/30">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <h3 class="text-white font-bold text-xl mb-3">

                        Profil Saya

                    </h3>

                    <p class="text-blue-100 leading-7">

                        Kelola data akun dan informasi pribadimu.

                    </p>

                </a>

                <!-- CARD -->
                <a href="bookmark.php"
                    class="glass rounded-[30px] p-8 hover:-translate-y-2 hover:shadow-emerald-500/20 hover:shadow-2xl duration-300 block border border-emerald-400/10">

                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br
                    from-emerald-400 to-emerald-600
                    flex items-center justify-center
                    text-white text-2xl mb-6 shadow-lg shadow-emerald-500/30">

                        <i class="fa-solid fa-bookmark"></i>

                    </div>

                    <h3 class="text-white font-bold text-xl mb-3">

                        Bookmark Saya

                    </h3>

                    <p class="text-blue-100 leading-7">

                        Lihat semua beasiswa favorit
                        yang sudah kamu simpan.

                    </p>

                </a>

            </div>

        </div>

    </section>

    <!-- ====================================== -->
    <!-- MOTIVATION -->
    <!-- ====================================== -->

    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="glass rounded-[35px] p-12 text-center">

                <div class="w-24 h-24 rounded-full
                bg-gradient-to-br from-cyan-400 to-blue-500
                flex items-center justify-center
                text-[#020617] text-4xl mx-auto mb-8">

                    <i class="fa-solid fa-quote-left"></i>

                </div>

                <h2 class="text-4xl font-black text-white leading-tight">

                    “Education is the passport
                    to the future.”

                </h2>

                <p class="text-cyan-200 text-xl mt-6">

                    — Malcolm X

                </p>

            </div>

        </div>

    </section>

    <!-- MODAL LOGOUT -->
    <div id="logoutModal" class="fixed inset-0 bg-black/70 backdrop-blur-md
    hidden items-center justify-center z-[9999]">

        <div class="bg-slate-900 p-8 rounded-3xl
        max-w-md w-full text-center border border-cyan-400/20">

            <i class="fa-solid fa-right-from-bracket
            text-red-400 text-5xl mb-5"></i>

            <h2 class="text-2xl font-bold text-white">
                Konfirmasi Logout
            </h2>

            <p class="text-slate-300 mt-4">

                Apakah Anda yakin ingin keluar dari akun

                <span class="text-cyan-300 font-bold">

                    <?= htmlspecialchars($nama) ?>

                </span>

                ?

            </p>

            <div class="flex gap-4 mt-8">

                <button onclick="closeLogoutModal()" class="flex-1 py-3 rounded-xl
                bg-slate-700 text-white">

                    Batal

                </button>

                <a href="../logout.php" class="flex-1 py-3 rounded-xl
                bg-red-500 text-white">

                    Logout

                </a>

            </div>

        </div>

    </div>

    <script>

        function confirmLogout(e) {

            e.preventDefault();

            document
                .getElementById('logoutModal')
                .classList.remove('hidden');

            document
                .getElementById('logoutModal')
                .classList.add('flex');
        }

        function closeLogoutModal() {

            document
                .getElementById('logoutModal')
                .classList.remove('flex');

            document
                .getElementById('logoutModal')
                .classList.add('hidden');
        }

    </script>

    <!-- FOOTER -->
    <?php include '../includes/footer.php'; ?>

</body>

</html>