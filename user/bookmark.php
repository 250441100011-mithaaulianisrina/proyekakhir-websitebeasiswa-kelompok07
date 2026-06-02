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

$userId = $_SESSION['id'];
$nama = $_SESSION['nama_lengkap'];
$username = $_SESSION['username'];
$foto = $_SESSION['foto'];

// ======================================
// PROSES BOOKMARK
// ======================================

$idScholarship = $_GET['id'] ?? 0;

if ($idScholarship > 0) {

    // CEK SUDAH ADA ATAU BELUM
    $cek = $conn->prepare("
        SELECT *
        FROM bookmarks
        WHERE user_id = :user_id
        AND scholarship_id = :scholarship_id
    ");

    $cek->execute([
        'user_id' => $userId,
        'scholarship_id' => $idScholarship
    ]);

    $sudahAda = $cek->fetch(PDO::FETCH_ASSOC);

    // JIKA BELUM ADA -> INSERT
    if (!$sudahAda) {

        $insert = $conn->prepare("
            INSERT INTO bookmarks
            (user_id, scholarship_id)
            VALUES
            (:user_id, :scholarship_id)
        ");

        $insert->execute([
            'user_id' => $userId,
            'scholarship_id' => $idScholarship
        ]);

        // UPDATE TOTAL BOOKMARK
        $updateBookmark = $conn->prepare("
            UPDATE scholarships
            SET bookmark = bookmark + 1
            WHERE id = :id
        ");

        $updateBookmark->execute([
            'id' => $idScholarship
        ]);
    }

    header("Location: bookmark.php");
    exit;
}

// ======================================
// HAPUS BOOKMARK
// ======================================

$hapus = $_GET['hapus'] ?? 0;

if ($hapus > 0) {

    // DELETE
    $delete = $conn->prepare("
        DELETE FROM bookmarks
        WHERE scholarship_id = :scholarship_id
        AND user_id = :user_id
    ");

    $delete->execute([
        'scholarship_id' => $hapus,
        'user_id' => $userId
    ]);

    // KURANGI TOTAL BOOKMARK
    $updateMinus = $conn->prepare("
        UPDATE scholarships
        SET bookmark = bookmark - 1
        WHERE id = :id
        AND bookmark > 0
    ");

    $updateMinus->execute([
        'id' => $hapus
    ]);

    header("Location: bookmark.php");
    exit;
}

// ======================================
// QUERY BOOKMARK
// ======================================

$stmt = $conn->prepare("
    SELECT scholarships.*
    FROM bookmarks
    JOIN scholarships
    ON bookmarks.scholarship_id = scholarships.id
    WHERE bookmarks.user_id = :user_id
    ORDER BY bookmarks.id DESC
");

$stmt->execute([
    'user_id' => $userId
]);

$bookmarks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ======================================
// TOTAL BOOKMARK
// ======================================

$totalBookmark = count($bookmarks);

// ======================================
// FORMAT TANGGAL
// ======================================

function formatTanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $split = explode('-', $tanggal);

    return $split[2] . ' ' .
        $bulan[(int) $split[1]] . ' ' .
        $split[0];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Bookmark Saya | ScholarWorld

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

        .card-hover:hover {

            transform:
                translateY(-10px);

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

                            Bookmark Scholarship

                        </p>

                    </div>

                </a>

                <!-- MENU -->
                <div class="hidden lg:flex items-center gap-10">

                    <a href="dashboard.php" class="menu-link text-white font-medium">

                        Dashboard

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

                    <a href="bookmark.php" class="menu-link text-cyan-300 font-bold">

                        Bookmark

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

                    <a href="../logout.php" class="bg-gradient-to-r from-cyan-400 to-blue-500
                        px-5 py-3 rounded-2xl text-[#020617]
                        font-bold hover:scale-105 duration-300">

                        Logout

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- HERO -->
    <section class="pt-40 pb-24 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT -->
                <div>

                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-cyan-200 mb-8">

                        <span class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse">
                        </span>

                        Scholarship Collection

                    </div>

                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        Bookmark
                        <span class="text-cyan-300">

                            Beasiswa

                        </span>

                        Favoritmu

                    </h1>

                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify">

                        Simpan berbagai program beasiswa
                        impianmu agar lebih mudah ditemukan kembali.
                        Kelola daftar beasiswa favoritmu,
                        pantau deadline,
                        dan akses informasi lengkap kapan saja.

                    </p>

                    <div class="flex flex-wrap gap-5 mt-10">

                        <a href="../beasiswa.php" class="bg-gradient-to-r from-cyan-400 to-blue-500
                            px-8 py-4 rounded-2xl text-[#020617]
                            font-bold hover:scale-105 duration-300 shadow-xl">

                            Cari Beasiswa

                        </a>

                        <a href="#bookmark" class="border border-cyan-300
                            px-8 py-4 rounded-2xl text-cyan-200
                            font-semibold hover:bg-cyan-300
                            hover:text-[#020617]
                            duration-300">

                            Lihat Bookmark

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="glass rounded-[35px] p-10">

                    <div class="flex items-center gap-6">

                        <div class="w-28 h-28 rounded-full bg-gradient-to-br
                            from-cyan-400 to-blue-500
                            flex items-center justify-center
                            text-[#020617] text-5xl">

                            <i class="fa-solid fa-bookmark"></i>

                        </div>

                        <div>

                            <h2 class="text-3xl font-black text-white">

                                <?php echo $totalBookmark; ?>

                            </h2>

                            <p class="text-cyan-200 mt-2">

                                Total Beasiswa Tersimpan

                            </p>

                            <span
                                class="inline-block mt-4 bg-cyan-400/20 text-cyan-300 px-4 py-2 rounded-full text-sm font-semibold">

                                MY BOOKMARK

                            </span>

                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-5 mt-10">

                        <div class="glass rounded-3xl p-6">

                            <h3 class="text-white text-lg font-semibold">

                                Bookmark

                            </h3>

                            <p class="text-4xl font-black text-cyan-300 mt-3">

                                <?php echo $totalBookmark; ?>

                            </p>

                        </div>

                        <div class="glass rounded-3xl p-6">

                            <h3 class="text-white text-lg font-semibold">

                                Status

                            </h3>

                            <p class="text-2xl font-black text-cyan-300 mt-5">

                                Active

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- BOOKMARK -->
    <section id="bookmark" class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="text-center mb-14">

                <h2 class="text-4xl font-black text-white">

                    Daftar Beasiswa Tersimpan

                </h2>

                <p class="text-blue-100 mt-4 text-lg">

                    Semua beasiswa favoritmu tersimpan di sini.

                </p>

            </div>

            <?php if (count($bookmarks) > 0) { ?>

                <!-- GRID -->
                <div class="grid lg:grid-cols-3 gap-8">

                    <?php foreach ($bookmarks as $item) { ?>

                        <?php

                        $deadline = strtotime(
                            $item['deadline'] . ' 23:59:59'
                        );

                        $today = time();

                        $isClosed = $today > $deadline;

                        ?>

                        <!-- CARD -->
                        <div class="glass rounded-[35px]
                        overflow-hidden shadow-2xl
                        border border-white/10
                        duration-500 card-hover">

                            <!-- TOP -->
                            <div class="bg-gradient-to-br
                            from-cyan-400
                            via-blue-500
                            to-blue-700
                            p-8 h-[230px]
                            flex flex-col justify-between">

                                <div class="flex items-center justify-between">

                                    <div class="w-16 h-16 rounded-2xl
                                        bg-white/10 backdrop-blur-md
                                        flex items-center justify-center
                                        text-white text-3xl shadow-xl">

                                        <i class="fa-solid fa-graduation-cap"></i>

                                    </div>

                                    <?php if ($isClosed) { ?>

                                        <span class="bg-red-500/20 border border-red-300/20
                                            text-white text-sm font-semibold
                                            px-4 py-2 rounded-full">

                                            Ditutup

                                        </span>

                                    <?php } else { ?>

                                        <span class="bg-green-500/20 border border-green-300/20
                                            text-white text-sm font-semibold
                                            px-4 py-2 rounded-full">

                                            Dibuka

                                        </span>

                                    <?php } ?>

                                </div>

                                <div>

                                    <h3 class="text-2xl font-black text-white leading-snug">

                                        <?php echo htmlspecialchars($item['judul']); ?>

                                    </h3>

                                    <p class="text-cyan-100 mt-3">

                                        <?php echo htmlspecialchars($item['universitas']); ?>

                                    </p>

                                </div>

                            </div>

                            <!-- CONTENT -->
                            <div class="p-8">

                                <!-- BADGE -->
                                <div class="flex flex-wrap gap-3 mb-6">

                                    <span class="bg-cyan-400/20 text-cyan-300
                                        px-4 py-2 rounded-full
                                        text-sm font-semibold">

                                        <?php echo htmlspecialchars($item['jenjang']); ?>

                                    </span>

                                    <span class="bg-blue-400/20 text-blue-200
                                        px-4 py-2 rounded-full
                                        text-sm font-semibold">

                                        <?php echo htmlspecialchars($item['negara']); ?>

                                    </span>

                                </div>

                                <!-- INFO -->
                                <div class="space-y-4 text-blue-100">

                                    <div class="flex items-center gap-3">

                                        <i class="fa-solid fa-building-columns text-cyan-300">
                                        </i>

                                        <span>

                                            <?php echo htmlspecialchars($item['provider']); ?>

                                        </span>

                                    </div>

                                    <div class="flex items-center gap-3">

                                        <i class="fa-solid fa-calendar-days text-cyan-300">
                                        </i>

                                        <span>

                                            Deadline:
                                            <?php echo formatTanggalIndonesia($item['deadline']); ?>

                                        </span>

                                    </div>

                                    <div class="flex items-center gap-3">

                                        <i class="fa-solid fa-eye text-cyan-300">
                                        </i>

                                        <span>

                                            <?php echo number_format($item['views']); ?>
                                            Views

                                        </span>

                                    </div>

                                </div>

                                <!-- BUTTON -->
                                <div class="grid grid-cols-2 gap-4 mt-8">

                                    <a href="../detail_beasiswa.php?id=<?php echo $item['id']; ?>" class="text-center bg-gradient-to-r
                                        from-cyan-400 to-blue-500
                                        text-[#020617]
                                        py-4 rounded-2xl
                                        font-bold hover:scale-105 duration-300">

                                        Detail

                                    </a>

                                    <a href="bookmark.php?hapus=<?php echo $item['id']; ?>"
                                        onclick="return confirm('Hapus bookmark ini?')" class="text-center border border-red-400
                                        text-red-300 py-4 rounded-2xl
                                        font-bold hover:bg-red-500
                                        hover:text-white duration-300">

                                        Hapus

                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <!-- EMPTY -->
                <div class="glass rounded-[40px] p-16 text-center">

                    <div class="w-32 h-32 rounded-full
                        bg-gradient-to-br from-cyan-400 to-blue-500
                        flex items-center justify-center
                        text-[#020617] text-6xl mx-auto">

                        <i class="fa-solid fa-bookmark"></i>

                    </div>

                    <h2 class="text-4xl font-black text-white mt-10">

                        Belum Ada Bookmark

                    </h2>

                    <p class="text-blue-100 text-lg leading-9 mt-6 max-w-2xl mx-auto">

                        Kamu belum menyimpan beasiswa apapun.
                        Yuk mulai cari dan simpan beasiswa
                        impianmu sekarang juga di ScholarWorld.

                    </p>

                    <a href="../beasiswa.php" class="inline-block mt-10
                        bg-gradient-to-r from-cyan-400 to-blue-500
                        px-8 py-5 rounded-2xl
                        text-[#020617] font-bold
                        hover:scale-105 duration-300 shadow-xl">

                        Jelajahi Beasiswa

                    </a>

                </div>

            <?php } ?>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/footer.php'; ?>

</body>

</html>