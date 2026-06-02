<?php

include '../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================================
   CEK LOGIN ADMIN
========================================= */

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;
}

/* =========================================
   AMBIL PARAMETER NEGARA
========================================= */

$negara = $_GET['negara'] ?? '';

if ($negara == '') {

    header("Location: negara.php");
    exit;
}

/* =========================================
   FILTER DALAM / LUAR NEGERI
========================================= */

if ($negara == 'Dalam Negeri') {

    $query = "
        SELECT *
        FROM scholarships
        WHERE 
            negara = 'Indonesia'
            OR negara = 'Dalam Negeri'
        ORDER BY featured DESC, views DESC
    ";

    $badgeClass = "from-emerald-300 via-green-400 to-teal-400";
    $badgeText = "PROGRAM SCHOLARSHIP INDONESIA";

} else {

    $query = "
        SELECT *
        FROM scholarships
        WHERE 
            negara != 'Indonesia'
            AND negara != 'Dalam Negeri'
        ORDER BY featured DESC, views DESC
    ";

    $badgeClass = "from-cyan-300 via-blue-400 to-purple-500";
    $badgeText = "GLOBAL INTERNATIONAL SCHOLARSHIP";
}

$stmt = $conn->prepare($query);

$stmt->execute();

$dataBeasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   STATISTIK
========================================= */

$totalBeasiswa = count($dataBeasiswa);

$totalFeatured = 0;

$totalUniversitas = [];

foreach ($dataBeasiswa as $item) {

    if ($item['featured'] == 'Ya') {

        $totalFeatured++;
    }

    $totalUniversitas[] = $item['universitas'];
}

