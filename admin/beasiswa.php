<?php

include '../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// AMBIL DATA KATEGORI
// ======================================

$stmtKategori = $conn->prepare("
    SELECT *
    FROM scholarship_categories
    WHERE status = 'Aktif'
    ORDER BY nama_kategori ASC
");

$stmtKategori->execute();

$dataKategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

// ======================================
// FILTER
// ======================================

$keyword = $_GET['keyword'] ?? '';
$jenjang = $_GET['jenjang'] ?? '';
$negara = $_GET['negara'] ?? '';
$tipe = $_GET['tipe'] ?? '';
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';

// ======================================
// QUERY
// ======================================

$query = "
SELECT
    scholarships.*,
    scholarship_categories.icon,
    scholarship_categories.warna,
    scholarship_categories.deskripsi AS deskripsi_kategori
FROM scholarships
LEFT JOIN scholarship_categories
ON LOWER(scholarships.kategori) = LOWER(scholarship_categories.nama_kategori)
WHERE 1=1
";

$params = [];

// ======================================
// FILTER KEYWORD
// ======================================

if (!empty($keyword)) {

    $query .= "
        AND (
            scholarships.judul LIKE :keyword
            OR scholarships.provider LIKE :keyword
            OR scholarships.universitas LIKE :keyword
            OR scholarships.kategori LIKE :keyword
            OR scholarships.bidang_studi LIKE :keyword
        )
    ";

    $params['keyword'] = "%$keyword%";
}

// ======================================
// FILTER JENJANG
// ======================================

if (!empty($jenjang)) {

    $query .= "
        AND scholarships.jenjang = :jenjang
    ";

    $params['jenjang'] = $jenjang;
}

// ======================================
// FILTER NEGARA
// ======================================

if (!empty($negara)) {

    $query .= "
        AND scholarships.negara = :negara
    ";

    $params['negara'] = $negara;
}

// ======================================
// FILTER TIPE
// ======================================

if (!empty($tipe)) {

    $query .= "
        AND scholarships.tipe = :tipe
    ";

    $params['tipe'] = $tipe;
}

// ======================================
// FILTER STATUS
// ======================================

if (!empty($status)) {

    if ($status == 'Buka') {

        $query .= "
            AND scholarships.deadline >= CURDATE()
        ";

    } else {

        $query .= "
            AND scholarships.deadline < CURDATE()
        ";
    }
}

// ======================================
// FILTER KATEGORI
// ======================================

if (!empty($kategori)) {

    $query .= "
        AND LOWER(scholarships.kategori) = LOWER(:kategori)
    ";

    $params['kategori'] = trim($kategori);
}

// ======================================
// SORTING
// ======================================

if ($sort == 'deadline') {

    $query .= "
        ORDER BY scholarships.deadline ASC
    ";

} elseif ($sort == 'popular') {

    $query .= "
        ORDER BY scholarships.views DESC
    ";

} else {

    $query .= "
        ORDER BY scholarships.created_at DESC
    ";
}

// ======================================
// EXECUTE QUERY
// ======================================

$stmt = $conn->prepare($query);

$stmt->execute($params);

$dataScholarship = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ======================================
// TOTAL DATA
// ======================================

$totalScholarship = count($dataScholarship);

// ======================================
// TOTAL AKTIF
// ======================================

$stmtAktif = $conn->prepare("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE deadline >= CURDATE()
");

$stmtAktif->execute();

$totalAktif = $stmtAktif->fetch(PDO::FETCH_ASSOC);

// ======================================
// TOTAL FULLY FUNDED
// ======================================

$stmtFunded = $conn->prepare("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE tipe = 'Fully Funded'
");

$stmtFunded->execute();

$totalFunded = $stmtFunded->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        ScholarWorld | Daftar Beasiswa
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
        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        /* SCROLLBAR */

        body::-webkit-scrollbar {
            width: 12px;
        }

        body::-webkit-scrollbar-track {
            background: #EAF4FF;
        }

        body::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom,
                    #0047AB,
                    #57B9FF);

            border-radius: 999px;
            border: 2px solid #EAF4FF;
        }

        body::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom,
                    #0F0E47,
                    #0047AB);
        }
    </style>

</head>

<body class="bg-[#F4F7FF] font-poppins overflow-x-hidden">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>



    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#050816] via-[#0F0E47] to-[#0047AB] pt-12 pb-28">
        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-400/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT -->
                <div>

                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                        <span class="text-sm font-medium tracking-wide">

                            Global Scholarship Explorer

                        </span>

                    </div>

                    <h1 class="text-6xl md:text-7xl font-black text-white leading-tight">

                        Manage
                        <span class="text-[#42EAFF]">
                            Beasiswa
                        </span>

                        Impian
                        <span class="text-[#FFBF00]">
                            Sekarang
                        </span>

                    </h1>

                    <p class="text-blue-100 text-lg leading-9 mt-8">

                        Platform pencarian beasiswa modern dengan informasi lengkap,
                        terpercaya, dan terupdate setiap hari.
                        Cari program dalam negeri maupun luar negeri
                        berdasarkan jenjang, negara tujuan,
                        tipe pendanaan, kategori,
                        hingga deadline pendaftaran.

                    </p>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        <a href="#beasiswa"
                            class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-8 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                            <i class="bi bi-search mr-2"></i>

                            Jelajahi Beasiswa

                        </a>

                        <a href="#filter"
                            class="border border-white/20 hover:bg-white/10 text-white font-bold px-8 py-5 rounded-2xl duration-300 backdrop-blur-md">

                            <i class="bi bi-funnel-fill mr-2"></i>

                            Filter Program

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div>

                    <div class="bg-white/10 backdrop-blur-2xl border border-white/10 rounded-[40px] p-10 shadow-2xl">

                        <div class="grid grid-cols-2 gap-6">

                            <!-- CARD -->
                            <div
                                class="bg-white/10 border border-white/10 rounded-3xl p-6 text-center backdrop-blur-md">

                                <div
                                    class="w-16 h-16 rounded-2xl bg-cyan-400/20 flex items-center justify-center text-cyan-300 text-3xl mx-auto">

                                    <i class="bi bi-mortarboard-fill"></i>

                                </div>

                                <h2 class="text-4xl font-black text-white mt-5">

                                    <?php echo $totalScholarship; ?>

                                </h2>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Total Beasiswa

                                </p>

                            </div>

                            <!-- CARD -->
                            <div
                                class="bg-white/10 border border-white/10 rounded-3xl p-6 text-center backdrop-blur-md">

                                <div
                                    class="w-16 h-16 rounded-2xl bg-green-400/20 flex items-center justify-center text-green-300 text-3xl mx-auto">

                                    <i class="bi bi-check-circle-fill"></i>

                                </div>

                                <h2 class="text-4xl font-black text-white mt-5">

                                    <?php echo $totalAktif['total']; ?>

                                </h2>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Aktif

                                </p>

                            </div>

                            <!-- CARD -->
                            <div
                                class="bg-white/10 border border-white/10 rounded-3xl p-6 text-center backdrop-blur-md">

                                <div
                                    class="w-16 h-16 rounded-2xl bg-yellow-400/20 flex items-center justify-center text-yellow-300 text-3xl mx-auto">

                                    <i class="bi bi-award-fill"></i>

                                </div>

                                <h2 class="text-4xl font-black text-white mt-5">

                                    <?php echo $totalFunded['total']; ?>

                                </h2>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Fully Funded

                                </p>

                            </div>

                            <!-- CARD -->
                            <div
                                class="bg-white/10 border border-white/10 rounded-3xl p-6 text-center backdrop-blur-md">

                                <div
                                    class="w-16 h-16 rounded-2xl bg-pink-400/20 flex items-center justify-center text-pink-300 text-3xl mx-auto">

                                    <i class="bi bi-globe-asia-australia"></i>

                                </div>

                                <h2 class="text-4xl font-black text-white mt-5">

                                    40+

                                </h2>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Negara

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- FILTER -->
    <section id="filter" class="mt-14 relative z-20 pb-20 scroll-mt-32">

        <div class="max-w-7xl mx-auto px-6">

            <div
                class="bg-white/90 backdrop-blur-xl rounded-[40px] shadow-[0_20px_80px_rgba(0,71,171,0.15)] border border-white p-10">

                <!-- TITLE -->
                <div class="mb-10">

                    <h2 class="text-4xl font-black text-[#0F0E47]">

                        Filter
                        <span class="text-[#0047AB]">
                            Beasiswa
                        </span>

                    </h2>

                    <p class="text-gray-500 mt-3">

                        Gunakan filter untuk menemukan program yang paling sesuai.

                    </p>

                </div>

                <!-- FORM -->
                <form method="GET">

                    <div class="grid lg:grid-cols-6 gap-6">

                        <!-- SEARCH -->
                        <div class="lg:col-span-2">

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Cari Program

                            </label>

                            <div class="relative">

                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400">

                                    <i class="bi bi-search"></i>

                                </span>

                                <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>"
                                    placeholder="LPDP, Harvard, Erasmus..."
                                    class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-14 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                            </div>

                        </div>

                        <!-- JENJANG -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Jenjang

                            </label>

                            <select name="jenjang"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="">
                                    Semua
                                </option>

                                <?php

                                $listJenjang = [
                                    'D2',
                                    'D3',
                                    'D4',
                                    'S1',
                                    'S2',
                                    'S3',
                                    'Non-Degree'
                                ];

                                foreach ($listJenjang as $j) {

                                    ?>

                                    <option value="<?= $j; ?>" <?= $jenjang == $j ? 'selected' : ''; ?>>

                                        <?= $j; ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- NEGARA -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Negara

                            </label>

                            <select name="negara"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="">
                                    Semua
                                </option>

                                <option value="Dalam Negeri" <?= $negara == 'Dalam Negeri' ? 'selected' : ''; ?>>

                                    Dalam Negeri

                                </option>

                                <option value="Luar Negeri" <?= $negara == 'Luar Negeri' ? 'selected' : ''; ?>>

                                    Luar Negeri

                                </option>

                            </select>

                        </div>

                        <!-- TIPE -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Tipe

                            </label>

                            <select name="tipe"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="">
                                    Semua
                                </option>

                                <?php

                                $listTipe = [
                                    'Fully Funded',
                                    'Partially Funded',
                                    'Mentoring',
                                    'Exchange',
                                    'Internship',
                                    'Riset',
                                    'Self Funded'
                                ];

                                foreach ($listTipe as $t) {

                                    ?>

                                    <option value="<?= $t; ?>" <?= $tipe == $t ? 'selected' : ''; ?>>

                                        <?= $t; ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- STATUS -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Status

                            </label>

                            <select name="status"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="">
                                    Semua
                                </option>

                                <option value="Buka" <?= $status == 'Buka' ? 'selected' : ''; ?>>

                                    Buka

                                </option>

                                <option value="Tutup" <?= $status == 'Tutup' ? 'selected' : ''; ?>>

                                    Tutup

                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- BOTTOM -->
                    <div class="grid lg:grid-cols-2 gap-6 mt-6">

                        <!-- KATEGORI -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Kategori

                            </label>

                            <select name="kategori"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="">
                                    Semua Kategori
                                </option>

                                <?php foreach ($dataKategori as $kat) { ?>

                                    <option value="<?= htmlspecialchars($kat['nama_kategori']); ?>"
                                        <?= $kategori == $kat['nama_kategori'] ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($kat['nama_kategori']); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- SORT -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Urutkan

                            </label>

                            <select name="sort"
                                class="w-full bg-[#F4F7FF] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-cyan-300/30">

                                <option value="terbaru" <?= $sort == 'terbaru' ? 'selected' : ''; ?>>

                                    Terbaru

                                </option>

                                <option value="deadline" <?= $sort == 'deadline' ? 'selected' : ''; ?>>

                                    Deadline Terdekat

                                </option>

                                <option value="popular" <?= $sort == 'popular' ? 'selected' : ''; ?>>

                                    Paling Populer

                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        <button
                            class="bg-gradient-to-r from-[#0047AB] via-[#005DFF] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-10 py-5 rounded-2xl shadow-2xl">

                            <i class="bi bi-funnel-fill mr-2"></i>

                            Filter Beasiswa

                        </button>

                        <a href="beasiswa.php"
                            class="bg-gray-200 hover:bg-gray-300 duration-300 text-gray-700 font-bold px-10 py-5 rounded-2xl">

                            Reset Filter

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </section>



    <!-- LIST -->
    <section id="beasiswa" class="pb-28 scroll-mt-32">

        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 xl:px-10">

            <!-- HEADER -->
            <div class="flex flex-col lg:flex-row justify-between items-center gap-5 mb-16">

                <div>

                    <h2 class="text-4xl md:text-5xl font-black text-[#0F0E47]">

                        Daftar
                        <span class="text-[#0047AB]">
                            Beasiswa
                        </span>

                    </h2>

                    <p class="text-gray-500 mt-4 text-lg">

                        Menampilkan
                        <?php echo $totalScholarship; ?>
                        program terbaik untuk masa depanmu.

                    </p>

                </div>

                <!-- BUTTON TAMBAH -->
                <a href="tambah_beasiswa.php"
                    class="group inline-flex items-center gap-3 bg-gradient-to-r from-[#0047AB] via-[#005DFF] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-8 py-5 rounded-2xl shadow-[0_15px_40px_rgba(0,93,255,0.35)]">

                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-xl">

                        <i class="bi bi-plus-lg"></i>

                    </div>

                    <div class="text-left">

                        <p class="text-sm text-blue-100 leading-none">
                            Admin Panel
                        </p>

                        <p class="leading-none mt-1">
                            Tambah Beasiswa
                        </p>

                    </div>

                </a>

            </div>

            <!-- EMPTY -->
            <?php if ($totalScholarship == 0) { ?>

                <div class="bg-white rounded-[40px] p-16 text-center shadow-xl border border-gray-100">

                    <div
                        class="w-28 h-28 rounded-full bg-[#EEF5FF] flex items-center justify-center text-5xl text-[#0047AB] mx-auto mb-8">

                        <i class="bi bi-search-heart"></i>

                    </div>

                    <h2 class="text-4xl font-black text-[#0F0E47]">

                        Beasiswa Tidak Ditemukan

                    </h2>

                    <p class="text-gray-500 mt-5 text-lg">

                        Coba gunakan filter lainnya.

                    </p>

                </div>

            <?php } else { ?>

                <!-- GRID -->
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-8">

                    <?php foreach ($dataScholarship as $item) {

                        $daysLeft = ceil(
                            (strtotime($item['deadline']) - time()) / 86400
                        );

                        $isClosed = strtotime($item['deadline']) < strtotime(date('Y-m-d'));

                        ?>

                        <!-- CARD -->
                        <div
                            class="group bg-white rounded-[36px] overflow-hidden border border-gray-100 shadow-[0_15px_50px_rgba(15,14,71,0.08)] hover:-translate-y-2 hover:shadow-[0_20px_80px_rgba(0,71,171,0.18)] duration-500">

                            <!-- TOP -->
                            <div
                                class="relative overflow-hidden bg-gradient-to-br from-[#050816] via-[#0F0E47] to-[#005DFF] p-8 h-[280px] flex flex-col justify-between">

                                <!-- BLUR -->
                                <div class="absolute top-0 right-0 w-40 h-40 bg-cyan-400/20 rounded-full blur-3xl"></div>

                                <div class="absolute bottom-0 left-0 w-40 h-40 bg-blue-400/20 rounded-full blur-3xl"></div>

                                <!-- BADGE -->
                                <div class="relative z-10 flex justify-between items-start">

                                    <div
                                        class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white text-3xl shadow-xl mb-3">

                                        <i class="bi bi-mortarboard-fill"></i>

                                    </div>
                                    <?php if ($isClosed) { ?>

                                        <span
                                            class="bg-red-500/20 border border-red-400/20 text-white px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-md">

                                            Ditutup

                                        </span>

                                    <?php } else { ?>

                                        <span
                                            class="bg-green-500/20 border border-green-400/20 text-white px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-md">

                                            Dibuka

                                        </span>

                                    <?php } ?>

                                </div>

                                <!-- TITLE -->
                                <div class="relative z-10">

                                    <div class="flex flex-wrap gap-3 mb-4">

                                        <span
                                            class="bg-white/10 border border-white/10 text-white px-4 py-2 rounded-full text-sm font-semibold">

                                            <?php echo htmlspecialchars($item['jenjang']); ?>

                                        </span>

                                        <span
                                            class="bg-cyan-400/20 border border-cyan-300/20 text-white px-4 py-2 rounded-full text-sm font-semibold">

                                            <?php echo htmlspecialchars($item['tipe']); ?>

                                        </span>

                                    </div>

                                    <h3
                                        class="text-2xl font-black text-white leading-snug group-hover:text-cyan-200 duration-300">

                                        <?php echo htmlspecialchars($item['judul']); ?>

                                    </h3>

                                    <p class="text-blue-100 mt-4 leading-7">

                                        <?php echo htmlspecialchars($item['universitas']); ?>

                                    </p>

                                </div>

                            </div>

                            <!-- CONTENT -->
                            <div class="p-8">

                                <!-- CATEGORY -->
                                <div class="flex flex-wrap gap-3 mb-6">

                                    <span class="bg-[#EEF5FF] text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                        <i class="bi bi-tags-fill mr-2"></i>

                                        <?php echo htmlspecialchars($item['kategori']); ?>

                                    </span>

                                    <span class="bg-[#E8FFF4] text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        <i class="bi bi-globe mr-2"></i>

                                        <?php echo htmlspecialchars($item['negara']); ?>

                                    </span>

                                </div>

                                <!-- DESC -->
                                <p class="text-gray-600 leading-8 text-[15px]">

                                    <?php echo limitText($item['deskripsi'], 140); ?>

                                </p>

                                <!-- INFO -->
                                <div class="space-y-4 mt-7">

                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-buildings-fill text-[#0047AB]"></i>

                                        <span>

                                            <?php echo htmlspecialchars($item['provider']); ?>

                                        </span>

                                    </div>

                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-calendar-event-fill text-[#0047AB]"></i>

                                        <span>

                                            Deadline:
                                            <?php echo tanggalIndonesia($item['deadline']); ?>

                                        </span>

                                    </div>

                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-eye-fill text-[#0047AB]"></i>

                                        <span>

                                            <?php echo number_format($item['views']); ?>
                                            views

                                        </span>

                                    </div>

                                </div>

                                <!-- COUNTDOWN -->
                                <?php if (!$isClosed) { ?>

                                    <div
                                        class="mt-6 bg-gradient-to-r from-yellow-100 to-orange-100 text-orange-700 px-5 py-4 rounded-2xl font-bold text-center">

                                        <i class="bi bi-clock-history mr-2"></i>

                                        <?php echo $daysLeft; ?>
                                        Hari Lagi

                                    </div>

                                <?php } ?>

                                <!-- BUTTON -->
                                <div class="mt-8">

                                    <a href="detail_beasiswa.php?id=<?php echo $item['id']; ?>"
                                        class="block text-center bg-gradient-to-r from-[#0047AB] via-[#005DFF] to-[#57B9FF] hover:scale-105 duration-300 text-white py-5 rounded-2xl font-bold shadow-xl">

                                        Lihat Detail Beasiswa

                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } ?>

        </div>

    </section>

    <!-- CTA -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#050816] via-[#0F0E47] to-[#0047AB] py-28">

        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-cyan-400/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-blue-400/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-5xl mx-auto px-6 text-center relative z-10">

            <h2 class="text-5xl font-black text-white leading-tight">

                Masa Depan Besar
                <span class="text-[#42EAFF]">
                    Dimulai
                </span>

                Dari
                <span class="text-[#FFBF00]">
                    Pendidikan
                </span>

            </h2>

            <p class="text-blue-100 text-lg leading-9 mt-8">

                Jangan lewatkan kesempatan emas untuk meraih pendidikan terbaik
                bersama ribuan program beasiswa bergengsi dunia.

            </p>

            <div class="flex justify-center mt-12">

                <a href="#filter"
                    class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-10 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                    <i class="bi bi-search mr-2"></i>

                    Cari Beasiswa Sekarang

                </a>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>