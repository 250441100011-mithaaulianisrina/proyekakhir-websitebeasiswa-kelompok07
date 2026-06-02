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
// AMBIL DATA USER
// ======================================

$id_user = $_SESSION['id_user'];

$query = $conn->prepare("
    SELECT * FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id_user
]);

$user = $query->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    echo "Data user tidak ditemukan.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Profile User | ScholarWorld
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

        .glass {

            background:
                rgba(255, 255, 255, .07);

            border:
                1px solid rgba(255, 255, 255, .08);

            backdrop-filter:
                blur(18px);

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
    <div class="glow bg-cyan-400 w-[350px] h-[350px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full z-50
        backdrop-blur-xl
        bg-[#020617]/80
        border-b border-white/10">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="flex items-center justify-between h-20">

                <!-- LOGO -->
                <a href="dashboard.php" class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl
                        bg-gradient-to-br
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

                            User Profile

                        </p>

                    </div>

                </a>

                <!-- MENU -->
                <div class="flex items-center gap-5">

                    <a href="dashboard.php" class="px-6 py-3 rounded-2xl
                        border border-cyan-300
                        text-cyan-200 font-semibold
                        hover:bg-cyan-300
                        hover:text-[#020617]
                        duration-300">

                        Dashboard

                    </a>

                    <a href="edit_profile.php" class="px-6 py-3 rounded-2xl
                        bg-gradient-to-r
                        from-cyan-400 to-blue-500
                        text-[#020617]
                        font-bold
                        hover:scale-105
                        duration-300 shadow-xl">

                        Edit Profile

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- CONTENT -->
    <section class="pt-36 pb-24 relative">

        <div class="max-w-7xl mx-auto px-6">

            <!-- PROFILE HEADER -->
            <div class="glass rounded-[40px] p-10 overflow-hidden relative">

                <div class="absolute top-0 right-0
                    w-72 h-72
                    bg-cyan-400/10
                    blur-3xl rounded-full">
                </div>

                <div class="relative z-10 grid lg:grid-cols-3 gap-10 items-center">

                    <!-- FOTO -->
                    <div class="flex justify-center lg:justify-start">

                        <div class="relative">

                            <img src="../assets/images/<?php echo $user['foto']; ?>" class="w-56 h-56 rounded-full
                                object-cover object-[center_top]
                                border-[6px]
                                border-cyan-400
                                shadow-[0_20px_60px_rgba(66,234,255,.35)]">

                            <div class="absolute bottom-3 right-3
                                w-10 h-10 rounded-full
                                bg-green-400
                                border-4 border-[#020617]
                                animate-pulse">
                            </div>

                        </div>

                    </div>

                    <!-- PROFILE INFO -->
                    <div class="lg:col-span-2">

                        <div class="inline-flex items-center gap-3
                            bg-cyan-400/10
                            border border-cyan-400/20
                            px-5 py-3 rounded-full
                            text-cyan-200 mb-7">

                            <span class="w-3 h-3
                                bg-green-400
                                rounded-full animate-pulse">
                            </span>

                            Active Student Account

                        </div>

                        <h1 class="text-5xl font-black text-white leading-tight">

                            <?php echo $user['nama_lengkap']; ?>

                        </h1>

                        <p class="text-cyan-300 text-xl mt-4">

                            <?php echo $user['username']; ?>

                        </p>

                        <p class="text-blue-100 leading-9 mt-8 text-justify text-lg">

                            <?php echo $user['bio']; ?>

                        </p>

                        <!-- STATS -->
                        <div class="grid md:grid-cols-3 gap-5 mt-10">

                            <div class="glass rounded-3xl p-6">

                                <h3 class="text-cyan-200 text-sm">
                                    Jenjang
                                </h3>

                                <p class="text-3xl font-black text-white mt-2">

                                    <?php echo $user['jenjang']; ?>

                                </p>

                            </div>

                            <div class="glass rounded-3xl p-6">

                                <h3 class="text-cyan-200 text-sm">
                                    Status
                                </h3>

                                <p class="text-3xl font-black text-green-400 mt-2">

                                    <?php echo $user['status']; ?>

                                </p>

                            </div>

                            <div class="glass rounded-3xl p-6">

                                <h3 class="text-cyan-200 text-sm">
                                    Bergabung
                                </h3>

                                <p class="text-xl font-bold text-white mt-2">

                                    <?php
                                    echo date(
                                        'd M Y',
                                        strtotime($user['created_at'])
                                    );
                                    ?>

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMATION -->
            <div class="grid lg:grid-cols-2 gap-8 mt-12">

                <!-- PERSONAL -->
                <div class="glass rounded-[35px] p-8">

                    <div class="flex items-center gap-4 mb-8">

                        <div class="w-16 h-16 rounded-3xl
                            bg-gradient-to-br
                            from-cyan-400 to-blue-500
                            flex items-center justify-center
                            text-[#020617]
                            text-2xl shadow-xl">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div>

                            <h2 class="text-3xl font-black text-white">

                                Informasi Personal

                            </h2>

                            <p class="text-cyan-200 mt-1">

                                Data pribadi pengguna

                            </p>

                        </div>

                    </div>

                    <div class="space-y-7">

                        <!-- ITEM -->
                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Email

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['email']; ?>

                            </h3>

                        </div>

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Nomor HP

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['no_hp']; ?>

                            </h3>

                        </div>

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Tanggal Lahir

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php
                                echo date(
                                    'd F Y',
                                    strtotime($user['tanggal_lahir'])
                                );
                                ?>

                            </h3>

                        </div>

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Jenis Kelamin

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['jenis_kelamin']; ?>

                            </h3>

                        </div>

                    </div>

                </div>

                <!-- AKADEMIK -->
                <div class="glass rounded-[35px] p-8">

                    <div class="flex items-center gap-4 mb-8">

                        <div class="w-16 h-16 rounded-3xl
                            bg-gradient-to-br
                            from-blue-400 to-cyan-300
                            flex items-center justify-center
                            text-[#020617]
                            text-2xl shadow-xl">

                            <i class="fa-solid fa-building-columns"></i>

                        </div>

                        <div>

                            <h2 class="text-3xl font-black text-white">

                                Informasi Akademik

                            </h2>

                            <p class="text-cyan-200 mt-1">

                                Data pendidikan mahasiswa

                            </p>

                        </div>

                    </div>

                    <div class="space-y-7">

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Universitas

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['universitas']; ?>

                            </h3>

                        </div>

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Jurusan

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['jurusan']; ?>

                            </h3>

                        </div>

                        <div>

                            <p class="text-cyan-200 text-sm mb-2">

                                Jenjang

                            </p>

                            <h3 class="text-white text-lg font-semibold">

                                <?php echo $user['jenjang']; ?>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ADDRESS -->
            <div class="glass rounded-[35px] p-10 mt-12">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-cyan-300 to-blue-500
                        flex items-center justify-center
                        text-[#020617]
                        text-2xl shadow-xl">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>

                    <div>

                        <h2 class="text-3xl font-black text-white">

                            Alamat Lengkap

                        </h2>

                        <p class="text-cyan-200 mt-1">

                            Informasi domisili pengguna

                        </p>

                    </div>

                </div>

                <p class="text-blue-100 leading-9 text-lg text-justify">

                    <?php echo $user['alamat']; ?>

                </p>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/footer.php'; ?>

</body>

</html>