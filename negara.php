<?php

include 'config/app.php';

$filterNegara = $_GET['negara'] ?? '';

$query = "
    SELECT *
    FROM scholarships
    WHERE 1
";

$params = [];

/* FILTER NEGARA */
if (!empty($filterNegara)) {

    $query .= " AND negara = :negara ";

    $params[':negara'] = $filterNegara;
}

/* URUTKAN */
$query .= "
    ORDER BY featured DESC,
    views DESC
";

/* EXECUTE */
$stmt = $conn->prepare($query);

$stmt->execute($params);

$dataBeasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* DATA NEGARA */
$negaraQuery = $conn->query("
    SELECT DISTINCT negara
    FROM scholarships
    ORDER BY negara ASC
");

$listNegara = $negaraQuery->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Negara Beasiswa | ScholarWorld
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
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                linear-gradient(to bottom,
                    #020617,
                    #071226,
                    #0F172A);

            overflow-x: hidden;
        }

        .glass {
            background:
                rgba(255, 255, 255, .06);

            backdrop-filter:
                blur(18px);

            border:
                1px solid rgba(255, 255, 255, .08);
        }

        .glow {
            position: absolute;
            border-radius: 999px;
            filter: blur(120px);
            opacity: .25;
        }

        .card-hover {
            transition: .4s;
        }

        .card-hover:hover {
            transform:
                translateY(-10px);
        }

        .gradient-text {

            background:
                linear-gradient(to right,
                    #67E8F9,
                    #60A5FA,
                    #A855F7);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #22D3EE,
                    #3B82F6);

            border-radius: 999px;
        }
    </style>

</head>

<body>

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-400
    w-[300px] h-[300px]
    top-0 left-0">
    </div>

    <div class="glow bg-blue-500
    w-[350px] h-[350px]
    bottom-0 right-0">
    </div>

    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>

    <!-- HERO -->
    <section class="pt-36 pb-20 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center">

                <div class="inline-flex items-center gap-3
                px-6 py-3 rounded-full
                glass text-cyan-200 mb-8">

                    <span class="w-3 h-3
                    bg-green-400 rounded-full
                    animate-pulse"></span>

                    Explore Scholarship Countries

                </div>

                <h1 class="text-5xl md:text-7xl
                font-black text-white leading-tight">

                    Jelajahi
                    <span class="gradient-text">

                        Negara Tujuan

                    </span>

                    <br>

                    Beasiswa Dunia

                </h1>

                <p class="text-blue-100
                text-lg leading-9
                mt-8 max-w-3xl mx-auto">

                    Temukan berbagai program beasiswa
                    dari berbagai negara terbaik di dunia.
                    Cari berdasarkan negara tujuan,
                    universitas, atau program studi impianmu.

                </p>

            </div>

        </div>

    </section>

    <!-- FILTER -->
    <section class="pb-14">

        <div class="max-w-7xl mx-auto px-6">

            <div class="glass rounded-[35px]
            p-8">

                <form method="GET">

                    <div class="grid lg:grid-cols-4 gap-5">

                        <!-- DROPDOWN -->
                        <div class="lg:col-span-3">

                            <label class="text-cyan-200
        font-semibold block mb-3">

                                Pilih Negara

                            </label>

                            <div class="relative">

                                <select name="negara" class="w-full
            border border-cyan-400/30
            rounded-2xl
            px-5 pr-14 py-4
            text-white
            outline-none
            focus:border-cyan-400
            focus:ring-2
            focus:ring-cyan-400/30
            appearance-none
            bg-white/10">

                                    <option value="" class="text-black">
                                        Semua Negara
                                    </option>

                                    <?php foreach ($listNegara as $negara) { ?>

                                        <option value="<?= $negara['negara']; ?>" class="text-black"
                                            <?= $filterNegara == $negara['negara'] ? 'selected' : ''; ?>>

                                            <?= $negara['negara']; ?>

                                        </option>

                                    <?php } ?>

                                </select>

                                <!-- ICON -->
                                <div class="absolute
                                right-5 top-1/2
                                -translate-y-1/2
                                text-cyan-300
                                pointer-events-none">

                                    <i class="fa-solid fa-chevron-down"></i>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="flex items-end">

                            <button type="submit" class="w-full
                            bg-gradient-to-r
                            from-cyan-400
                            to-blue-500
                            py-4 px-6
                            rounded-2xl
                            text-[#020617]
                            font-bold
                            hover:scale-105
                            duration-300">

                                Tampilkan Data Negara

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </section>

    <!-- INFO -->
    <section class="pb-14">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-5">

                <!-- CARD -->
                <div class="glass rounded-3xl p-7">

                    <div class="w-16 h-16 rounded-2xl
                    bg-gradient-to-br
                    from-cyan-400 to-cyan-600
                    flex items-center justify-center
                    text-2xl text-[#020617]">

                        <i class="fa-solid fa-earth-asia"></i>

                    </div>

                    <h2 class="text-white
                    text-3xl font-black mt-6">

                        2

                    </h2>

                    <p class="text-cyan-200 mt-2">

                        Negara Tujuan

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass rounded-3xl p-7">

                    <div class="w-16 h-16 rounded-2xl
                    bg-gradient-to-br
                    from-blue-400 to-blue-600
                    flex items-center justify-center
                    text-2xl text-white">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>

                    <h2 class="text-white
                    text-3xl font-black mt-6">

                        41

                    </h2>

                    <p class="text-blue-200 mt-2">

                        Program Beasiswa

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass rounded-3xl p-7">

                    <div class="w-16 h-16 rounded-2xl
                    bg-gradient-to-br
                    from-purple-400 to-purple-600
                    flex items-center justify-center
                    text-2xl text-white">

                        <i class="fa-solid fa-building-columns"></i>

                    </div>

                    <h2 class="text-white
                    text-3xl font-black mt-6">

                        Global

                    </h2>

                    <p class="text-purple-200 mt-2">

                        Universitas Dunia

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass rounded-3xl p-7">

                    <div class="w-16 h-16 rounded-2xl
                    bg-gradient-to-br
                    from-emerald-400 to-emerald-600
                    flex items-center justify-center
                    text-2xl text-white">

                        <i class="fa-solid fa-bookmark"></i>

                    </div>

                    <h2 class="text-white
                    text-3xl font-black mt-6">

                        Updated

                    </h2>

                    <p class="text-emerald-200 mt-2">

                        Data Terbaru

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- LIST NEGARA -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="mb-12">

                <h2 class="text-4xl
                font-black text-white">

                    Daftar Negara &
                    Program Beasiswa

                </h2>

                <p class="text-blue-100
                mt-4 text-lg">

                    Informasi lengkap beasiswa
                    dari berbagai negara dunia.

                </p>

            </div>

            <div class="grid
            md:grid-cols-2
            xl:grid-cols-3
            gap-8">

                <?php foreach ($dataBeasiswa as $row) { ?>

                    <!-- CARD -->
                    <div class="glass
                    rounded-[35px]
                    p-8 card-hover
                    border border-white/10">

                        <!-- TOP -->
                        <div class="flex
                        items-start
                        justify-between
                        gap-5">

                            <div>

                                <div class="inline-flex
                                items-center gap-2
                                px-4 py-2 rounded-full
                                bg-cyan-400/15
                                text-cyan-300
                                text-sm font-semibold">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <?= $row['kota']; ?>

                                </div>

                                <h2 class="text-3xl
                                font-black text-white
                                mt-5 leading-tight">

                                    <?= $row['negara']; ?>

                                </h2>

                            </div>

                            <div class="w-16 h-16
                            rounded-3xl
                            bg-gradient-to-br
                            from-cyan-400
                            to-blue-500
                            flex items-center
                            justify-center
                            text-[#020617]
                            text-2xl">

                                <i class="fa-solid fa-earth-asia"></i>

                            </div>

                        </div>

                        <!-- JUDUL -->
                        <div class="mt-8">

                            <h3 class="text-white
                                text-2xl font-bold
                                leading-snug">

                                <?= $row['judul']; ?>

                            </h3>

                            <p class="text-blue-100
                                leading-8 mt-5
                                text-[15px]">

                                <?= $row['deskripsi']; ?>

                            </p>

                        </div>

                        <!-- INFO -->
                        <div class="grid
                        grid-cols-2 gap-4
                        mt-8">

                            <div class="bg-white/5
                            rounded-2xl p-4">

                                <p class="text-cyan-300
                                text-sm">

                                    Jenjang

                                </p>

                                <h4 class="text-white
                                font-bold mt-2">

                                    <?= $row['jenjang']; ?>

                                </h4>

                            </div>

                            <div class="bg-white/5
                            rounded-2xl p-4">

                                <p class="text-cyan-300
                                text-sm">

                                    Tipe

                                </p>

                                <h4 class="text-white
                                font-bold mt-2">

                                    <?= $row['tipe']; ?>

                                </h4>

                            </div>

                            <div class="bg-white/5
                            rounded-2xl p-4">

                                <p class="text-cyan-300
                                text-sm">

                                    Provider

                                </p>

                                <h4 class="text-white
                                font-bold mt-2">

                                    <?= $row['provider']; ?>

                                </h4>

                            </div>

                            <div class="bg-white/5
                            rounded-2xl p-4">

                                <p class="text-cyan-300
                                text-sm">

                                    Deadline

                                </p>

                                <h4 class="text-white
                                font-bold mt-2">

                                    <?= $row['deadline']; ?>

                                </h4>

                            </div>

                        </div>

                        <!-- UNIVERSITAS -->
                        <div class="mt-8
                        bg-gradient-to-r
                        from-cyan-500/10
                        to-blue-500/10
                        rounded-3xl
                        p-6 border
                        border-cyan-400/10">

                            <h4 class="text-cyan-300
                            font-bold text-lg">

                                Universitas Tujuan

                            </h4>

                            <p class="text-white
                            mt-3 leading-8">

                                <?= $row['universitas']; ?>

                            </p>

                        </div>

                        <!-- BIDANG -->
                        <div class="mt-6 flex
                        flex-wrap gap-3">

                            <span class="px-4 py-2
                            rounded-full
                            bg-purple-500/15
                            text-purple-300
                            text-sm">

                                <?= $row['bidang_studi']; ?>

                            </span>

                            <span class="px-4 py-2
                            rounded-full
                            bg-blue-500/15
                            text-blue-300
                            text-sm">

                                <?= $row['kategori']; ?>

                            </span>

                            <span class="px-4 py-2
                            rounded-full
                            bg-emerald-500/15
                            text-emerald-300
                            text-sm">

                                <?= $row['status']; ?>

                            </span>

                        </div>

                        <!-- FOOT -->
                        <div class="mt-8 pt-6
                        border-t border-white/10">

                            <div class="flex
                            items-center justify-between
                            flex-wrap gap-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-11 h-11
                                    rounded-2xl
                                    bg-cyan-400/15
                                    flex items-center
                                    justify-center
                                    text-cyan-300">

                                        <i class="fa-solid fa-globe"></i>

                                    </div>

                                    <div>

                                        <p class="text-cyan-200 text-sm">

                                            Negara Tujuan

                                        </p>

                                        <h4 class="text-white font-bold">

                                            <?= $row['negara']; ?>

                                        </h4>

                                    </div>

                                </div>

                                <div class="px-4 py-2
                                rounded-full
                                bg-emerald-500/15
                                text-emerald-300
                                text-sm font-semibold">

                                    <?= $row['status']; ?>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="glass
            rounded-[40px]
            p-14 text-center">

                <div class="w-24 h-24
                rounded-full
                bg-gradient-to-br
                from-cyan-400
                to-blue-500
                flex items-center
                justify-center
                text-[#020617]
                text-4xl mx-auto">

                    <i class="fa-solid fa-plane-departure"></i>

                </div>

                <h2 class="text-5xl
                font-black text-white
                mt-10 leading-tight">

                    Mulai Perjalanan
                    <br>

                    Akademik Globalmu!

                </h2>

                <p class="text-blue-100
                text-lg leading-9
                mt-8 max-w-3xl mx-auto">

                    Temukan beasiswa terbaik,
                    universitas impian,
                    dan negara tujuan studi favoritmu
                    bersama ScholarWorld.

                </p>

                <div class="flex
                flex-wrap justify-center
                gap-5 mt-10">

                    <a href="beasiswa.php" class="bg-gradient-to-r
                        from-cyan-400
                        to-blue-500
                        px-8 py-4 rounded-2xl
                        text-[#020617]
                        font-bold
                        hover:scale-105
                        duration-300">

                        Jelajahi Beasiswa

                    </a>

                    <a href="universitas.php" class="border border-cyan-300
                        px-8 py-4 rounded-2xl
                        text-cyan-200
                        font-semibold
                        hover:bg-cyan-300
                        hover:text-[#020617]
                        duration-300">

                        Lihat Universitas

                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

    <!-- JAVASCRIPT -->
    <script>

        // SEARCH ANIMATION

        const cards =
            document.querySelectorAll('.card-hover');

        cards.forEach((card) => {

            card.addEventListener('mouseenter', () => {

                card.classList.add('scale-[1.02]');

            });

            card.addEventListener('mouseleave', () => {

                card.classList.remove('scale-[1.02]');

            });

        });

    </script>

</body>

</html>