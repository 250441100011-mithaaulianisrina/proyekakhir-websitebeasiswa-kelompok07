<?php

include 'config/app.php';

/* FILTER NEGARA */
$filterNegara = $_GET['negara'] ?? '';

/* QUERY UNIVERSITAS */
$query = "
    SELECT 
    s.universitas,
    s.negara,
    s.kota,
    s.jenjang,
    s.kategori,
    sc.icon,
    sc.warna,
    sc.deskripsi,
    COUNT(s.id) as total_beasiswa,
    MAX(s.featured) as featured
    FROM scholarships s

    LEFT JOIN scholarship_categories sc
    ON s.kategori = sc.nama_kategori

    WHERE s.universitas IS NOT NULL
";

$params = [];

/* FILTER NEGARA */
if (!empty($filterNegara)) {

    $query .= "
        AND s.negara = :negara
    ";

    $params[':negara'] = $filterNegara;
}

/* GROUP */
$query .= "
    GROUP BY
        s.universitas,
        s.negara,
        s.kota,
        s.jenjang,
        s.kategori,
        sc.icon,
        sc.warna
";

/* SORT */
$query .= "
    ORDER BY
        featured DESC,
        total_beasiswa DESC
";

/* EXECUTE */
$stmt = $conn->prepare($query);

$stmt->execute($params);

$dataUniversitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* DATA NEGARA */
$negaraQuery = $conn->query("
    SELECT DISTINCT negara
    FROM scholarships
    ORDER BY negara ASC
");

$listNegara = $negaraQuery->fetchAll(PDO::FETCH_ASSOC);

/* STATISTIK */
$totalUniversitas = $conn->query("
    SELECT COUNT(DISTINCT universitas)
    FROM scholarships
")->fetchColumn();

$totalBeasiswa = $conn->query("
    SELECT COUNT(*)
    FROM scholarships
")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Universitas | ScholarWorld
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
                rgba(15, 23, 42, .95);

            border:
                1px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 8px 25px rgba(0, 0, 0, .18);

            transition: .3s;
        }

        .card-hover {
            transition: .4s;
        }

        .card-hover:hover {

            transform:
                translateY(-10px);

            border-color:
                rgba(34, 211, 238, .25);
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

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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

    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>

    <!-- HERO -->
    <section class="pt-36 pb-24 relative">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center">

                <div class="inline-flex
                items-center gap-3
                px-6 py-3
                rounded-full
                glass text-cyan-200 mb-8">

                    <span class="w-3 h-3
                    bg-green-400 rounded-full
                    animate-pulse">
                    </span>

                    Global University Directory

                </div>

                <h1 class="text-5xl
                md:text-7xl
                font-black
                text-white
                leading-tight">

                    Temukan
                    <span class="gradient-text">

                        Universitas Impian

                    </span>

                    <br>

                    di Seluruh Dunia

                </h1>

                <p class="text-blue-100
                text-lg leading-9
                mt-8 max-w-4xl mx-auto">

                    Jelajahi berbagai universitas terbaik
                    dari berbagai negara dengan program
                    beasiswa internasional dan nasional
                    yang lengkap, terpercaya,
                    dan terupdate setiap waktu.

                </p>

            </div>

        </div>

    </section>

    <!-- FILTER -->
    <section class="pb-16">

        <div class="max-w-7xl mx-auto px-6">

            <div class="glass
        rounded-[35px]
        p-8">

                <form method="GET">

                    <div class="grid
                md:grid-cols-[1fr_auto]
                gap-5 items-end">

                        <!-- NEGARA -->
                        <div>

                            <label class="text-cyan-200
                        font-semibold
                        block mb-3">

                                Negara

                            </label>

                            <div class="relative">

                                <select name="negara" class="w-full
                                appearance-none
                                bg-white/10
                                border border-cyan-400/20
                                rounded-2xl
                                px-5 pr-14 py-4
                                text-white
                                outline-none
                                focus:ring-2
                                focus:ring-cyan-400/30">

                                    <option value="" class="text-black">

                                        Semua Negara

                                    </option>

                                    <?php foreach ($listNegara as $negara) { ?>

                                        <option value="<?= $negara['negara']; ?>" class="text-black"
                                            <?= ($filterNegara == $negara['negara']) ? 'selected' : ''; ?>>

                                            <?= $negara['negara']; ?>

                                        </option>

                                    <?php } ?>

                                </select>

                                <!-- ICON -->
                                <div class="absolute
                            right-5 top-1/2
                            -translate-y-1/2
                            pointer-events-none
                            text-cyan-300">

                                    <i class="fa-solid fa-chevron-down"></i>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div>

                            <button type="submit" class="w-full
                            md:w-auto
                            bg-gradient-to-r
                            from-cyan-400
                            to-blue-500
                            py-4 px-10
                            rounded-2xl
                            text-[#020617]
                            font-bold
                            hover:scale-105
                            duration-300">

                                Cari Universitas

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="pb-16">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid
            md:grid-cols-2
            gap-6">

                <!-- CARD -->
                <div class="glass
                rounded-3xl
                p-8">

                    <div class="w-14 h-14
                    rounded-2xl
                    bg-gradient-to-br
                    from-cyan-400
                    to-cyan-600
                    flex items-center
                    justify-center
                    text-[#020617]
                    text-xl">

                        <i class="fa-solid fa-building-columns"></i>

                    </div>

                    <h2 class="text-4xl
                    font-black text-white
                    mt-6">

                        <?= $totalUniversitas; ?>+

                    </h2>

                    <p class="text-cyan-200 mt-2">

                        Universitas Global

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass
                rounded-3xl
                p-8">

                    <div class="w-16 h-16
                    rounded-2xl
                    bg-gradient-to-br
                    from-purple-400
                    to-purple-600
                    flex items-center
                    justify-center
                    text-white
                    text-2xl">

                        <i class="fa-solid fa-graduation-cap"></i>

                    </div>

                    <h2 class="text-4xl
                    font-black text-white
                    mt-6">

                        <?= $totalBeasiswa; ?>+

                    </h2>

                    <p class="text-purple-200 mt-2">

                        Program Beasiswa

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- UNIVERSITAS -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="mb-12">

                <h2 class="text-4xl
                font-black text-white">

                    Daftar Universitas
                    Global

                </h2>

                <p class="text-blue-100
                mt-4 text-lg">

                    Informasi universitas
                    dengan program beasiswa
                    terbaik dari seluruh dunia.

                </p>

            </div>

            <div class="grid
            md:grid-cols-2
            xl:grid-cols-3
            gap-8">

                <?php foreach ($dataUniversitas as $row) { ?>

                    <div class="glass
                    rounded-[35px]
                    p-8
                    card-hover
                    flex flex-col
                    h-full">

                        <!-- TOP -->
                        <div class="flex
                        items-start
                        justify-between
                        gap-5">

                            <div>

                                <div class="inline-flex
                                items-center gap-2
                                px-4 py-2
                                rounded-full
                                bg-cyan-400/10
                                text-cyan-300
                                text-sm font-semibold">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <?= $row['negara']; ?>

                                </div>

                                <h2 class="text-2xl
                                font-black text-white
                                mt-5 leading-snug
                                min-h-[60px]
                                line-clamp-2">

                                    <?= $row['universitas']; ?>

                                </h2>

                            </div>

                        </div>

                        <!-- INFO -->
                        <div class="grid
                        grid-cols-3
                        gap-4 mt-8">

                            <div class="bg-white/5
                            rounded-2xl
                            p-4
                            min-h-[95px]
                            flex flex-col
                            justify-center">

                                <p class="text-cyan-300
                                text-sm">

                                    Kota

                                </p>

                                <h4 class="text-white
                                    font-semibold
                                    text-sm
                                    mt-1
                                    leading-5
                                    break-words">

                                    <?= $row['kota']; ?>

                                </h4>

                            </div>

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

                                    Total Program

                                </p>

                                <h4 class="text-white
                                font-bold mt-2">

                                    <?= $row['total_beasiswa']; ?>

                                </h4>

                            </div>

                        </div>

                        <!-- KATEGORI -->
                        <div class="mt-8 mb-8">

                            <?php

                            $warnaKategori = match ($row['warna']) {

                                'blue' => 'bg-blue-500/10 text-blue-300 border border-blue-400/20',

                                'green' => 'bg-green-500/10 text-green-300 border border-green-400/20',

                                'purple' => 'bg-purple-500/10 text-purple-300 border border-purple-400/20',

                                'orange' => 'bg-orange-500/10 text-orange-300 border border-orange-400/20',

                                'red' => 'bg-red-500/10 text-red-300 border border-red-400/20',

                                'yellow' => 'bg-yellow-500/10 text-yellow-300 border border-yellow-400/20',

                                'indigo' => 'bg-indigo-500/10 text-indigo-300 border border-indigo-400/20',

                                'gray' => 'bg-gray-500/10 text-gray-300 border border-gray-400/20',

                                'cyan' => 'bg-cyan-500/10 text-cyan-300 border border-cyan-400/20',

                                'emerald' => 'bg-emerald-500/10 text-emerald-300 border border-emerald-400/20',

                                'sky' => 'bg-sky-500/10 text-sky-300 border border-sky-400/20',

                                'pink' => 'bg-pink-500/10 text-pink-300 border border-pink-400/20',

                                default => 'bg-cyan-500/10 text-cyan-300 border border-cyan-400/20'
                            };

                            ?>

                            <!-- BADGE -->
                            <div class="inline-flex
                            items-center gap-3
                            px-5 py-3
                            rounded-2xl
                            font-semibold <?= $warnaKategori; ?>">

                                <i class="fa-solid fa-<?= $row['icon']; ?>"></i>

                                <span>

                                    <?= $row['kategori']; ?>

                                </span>

                            </div>

                            <!-- DESKRIPSI -->
                            <p class="text-slate-300
                            text-sm
                            leading-6
                            mt-4">

                                <?= $row['deskripsi']; ?>

                            </p>

                        </div>

                        <!-- FOOT -->
                        <div class="mt-auto pt-6
                        border-t border-white/10">

                            <div class="flex
                            items-center gap-3">

                                <div class="flex
                                  items-center gap-3">

                                    <div class="w-12 h-12
                                    rounded-2xl
                                    bg-cyan-400/10
                                    flex items-center
                                    justify-center
                                    text-cyan-300">

                                        <i class="fa-solid fa-earth-asia"></i>

                                    </div>

                                    <div>

                                        <p class="text-cyan-200 text-sm">

                                            Negara

                                        </p>

                                        <h4 class="text-white font-bold">

                                            <?= $row['negara']; ?>

                                        </h4>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

</body>

</html>