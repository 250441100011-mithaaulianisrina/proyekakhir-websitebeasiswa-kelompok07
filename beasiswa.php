<?php

include 'config/app.php';

// ======================================
// AMBIL DATA KATEGORI DARI DATABASE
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
// QUERY DASAR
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
            judul LIKE :keyword
            OR universitas LIKE :keyword
            OR provider LIKE :keyword
            OR kategori LIKE :keyword
        )
    ";

    $params['keyword'] = "%$keyword%";
}

// ======================================
// FILTER JENJANG
// ======================================

if (!empty($jenjang)) {

    $query .= "
        AND jenjang = :jenjang
    ";

    $params['jenjang'] = $jenjang;
}

// ======================================
// FILTER NEGARA
// ======================================

if (!empty($negara)) {

    $query .= "
        AND negara = :negara
    ";

    $params['negara'] = $negara;
}

// ======================================
// FILTER TIPE
// ======================================

if (!empty($tipe)) {

    $query .= "
        AND tipe = :tipe
    ";

    $params['tipe'] = $tipe;
}

// ======================================
// FILTER STATUS
// ======================================

if (!empty($status)) {

    if ($status == 'Buka') {

        $query .= "
            AND deadline >= CURDATE()
        ";

    } elseif ($status == 'Tutup') {

        $query .= "
            AND deadline < CURDATE()
        ";
    }
}

// ======================================
// FILTER KATEGORI
// ======================================

if (!empty($kategori)) {

    $query .= "
        AND LOWER(kategori) = LOWER(:kategori)
    ";

    $params['kategori'] = trim($kategori);
}

// ======================================
// SORTING
// ======================================

