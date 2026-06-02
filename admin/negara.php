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
   QUERY NEGARA
========================================= */

$query = "
    SELECT 
        negara,
        COUNT(*) AS total_beasiswa,
        COUNT(DISTINCT universitas) AS total_universitas,
        SUM(CASE WHEN featured = 'Ya' THEN 1 ELSE 0 END) AS total_featured
    FROM scholarships
    GROUP BY negara
    ORDER BY total_beasiswa DESC
";

$stmt = $conn->prepare($query);

$stmt->execute();

$dataNegara = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   STATISTIK
========================================= */

$totalNegara = count($dataNegara);

$totalBeasiswa = $conn->query("
    SELECT COUNT(*)
    FROM scholarships
")->fetchColumn();

$totalUniversitas = $conn->query("
    SELECT COUNT(DISTINCT universitas)
    FROM scholarships
")->fetchColumn();

$totalFeatured = $conn->query("
    SELECT COUNT(*)
    FROM scholarships
    WHERE featured = 'Ya'
")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Negara Beasiswa | Admin ScholarWorld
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

                /* CYAN ATAS */
                radial-gradient(circle at top left,
                    rgba(34, 211, 238, .10),
                    transparent 28%),

                /* BLUE KANAN */
                radial-gradient(circle at top right,
                    rgba(59, 130, 246, .08),
                    transparent 30%),

                /* PURPLE BAWAH */
                radial-gradient(circle at bottom right,
                    rgba(168, 85, 247, .10),
                    transparent 28%),

                /* DARK OVERLAY */
                linear-gradient(135deg,
                    rgba(255, 255, 255, .015),
                    transparent 40%),

                /* MAIN BG */
                linear-gradient(180deg,
                    #020617 0%,
                    #081120 30%,
                    #0F172A 65%,
                    #111827 100%);

            background-attachment: fixed;

            overflow-x: hidden;

            position: relative;
        }

        body::before {

            content: '';

            position: fixed;

            inset: 0;

            background-image:

                linear-gradient(rgba(255, 255, 255, .025) 1px,
                    transparent 1px),

                linear-gradient(90deg,
                    rgba(255, 255, 255, .025) 1px,
                    transparent 1px);

            background-size: 60px 60px;

            mask-image:
                radial-gradient(circle at center,
                    black 40%,
                    transparent 95%);

            pointer-events: none;

            z-index: -1;
        }

        .glass {

            background:
                rgba(255, 255, 255, .05);

            backdrop-filter:
                blur(18px);

            border:
                1px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.25);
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

        .stats-card {

            position: relative;

            overflow: hidden;

            transition: .45s ease;
        }

        .stats-card::before {

            content: '';

            position: absolute;

            inset: 0;

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .08),
                    transparent);

            opacity: 0;

            transition: .4s;
        }

        .stats-card:hover::before {

            opacity: 1;
        }

        .stats-card:hover {

            transform:
                translateY(-10px) scale(1.02);

            box-shadow:
                0 0 45px rgba(34, 211, 238, .15);
        }

        .table-row {

            transition: .35s ease;
        }

        .table-row:hover {

            transform:
                scale(1.01);

            background:
                rgba(255, 255, 255, .08);
        }

        body::-webkit-scrollbar {
            width: 10px;
        }

        body::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #22D3EE,
                    #8B5CF6);

            border-radius: 999px;
        }

        table {

            border-collapse: separate;

            border-spacing: 0 14px;
        }
    </style>

</head>

