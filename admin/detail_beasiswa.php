<?php

include '../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// CEK LOGIN ADMIN
// ======================================

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;
}

// ======================================
// AMBIL ID
// ======================================

$id = $_GET['id'] ?? 0;

// ======================================
// QUERY DETAIL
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
// REFRESH DATA
// ======================================

$refresh = $conn->prepare("
    SELECT views
    FROM scholarships
    WHERE id = :id
");

$refresh->execute([
    'id' => $id
]);

$latest = $refresh->fetch(PDO::FETCH_ASSOC);

$scholarship['views'] = $latest['views'];

// ======================================
// STATUS PENDAFTARAN
// ======================================

date_default_timezone_set('Asia/Jakarta');

$currentDate = time();

$deadline = strtotime(
    $scholarship['deadline'] . ' 23:59:59'
);

$isClosed = $currentDate > $deadline;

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

        Admin Detail Beasiswa |
        ScholarWorld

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
        body::-webkit-scrollbar {
            width: 10px;
        }

        body::-webkit-scrollbar-track {
            background: #EEF5FF;
        }

        body::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom,
                    #0047AB,
                    #57B9FF);

            border-radius: 999px;
        }
    </style>

</head>

<body class="bg-[#F5F8FF] font-poppins overflow-x-hidden">

    <?php if (isset($_SESSION['success_edit'])): ?>

        <div id="successAlert"
            class="fixed top-8 right-8 z-[9999] bg-white border border-green-200 shadow-2xl rounded-3xl px-7 py-5 flex items-start gap-5 animate-bounce">

            <!-- ICON -->
            <div
                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center text-white text-2xl shadow-lg">

                <i class="bi bi-check-lg"></i>

            </div>

            <!-- TEXT -->
            <div>

                <h2 class="text-[#0F0E47] font-black text-lg">

                    Berhasil Diupdate

                </h2>

                <p class="text-gray-500 mt-1 leading-7">

                    Data beasiswa
                    <span class="font-bold text-[#0047AB]">

                        <?php echo $_SESSION['success_edit']; ?>

                    </span>

                    berhasil diperbarui.

                </p>

            </div>

            <!-- CLOSE -->
            <button onclick="closeAlert()" class="ml-3 text-gray-400 hover:text-red-500 text-xl">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <?php unset($_SESSION['success_edit']); endif; ?>

    <?php if (isset($_SESSION['success_delete'])): ?>

        <div id="deleteAlert"
            class="fixed top-8 right-8 z-[9999] bg-white border border-red-200 shadow-2xl rounded-3xl px-7 py-5 flex items-start gap-5">

            <!-- ICON -->
            <div
                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white text-2xl shadow-lg">

                <i class="bi bi-trash-fill"></i>

            </div>

            <!-- TEXT -->
            <div>

                <h2 class="text-[#0F0E47] font-black text-lg">

                    Berhasil Dihapus

                </h2>

                <p class="text-gray-500 mt-1 leading-7">

                    Data beasiswa
                    <span class="font-bold text-red-600">

                        <?php echo $_SESSION['success_delete']; ?>

                    </span>

                    berhasil dihapus.

                </p>

            </div>

            <!-- CLOSE -->
            <button onclick="closeDeleteAlert()" class="ml-3 text-gray-400 hover:text-red-500 text-xl">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <?php unset($_SESSION['success_delete']); endif; ?>

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>



    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#050816] via-[#0F0E47] to-[#0047AB] pt-20 pb-24">

        <!-- BLUR -->
        <div class="absolute top-0 left-0 w-[450px] h-[450px] bg-cyan-400/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[450px] h-[450px] bg-blue-400/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT -->
                <div>

                    <!-- BADGE -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse">
                        </span>

                        <span class="font-medium text-sm tracking-wide">

                            Admin Scholarship Detail

                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                        <?php
                        echo htmlspecialchars(
                            $scholarship['judul']
                        );
                        ?>

                    </h1>

                    <!-- DESC -->
                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify">

                        <?php
                        echo htmlspecialchars(
                            $scholarship['deskripsi']
                        );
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

                        <span class="bg-white/10 border border-white/10 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-mortarboard-fill mr-2"></i>

                            <?php
                            echo htmlspecialchars(
                                $scholarship['jenjang']
                            );
                            ?>

                        </span>

                        <span
                            class="bg-cyan-400/20 border border-cyan-300/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-stars mr-2"></i>

                            <?php
                            echo htmlspecialchars(
                                $scholarship['tipe']
                            );
                            ?>

                        </span>

                        <span
                            class="bg-yellow-400/20 border border-yellow-300/20 text-white px-5 py-3 rounded-2xl font-semibold">

                            <i class="bi bi-globe mr-2"></i>

                            <?php
                            echo htmlspecialchars(
                                $scholarship['negara']
                            );
                            ?>

                        </span>

                    </div>

                    <!-- BUTTON -->
                    <div class="grid grid-cols-3 gap-4 mt-12">

                        <!-- EDIT -->
                        <a href="edit_beasiswa.php?id=<?php echo $scholarship['id']; ?>" class="bg-gradient-to-r from-[#0047AB] via-[#005DFF] to-[#57B9FF]
                            hover:scale-105 duration-300 text-white font-bold
                            px-5 py-5 rounded-2xl shadow-2xl text-center">

                            <i class="bi bi-pencil-square mr-2"></i>

                            Edit Beasiswa

                        </a>

                        <!-- HAPUS -->
                        <a href="hapus_beasiswa.php?id=<?php echo $scholarship['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus beasiswa ini?')" class="bg-gradient-to-r from-red-500 to-red-700
                            hover:scale-105 duration-300 text-white font-bold
                            px-5 py-5 rounded-2xl shadow-2xl text-center">

                            <i class="bi bi-trash-fill mr-2"></i>

                            Hapus Beasiswa

                        </a>

                        <!-- LINK -->
                        <a href="<?php echo $scholarship['link_pendaftaran']; ?>" target="_blank" class="bg-gradient-to-r from-green-500 to-emerald-600
                            hover:scale-105 duration-300 text-white font-bold
                            px-5 py-5 rounded-2xl shadow-2xl text-center">

                            <i class="bi bi-box-arrow-up-right mr-2"></i>

                            Link Pendaftaran

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div>

                    <div class="bg-white/10 border border-white/10 backdrop-blur-2xl rounded-[40px] p-10 shadow-2xl">

                        <!-- ICON -->
                        <div
                            class="w-24 h-24 rounded-3xl bg-gradient-to-br from-cyan-300 to-blue-400 flex items-center justify-center text-[#0F0E47] text-5xl shadow-2xl mx-auto -mt-16">

                            <i class="bi bi-mortarboard-fill"></i>

                        </div>

                        <!-- UNIVERSITY -->
                        <div class="text-center mt-8">

                            <h2 class="text-3xl font-black text-white">

                                <?php
                                echo htmlspecialchars(
                                    $scholarship['universitas']
                                );
                                ?>

                            </h2>

                            <p class="text-blue-100 mt-3">

                                <?php
                                echo htmlspecialchars(
                                    $scholarship['provider']
                                );
                                ?>

                            </p>

                        </div>

                        <!-- INFO -->
                        <div class="grid grid-cols-2 gap-5 mt-10">

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/10 text-center">

                                <h3 class="text-3xl font-black text-white">

                                    <?php
                                    echo number_format(
                                        $scholarship['views']
                                    );
                                    ?>

                                </h3>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Views

                                </p>

                            </div>

                            <div class="bg-white/10 rounded-2xl p-5 border border-white/10 text-center">

                                <h3 class="text-3xl font-black text-white">

                                    <?php
                                    echo htmlspecialchars(
                                        $scholarship['kuota']
                                    );
                                    ?>

                                </h3>

                                <p class="text-blue-100 mt-2 text-sm">

                                    Kuota

                                </p>

                            </div>

                        </div>

                        <!-- STATUS -->
                        <div class="mt-8">

                            <?php if ($isClosed) { ?>

                                <div
                                    class="bg-red-500/20 border border-red-400/20 text-red-100 px-6 py-5 rounded-2xl text-center font-bold">

                                    <i class="bi bi-x-circle-fill mr-2"></i>

                                    Pendaftaran Ditutup

                                </div>

                            <?php } else { ?>

                                <div
                                    class="bg-green-500/20 border border-green-400/20 text-green-100 px-6 py-5 rounded-2xl text-center font-bold">

                                    <i class="bi bi-check-circle-fill mr-2"></i>

                                    Pendaftaran Dibuka

                                </div>

                            <?php } ?>

                        </div>

                        <!-- COUNTDOWN -->
                        <div class="mt-6 bg-white/10 rounded-3xl border border-white/10 p-6 text-white">

                            <div class="flex items-center gap-3 mb-5">

                                <div
                                    class="w-12 h-12 rounded-2xl bg-[#57B9FF] text-[#0F0E47] flex items-center justify-center text-xl">

                                    <i class="bi bi-clock-history"></i>

                                </div>

                                <div>

                                    <h3 class="font-black">

                                        Countdown Pendaftaran

                                    </h3>

                                    <p class="text-sm text-blue-100">

                                        Deadline:
                                        <?php echo formatTanggalIndonesia($scholarship['deadline']); ?>

                                    </p>

                                </div>

                            </div>

                            <div class="grid grid-cols-4 gap-3">

                                <div class="bg-white/10 rounded-2xl p-4 text-center">

                                    <h2 id="days" class="text-3xl font-black text-cyan-300">

                                        00

                                    </h2>

                                    <p class="text-xs mt-2">

                                        Hari

                                    </p>

                                </div>

                                <div class="bg-white/10 rounded-2xl p-4 text-center">

                                    <h2 id="hours" class="text-3xl font-black text-cyan-300">

                                        00

                                    </h2>

                                    <p class="text-xs mt-2">

                                        Jam

                                    </p>

                                </div>

                                <div class="bg-white/10 rounded-2xl p-4 text-center">

                                    <h2 id="minutes" class="text-3xl font-black text-cyan-300">

                                        00

                                    </h2>

                                    <p class="text-xs mt-2">

                                        Menit

                                    </p>

                                </div>

                                <div class="bg-white/10 rounded-2xl p-4 text-center">

                                    <h2 id="seconds" class="text-3xl font-black text-cyan-300 animate-pulse">

                                        00

                                    </h2>

                                    <p class="text-xs mt-2">

                                        Detik

                                    </p>

                                </div>

                            </div>

                            <div id="countdown-status" class="text-center mt-5 text-sm font-semibold text-cyan-300">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- DETAIL LENGKAP -->
    <section class="py-24 bg-[#F5F8FF]">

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
                <div>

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

                    </div>

                </div>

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

            document.getElementById("days").innerHTML =
                String(days).padStart(2, '0');

            document.getElementById("hours").innerHTML =
                String(hours).padStart(2, '0');

            document.getElementById("minutes").innerHTML =
                String(minutes).padStart(2, '0');

            document.getElementById("seconds").innerHTML =
                String(seconds).padStart(2, '0');

            document.getElementById("countdown-status").innerHTML =
                "Segera buka pendaftaran sebelum deadline berakhir!";

        }, 1000);

    </script>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

    <script>

        function closeAlert() {

            const alertBox = document.getElementById('successAlert');

            if (alertBox) {

                alertBox.style.opacity = '0';

                alertBox.style.transform = 'translateY(-20px)';

                alertBox.style.transition = 'all 0.4s ease';

                setTimeout(() => {

                    alertBox.remove();

                }, 400);
            }
        }

        // AUTO HILANG
        setTimeout(() => {

            closeAlert();

        }, 5000);

    </script>

</body>

</html>