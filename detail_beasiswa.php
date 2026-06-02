<?php

include 'config/app.php';

session_start();

// ======================================
// AMBIL ID BEASISWA
// ======================================

$id = $_GET['id'] ?? 0;

// ======================================
// QUERY DETAIL BEASISWA
// ======================================

$stmt = $conn->prepare("
    SELECT *
    FROM scholarships
    WHERE id = :id
");

$stmt->execute([
    'id' => $id
]);

$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

// ======================================
// JIKA DATA TIDAK ADA
// ======================================

if (!$scholarship) {

    header("Location: beasiswa.php");
    exit;
}

// ======================================
// UPDATE VIEWS
// ======================================

$updateViews = $conn->prepare("
    UPDATE scholarships
    SET views = views + 1
    WHERE id = :id
");

$updateViews->execute([
    'id' => $id
]);

// ======================================
// REFRESH DATA VIEWS TERBARU
// ======================================

$refreshViews = $conn->prepare("
    SELECT views, bookmark
    FROM scholarships
    WHERE id = :id
");

$refreshViews->execute([
    'id' => $id
]);

$latestData = $refreshViews->fetch(PDO::FETCH_ASSOC);

$scholarship['views'] = $latestData['views'];
$scholarship['bookmark'] = $latestData['bookmark'];

// ======================================
// CEK STATUS PENDAFTARAN OTOMATIS
// ======================================

$today = date('Y-m-d');

date_default_timezone_set('Asia/Jakarta');

$currentDateTime = time();

$deadlineDateTime = strtotime(
    $scholarship['deadline'] . ' 23:59:59'
);

$isClosed = $currentDateTime > $deadlineDateTime;

$statusText = $isClosed ? 'Tutup' : 'Buka';

$statusColor = $isClosed
    ? 'bg-red-500/20 border-red-400/20 text-red-100'
    : 'bg-green-500/20 border-green-400/20 text-green-100';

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

    return $split[2] . ' ' . $bulan[(int) $split[1]] . ' ' . $split[0];
}

// ======================================
// CEK LOGIN
// ======================================

$isLogin = isset($_SESSION['login']);

$linkPendaftaran = '#';

if ($isLogin && !$isClosed) {

    $linkPendaftaran = $scholarship['link_pendaftaran'];

} else {

    $linkPendaftaran = 'login.php';
}

// ======================================
// LINK BOOKMARK
// ======================================

$linkBookmark = '#';

if ($isLogin) {

    $linkBookmark = 'user/bookmark.php?id=' . $scholarship['id'];

} else {

    $linkBookmark = 'login.php';
}

// ======================================
// RELATED SCHOLARSHIP
// ======================================

$stmtRelated = $conn->prepare("
    SELECT *
    FROM scholarships
    WHERE kategori = :kategori
    AND id != :id
    ORDER BY RAND()
    LIMIT 3
");

$stmtRelated->execute([
    'kategori' => $scholarship['kategori'],
    'id' => $id
]);

$relatedScholarship = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);

// ======================================
// BENEFIT ARRAY
// ======================================

$benefits = explode(',', $scholarship['benefit']);

// ======================================
// DOKUMEN ARRAY
// ======================================

$dokumen = explode(',', $scholarship['dokumen']);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        <?php echo htmlspecialchars($scholarship['judul']); ?>
        | ScholarWorld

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

<body class="bg-[#F8FAFC] font-poppins overflow-x-hidden scroll-smooth">

    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>



    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] pt-44 pb-28">

        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[450px] h-[450px] bg-[#57B9FF]/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[450px] h-[450px] bg-[#90D5FF]/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT -->
                <div>

                    <!-- BADGE -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                        <span class="font-medium text-sm tracking-wide">

                            Scholarship Detail Information

                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        <?php echo htmlspecialchars($scholarship['judul']); ?>

                    </h1>

                    <!-- DESC -->
                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify">

                        <?php
                        echo htmlspecialchars($scholarship['deskripsi']);
                        ?>

                        Program ini diselenggarakan oleh
                        <?php echo htmlspecialchars($scholarship['provider']); ?>
                        bekerja sama dengan
                        <?php echo htmlspecialchars($scholarship['universitas']); ?>
                        untuk memberikan kesempatan pendidikan terbaik bagi mahasiswa
                        berprestasi dari berbagai bidang studi.

                        Beasiswa ini mencakup berbagai fasilitas akademik maupun non akademik
                        seperti bantuan biaya pendidikan, tunjangan hidup, mentoring,
                        pengembangan kepemimpinan, networking internasional,
                        hingga kesempatan pengembangan karier global.

                    </p>

                    <!-- BADGES -->
                    <div class="flex flex-wrap gap-4 mt-10">

                        <span
                            class="bg-[#57B9FF]/20 border border-[#57B9FF]/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-mortarboard-fill mr-2"></i>

                            <?php echo htmlspecialchars($scholarship['jenjang']); ?>

                        </span>

                        <span
                            class="bg-[#FFBF00]/20 border border-[#FFBF00]/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-globe-asia-australia mr-2"></i>

                            <?php echo htmlspecialchars($scholarship['negara']); ?>

                        </span>

                        <span
                            class="bg-[#90D5FF]/20 border border-[#90D5FF]/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-stars mr-2"></i>

                            <?php echo htmlspecialchars($scholarship['tipe']); ?>

                        </span>

                        <span class="bg-white/10 border border-white/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-tags-fill mr-2"></i>

                            <?php echo htmlspecialchars($scholarship['kategori']); ?>

                        </span>

                    </div>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-12">

                        <a href="#detail"
                            class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-8 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                            <i class="bi bi-info-circle-fill mr-2"></i>

                            Lihat Detail

                        </a>

                        <a href="beasiswa.php"
                            class="border border-white/20 hover:bg-white/10 text-white font-bold px-8 py-5 rounded-2xl duration-300 backdrop-blur-md">

                            <i class="bi bi-arrow-left mr-2"></i>

                            Kembali

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div>

                    <div class="bg-white/10 border border-white/10 backdrop-blur-2xl rounded-[40px] p-10 shadow-2xl">

                        <!-- ICON -->
                        <div
                            class="w-24 h-24 rounded-3xl bg-gradient-to-br from-[#57B9FF] to-[#90D5FF] flex items-center justify-center text-[#0F0E47] text-5xl shadow-2xl mx-auto">

                            <i class="bi bi-mortarboard-fill"></i>

                        </div>

                        <!-- UNIVERSITY -->
                        <div class="text-center mt-8">

                            <h2 class="text-3xl font-black text-white">

                                <?php echo htmlspecialchars($scholarship['universitas']); ?>

                            </h2>

                            <p class="text-blue-100 mt-3">

                                <?php echo htmlspecialchars($scholarship['provider']); ?>

                            </p>

                        </div>

                        <!-- INFO -->
                        <div class="grid grid-cols-2 gap-5 mt-10">

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/10 text-center">

                                <h3 class="text-3xl font-black text-white">

                                    <?php echo number_format($scholarship['views']); ?>

                                </h3>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Views

                                </p>

                            </div>

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/10 text-center">

                                <h3 class="text-3xl font-black text-white">

                                    <?php echo number_format($scholarship['bookmark']); ?>

                                </h3>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Bookmark

                                </p>

                            </div>

                        </div>

                        <!-- STATUS -->
                        <div class="mt-8">

                            <div class="<?php echo $statusColor; ?> border px-6 py-5 rounded-2xl text-center font-bold">

                                <?php if ($isClosed) { ?>

                                    <i class="bi bi-x-circle-fill mr-2"></i>
                                    Pendaftaran Ditutup

                                <?php } else { ?>

                                    <i class="bi bi-check-circle-fill mr-2"></i>
                                    Pendaftaran Dibuka

                                <?php } ?>

                            </div>

                        </div>

                        <!-- COUNTDOWN -->
                        <div class="mt-6 bg-white/10 rounded-2xl border border-white/10 p-6 text-white">

                            <div class="flex items-center gap-3 mb-4">

                                <i class="bi bi-clock-history text-2xl"></i>

                                <h3 class="font-bold text-xl">

                                    Timeline Pendaftaran

                                </h3>

                            </div>

                            <div class="space-y-4 text-sm">

                                <div class="flex justify-between">

                                    <span>Tanggal Dibuka</span>

                                    <span class="font-semibold">

                                        <?php echo formatTanggalIndonesia($scholarship['tanggal_mulai']); ?>

                                    </span>

                                </div>

                                <div class="flex justify-between">

                                    <span>Deadline</span>

                                    <span class="font-semibold">

                                        <?php echo formatTanggalIndonesia($scholarship['deadline']); ?>

                                    </span>

                                </div>

                                <div class="flex justify-between">

                                    <span>Status</span>

                                    <span class="font-semibold">

                                        <?php echo $statusText; ?>

                                    </span>

                                </div>

                                <!-- COUNTDOWN -->
                                <div class="mt-6">

                                    <h3 class="text-sm text-blue-100 mb-4 font-semibold">

                                        Countdown Pendaftaran

                                    </h3>

                                    <div class="grid grid-cols-4 gap-3">

                                        <!-- HARI -->
                                        <div
                                            class="bg-white/10 border border-white/10 rounded-2xl p-4 text-center backdrop-blur-md">

                                            <h2 id="days" class="text-3xl font-black text-[#42EAFF]">

                                                00

                                            </h2>

                                            <p class="text-xs text-blue-100 mt-2">

                                                Hari

                                            </p>

                                        </div>

                                        <!-- JAM -->
                                        <div
                                            class="bg-white/10 border border-white/10 rounded-2xl p-4 text-center backdrop-blur-md">

                                            <h2 id="hours" class="text-3xl font-black text-[#42EAFF]">

                                                00

                                            </h2>

                                            <p class="text-xs text-blue-100 mt-2">

                                                Jam

                                            </p>

                                        </div>

                                        <!-- MENIT -->
                                        <div
                                            class="bg-white/10 border border-white/10 rounded-2xl p-4 text-center backdrop-blur-md">

                                            <h2 id="minutes" class="text-3xl font-black text-[#42EAFF]">

                                                00

                                            </h2>

                                            <p class="text-xs text-blue-100 mt-2">

                                                Menit

                                            </p>

                                        </div>

                                        <!-- DETIK -->
                                        <div
                                            class="bg-white/10 border border-white/10 rounded-2xl p-4 text-center backdrop-blur-md">

                                            <h2 id="seconds" class="text-3xl font-black text-[#42EAFF] animate-pulse">

                                                00

                                            </h2>

                                            <p class="text-xs text-blue-100 mt-2">

                                                Detik

                                            </p>

                                        </div>

                                    </div>

                                    <!-- STATUS -->
                                    <div id="countdown-status"
                                        class="text-center mt-4 text-sm text-[#42EAFF] font-semibold">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- DETAIL -->
    <section id="detail" class="py-24 bg-[#F8FAFC]">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-3 gap-10">

                <!-- LEFT -->
                <div class="lg:col-span-2 space-y-10">

                    <!-- DESKRIPSI -->
                    <div class="bg-white rounded-[35px] p-10 shadow-xl border border-gray-100">

                        <h2 class="text-4xl font-black text-[#0F0E47] mb-8">

                            Deskripsi
                            <span class="text-[#0047AB]">
                                Beasiswa
                            </span>

                        </h2>

                        <div class="text-gray-600 leading-9 text-justify text-[17px]">

                            <p>

                                <?php echo nl2br(htmlspecialchars($scholarship['deskripsi'])); ?>

                            </p>

                            <br>

                            <p>

                                Beasiswa ini diperuntukkan bagi peserta yang memiliki
                                prestasi akademik maupun non akademik dan ingin melanjutkan
                                studi pada jenjang
                                <?php echo htmlspecialchars($scholarship['jenjang']); ?>
                                di
                                <?php echo htmlspecialchars($scholarship['universitas']); ?>.

                            </p>

                            <br>

                            <p>

                                Selain memberikan bantuan finansial,
                                program ini juga memberikan pengalaman internasional,
                                relasi global, pelatihan kepemimpinan,
                                pengembangan soft skill,
                                serta kesempatan membangun jaringan profesional
                                bersama mahasiswa dari berbagai negara.

                            </p>

                            <br>

                            <p>

                                Peserta yang lolos seleksi nantinya akan mendapatkan
                                dukungan penuh selama masa studi,
                                termasuk pendampingan akademik,
                                workshop pengembangan diri,
                                serta akses komunitas alumni internasional.

                            </p>

                        </div>

                    </div>

                    <!-- BENEFIT -->
                    <div class="bg-white rounded-[35px] p-10 shadow-xl border border-gray-100">

                        <h2 class="text-4xl font-black text-[#0F0E47] mb-8">

                            Benefit
                            <span class="text-[#0047AB]">
                                Beasiswa
                            </span>

                        </h2>

                        <div class="grid md:grid-cols-2 gap-5">

                            <?php foreach ($benefits as $benefit) { ?>

                                <div class="bg-[#EEF5FF] rounded-2xl p-6 flex items-start gap-4">

                                    <div
                                        class="w-14 h-14 rounded-2xl bg-[#0047AB] text-white flex items-center justify-center text-2xl">

                                        <i class="bi bi-check-lg"></i>

                                    </div>

                                    <div>

                                        <h3 class="font-black text-[#0F0E47]">

                                            Benefit Beasiswa

                                        </h3>

                                        <p class="text-gray-500 text-sm mt-1 leading-7">

                                            <?php echo trim($benefit); ?>

                                        </p>

                                    </div>

                                </div>

                            <?php } ?>

                        </div>

                    </div>

                    <!-- PERSYARATAN -->
                    <div class="bg-white rounded-[35px] p-10 shadow-xl border border-gray-100">

                        <h2 class="text-4xl font-black text-[#0F0E47] mb-8">

                            Persyaratan
                            <span class="text-[#0047AB]">
                                Pendaftaran
                            </span>

                        </h2>

                        <div class="space-y-5">

                            <div class="flex items-start gap-4 bg-[#EEF5FF] p-5 rounded-2xl">

                                <div
                                    class="w-12 h-12 rounded-xl bg-[#0047AB] text-white flex items-center justify-center">

                                    <i class="bi bi-person-check-fill"></i>

                                </div>

                                <div>

                                    <h3 class="font-bold text-[#0F0E47]">

                                        Persyaratan Utama

                                    </h3>

                                    <p class="text-gray-600 mt-2 leading-8">

                                        <?php echo htmlspecialchars($scholarship['syarat']); ?>

                                    </p>

                                </div>

                            </div>

                            <div class="flex items-start gap-4 bg-[#EEF5FF] p-5 rounded-2xl">

                                <div
                                    class="w-12 h-12 rounded-xl bg-[#0047AB] text-white flex items-center justify-center">

                                    <i class="bi bi-award-fill"></i>

                                </div>

                                <div>

                                    <h3 class="font-bold text-[#0F0E47]">

                                        Minimum IPK

                                    </h3>

                                    <p class="text-gray-600 mt-2">

                                        <?php echo htmlspecialchars($scholarship['minimum_ipk']); ?>

                                    </p>

                                </div>

                            </div>

                            <div class="flex items-start gap-4 bg-[#EEF5FF] p-5 rounded-2xl">

                                <div
                                    class="w-12 h-12 rounded-xl bg-[#0047AB] text-white flex items-center justify-center">

                                    <i class="bi bi-person-badge-fill"></i>

                                </div>

                                <div>

                                    <h3 class="font-bold text-[#0F0E47]">

                                        Usia Maksimal

                                    </h3>

                                    <p class="text-gray-600 mt-2">

                                        <?php echo htmlspecialchars($scholarship['usia_maksimal']); ?>
                                        Tahun

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- DOKUMEN -->
                    <div class="bg-white rounded-[35px] p-10 shadow-xl border border-gray-100">

                        <h2 class="text-4xl font-black text-[#0F0E47] mb-8">

                            Dokumen
                            <span class="text-[#0047AB]">
                                Wajib
                            </span>

                        </h2>

                        <div class="grid md:grid-cols-2 gap-5">

                            <?php foreach ($dokumen as $item) { ?>

                                <div class="bg-[#EEF5FF] rounded-2xl p-5 flex items-center gap-4">

                                    <div
                                        class="w-14 h-14 rounded-2xl bg-[#0047AB] text-white flex items-center justify-center text-2xl">

                                        <i class="bi bi-file-earmark-text-fill"></i>

                                    </div>

                                    <div>

                                        <h3 class="font-black text-[#0F0E47]">

                                            <?php echo trim($item); ?>

                                        </h3>

                                        <p class="text-gray-500 text-sm mt-1">

                                            Dokumen wajib saat pendaftaran.

                                        </p>

                                    </div>

                                </div>

                            <?php } ?>

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="space-y-10">

                    <!-- INFORMASI -->
                    <div class="bg-white rounded-[35px] p-8 shadow-xl border border-gray-100 sticky top-28">

                        <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                            Informasi
                            <span class="text-[#0047AB]">
                                Lengkap
                            </span>

                        </h2>

                        <div class="space-y-6">

                            <?php

                            $infoList = [

                                [
                                    'icon' => 'bi-buildings-fill',
                                    'title' => 'Provider',
                                    'value' => $scholarship['provider']
                                ],

                                [
                                    'icon' => 'bi-bank2',
                                    'title' => 'Universitas',
                                    'value' => $scholarship['universitas']
                                ],

                                [
                                    'icon' => 'bi-geo-alt-fill',
                                    'title' => 'Negara',
                                    'value' => $scholarship['negara']
                                ],

                                [
                                    'icon' => 'bi-pin-map-fill',
                                    'title' => 'Kota',
                                    'value' => $scholarship['kota']
                                ],

                                [
                                    'icon' => 'bi-mortarboard-fill',
                                    'title' => 'Jenjang',
                                    'value' => $scholarship['jenjang']
                                ],

                                [
                                    'icon' => 'bi-tags-fill',
                                    'title' => 'Kategori',
                                    'value' => $scholarship['kategori']
                                ],

                                [
                                    'icon' => 'bi-journal-bookmark-fill',
                                    'title' => 'Bidang Studi',
                                    'value' => $scholarship['bidang_studi']
                                ],

                                [
                                    'icon' => 'bi-stars',
                                    'title' => 'Tipe',
                                    'value' => $scholarship['tipe']
                                ],

                                [
                                    'icon' => 'bi-people-fill',
                                    'title' => 'Kuota',
                                    'value' => $scholarship['kuota'] . ' Peserta'
                                ],

                                [
                                    'icon' => 'bi-calendar-event-fill',
                                    'title' => 'Deadline',
                                    'value' => formatTanggalIndonesia($scholarship['deadline'])
                                ]

                            ];

                            foreach ($infoList as $info) {

                                ?>

                                <div class="flex items-start gap-4">

                                    <div
                                        class="w-14 h-14 rounded-2xl bg-[#EEF5FF] text-[#0047AB] flex items-center justify-center text-2xl">

                                        <i class="bi <?php echo $info['icon']; ?>"></i>

                                    </div>

                                    <div>

                                        <h3 class="font-black text-[#0F0E47]">

                                            <?php echo $info['title']; ?>

                                        </h3>

                                        <p class="text-gray-500 mt-1 leading-7">

                                            <?php echo $info['value']; ?>

                                        </p>

                                    </div>

                                </div>

                            <?php } ?>

                        </div>

                        <!-- BUTTON -->
                        <div class="mt-10 space-y-4">

                            <?php if ($isClosed) { ?>

                                <button class="w-full bg-red-500 text-white py-5 rounded-2xl font-bold cursor-not-allowed">

                                    <i class="bi bi-lock-fill mr-2"></i>

                                    Pendaftaran Ditutup

                                </button>

                            <?php } else { ?>

                                <a href="<?php echo $linkPendaftaran; ?>" target="_blank"
                                    class="block text-center bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white py-5 rounded-2xl font-bold shadow-xl">

                                    <i class="bi bi-box-arrow-up-right mr-2"></i>

                                    <?php

                                    if ($isLogin) {

                                        echo "Daftar Sekarang";

                                    } else {

                                        echo "Login Untuk Mendaftar";

                                    }

                                    ?>

                                </a>

                            <?php } ?>

                            <a href="<?php echo $linkBookmark; ?>"
                                class="block text-center border border-[#0047AB] text-[#0047AB] hover:bg-[#0047AB] hover:text-white duration-300 py-5 rounded-2xl font-bold">

                                <i class="bi bi-bookmark-heart-fill mr-2"></i>

                                <?php

                                if ($isLogin) {

                                    echo "Simpan Beasiswa";

                                } else {

                                    echo "Login Untuk Menyimpan";

                                }

                                ?>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- RELATED -->
    <section class="py-24 bg-white">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="text-center mb-16">

                <h2 class="text-5xl font-black text-[#0F0E47]">

                    Beasiswa
                    <span class="text-[#0047AB]">
                        Serupa
                    </span>

                </h2>

                <p class="text-gray-500 mt-5 text-lg">

                    Program beasiswa lain yang mungkin cocok untukmu.

                </p>

            </div>

            <!-- GRID -->
            <div class="grid lg:grid-cols-3 gap-10">

                <?php foreach ($relatedScholarship as $item) { ?>

                    <div
                        class="bg-[#F8FAFC] rounded-[35px] overflow-hidden shadow-xl hover:-translate-y-3 duration-500 border border-gray-100">

                        <!-- TOP -->
                        <div
                            class="bg-gradient-to-br from-[#0F0E47] via-[#0047AB] to-[#57B9FF] p-8 h-[220px] flex flex-col justify-between">

                            <div
                                class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white text-3xl shadow-xl">

                                <i class="bi bi-mortarboard-fill"></i>

                            </div>

                            <div>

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

                            <div class="flex flex-wrap gap-3 mb-5">

                                <span class="bg-[#0047AB]/10 text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                    <?php echo htmlspecialchars($item['jenjang']); ?>

                                </span>

                                <span class="bg-[#57B9FF]/10 text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                    <?php echo htmlspecialchars($item['tipe']); ?>

                                </span>

                            </div>

                            <div class="space-y-4 text-gray-600">

                                <div class="flex items-center gap-3">

                                    <i class="bi bi-buildings-fill text-[#0047AB]"></i>

                                    <span>

                                        <?php echo htmlspecialchars($item['provider']); ?>

                                    </span>

                                </div>

                                <div class="flex items-center gap-3">

                                    <i class="bi bi-calendar-event-fill text-[#0047AB]"></i>

                                    <span>

                                        Deadline:
                                        <?php echo formatTanggalIndonesia($item['deadline']); ?>

                                    </span>

                                </div>

                            </div>

                            <!-- BUTTON -->
                            <div class="mt-8">

                                <a href="detail_beasiswa.php?id=<?php echo $item['id']; ?>"
                                    class="block text-center bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white py-4 rounded-2xl font-bold shadow-xl">

                                    Lihat Detail

                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </section>



    <!-- CTA -->
    <section class="py-24 bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] relative overflow-hidden">

        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-[#57B9FF]/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-[#90D5FF]/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-5xl mx-auto px-6 text-center relative z-10">

            <h2 class="text-5xl font-black text-white leading-tight">

                Raih Pendidikan
                <span class="text-[#42EAFF]">
                    Impianmu
                </span>

                Bersama
                <span class="text-[#FFBF00]">
                    ScholarWorld
                </span>

            </h2>

            <p class="text-blue-100 text-lg leading-9 mt-8">

                Temukan berbagai program beasiswa terbaik dari universitas,
                pemerintah, dan organisasi internasional dunia
                dengan informasi lengkap, detail, dan terpercaya.

            </p>

            <div class="flex flex-wrap justify-center gap-5 mt-12">

                <a href="beasiswa.php"
                    class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-8 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                    <i class="bi bi-search mr-2"></i>

                    Cari Beasiswa Lain

                </a>

            </div>

        </div>

    </section>

    <script>

        const deadline = new Date(
            "<?php echo $scholarship['deadline']; ?> 23:59:59"
        ).getTime();

        const countdown = setInterval(() => {

            const now = new Date().getTime();

            const distance = deadline - now;

            // JIKA WAKTU HABIS
            if (distance < 0) {

                clearInterval(countdown);

                document.getElementById("days").innerHTML = "00";
                document.getElementById("hours").innerHTML = "00";
                document.getElementById("minutes").innerHTML = "00";
                document.getElementById("seconds").innerHTML = "00";

                document.getElementById("countdown-status").innerHTML =
                    "Pendaftaran Ditutup";

                return;
            }

            // HITUNG WAKTU
            const days = Math.floor(
                distance / (1000 * 60 * 60 * 24)
            );

            const hours = Math.floor(
                (distance % (1000 * 60 * 60 * 24))
                / (1000 * 60 * 60)
            );

            const minutes = Math.floor(
                (distance % (1000 * 60 * 60))
                / (1000 * 60)
            );

            const seconds = Math.floor(
                (distance % (1000 * 60))
                / 1000
            );

            // TAMPILKAN
            document.getElementById("days").innerHTML =
                String(days).padStart(2, '0');

            document.getElementById("hours").innerHTML =
                String(hours).padStart(2, '0');

            document.getElementById("minutes").innerHTML =
                String(minutes).padStart(2, '0');

            document.getElementById("seconds").innerHTML =
                String(seconds).padStart(2, '0');

            document.getElementById("countdown-status").innerHTML =
                "Segera daftar sebelum waktu habis!";

        }, 1000);

    </script>

    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

</body>

</html>