<body class="text-white min-h-screen">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="pt-28 pb-24 relative overflow-hidden">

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

                        SCHOLARWORLD ADMIN ANALYTICS

                    </span>

                </div>

                <!-- TITLE -->
                <h1 class="text-5xl md:text-7xl
                font-black leading-tight tracking-tight">

                    <span class="
                    bg-gradient-to-r
                    from-amber-300
                    via-orange-400
                    to-yellow-500
                    bg-clip-text
                    text-transparent
                    ">

                        Statistik

                    </span>

                    <span class="gradient-text">

                        Negara

                    </span>

                    <br>

                    <span class="
                    text-white/90
                    text-4xl md:text-6xl
                    font-extrabold
                    tracking-wide
                    ">

                        Beasiswa Dunia

                    </span>

                </h1>

                <!-- DESC -->
                <p class="max-w-4xl mx-auto
                text-slate-300 text-lg
                mt-10 leading-9">

                    Dashboard ini dirancang khusus untuk administrator ScholarWorld
                    dalam memantau perkembangan negara tujuan beasiswa,
                    jumlah universitas partner,
                    total program scholarship aktif,
                    hingga featured scholarship unggulan dari seluruh dunia.
                    Semua data ditampilkan secara real-time langsung dari database utama sistem
                    untuk memastikan pengelolaan informasi yang cepat,
                    modern,
                    akurat,
                    dan profesional.

                </p>

                <!-- MINI INFO -->
                <div class="flex flex-wrap justify-center gap-4 mt-10">

                    <div class="glass px-6 py-4 rounded-2xl">

                        <h3 class="text-cyan-300 text-2xl font-black">

                            <?= $totalNegara; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-1">

                            Negara Bagian

                        </p>

                    </div>

                    <div class="glass px-6 py-4 rounded-2xl">

                        <h3 class="text-blue-300 text-2xl font-black">

                            <?= $totalUniversitas; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-1">

                            Universitas Global

                        </p>

                    </div>

                    <div class="glass px-6 py-4 rounded-2xl">

                        <h3 class="text-purple-300 text-2xl font-black">

                            <?= $totalBeasiswa; ?>+

                        </h3>

                        <p class="text-slate-300 text-sm mt-1">

                            Scholarship Program

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-7">

                <!-- CARD 1 -->
                <div class="glass rounded-[34px] p-8 stats-card">

                    <div class="flex items-center justify-between">

                        <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-cyan-400 to-cyan-600
                        flex items-center justify-center
                        text-[#020617] text-3xl">

                            <i class="bi bi-globe-americas"></i>

                        </div>

                        <span class="text-cyan-300 text-sm font-semibold">

                            GLOBAL DATA

                        </span>

                    </div>

                    <h1 class="text-5xl font-black mt-8">

                        <?= $totalNegara; ?>

                    </h1>

                    <p class="text-cyan-200 mt-3 text-lg font-semibold">

                        Total Negara Tujuan

                    </p>

                    <p class="text-slate-400 text-sm mt-4 leading-7">

                        Seluruh negara tujuan scholarship yang telah
                        tersedia dan aktif di dalam sistem ScholarWorld.

                    </p>

                </div>

                <!-- CARD 2 -->
                <div class="glass rounded-[34px] p-8 stats-card">

                    <div class="flex items-center justify-between">

                        <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-blue-400 to-blue-600
                        flex items-center justify-center
                        text-3xl">

                            <i class="bi bi-mortarboard-fill"></i>

                        </div>

                        <span class="text-blue-300 text-sm font-semibold">

                            SCHOLARSHIP

                        </span>

                    </div>

                    <h1 class="text-5xl font-black mt-8">

                        <?= $totalBeasiswa; ?>

                    </h1>

                    <p class="text-blue-200 mt-3 text-lg font-semibold">

                        Program Beasiswa

                    </p>

                    <p class="text-slate-400 text-sm mt-4 leading-7">

                        Jumlah keseluruhan program scholarship
                        dari berbagai universitas internasional.

                    </p>

                </div>

                <!-- CARD 3 -->
                <div class="glass rounded-[34px] p-8 stats-card">

                    <div class="flex items-center justify-between">

                        <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-purple-400 to-purple-600
                        flex items-center justify-center
                        text-3xl">

                            <i class="bi bi-buildings-fill"></i>

                        </div>

                        <span class="text-purple-300 text-sm font-semibold">

                            CAMPUS DATA

                        </span>

                    </div>

                    <h1 class="text-5xl font-black mt-8">

                        <?= $totalUniversitas; ?>

                    </h1>

                    <p class="text-purple-200 mt-3 text-lg font-semibold">

                        Universitas Partner

                    </p>

                    <p class="text-slate-400 text-sm mt-4 leading-7">

                        Universitas internasional yang menyediakan
                        program beasiswa untuk mahasiswa global.

                    </p>

                </div>

                <!-- CARD 4 -->
                <div class="glass rounded-[34px] p-8 stats-card">

                    <div class="flex items-center justify-between">

                        <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-pink-400 to-pink-600
                        flex items-center justify-center
                        text-3xl">

                            <i class="bi bi-stars"></i>

                        </div>

                        <span class="text-pink-300 text-sm font-semibold">

                            PREMIUM LIST

                        </span>

                    </div>

                    <h1 class="text-5xl font-black mt-8">

                        <?= $totalFeatured; ?>

                    </h1>

                    <p class="text-pink-200 mt-3 text-lg font-semibold">

                        Featured Scholarship

                    </p>

                    <p class="text-slate-400 text-sm mt-4 leading-7">

                        Program beasiswa unggulan yang diprioritaskan
                        dan direkomendasikan oleh ScholarWorld.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- TABLE -->
    <section class="pb-28">

        <div class="max-w-7xl mx-auto px-6">

            <div class="glass rounded-[42px]
            p-8 xl:p-10 overflow-x-auto relative">

                <!-- TOP -->
                <div class="relative z-10 flex
                flex-col xl:flex-row
                xl:items-center
                xl:justify-between
                gap-8 mb-12">

                    <div>

                        <span class="text-cyan-300
                        uppercase tracking-[0.25em]
                        text-sm font-bold">

                            Scholarship Analytics Data

                        </span>

                        <h2 class="text-4xl xl:text-5xl
                        font-black mt-4">

                            Statistik Negara Beasiswa

                        </h2>

                        <p class="text-slate-300
                        mt-5 text-lg leading-8 max-w-3xl">

                            Menampilkan data lengkap negara tujuan beasiswa,
                            jumlah program scholarship,
                            universitas internasional,
                            serta featured scholarship unggulan
                            berdasarkan sistem database ScholarWorld.

                        </p>

                    </div>

                    <!-- BUTTON -->
                    <a href="tambah_beasiswa.php" class="inline-flex items-center justify-center gap-3
                        px-8 py-5 rounded-2xl
                        bg-gradient-to-r
                        from-cyan-400
                        via-blue-500
                        to-purple-500
                        text-[#020617]
                        font-black
                        hover:scale-105
                        hover:shadow-2xl
                        hover:shadow-cyan-500/30
                        duration-300">

                        <i class="bi bi-plus-circle-fill text-2xl"></i>

                        Tambah Beasiswa

                    </a>

                </div>

                <!-- TABLE -->
                <table class="w-full relative z-10">

                    <thead>

                        <tr class="text-left
                        text-cyan-300
                        uppercase tracking-widest text-sm">

                            <th class="px-5 pb-5">
                                No
                            </th>

                            <th class="px-5 pb-5">
                                Negara
                            </th>

                            <th class="px-5 pb-5 text-center">

                                <div class="flex flex-col leading-tight">

                                    <span>
                                        Total
                                    </span>

                                    <span>
                                        Program
                                    </span>

                                </div>

                            </th>

                            <th class="px-5 pb-5">
                                Universitas
                            </th>

                            <th class="px-5 pb-5">
                                Featured
                            </th>

                            <th class="px-5 pb-5">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($dataNegara)): ?>

                            <tr>

                                <td colspan="6" class="py-24 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-28 h-28 rounded-full
                                        bg-cyan-500/10
                                        flex items-center justify-center
                                        text-cyan-300 text-5xl mb-8">

                                            <i class="bi bi-database-fill-exclamation"></i>

                                        </div>

                                        <h2 class="text-4xl font-black text-white">

                                            Data Negara Belum Tersedia

                                        </h2>

                                        <p class="text-slate-400 mt-5
                                        max-w-2xl leading-8">

                                            Saat ini belum terdapat data negara
                                            tujuan scholarship yang tersimpan
                                            di dalam sistem ScholarWorld.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        <?php endif; ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataNegara as $row): ?>

                            <tr class="glass table-row">

                                <!-- NO -->
                                <td class="px-5 py-7 font-bold text-lg">

                                    <?= $no++; ?>

                                </td>

                                <!-- NEGARA -->
                                <td class="px-5 py-7">

                                    <div class="flex items-center gap-5">

                                        <div class="w-16 h-16
                                        rounded-3xl
                                        bg-gradient-to-br
                                        from-cyan-400
                                        via-blue-500
                                        to-purple-500
                                        flex items-center
                                        justify-center
                                        text-[#020617]
                                        text-2xl shadow-xl">

                                            <i class="bi bi-globe2"></i>

                                        </div>

                                        <div>

                                            <h2 class="text-2xl font-black">

                                                <?= $row['negara']; ?>

                                            </h2>

                                            <p class="text-slate-300
                                            text-sm mt-2 leading-7">

                                                Negara tujuan pendidikan internasional
                                                dengan berbagai program scholarship aktif.

                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <!-- TOTAL -->
                                <td class="px-3 py-7">

                                    <span class="text-cyan-300 font-semibold text-base">

                                        <?= $row['total_beasiswa']; ?> Program

                                    </span>

                                </td>

                                <!-- UNIVERSITAS -->
                                <td class="px-3 py-7">

                                    <span class="text-purple-300 font-semibold text-base">

                                        <?= $row['total_universitas']; ?> Kampus

                                    </span>

                                </td>

                                <!-- FEATURED -->
                                <td class="px-3 py-7">

                                    <span class="text-pink-300 font-semibold text-base">

                                        <?= $row['total_featured']; ?> Featured

                                    </span>

                                </td>

                                <!-- ACTION -->
                                <td class="px-5 py-7">

                                    <a href="kumpulanbeasiswanegara.php?negara=<?= urlencode($row['negara']); ?>" class="inline-flex items-center gap-3
                                        px-6 py-4 rounded-2xl
                                        bg-gradient-to-r
                                        from-cyan-400
                                        via-blue-500
                                        to-purple-500
                                        text-[#020617]
                                        font-black
                                        hover:scale-105
                                        hover:shadow-2xl
                                        hover:shadow-cyan-500/30
                                        duration-300">

                                        <i class="bi bi-eye-fill"></i>

                                        Lihat Beasiswa

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>