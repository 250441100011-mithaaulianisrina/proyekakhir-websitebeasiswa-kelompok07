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

$query = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id_admin
]);

$admin = $query->fetch(PDO::FETCH_ASSOC);

if (!$admin) {

    echo "Data admin tidak ditemukan.";
    exit;
}

// ======================================
// TOTAL DATA
// ======================================

$totalUser = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE role = 'user'
")->fetch();

$totalBeasiswa = $conn->query("
    SELECT COUNT(*) as total
    FROM scholarships
")->fetch();

$totalUniversitas = $conn->query("
    SELECT COUNT(DISTINCT universitas) as total
    FROM scholarships
")->fetch();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Profile Admin | ScholarWorld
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

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {

            overflow-x: hidden;

            background:
                linear-gradient(135deg,
                    #0F0E47 0%,
                    #272757 30%,
                    #384959 65%,
                    #517891 100%);
        }

        .glass {

            background:
                rgba(255, 255, 255, .08);

            border:
                1px solid rgba(255, 255, 255, .1);

            backdrop-filter:
                blur(18px);
        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .25;
        }

        .card-hover {

            transition: .35s ease;
        }

        .card-hover:hover {

            transform:
                translateY(-6px);
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #57B9FF,
                    #90D5FF);

            border-radius: 999px;
        }
    </style>

</head>

<body class="text-white">

    <!-- GLOW -->
    <div class="glow bg-cyan-400 w-[350px] h-[350px] top-0 left-0"></div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0"></div>

    <div class="glow bg-purple-500 w-[300px] h-[300px] top-[40%] left-[35%]"></div>

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <main class="relative z-10 pt-36 pb-24 px-6 lg:px-12">

        <!-- ====================================== -->
        <!-- PROFILE HERO -->
        <!-- ====================================== -->

        <section class="glass rounded-[40px] p-10 overflow-hidden relative">

            <div class="absolute top-0 right-0
                w-72 h-72
                bg-cyan-400/10
                blur-3xl rounded-full">
            </div>

            <div class="grid lg:grid-cols-3 gap-10 items-start relative z-10">

                <!-- FOTO -->
                <div class="flex justify-center lg:justify-start">

                    <div class="relative w-full max-w-[320px]">

                        <!-- PROFILE CARD -->
                        <div class="glass rounded-[35px] p-8 text-center
                        border border-cyan-300/10
                        shadow-[0_20px_80px_rgba(87,185,255,.15)]">

                            <!-- FOTO -->
                            <div class="relative w-fit mx-auto">

                                <img src="../assets/images/<?php echo $admin['foto']; ?>" class="w-60 h-60 rounded-full
                                object-cover object-[center_top]
                                border-[6px]
                                border-cyan-300
                                shadow-[0_20px_70px_rgba(144,213,255,.4)]">

                                <!-- ONLINE -->
                                <div class="absolute bottom-4 right-4
                                w-10 h-10 rounded-full
                                bg-green-400
                                border-4 border-[#0F0E47]
                                animate-pulse">
                                </div>

                            </div>

                            <!-- INFO -->
                            <div class="mt-7">

                                <h3 class="text-2xl font-black text-white">

                                    <?php echo $admin['nama_lengkap']; ?>

                                </h3>

                                <p class="text-cyan-200 mt-2">

                                    <?php echo $admin['username']; ?>

                                </p>

                            </div>

                            <!-- ROLE -->
                            <div class="mt-6 inline-flex items-center gap-3
                            px-5 py-3 rounded-full
                            bg-cyan-400/10
                            border border-cyan-300/20
                            text-cyan-200 text-sm font-semibold">

                                <span class="w-3 h-3
                                 bg-green-400 rounded-full animate-pulse">
                                </span>

                                Super Administrator

                            </div>

                            <!-- BUTTON -->
                            <div class="mt-8">

                                <a href="edit_profile.php" class="group inline-flex items-center justify-center gap-3
                                w-full py-4 rounded-2xl
                                bg-gradient-to-r
                                from-cyan-300
                                via-blue-400
                                to-indigo-500
                                text-[#0F0E47]
                                font-black
                                shadow-[0_15px_40px_rgba(87,185,255,.35)]
                                hover:scale-[1.03]
                                duration-300">

                                    <i class="bi bi-pencil-square
                                     group-hover:rotate-12 duration-300">
                                    </i>

                                    Edit Profile

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- INFO -->
                <div class="lg:col-span-2">

                    <div class="inline-flex items-center gap-3
                        px-5 py-3 rounded-full
                        bg-cyan-400/10
                        border border-cyan-300/20
                        text-cyan-200 font-semibold">

                        <span class="w-3 h-3
                            bg-green-400
                            rounded-full animate-pulse">
                        </span>

                        Administrator Active

                    </div>

                    <h1 class="text-6xl font-black mt-7 leading-tight">

                        <?php echo $admin['nama_lengkap']; ?>

                    </h1>

                    <p class="text-cyan-200 text-xl mt-3">



                        <?php echo $admin['username']; ?>

                    </p>

                    <p class="text-blue-100 leading-9 mt-8 text-lg text-justify max-w-4xl">

                        <?php echo $admin['bio']; ?>

                    </p>

                    <!-- ADMIN STATS -->
                    <div class="grid md:grid-cols-4 gap-5 mt-10">

                        <div class="glass rounded-3xl p-6">

                            <p class="text-cyan-200 text-sm">
                                Role
                            </p>

                            <h3 class="text-2xl font-black mt-2 text-white uppercase">

                                <?php echo $admin['role']; ?>

                            </h3>

                        </div>

                        <div class="glass rounded-3xl p-6">

                            <p class="text-cyan-200 text-sm">
                                Status
                            </p>

                            <h3 class="text-2xl font-black mt-2 text-green-400">

                                <?php echo $admin['status']; ?>

                            </h3>

                        </div>

                        <div class="glass rounded-3xl p-6">

                            <p class="text-cyan-200 text-sm">
                                Total User
                            </p>

                            <h3 class="text-2xl font-black mt-2 text-cyan-300">

                                <?php echo $totalUser['total']; ?>

                            </h3>

                        </div>

                        <div class="glass rounded-3xl p-6">

                            <p class="text-cyan-200 text-sm">
                                Beasiswa
                            </p>

                            <h3 class="text-2xl font-black mt-2 text-blue-300">

                                <?php echo $totalBeasiswa['total']; ?>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- GRID -->
        <section class="grid lg:grid-cols-2 gap-8 mt-12">

            <!-- ====================================== -->
            <!-- PERSONAL INFORMATION -->
            <!-- ====================================== -->

            <div class="glass rounded-[35px] p-8 card-hover">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-cyan-300 to-blue-500
                        flex items-center justify-center
                        text-[#0F0E47]
                        text-2xl">

                        <i class="fa-solid fa-user-shield"></i>

                    </div>

                    <div>

                        <h2 class="text-3xl font-black">
                            Informasi Personal
                        </h2>

                        <p class="text-cyan-200 mt-1">
                            Data pribadi administrator
                        </p>

                    </div>

                </div>

                <div class="space-y-7">

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Email
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['email']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Nomor HP
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['no_hp']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Jenis Kelamin
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['jenis_kelamin']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Tanggal Lahir
                        </p>

                        <h3 class="text-lg font-semibold">

                            <?php
                            echo date(
                                'd F Y',
                                strtotime($admin['tanggal_lahir'])
                            );
                            ?>

                        </h3>
                    </div>

                </div>

            </div>

            <!-- ====================================== -->
            <!-- ACADEMIC INFORMATION -->
            <!-- ====================================== -->

            <div class="glass rounded-[35px] p-8 card-hover">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-[#90D5FF] to-[#57B9FF]
                        flex items-center justify-center
                        text-[#0F0E47]
                        text-2xl">

                        <i class="fa-solid fa-building-columns"></i>

                    </div>

                    <div>

                        <h2 class="text-3xl font-black">
                            Informasi Akademik
                        </h2>

                        <p class="text-cyan-200 mt-1">
                            Data pendidikan administrator
                        </p>

                    </div>

                </div>

                <div class="space-y-7">

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Universitas
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['universitas']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Jurusan
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['jurusan']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Jenjang
                        </p>

                        <h3 class="text-lg font-semibold">
                            <?php echo $admin['jenjang']; ?>
                        </h3>
                    </div>

                    <div>
                        <p class="text-cyan-200 text-sm mb-2">
                            Bergabung
                        </p>

                        <h3 class="text-lg font-semibold">

                            <?php
                            echo date(
                                'd F Y',
                                strtotime($admin['created_at'])
                            );
                            ?>

                        </h3>
                    </div>

                </div>

            </div>

        </section>

        <!-- ====================================== -->
        <!-- ADMIN ACTIVITY -->
        <!-- ====================================== -->

        <section class="glass rounded-[35px] p-10 mt-12">

            <div class="flex items-center gap-4 mb-8">

                <div class="w-16 h-16 rounded-3xl
                    bg-gradient-to-br
                    from-[#82C8E5] to-[#0047AB]
                    flex items-center justify-center
                    text-white text-2xl">

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <div>

                    <h2 class="text-3xl font-black">
                        Aktivitas Administrator
                    </h2>

                    <p class="text-cyan-200 mt-1">
                        Monitoring dan statistik sistem
                    </p>

                </div>

            </div>

            <div class="grid md:grid-cols-4 gap-6">

                <div class="rounded-3xl p-6
                    bg-gradient-to-br
                    from-cyan-400/20 to-blue-500/20
                    border border-cyan-300/20">

                    <p class="text-cyan-100">
                        Total User
                    </p>

                    <h3 class="text-4xl font-black mt-4">

                        <?php echo $totalUser['total']; ?>

                    </h3>

                </div>

                <div class="rounded-3xl p-6
                    bg-gradient-to-br
                    from-blue-400/20 to-indigo-500/20
                    border border-blue-300/20">

                    <p class="text-blue-100">
                        Beasiswa
                    </p>

                    <h3 class="text-4xl font-black mt-4">

                        <?php echo $totalBeasiswa['total']; ?>

                    </h3>

                </div>

                <div class="rounded-3xl p-6
                    bg-gradient-to-br
                    from-purple-400/20 to-pink-500/20
                    border border-pink-300/20">

                    <p class="text-pink-100">
                        Universitas
                    </p>

                    <h3 class="text-4xl font-black mt-4">

                        <?php echo $totalUniversitas['total']; ?>

                    </h3>

                </div>

                <div class="rounded-3xl p-6
                    bg-gradient-to-br
                    from-emerald-400/20 to-green-500/20
                    border border-green-300/20">

                    <p class="text-green-100">
                        Last Login
                    </p>

                    <h3 class="text-lg font-bold mt-4 leading-8">

                        <?php
                        echo date(
                            'd M Y H:i',
                            strtotime($admin['last_login'])
                        );
                        ?>

                    </h3>

                </div>

            </div>

        </section>

        <!-- ====================================== -->
        <!-- QUICK ACTION -->
        <!-- ====================================== -->

        <section class="grid md:grid-cols-3 gap-8 mt-12">

            <a href="dashboard.php" class="glass rounded-[35px] p-8 card-hover">

                <div class="w-16 h-16 rounded-3xl
                    bg-gradient-to-br
                    from-cyan-300 to-blue-500
                    flex items-center justify-center
                    text-[#0F0E47]
                    text-2xl mb-6">

                    <i class="bi bi-speedometer2"></i>

                </div>

                <h3 class="text-2xl font-black">
                    Dashboard
                </h3>

                <p class="text-slate-300 mt-4 leading-8">

                    Kembali ke halaman dashboard admin ScholarWorld.

                </p>

            </a>

            <a href="edit_profile.php" class="glass rounded-[35px] p-8 card-hover">

                <div class="w-16 h-16 rounded-3xl
                    bg-gradient-to-br
                    from-[#90D5FF] to-[#57B9FF]
                    flex items-center justify-center
                    text-[#0F0E47]
                    text-2xl mb-6">

                    <i class="bi bi-pencil-square"></i>

                </div>

                <h3 class="text-2xl font-black">
                    Edit Profile
                </h3>

                <p class="text-slate-300 mt-4 leading-8">

                    Perbarui informasi administrator dengan mudah.

                </p>

            </a>

            <a href="users.php" class="glass rounded-[35px] p-8 card-hover">

                <div class="w-16 h-16 rounded-3xl
                    bg-gradient-to-br
                    from-[#82C8E5] to-[#0047AB]
                    flex items-center justify-center
                    text-white text-2xl mb-6">

                    <i class="bi bi-people-fill"></i>

                </div>

                <h3 class="text-2xl font-black">
                    Manage User
                </h3>

                <p class="text-slate-300 mt-4 leading-8">

                    Kelola seluruh data user ScholarWorld.

                </p>

            </a>

        </section>

    </main>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>