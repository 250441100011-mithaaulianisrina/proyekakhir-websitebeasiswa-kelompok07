<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLogin = isset($_SESSION['login']);

?>

<!-- TAILWIND -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- GOOGLE FONT -->
<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    html {
        scroll-behavior: smooth;
    }

    .navbar-blur {
        backdrop-filter: blur(18px);
        background: rgba(15, 14, 71, 0.88);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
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
        background: #57B9FF;
        border-radius: 20px;
        transition: .3s;
    }

    .menu-link:hover::after {
        width: 100%;
    }

    .menu-link:hover {
        color: #90D5FF;
    }

    .btn-login {
        background: linear-gradient(135deg, #0047AB, #57B9FF);
        transition: .3s;
        box-shadow: 0 10px 25px rgba(87, 185, 255, .35);
    }

    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(87, 185, 255, .45);
    }
</style>

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 navbar-blur">

    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="flex items-center justify-between h-20">

            <!-- LOGO -->
            <a href="index.php" class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl
                bg-gradient-to-br from-blue-400 to-blue-700
                flex items-center justify-center
                text-white text-2xl shadow-xl">

                    <i class="fa-solid fa-graduation-cap"></i>

                </div>

                <div>

                    <h1 class="text-2xl font-black text-white tracking-wide">
                        ScholarWorld
                    </h1>

                    <p class="text-xs text-blue-200 -mt-1">
                        Scholarship Information Platform
                    </p>

                </div>

            </a>

            <!-- MENU -->
            <div class="hidden lg:flex items-center gap-10">

                <a href="index.php" class="menu-link text-white font-medium">

                    Home

                </a>

                <a href="beasiswa.php" class="menu-link text-white font-medium">

                    Beasiswa

                </a>

                <a href="negara.php" class="menu-link text-white font-medium">

                    Negara

                </a>

                <a href="universitas.php" class="menu-link text-white font-medium">

                    Universitas

                </a>

                <a href="tentang.php" class="menu-link text-white font-medium">

                    Tentang

                </a>

                <a href="#kontak" class="menu-link text-white font-medium">
                    Kontak
                </a>

            </div>

            <!-- BUTTON -->
            <div class="hidden lg:flex items-center gap-4">

                <?php if (!$isLogin) { ?>

                    <!-- LOGIN -->
                    <a href="login.php" class="px-6 py-3 rounded-2xl
        text-white font-semibold btn-login">

                        Login

                    </a>

                    <!-- REGISTER -->
                    <a href="register.php" class="px-6 py-3 rounded-2xl
        bg-white text-[#0F0E47]
        font-semibold hover:scale-105
        transition duration-300">

                        Register

                    </a>

                <?php } else { ?>

                    <!-- AKUN SAYA -->
                    <a href="user/dashboard.php" class="px-6 py-3 rounded-2xl
                    bg-white text-[#0F0E47]
                    font-semibold hover:scale-105
                    transition duration-300">

                        Akun Saya

                    </a>

                    <a href="#" onclick="confirmLogout(event)" class="px-6 py-3 rounded-2xl
                     text-white font-semibold btn-login">

                        Logout

                    </a>

                <?php } ?>

            </div>

            <!-- MOBILE BUTTON -->
            <button id="menuButton" class="lg:hidden text-white text-2xl">

                <i class="fa-solid fa-bars"></i>

            </button>

        </div>

    </div>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="hidden lg:hidden px-6 pb-6">

        <div class="flex flex-col gap-5 pt-5">

            <a href="index.php" class="text-white">

                Home

            </a>

            <a href="beasiswa.php" class="text-white">

                Beasiswa

            </a>

            <a href="negara.php" class="text-white">

                Negara

            </a>

            <a href="universitas.php" class="text-white">

                Universitas

            </a>

            <a href="tentang.php" class="text-white">

                Tentang

            </a>

            <a href="kontak.php" class="text-white">

                Kontak

            </a>

            <hr class="border-white/20">

            <?php if (!$isLogin) { ?>

                <!-- LOGIN -->
                <a href="login.php" class="text-white">

                    Login

                </a>

                <!-- REGISTER -->
                <a href="register.php" class="text-white">

                    Register

                </a>

            <?php } else { ?>

                <!-- AKUN SAYA -->
                <a href="user/dashboard.php" class="text-white">

                    Akun Saya

                </a>

                <!-- LOGOUT -->
                <a href="#" onclick="confirmLogout(event)" class="text-white">

                    Logout

                </a>

            <?php } ?>

        </div>

    </div>

    <?php if ($isLogin): ?>

        <div id="logoutModal" class="fixed inset-0 z-[9999]
            bg-black/70 backdrop-blur-md
            hidden items-center justify-center p-5">

            <div class="w-full max-w-md
                bg-[#0F0E47]
                rounded-[30px]
                border border-white/10
                p-8 text-center
                shadow-2xl">

                <div class="w-20 h-20 mx-auto
                    rounded-full
                    bg-red-500/20
                    flex items-center justify-center
                    text-red-400 text-4xl">

                    <i class="fa-solid fa-right-from-bracket"></i>

                </div>

                <h2 class="text-2xl font-black text-white mt-6">

                    Konfirmasi Logout

                </h2>

                <p class="text-gray-300 mt-4 leading-7">

                    Apakah Anda yakin ingin keluar dari akun

                    <span class="font-bold text-cyan-300">
                        <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'User') ?>
                    </span>
                    ?

                </p>

                <div class="grid grid-cols-2 gap-4 mt-8">

                    <button onclick="closeLogoutModal()" class="py-3 rounded-2xl
                        bg-white/10 text-white
                        hover:bg-white/20 duration-300">

                        Batal

                    </button>

                    <a href="logout.php" class="py-3 rounded-2xl
                        bg-red-500 text-white
                        hover:bg-red-600 duration-300">

                        Logout

                    </a>

                </div>

            </div>

        </div>

    <?php endif; ?>

</nav>

<script>

    const menuButton =
        document.getElementById('menuButton');

    const mobileMenu =
        document.getElementById('mobileMenu');

    menuButton.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden');

    });

</script>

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