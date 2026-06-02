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
// CEK ID USER
// ======================================

if (!isset($_GET['id'])) {

    header("Location: users.php");
    exit;
}

$id = $_GET['id'];

// ======================================
// QUERY USER
// ======================================

$query = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id
]);

$user = $query->fetch(PDO::FETCH_ASSOC);

// ======================================
// JIKA USER TIDAK ADA
// ======================================

if (!$user) {

    echo "

    <script>

        alert('User tidak ditemukan!');

        document.location.href = 'users.php';

    </script>

    ";

    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Detail User | ScholarWorld
    </title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- ICON -->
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

</head>

<body class="bg-[#F8FAFC] font-poppins overflow-x-hidden">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] pt-40 pb-24">

        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-400/20 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="max-w-4xl">

                <div
                    class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                    <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                    <span class="font-medium text-sm tracking-wide">
                        ScholarWorld User Information
                    </span>

                </div>

                <h1 class="text-5xl md:text-7xl font-black leading-tight text-white">

                    <span class="text-[#FFBF00]">Detail</span>
                    <span class="text-[#42EAFF]">
                        User
                    </span>

                </h1>

                <p class="text-blue-100 text-lg leading-9 mt-8 max-w-3xl text-justify">

                    Informasi lengkap pengguna ScholarWorld mulai dari
                    data pribadi, pendidikan, akun, hingga status aktivitas user.

                </p>

            </div>

        </div>

    </section>

    <!-- DETAIL -->
    <section class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-3 gap-10">

                <!-- PROFILE CARD -->
                <div
                    class="bg-white rounded-[40px] p-10 shadow-[0_20px_60px_rgba(15,14,71,0.08)] border border-gray-100 h-fit">

                    <div class="flex flex-col items-center text-center">

                        <img src="../assets/images/<?php echo $user['foto']; ?>"
                            class="w-44 h-44 rounded-[35px] object-cover object-top border-8 border-[#EEF5FF] shadow-2xl">

                        <h2 class="text-3xl font-black text-[#0F0E47] mt-8">

                            <?php echo $user['nama_lengkap']; ?>

                        </h2>

                        <p class="text-gray-500 mt-2">

                            <?php echo $user['username']; ?>

                        </p>

                        <!-- ROLE -->
                        <div class="mt-6">

                            <?php if ($user['role'] == 'admin'): ?>

                                <span
                                    class="bg-gradient-to-r from-red-400 to-pink-500 text-white px-5 py-2 rounded-full text-sm font-semibold">

                                    ADMIN

                                </span>

                            <?php else: ?>

                                <span
                                    class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white px-5 py-2 rounded-full text-sm font-semibold">

                                    USER

                                </span>

                            <?php endif; ?>

                        </div>

                        <!-- STATUS -->
                        <div class="mt-5">

                            <?php if ($user['status'] == 'Aktif'): ?>

                                <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full text-sm font-semibold">

                                    Aktif

                                </span>

                            <?php else: ?>

                                <span class="bg-red-100 text-red-700 px-5 py-2 rounded-full text-sm font-semibold">

                                    Tidak Aktif

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

                <!-- DETAIL CARD -->
                <div class="lg:col-span-2">

                    <div
                        class="bg-white rounded-[40px] p-10 shadow-[0_20px_60px_rgba(15,14,71,0.08)] border border-gray-100">

                        <div class="mb-10">

                            <h2 class="text-4xl font-black text-[#0F0E47]">

                                Informasi Lengkap

                            </h2>

                            <p class="text-gray-500 mt-3">

                                Data detail pengguna ScholarWorld

                            </p>

                        </div>

                        <!-- GRID -->
                        <div class="grid md:grid-cols-2 gap-8">

                            <!-- EMAIL -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Email
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg break-all">

                                    <?php echo $user['email']; ?>

                                </h3>

                            </div>

                            <!-- NO HP -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Nomor HP
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo $user['no_hp']; ?>

                                </h3>

                            </div>

                            <!-- JENIS KELAMIN -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Jenis Kelamin
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo $user['jenis_kelamin']; ?>

                                </h3>

                            </div>

                            <!-- TANGGAL LAHIR -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Tanggal Lahir
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo date('d F Y', strtotime($user['tanggal_lahir'])); ?>

                                </h3>

                            </div>

                            <!-- UNIVERSITAS -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Universitas
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo $user['universitas']; ?>

                                </h3>

                            </div>

                            <!-- JURUSAN -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Jurusan
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo $user['jurusan']; ?>

                                </h3>

                            </div>

                            <!-- JENJANG -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Jenjang
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo $user['jenjang']; ?>

                                </h3>

                            </div>

                            <!-- CREATED -->
                            <div>

                                <p class="text-gray-500 mb-2">
                                    Bergabung Sejak
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php echo date('d F Y H:i', strtotime($user['created_at'])); ?>

                                </h3>

                            </div>

                            <!-- LAST LOGIN -->
                            <div class="md:col-span-2">

                                <p class="text-gray-500 mb-2">
                                    Last Login
                                </p>

                                <h3 class="font-bold text-[#0F0E47] text-lg">

                                    <?php

                                    if ($user['last_login']) {

                                        echo date(
                                            'd F Y H:i',
                                            strtotime($user['last_login'])
                                        );

                                    } else {

                                        echo "Belum pernah login";
                                    }

                                    ?>

                                </h3>

                            </div>

                            <!-- ALAMAT -->
                            <div class="md:col-span-2">

                                <p class="text-gray-500 mb-2">
                                    Alamat
                                </p>

                                <div
                                    class="bg-[#F8FAFC] border border-gray-200 rounded-3xl p-6 text-[#0F0E47] leading-8">

                                    <?php echo nl2br($user['alamat']); ?>

                                </div>

                            </div>

                            <!-- BIO -->
                            <div class="md:col-span-2">

                                <p class="text-gray-500 mb-2">
                                    Bio
                                </p>

                                <div
                                    class="bg-[#F8FAFC] border border-gray-200 rounded-3xl p-6 text-[#0F0E47] leading-8 text-justify">

                                    <?php echo nl2br($user['bio']); ?>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="flex flex-wrap gap-5 mt-12">

                            <!-- DELETE -->
                            <a href="hapus_user.php?id=<?php echo $user['id']; ?>"
                                onclick="return confirm('Yakin ingin menghapus user ini?')"
                                class="bg-gradient-to-r from-red-500 to-pink-500 hover:scale-105 duration-300 text-white font-bold px-10 py-5 rounded-2xl shadow-xl">

                                <i class="bi bi-trash-fill mr-2"></i>

                                Hapus User

                            </a>

                            <!-- KEMBALI -->
                            <a href="users.php"
                                class="bg-gray-200 hover:bg-gray-300 duration-300 text-gray-700 font-bold px-10 py-5 rounded-2xl">

                                Kembali

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>