$totalUniversitas = count(array_unique($totalUniversitas));

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Kumpulan Beasiswa <?= $negara; ?> | Admin ScholarWorld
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
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {

            background:

                radial-gradient(circle at top left,
                    rgba(34, 211, 238, .10),
                    transparent 22%),

                radial-gradient(circle at top right,
                    rgba(59, 130, 246, .10),
                    transparent 28%),

                radial-gradient(circle at bottom left,
                    rgba(16, 185, 129, .10),
                    transparent 24%),

                radial-gradient(circle at bottom right,
                    rgba(168, 85, 247, .12),
                    transparent 26%),

                linear-gradient(180deg,
                    #020617 0%,
                    #071226 40%,
                    #0F172A 70%,
                    #111827 100%);

            overflow-x: hidden;

            background-attachment: fixed;
        }

        .glass {

            background:
                rgba(255, 255, 255, .05);

            backdrop-filter:
                blur(18px);

            border:
                1px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 10px 35px rgba(0, 0, 0, .25);
        }

        .gradient-text {

            background:
                linear-gradient(to right,
                    #67E8F9,
                    #60A5FA,
                    #C084FC);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;
        }

        .hero-grid {

            position: absolute;

            inset: 0;

            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);

            background-size: 60px 60px;

            mask-image:
                linear-gradient(to bottom,
                    rgba(0, 0, 0, 1),
                    rgba(0, 0, 0, .2));
        }

        .card-hover {

            transition: .45s ease;
        }

        .card-hover:hover {

            transform:
                translateY(-10px);

            border-color:
                rgba(255, 255, 255, .15);

            background:
                rgba(255, 255, 255, .07);
        }

        .floating-blur {

            position: absolute;

            border-radius: 999px;

            filter: blur(90px);

            opacity: .35;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 10px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #22D3EE,
                    #8B5CF6);

            border-radius: 999px;
        }

        .hero-line {

            width: 120px;
            height: 6px;

            border-radius: 999px;

            background:
                linear-gradient(to right,
                    #22D3EE,
                    #8B5CF6);
        }

        .card-overlay {

            position: absolute;

            inset: 0;

            background:
                linear-gradient(to bottom right,
                    rgba(255, 255, 255, .06),
                    transparent);

            opacity: 0;

            transition: .4s;
        }

        .card-hover:hover .card-overlay {

            opacity: 1;
        }
    </style>

</head>

<body class="text-white min-h-screen custom-scroll">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="pt-20 pb-20 relative overflow-hidden">

        <!-- BACKGROUND -->
        <div class="absolute inset-0">

            <div class="hero-grid"></div>

            <div class="floating-blur
            w-[500px] h-[500px]
            bg-cyan-500/30
            -top-32 -left-24">
            </div>

            <div class="floating-blur
            w-[450px] h-[450px]
            bg-blue-500/20
            top-20 right-0">
            </div>

            <div class="floating-blur
            w-[420px] h-[420px]
            bg-purple-500/25
            bottom-0 left-1/3">
            </div>

            <div class="absolute top-0 left-0
            w-full h-full bg-gradient-to-b
            from-transparent
            via-[#020617]/10
            to-[#020617]">
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="text-center">

                <!-- LABEL -->
                <div class="inline-flex items-center gap-3
                px-7 py-3 rounded-full glass mb-8">

                    <span class="w-3 h-3
                    bg-cyan-400 rounded-full
                    animate-pulse">
                    </span>

                    <span class="font-semibold tracking-[0.2em] text-sm">

                        SCHOLARWORLD ADMIN SCHOLARSHIP DATA

                    </span>

                </div>

                <!-- TITLE -->
                <h1 class="text-5xl md:text-7xl
font-black leading-tight">

                    <span class="text-white">

                        Kumpulan

                    </span>

                    <span class="gradient-text">

                        Beasiswa

                    </span>

                    <br>

                    <?php if ($negara == 'Dalam Negeri'): ?>

                        <span class="
                    inline-block
                    mt-5
                    px-8 py-4
                    rounded-full
                    border border-emerald-400/30
                    bg-emerald-400/10
                    text-emerald-300
                    text-3xl md:text-5xl
                    font-extrabold
                    tracking-[0.25em]
                    uppercase">

                            Dalam Negeri

                        </span>

                    <?php else: ?>

                        <span class="
                    inline-block
                    mt-5
                    px-8 py-4
                    rounded-full
                    border border-cyan-400/30
                    bg-gradient-to-r
                    from-cyan-400/10
                    via-blue-500/10
                    to-purple-500/10
                    text-cyan-200
                    text-3xl md:text-5xl
                    font-extrabold
                    tracking-[0.25em]
                    uppercase">

                            Luar Negeri

                        </span>

                    <?php endif; ?>

                </h1>

                <!-- LINE -->
                <div class="hero-line mx-auto mt-10"></div>

                <!-- DESC -->
                <p class="max-w-5xl mx-auto
                text-slate-300 text-lg
                mt-10 leading-9">

                    Halaman ini menampilkan seluruh data scholarship berdasarkan kategori wilayah
                    <span class="font-bold text-white">

                        <?= $negara; ?>

                    </span>.

                    Administrator ScholarWorld dapat memantau program beasiswa unggulan,
                    universitas tujuan,
                    provider scholarship,
                    jenjang pendidikan,
                    status program,
                    hingga popularitas scholarship berdasarkan jumlah views dan featured program.
                    Seluruh data ditampilkan secara modern,
                    real-time,
                    terstruktur,
                    dan profesional untuk mempermudah proses pengelolaan informasi scholarship global.

                </p>

                <!-- INFO BOX -->
                <div class="flex flex-wrap justify-center gap-5 mt-12">

                    <div class="glass px-7 py-5 rounded-3xl">

                        <h3 class="text-cyan-300 text-3xl font-black">

                            <?= $totalBeasiswa; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-2">

                            Total Scholarship

                        </p>

                    </div>

                    <div class="glass px-7 py-5 rounded-3xl">

                        <h3 class="text-purple-300 text-3xl font-black">

                            <?= $totalUniversitas; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-2">

                            Universitas Global

                        </p>

                    </div>

                    <div class="glass px-7 py-5 rounded-3xl">

                        <h3 class="text-pink-300 text-3xl font-black">

                            <?= $totalFeatured; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-2">

                            Featured Program

                        </p>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex flex-wrap
                justify-center gap-5 mt-12">

                    <a href="negara.php" class="px-8 py-4 rounded-2xl
                        border border-cyan-400/30
                        text-cyan-200 font-bold
                        hover:bg-cyan-400
                        hover:text-[#020617]
                        duration-300">

                        <i class="bi bi-arrow-left-circle-fill me-2"></i>

                        Kembali ke Negara

                    </a>

                    <a href="tambah_beasiswa.php" class="px-8 py-4 rounded-2xl
                        bg-gradient-to-r
                        from-cyan-400
                        via-blue-500
                        to-purple-500
                        text-[#020617]
                        font-black
                        hover:scale-105
                        duration-300">

                        <i class="bi bi-plus-circle-fill me-2"></i>

                        Tambah Beasiswa

                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="pt-20 pb-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-8">

                <!-- CARD -->
                <div class="glass rounded-[35px]
                p-8 relative overflow-hidden
                card-hover">

                    <div class="card-overlay"></div>

                    <div class="relative z-10">

                        <div class="flex items-center justify-between">

                            <div class="w-16 h-16
                            rounded-3xl
                            bg-gradient-to-br
                            from-cyan-400
                            to-blue-500
                            flex items-center justify-center
                            text-[#020617] text-3xl">

                                <i class="bi bi-mortarboard-fill"></i>

                            </div>

                            <span class="text-cyan-300 text-sm font-bold">

                                SCHOLARSHIP DATA

                            </span>

                        </div>

                        <h1 class="text-5xl font-black mt-8">

                            <?= $totalBeasiswa; ?>

                        </h1>

                        <p class="text-cyan-200
                        text-lg font-semibold mt-3">

                            Total Program Beasiswa

                        </p>

                        <p class="text-slate-400
                        text-sm leading-7 mt-4">

                            Total keseluruhan scholarship aktif
                            yang tersedia berdasarkan kategori wilayah
                            <?= $negara; ?>.

                        </p>

                    </div>

                </div>

                <!-- CARD -->
                <div class="glass rounded-[35px]
                p-8 relative overflow-hidden
                card-hover">

                    <div class="card-overlay"></div>

                    <div class="relative z-10">

                        <div class="flex items-center justify-between">

                            <div class="w-16 h-16
                            rounded-3xl
                            bg-gradient-to-br
                            from-purple-400
                            to-purple-600
                            flex items-center justify-center
                            text-3xl">

                                <i class="bi bi-buildings-fill"></i>

                            </div>

                            <span class="text-purple-300 text-sm font-bold">

                                UNIVERSITY LIST

                            </span>

                        </div>

                        <h1 class="text-5xl font-black mt-8">

                            <?= $totalUniversitas; ?>

                        </h1>

                        <p class="text-purple-200
                        text-lg font-semibold mt-3">

                            Universitas Terdaftar

                        </p>

                        <p class="text-slate-400
                        text-sm leading-7 mt-4">

                            Seluruh universitas partner
                            yang menyediakan program scholarship
                            internasional maupun nasional.

                        </p>

                    </div>

                </div>

                <!-- CARD -->
                <div class="glass rounded-[35px]
                p-8 relative overflow-hidden
                card-hover">

                    <div class="card-overlay"></div>

                    <div class="relative z-10">

                        <div class="flex items-center justify-between">

                            <div class="w-16 h-16
                            rounded-3xl
                            bg-gradient-to-br
                            from-pink-400
                            to-pink-600
                            flex items-center justify-center
                            text-3xl">

                                <i class="bi bi-stars"></i>

                            </div>

                            <span class="text-pink-300 text-sm font-bold">

                                PREMIUM PROGRAM

                            </span>

                        </div>

                        <h1 class="text-5xl font-black mt-8">

                            <?= $totalFeatured; ?>

                        </h1>

                        <p class="text-pink-200
                        text-lg font-semibold mt-3">

                            Featured Scholarship

                        </p>

                        <p class="text-slate-400
                        text-sm leading-7 mt-4">

                            Program scholarship unggulan
                            yang diprioritaskan dan direkomendasikan
                            pada sistem ScholarWorld.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- LIST -->
    <section class="pb-28">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="mb-14 text-center">

                <span class="uppercase
                tracking-[0.25em]
                text-cyan-300
                text-sm font-bold">

                    Scholarship Collection

                </span>

                <h2 class="text-5xl font-black mt-5">

                    Daftar Beasiswa

                    <?php if ($negara == 'Dalam Negeri'): ?>

                        <span class="
                        bg-gradient-to-r
                        from-emerald-300
                        via-green-400
                        to-teal-400
                        bg-clip-text
                        text-transparent">

                            Dalam Negeri

                        </span>

                    <?php else: ?>

                        <span class="
                        bg-gradient-to-r
                        from-cyan-300
                        via-blue-400
                        to-purple-500
                        bg-clip-text
                        text-transparent">

                            Luar Negeri

                        </span>

                    <?php endif; ?>

                </h2>

                <p class="text-slate-300
                text-lg leading-9
                mt-6 max-w-5xl mx-auto">

                    Seluruh data scholarship berikut telah difilter otomatis berdasarkan kategori wilayah
                    <?= $negara; ?>.
                    Klik tombol detail beasiswa untuk melihat informasi lengkap,
                    universitas tujuan,
                    provider,
                    benefit,
                    jenjang pendidikan,
                    serta detail scholarship lainnya.

                </p>

            </div>

            <!-- EMPTY -->
            <?php if (empty($dataBeasiswa)): ?>

                <div class="glass rounded-[40px]
                p-20 text-center">

                    <div class="w-32 h-32 rounded-full
                    bg-cyan-500/10
                    flex items-center justify-center
                    text-cyan-300 text-6xl mx-auto">

                        <i class="bi bi-database-fill-exclamation"></i>

                    </div>

                    <h2 class="text-5xl font-black mt-10">

                        Data Beasiswa Tidak Ditemukan

                    </h2>

                    <p class="text-slate-400
                    mt-6 leading-9
                    max-w-3xl mx-auto">

                        Saat ini belum tersedia data scholarship
                        untuk kategori
                        <?= $negara; ?>.

                    </p>

                </div>

            <?php endif; ?>

            <!-- GRID -->
            <div class="grid
            md:grid-cols-2
            xl:grid-cols-3
            gap-8">

                <?php foreach ($dataBeasiswa as $row): ?>

                    <!-- CARD -->
                    <div class="glass
                    rounded-[38px]
                    p-8 relative overflow-hidden
                    border border-white/10
                    card-hover">

                        <div class="card-overlay"></div>

                        <div class="relative z-10">

                            <!-- TOP -->
                            <div class="flex
                            items-start justify-between gap-5">

                                <div>

                                    <div class="inline-flex
                                    items-center gap-2
                                    px-4 py-2 rounded-full
                                    bg-cyan-400/15
                                    text-cyan-300
                                    text-sm font-semibold">

                                        <i class="bi bi-geo-alt-fill"></i>

                                        <?= $row['negara']; ?>

                                    </div>

                                    <h2 class="text-2xl
                                    font-black mt-5 leading-tight">

                                        <?= $row['judul']; ?>

                                    </h2>

                                </div>

                            </div>

                            <!-- DESC -->
                            <p class="text-slate-300
                            leading-8 mt-7 text-[15px]
                            text-justify">

                                <?= $row['deskripsi']; ?>

                            </p>

                            <!-- INFO -->
                            <div class="grid
                            grid-cols-2 gap-4 mt-8">

                                <div class="bg-white/5
                                border border-white/5
                                rounded-2xl p-4">

                                    <p class="text-cyan-300 text-sm">

                                        Universitas

                                    </p>

                                    <h4 class="font-bold mt-2 leading-7">

                                        <?= $row['universitas']; ?>

                                    </h4>

                                </div>

                                <div class="bg-white/5
                                border border-white/5
                                rounded-2xl p-4">

                                    <p class="text-purple-300 text-sm">

                                        Jenjang

                                    </p>

                                    <h4 class="font-bold mt-2">

                                        <?= $row['jenjang']; ?>

                                    </h4>

                                </div>

                            </div>

                            <!-- BADGE -->
                            <div class="flex flex-wrap
                            gap-3 mt-6">

                                <span class="px-4 py-2
                                rounded-full
                                bg-blue-500/15
                                text-blue-300 text-sm font-semibold">

                                    <?= $row['kategori']; ?>

                                </span>

                                <span class="px-4 py-2
                                rounded-full
                                bg-emerald-500/15
                                text-emerald-300 text-sm font-semibold">

                                    <?= $row['status']; ?>

                                </span>

                                <span class="px-4 py-2
                                rounded-full
                                bg-pink-500/15
                                text-pink-300 text-sm font-semibold">

                                    Featured :
                                    <?= $row['featured']; ?>

                                </span>

                            </div>

                            <!-- FOOT -->
                            <div class="flex items-center
                            justify-between mt-8">

                                <div>

                                    <p class="text-slate-400 text-sm">

                                        Scholarship Views

                                    </p>

                                    <h3 class="text-xl font-black mt-1">

                                        <?= $row['views']; ?> Views

                                    </h3>

                                </div>

                                <a href="detail_beasiswa.php?id=<?= $row['id']; ?>" class="inline-flex
                                    items-center justify-center gap-3
                                    px-6 py-4 rounded-2xl
                                    bg-gradient-to-r
                                    from-cyan-400
                                    via-blue-500
                                    to-purple-500
                                    text-[#020617]
                                    font-black
                                    hover:scale-105
                                    duration-300">

                                    <i class="bi bi-eye-fill"></i>

                                    Detail

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>