if ($sort == 'deadline') {

    $query .= "
        ORDER BY deadline ASC
    ";

} elseif ($sort == 'popular') {

    $query .= "
        ORDER BY views DESC
    ";

} else {

    $query .= "
        ORDER BY created_at DESC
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

$stmtActive = $conn->prepare("
    SELECT COUNT(*) as total
    FROM scholarships
    WHERE deadline >= CURDATE()
");

$stmtActive->execute();

$totalActive = $stmtActive->fetch(PDO::FETCH_ASSOC);

// ======================================
// FULLY FUNDED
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
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Daftar Beasiswa | ScholarWorld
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

</head>

<body class="bg-[#F8FAFC] font-poppins overflow-x-hidden">

    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>



    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] pt-40 pb-28">

        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#57B9FF]/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#90D5FF]/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="text-center">

                <!-- LABEL -->
                <div
                    class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                    <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                    <span class="font-medium text-sm tracking-wide">

                        Scholarship Database Explorer

                    </span>

                </div>

                <!-- TITLE -->
                <h1 class="text-5xl md:text-7xl font-black text-white leading-tight">

                    Jelajahi
                    <span class="text-[#42EAFF]">
                        Puluhan
                    </span>

                    Program
                    <span class="text-[#FFBF00]">
                        Beasiswa
                    </span>

                </h1>

                <!-- TEXT -->
                <p class="text-blue-100 text-lg leading-9 mt-8 max-w-4xl mx-auto">

                    Temukan program beasiswa dalam negeri maupun luar negeri
                    secara lengkap, terpercaya, modern,
                    dan terupdate setiap hari berdasarkan
                    jenjang pendidikan, universitas tujuan,
                    kategori program, tipe pendanaan,
                    hingga deadline pendaftaran.

                </p>

            </div>

        </div>

    </section>



    <!-- QUICK STATS -->
    <section class="py-16 bg-[#F8FAFC]">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-4 gap-6">

                <!-- CARD -->
                <div
                    class="bg-white p-7 rounded-[30px] shadow-lg border border-gray-100 hover:-translate-y-2 duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-[#EEF5FF] flex items-center justify-center text-[#0047AB] text-3xl mb-5">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                    <h3 class="text-4xl font-black text-[#0047AB]">

                        <?php echo $totalScholarship; ?>

                    </h3>

                    <p class="text-gray-500 mt-2">

                        Total Beasiswa

                    </p>

                </div>

                <!-- CARD -->
                <div
                    class="bg-white p-7 rounded-[30px] shadow-lg border border-gray-100 hover:-translate-y-2 duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-green-600 text-3xl mb-5">

                        <i class="bi bi-check-circle-fill"></i>

                    </div>

                    <h3 class="text-4xl font-black text-green-600">

                        <?php echo $totalActive['total']; ?>

                    </h3>

                    <p class="text-gray-500 mt-2">

                        Beasiswa Aktif

                    </p>

                </div>

                <!-- CARD -->
                <div
                    class="bg-white p-7 rounded-[30px] shadow-lg border border-gray-100 hover:-translate-y-2 duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center text-yellow-600 text-3xl mb-5">

                        <i class="bi bi-award-fill"></i>

                    </div>

                    <h3 class="text-4xl font-black text-yellow-600">

                        <?php echo $totalFunded['total']; ?>

                    </h3>

                    <p class="text-gray-500 mt-2">

                        Fully Funded

                    </p>

                </div>

                <!-- CARD -->
                <div
                    class="bg-white p-7 rounded-[30px] shadow-lg border border-gray-100 hover:-translate-y-2 duration-300">

                    <div
                        class="w-16 h-16 rounded-2xl bg-pink-100 flex items-center justify-center text-pink-600 text-3xl mb-5">

                        <i class="bi bi-globe-asia-australia"></i>

                    </div>

                    <h3 class="text-4xl font-black text-pink-600">

                        2

                    </h3>

                    <p class="text-gray-500 mt-2">

                        Negara Tujuan

                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- FILTER -->
    <section class="pb-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-white rounded-[35px] shadow-2xl p-10 border border-gray-100">

                <!-- TITLE -->
                <div class="mb-10">

                    <h2 class="text-4xl font-black text-[#0F0E47]">

                        Filter
                        <span class="text-[#0047AB]">
                            Beasiswa
                        </span>

                    </h2>

                    <p class="text-gray-500 mt-3">

                        Gunakan filter di bawah untuk menemukan
                        beasiswa impianmu secara lebih spesifik.

                    </p>

                </div>

                <!-- FORM -->
                <form method="GET">

                    <div class="grid lg:grid-cols-6 gap-6">

                        <!-- SEARCH -->
                        <div class="lg:col-span-2">

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Cari Beasiswa

                            </label>

                            <div class="relative">

                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400">

                                    <i class="bi bi-search"></i>

                                </span>

                                <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>"
                                    placeholder="LPDP, Harvard, Erasmus..."
                                    class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-14 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                            </div>

                        </div>

                        <!-- JENJANG -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Jenjang

                            </label>

                            <select name="jenjang"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                                <option value="" <?= $jenjang == '' ? 'selected' : ''; ?>>

                                    Semua

                                </option>

                                <option value="D2" <?= $jenjang == 'D2' ? 'selected' : ''; ?>>

                                    D2

                                </option>

                                <option value="D3" <?= $jenjang == 'D3' ? 'selected' : ''; ?>>

                                    D3

                                </option>

                                <option value="D4" <?= $jenjang == 'D4' ? 'selected' : ''; ?>>

                                    D4

                                </option>

                                <option value="S1" <?= $jenjang == 'S1' ? 'selected' : ''; ?>>

                                    S1

                                </option>

                                <option value="S2" <?= $jenjang == 'S2' ? 'selected' : ''; ?>>

                                    S2

                                </option>

                                <option value="S3" <?= $jenjang == 'S3' ? 'selected' : ''; ?>>

                                    S3

                                </option>

                                <option value="Non-Degree" <?= $jenjang == 'Non-Degree' ? 'selected' : ''; ?>>

                                    Non-Degree

                                </option>

                            </select>

                        </div>

                        <!-- NEGARA -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Negara

                            </label>

                            <select name="negara"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                                <option value="" <?= $negara == '' ? 'selected' : ''; ?>>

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
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                                <option value="" <?= $tipe == '' ? 'selected' : ''; ?>>

                                    Semua Tipe

                                </option>

                                <option value="Fully Funded" <?= $tipe == 'Fully Funded' ? 'selected' : ''; ?>>

                                    Fully Funded

                                </option>

                                <option value="Partially Funded" <?= $tipe == 'Partially Funded' ? 'selected' : ''; ?>>

                                    Partially Funded

                                </option>

                                <option value="Mentoring" <?= $tipe == 'Mentoring' ? 'selected' : ''; ?>>

                                    Mentoring

                                </option>

                                <option value="Riset" <?= $tipe == 'Riset' ? 'selected' : ''; ?>>

                                    Riset

                                </option>

                                <option value="Exchange" <?= $tipe == 'Exchange' ? 'selected' : ''; ?>>

                                    Exchange

                                </option>

                                <option value="Pelatihan/Studi Singkat" <?= $tipe == 'Pelatihan/Studi Singkat' ? 'selected' : ''; ?>>

                                    Pelatihan/Studi Singkat

                                </option>

                                <option value="Self Funded" <?= $tipe == 'Self Funded' ? 'selected' : ''; ?>>

                                    Self Funded

                                </option>

                                <option value="Pendanaan Project" <?= $tipe == 'Pendanaan Project' ? 'selected' : ''; ?>>

                                    Pendanaan Project

                                </option>

                                <option value="Internship" <?= $tipe == 'Internship' ? 'selected' : ''; ?>>

                                    Internship

                                </option>

                            </select>

                        </div>

                        <!-- STATUS -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Status

                            </label>

                            <select name="status"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                                <option value="" <?= $status == '' ? 'selected' : ''; ?>>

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

                    <!-- BOTTOM FILTER -->
                    <div class="grid lg:grid-cols-2 gap-6 mt-6">

                        <!-- KATEGORI -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] mb-3 block">

                                Kategori

                            </label>

                            <select name="kategori"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                                <option value="" <?= $kategori == '' ? 'selected' : ''; ?>>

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
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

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
                    <div class="mt-10 flex flex-wrap gap-5">

                        <button
                            class="bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-10 py-5 rounded-2xl shadow-2xl">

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
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex flex-col lg:flex-row justify-between items-center gap-5 mb-16">

                <div>

                    <h2 class="text-5xl font-black text-[#0F0E47]">

                        Daftar
                        <span class="text-[#0047AB]">
                            Beasiswa
                        </span>

                    </h2>

                    <p class="text-gray-500 mt-4 text-lg">

                        Menampilkan
                        <?php echo $totalScholarship; ?>
                        program beasiswa terbaik.

                    </p>

                </div>

            </div>

            <!-- EMPTY -->
            <?php if ($totalScholarship == 0) { ?>

                <div class="bg-white rounded-[35px] p-16 text-center shadow-xl border border-gray-100">

                    <div
                        class="w-28 h-28 rounded-full bg-[#EEF5FF] flex items-center justify-center text-5xl text-[#0047AB] mx-auto mb-8">

                        <i class="bi bi-search-heart"></i>

                    </div>

                    <h2 class="text-4xl font-black text-[#0F0E47]">

                        Beasiswa Tidak Ditemukan

                    </h2>

                    <p class="text-gray-500 mt-5 text-lg">

                        Coba gunakan kata kunci
                        atau filter lainnya.

                    </p>

                </div>

            <?php } else { ?>



                <!-- GRID -->
                <div class="grid lg:grid-cols-3 gap-10">

                    <?php foreach ($dataScholarship as $item) {

                        $daysLeft = ceil(
                            (strtotime($item['deadline']) - time())
                            / 86400
                        );

                        ?>

                        <div
                            class="bg-white rounded-[35px] overflow-hidden shadow-xl hover:-translate-y-3 hover:shadow-[0_20px_60px_rgba(0,71,171,0.20)] duration-500 border border-gray-100">

                            <!-- TOP -->
                            <div
                                class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#0047AB] to-[#57B9FF] p-8 h-[260px] flex flex-col justify-between">

                                <!-- BLUR -->
                                <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-3xl">
                                </div>

                                <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#90D5FF]/20 rounded-full blur-3xl">
                                </div>

                                <!-- ICON -->
                                <div class="relative z-10 flex justify-between items-start">

                                    <div
                                        class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white text-3xl shadow-xl">

                                        <i class="bi bi-mortarboard-fill"></i>

                                    </div>

                                    <span
                                        class="bg-white/10 text-white px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-md">

                                        <?php echo htmlspecialchars($item['jenjang']); ?>

                                    </span>

                                </div>

                                <!-- TITLE -->
                                <div class="relative z-10">

                                    <h3 class="text-2xl font-black text-white leading-snug">

                                        <?php echo htmlspecialchars($item['judul']); ?>

                                    </h3>

                                    <p class="text-blue-100 mt-3">

                                        <?php echo htmlspecialchars($item['universitas']); ?>

                                    </p>

                                </div>

                            </div>

                            <!-- CONTENT -->
                            <div class="p-8">

                                <!-- BADGE -->
                                <div class="flex flex-wrap gap-3 mb-5">

                                    <span class="bg-[#0047AB]/10 text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                        <?php echo htmlspecialchars($item['tipe']); ?>

                                    </span>

                                    <span class="bg-[#57B9FF]/10 text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                        <?php echo htmlspecialchars($item['negara']); ?>

                                    </span>

                                </div>

                                <!-- DESC -->
                                <p class="text-gray-600 leading-8 text-[15px]">

                                    <?php echo limitText($item['deskripsi'], 140); ?>

                                </p>

                                <!-- INFO -->
                                <div class="space-y-4 mt-7">

                                    <!-- PROVIDER -->
                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-buildings-fill text-[#0047AB]"></i>

                                        <span>

                                            <?php echo htmlspecialchars($item['provider']); ?>

                                        </span>

                                    </div>

                                    <!-- DEADLINE -->
                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-calendar-event-fill text-[#0047AB]"></i>

                                        <span>

                                            Deadline:
                                            <?php echo tanggalIndonesia($item['deadline']); ?>

                                        </span>

                                    </div>

                                    <!-- VIEWS -->
                                    <div class="flex items-center gap-3 text-gray-600">

                                        <i class="bi bi-eye-fill text-[#0047AB]"></i>

                                        <span>

                                            <?php echo number_format($item['views']); ?>
                                            views

                                        </span>

                                    </div>

                                </div>

                                <!-- DAYS LEFT -->
                                <div class="mt-6">

                                    <?php if ($daysLeft > 0) { ?>

                                        <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded-2xl font-semibold text-center">

                                            <?php echo $daysLeft; ?>
                                            Hari Lagi

                                        </div>

                                    <?php } ?>

                                </div>

                                <!-- STATUS -->
                                <div class="mt-5">

                                    <?php

                                    if ($item['deadline'] < date('Y-m-d')) {

                                        echo "

                                        <div class='bg-red-100 text-red-600 px-5 py-3 rounded-2xl text-center font-semibold'>

                                            Pendaftaran Ditutup

                                        </div>

                                        ";

                                    } else {

                                        echo "

                                        <div class='bg-green-100 text-green-700 px-5 py-3 rounded-2xl text-center font-semibold'>

                                            Pendaftaran Dibuka

                                        </div>

                                        ";
                                    }

                                    ?>

                                </div>

                                <!-- BUTTON -->
                                <div class="mt-8">

                                    <a href="detail_beasiswa.php?id=<?php echo $item['id']; ?>"
                                        class="block text-center bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white py-4 rounded-2xl font-bold shadow-xl">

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



    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

</body>

</html>