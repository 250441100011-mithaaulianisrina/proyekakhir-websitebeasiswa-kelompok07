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
// SEARCH
// ======================================

$search = $_GET['search'] ?? '';

// ======================================
// QUERY USERS
// ======================================

if ($search != '') {

    $query = $conn->prepare("
        SELECT *
        FROM users
        WHERE
            nama_lengkap LIKE :search
            OR username LIKE :search
            OR email LIKE :search
            OR universitas LIKE :search
        ORDER BY id DESC
    ");

    $query->execute([
        'search' => "%$search%"
    ]);

} else {

    $query = $conn->prepare("
        SELECT *
        FROM users
        ORDER BY id DESC
    ");

    $query->execute();
}

$users = $query->fetchAll(PDO::FETCH_ASSOC);

// ======================================
// TOTAL DATA
// ======================================

$totalUsers = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE role = 'user'
")->fetch();

$totalAdmin = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE role = 'admin'
")->fetch();

$totalActive = $conn->query("
    SELECT COUNT(*) as total
    FROM users
    WHERE status = 'Aktif'
")->fetch();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Manage Users | ScholarWorld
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

<body class="bg-[#F8FAFC] font-poppins overflow-x-hidden">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] pt-20 pb-24">

        <!-- EFFECT -->
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-400/20 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT -->
                <div>

                    <!-- LABEL -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                        <span class="font-medium text-sm tracking-wide">
                            ScholarWorld Administration Panel
                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black leading-tight text-white w-full">

                        Manage
                        <span class="text-[#42EAFF]">
                            Users
                        </span>

                        Easily &
                        <span class="text-[#FFBF00]">
                            Modern
                        </span>

                    </h1>

                    <!-- DESC -->
                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify max-w-2xl">

                        Kelola seluruh data pengguna ScholarWorld mulai dari administrator,
                        mahasiswa, hingga pengguna aktif platform secara lengkap,
                        modern, aman, dan terstruktur dalam satu dashboard management system.

                    </p>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        <a href="tambah_user.php"
                            class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-8 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                            <i class="bi bi-person-plus-fill mr-2"></i>

                            Tambah User

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex flex-col gap-6 w-full max-w-md ml-auto">

                    <!-- CARD -->
                    <div
                        class="bg-white rounded-[35px] p-10 shadow-[0_20px_60px_rgba(15,14,71,0.12)] hover:-translate-y-2 duration-500">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-gray-500 font-medium">
                                    Total User
                                </p>

                                <h2 class="text-5xl font-black mt-4 text-[#0F0E47]">

                                    <?php echo $totalUsers['total']; ?>

                                </h2>

                            </div>

                            <div
                                class="w-20 h-20 rounded-3xl bg-gradient-to-br from-cyan-300 to-blue-500 flex items-center justify-center text-[#0F0E47] text-3xl">

                                <i class="bi bi-people-fill"></i>

                            </div>

                        </div>

                    </div>

                    <!-- CARD -->
                    <div
                        class="bg-gradient-to-br from-[#0047AB] to-[#57B9FF] rounded-[35px] p-10 shadow-2xl hover:-translate-y-2 duration-500">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-blue-100 font-medium">
                                    Total Admin
                                </p>

                                <h2 class="text-5xl font-black mt-4 text-white">

                                    <?php echo $totalAdmin['total']; ?>

                                </h2>

                            </div>

                            <div
                                class="w-20 h-20 rounded-3xl bg-white/20 flex items-center justify-center text-white text-3xl">

                                <i class="bi bi-person-badge-fill"></i>

                            </div>

                        </div>

                    </div>

                    <!-- CARD -->
                    <div
                        class="bg-gradient-to-br from-[#0F0E47] to-[#272757] rounded-[35px] p-10 shadow-2xl hover:-translate-y-2 duration-500">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-blue-100 font-medium">
                                    User Aktif
                                </p>

                                <h2 class="text-5xl font-black mt-4 text-white">

                                    <?php echo $totalActive['total']; ?>

                                </h2>

                            </div>

                            <div
                                class="w-20 h-20 rounded-3xl bg-green-400/20 flex items-center justify-center text-green-300 text-3xl">

                                <i class="bi bi-check-circle-fill"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- SEARCH -->
    <section class="py-16">

        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-white rounded-[35px] p-10 shadow-[0_20px_60px_rgba(15,14,71,0.08)] border border-gray-100">

                <form method="GET">

                    <div class="flex flex-col lg:flex-row gap-5">

                        <!-- INPUT -->
                        <div class="relative flex-1">

                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400">

                                <i class="bi bi-search"></i>

                            </span>

                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                placeholder="Cari user, username, email, universitas..."
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-14 py-5 text-[#0F0E47] placeholder:text-gray-400 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                        </div>

                        <!-- BUTTON -->
                        <button
                            class="bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-8 py-5 rounded-2xl shadow-xl">

                            Cari User

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

    <!-- TABLE -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div
                class="bg-gradient-to-br from-white to-[#F8FAFC] rounded-[40px] p-10 overflow-hidden shadow-[0_20px_60px_rgba(15,14,71,0.08)] border border-gray-100">

                <!-- TITLE -->
                <div class="flex items-center justify-between mb-10">

                    <div>

                        <h2 class="text-4xl font-black text-[#0F0E47]">

                            Data Users

                        </h2>

                        <p class="text-gray-500 mt-3">

                            Seluruh data pengguna ScholarWorld

                        </p>

                    </div>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1300px] text-[#0F0E47]">

                        <thead>

                            <tr class="border-b border-gray-200 text-left">

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    User
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Email
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Universitas
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Jurusan
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Role
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Status
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB]">
                                    Last Login
                                </th>

                                <th class="pb-5 font-semibold text-[#0047AB] text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($users as $user): ?>

                                <tr class="border-b border-gray-100 hover:bg-[#F8FAFC] duration-300">

                                    <!-- USER -->
                                    <td class="py-6">

                                        <div class="flex items-center gap-5">

                                            <img src="../assets/images/<?php echo $user['foto']; ?>"
                                                class="w-16 h-16 rounded-3xl object-cover object-top shadow-xl border-4 border-[#EEF5FF]">

                                            <div>

                                                <h3 class="font-bold text-lg text-[#0F0E47]">

                                                    <?php echo $user['nama_lengkap']; ?>

                                                </h3>

                                                <p class="text-gray-500 text-sm mt-1">

                                                    <?php echo $user['username']; ?>

                                                </p>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- EMAIL -->
                                    <td class="py-6">

                                        <div>

                                            <h3 class="font-semibold text-[#0F0E47]">

                                                <?php echo $user['email']; ?>

                                            </h3>

                                            <p class="text-gray-500 text-sm mt-1">

                                                <?php echo $user['no_hp']; ?>

                                            </p>

                                        </div>

                                    </td>

                                    <!-- UNIVERSITAS -->
                                    <td class="py-6 text-gray-700">

                                        <?php echo $user['universitas']; ?>

                                    </td>

                                    <!-- JURUSAN -->
                                    <td class="py-6 text-gray-700">

                                        <?php echo $user['jurusan']; ?>

                                    </td>

                                    <!-- ROLE -->
                                    <td class="py-6">

                                        <?php if ($user['role'] == 'admin'): ?>

                                            <span
                                                class="bg-gradient-to-r from-red-400 to-pink-500 text-white px-4 py-2 rounded-full text-sm font-semibold">

                                                ADMIN

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold">

                                                USER

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- STATUS -->
                                    <td class="py-6">

                                        <?php if ($user['status'] == 'Aktif'): ?>

                                            <span
                                                class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                                Aktif

                                            </span>

                                        <?php else: ?>

                                            <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold">

                                                Tidak Aktif

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- LOGIN -->
                                    <td class="py-6 text-gray-700">

                                        <?php

                                        if ($user['last_login']) {

                                            echo date(
                                                'd M Y H:i',
                                                strtotime($user['last_login'])
                                            );

                                        } else {

                                            echo "-";
                                        }

                                        ?>

                                    </td>

                                    <!-- ACTION -->
                                    <td class="py-6">

                                        <div class="flex items-center justify-center gap-3">

                                            <!-- DETAIL -->
                                            <a href="detail_user.php?id=<?php echo $user['id']; ?>"
                                                class="w-11 h-11 rounded-xl bg-cyan-100 hover:bg-cyan-400 hover:text-[#0F0E47] duration-300 flex items-center justify-center text-cyan-600">

                                                <i class="bi bi-eye-fill"></i>

                                            </a>

                                            <!-- DELETE -->
                                            <a href="hapus_user.php?id=<?php echo $user['id']; ?>"
                                                onclick="return confirm('Yakin ingin menghapus user ini?')"
                                                class="w-11 h-11 rounded-xl bg-red-100 hover:bg-red-500 hover:text-white duration-300 flex items-center justify-center text-red-600">

                                                <i class="bi bi-trash-fill"></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>