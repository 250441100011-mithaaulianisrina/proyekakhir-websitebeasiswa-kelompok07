<?php

include 'config/app.php';

// ===============================
// TOTAL BEASISWA
// ===============================

$stmtScholarship = $conn->prepare("
    SELECT COUNT(*) as total
    FROM scholarships
");
$stmtScholarship->execute();
$totalScholarship = $stmtScholarship->fetch(PDO::FETCH_ASSOC);

// ===============================
// TOTAL UNIVERSITAS
// ===============================

$stmtUniversity = $conn->prepare("
    SELECT COUNT(DISTINCT universitas) as total
    FROM scholarships
");
$stmtUniversity->execute();
$totalUniversity = $stmtUniversity->fetch(PDO::FETCH_ASSOC);

// ===============================
// BEASISWA TERBARU
// ===============================

$stmtLatest = $conn->prepare("
    SELECT *
    FROM scholarships
    ORDER BY created_at DESC
    LIMIT 6
");
$stmtLatest->execute();
$dataScholarship = $stmtLatest->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        ScholarWorld | Website Informasi Beasiswa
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



    <!-- HERO SECTION -->
    <section
        class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] min-h-screen flex items-center">

        <!-- BACKGROUND EFFECT -->
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#57B9FF]/20 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#90D5FF]/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 py-24 relative z-10">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- KIRI -->
                <div>

                    <!-- LABEL -->
                    <div
                        class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                        <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                        <span class="font-medium text-sm tracking-wide">
                            Platform Informasi Beasiswa Modern Indonesia
                        </span>

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl md:text-7xl font-black leading-tight text-white">

                        Raih Impian
                        <span class="text-[#42EAFF]">
                            Pendidikan
                        </span>

                        Bersama
                        <span class="text-[#FFBF00]">
                            ScholarWorld
                        </span>

                    </h1>

                    <!-- PARAGRAF -->
                    <p class="text-blue-100 text-lg leading-9 mt-8 text-justify max-w-2xl">

                        Temukan berbagai program beasiswa dalam negeri maupun luar negeri secara lengkap,
                        terpercaya, dan terupdate setiap hari. ScholarWorld membantu mahasiswa menemukan
                        peluang pendidikan terbaik berdasarkan jenjang pendidikan, negara tujuan,
                        universitas impian, tipe pendanaan, kategori program, hingga deadline
                        pendaftaran beasiswa secara detail dan terstruktur.

                    </p>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        <a href="beasiswa.php"
                            class="bg-[#57B9FF] hover:bg-[#82C8E5] text-[#0F0E47] font-bold px-8 py-5 rounded-2xl duration-300 shadow-2xl hover:scale-105">

                            <i class="bi bi-search mr-2"></i>

                            Jelajahi Beasiswa

                        </a>

                        <a href="register.php"
                            class="border border-white/20 hover:bg-white/10 text-white font-bold px-8 py-5 rounded-2xl duration-300 backdrop-blur-md">

                            <i class="bi bi-person-plus-fill mr-2"></i>

                            Daftar Sekarang

                        </a>

                    </div>

                    <!-- STAT -->
                    <div class="grid md:grid-cols-2 gap-6 mt-16 max-w-2xl">

                        <!-- CARD 1 -->
                        <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-7">

                            <div class="flex items-center gap-4">

                                <div
                                    class="w-14 h-14 rounded-2xl bg-[#57B9FF]/20 flex items-center justify-center text-white text-2xl">

                                    <i class="bi bi-mortarboard-fill"></i>

                                </div>

                                <div>

                                    <h2 class="text-4xl font-black text-white">
                                        <?php echo $totalScholarship['total']; ?>+
                                    </h2>

                                    <p class="text-blue-100">
                                        Beasiswa
                                    </p>

                                </div>

                            </div>

                            <p class="text-blue-200/80 text-sm leading-7 mt-5">

                                Temukan berbagai program fully funded,
                                exchange, riset, dan pendidikan internasional
                                terbaik dari seluruh dunia.

                            </p>

                        </div>

                        <!-- CARD 2 -->
                        <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-7">

                            <div class="flex items-center gap-4">

                                <div
                                    class="w-14 h-14 rounded-2xl bg-[#FFBF00]/20 flex items-center justify-center text-white text-2xl">

                                    <i class="bi bi-buildings-fill"></i>

                                </div>

                                <div>

                                    <h2 class="text-4xl font-black text-white">
                                        <?php echo $totalUniversity['total']; ?>+
                                    </h2>

                                    <p class="text-blue-100">
                                        Universitas
                                    </p>

                                </div>

                            </div>

                            <p class="text-blue-200/80 text-sm leading-7 mt-5">

                                Terhubung dengan universitas ternama
                                dari dalam maupun luar negeri dengan
                                peluang pendidikan terbaik.

                            </p>

                        </div>

                    </div>

                </div>

                <!-- KANAN -->
                <div class="relative">

                    <!-- EFFECT -->
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-[#57B9FF]/30 rounded-full blur-3xl"></div>

                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#90D5FF]/30 rounded-full blur-3xl"></div>

                    <!-- GRID GAMBAR -->
                    <div class="grid grid-cols-2 gap-6 items-stretch h-full">

                        <!-- GAMBAR 1 -->
                        <div
                            class="relative overflow-hidden bg-white/10 border border-white/10 backdrop-blur-2xl rounded-[35px] p-4 shadow-2xl hover:-translate-y-3 duration-500 h-full min-h-[560px]">

                            <!-- IMAGE -->
                            <img src="assets/images/hero-scholarships.avif"
                                class="w-full h-full object-cover rounded-[28px]" alt="Scholarship">

                            <!-- DARK OVERLAY -->
                            <div
                                class="absolute inset-0 bg-gradient-to-b from-[#0F0E47]/90 via-[#0F0E47]/30 to-transparent rounded-[35px]">
                            </div>

                            <!-- CONTENT TOP -->
                            <div class="absolute top-8 left-8 right-8 z-20">

                                <!-- TITLE -->
                                <h3 class="text-4xl font-black text-white leading-tight max-w-sm">

                                    Discover Your Future
                                    Through Global Education

                                </h3>
                                <!-- TEXT -->
                                <p class="text-blue-100 mt-4 leading-7 text-sm">

                                    Akses ribuan informasi beasiswa fully funded,
                                    exchange, riset, dan program internasional
                                    dari berbagai universitas terbaik dunia.

                                </p>


                            </div>

                        </div>

                        <!-- GAMBAR 2 -->
                        <div class="space-y-6">

                            <div
                                class="bg-white/10 border border-white/10 backdrop-blur-2xl rounded-[35px] p-4 shadow-2xl hover:-translate-y-3 duration-500">

                                <img src="assets/images/hero-scholarship 2.png"
                                    class="w-full h-[200px] object-cover rounded-[28px]" alt="Student">

                            </div>

                            <!-- MINI INFO CARD -->
                            <div
                                class="bg-gradient-to-br from-white/10 to-white/5 border border-white/10 backdrop-blur-2xl rounded-[35px] p-6 shadow-2xl hover:-translate-y-3 duration-500 overflow-hidden relative">

                                <!-- BLUR -->
                                <div class="absolute -top-5 -right-5 w-24 h-24 bg-[#57B9FF]/20 rounded-full blur-2xl">
                                </div>

                                <div class="relative z-10">

                                    <!-- ICON -->
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#57B9FF] to-[#90D5FF] flex items-center justify-center text-[#0F0E47] text-2xl shadow-xl">

                                        <i class="bi bi-stars"></i>

                                    </div>

                                    <!-- TITLE -->
                                    <h3 class="text-white text-2xl font-black mt-5 leading-snug">

                                        Explore Global
                                        Scholarships!

                                    </h3>

                                    <!-- TEXT -->
                                    <p class="text-blue-100 mt-3 text-sm leading-7">

                                        Temukan peluang beasiswa fully funded,
                                        pertukaran pelajar, riset internasional,
                                        dan program pendidikan terbaik dunia.

                                    </p>

                                    <!-- STAT -->
                                    <div class="flex items-center gap-4 mt-6">

                                        <div class="bg-white/10 px-4 py-2 rounded-xl text-white text-sm font-semibold">

                                            41+ Negara

                                        </div>

                                        <div class="bg-white/10 px-4 py-2 rounded-xl text-white text-sm font-semibold">

                                            33+ Universitas

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FILTER -->
    <section class="py-20 bg-white">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <h2 class="text-5xl font-black text-[#0F0E47]">

                    Cari Beasiswa
                    <span class="text-[#0047AB]">
                        Impianmu
                    </span>

                </h2>

                <p class="text-gray-500 mt-5 text-lg max-w-3xl mx-auto leading-8">

                    Gunakan filter pencarian untuk menemukan beasiswa
                    berdasarkan jenjang, negara, universitas,
                    tipe pendanaan, hingga kategori program.

                </p>

            </div>

            <!-- FORM -->
            <form action="beasiswa.php" method="GET"
                class="bg-[#F8FAFC] rounded-[35px] shadow-2xl p-10 border border-gray-100">

                <div class="grid lg:grid-cols-4 gap-6">

                    <!-- SEARCH -->
                    <div class="lg:col-span-2">

                        <label class="font-semibold text-[#0F0E47] mb-3 block">
                            Cari Universitas / Beasiswa
                        </label>

                        <div class="relative">

                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400">

                                <i class="bi bi-search"></i>

                            </span>

                            <input type="text" name="keyword" placeholder="Contoh: Harvard, LPDP, Erasmus..."
                                class="w-full bg-white border border-gray-200 rounded-2xl px-14 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                        </div>

                    </div>

                    <!-- JENJANG -->
                    <div>

                        <label class="font-semibold text-[#0F0E47] mb-3 block">
                            Jenjang
                        </label>

                        <select name="jenjang"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                            <option value="">
                                Semua Jenjang
                            </option>

                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4">D4</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                            <option value="Non Degree">Non Degree</option>

                        </select>

                    </div>

                    <!-- NEGARA -->
                    <div>

                        <label class="font-semibold text-[#0F0E47] mb-3 block">
                            Negara
                        </label>

                        <select name="negara"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-5 focus:outline-none focus:ring-4 focus:ring-[#57B9FF]/30">

                            <option value="">
                                Semua Negara
                            </option>

                            <option value="Dalam Negeri">
                                Dalam Negeri
                            </option>

                            <option value="Luar Negeri">
                                Luar Negeri
                            </option>

                        </select>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-8 text-center">

                    <button
                        class="bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-10 py-5 rounded-2xl shadow-2xl">

                        <i class="bi bi-funnel-fill mr-2"></i>

                        Cari Beasiswa

                    </button>

                </div>

            </form>

        </div>

    </section>

    <!-- BEASISWA TERPOPULER -->
    <section class="py-24 bg-[#F8FAFC]">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="flex flex-col lg:flex-row justify-between items-center gap-5 mb-16">

                <div>

                    <h2 class="text-5xl font-black text-[#0F0E47]">

                        Beasiswa
                        <span class="text-[#0047AB]">
                            Terpopuler
                        </span>

                    </h2>

                    <p class="text-gray-500 mt-4 text-lg">

                        Program beasiswa paling populer dalam waktu dekat ini.

                    </p>

                </div>

                <a href="beasiswa.php"
                    class="bg-[#0047AB] hover:bg-[#0F0E47] text-white px-7 py-4 rounded-2xl font-semibold duration-300 shadow-xl">

                    Lihat Semua

                </a>

            </div>

            <!-- GRID -->
            <div class="grid lg:grid-cols-3 gap-10">

                <?php foreach ($dataScholarship as $item) { ?>

                    <div
                        class="bg-white rounded-[35px] overflow-hidden shadow-xl hover:-translate-y-3 duration-500 border border-gray-100">

                        <!-- TOP -->
                        <div
                            class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#0047AB] to-[#57B9FF] p-8 h-[230px] flex flex-col justify-between">

                            <!-- BLUR -->
                            <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>

                            <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#90D5FF]/20 rounded-full blur-3xl"></div>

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

                                    <?php echo htmlspecialchars($item['jenjang']); ?>

                                </span>

                                <span class="bg-[#57B9FF]/10 text-[#0047AB] px-4 py-2 rounded-full text-sm font-semibold">

                                    <?php echo htmlspecialchars($item['tipe']); ?>

                                </span>

                            </div>

                            <!-- VIEWS & BOOKMARK -->
                            <div class="flex items-center gap-5 mb-6 text-sm">

                                <div
                                    class="flex items-center gap-2 bg-[#EEF5FF] text-[#0047AB] px-4 py-2 rounded-xl font-semibold">

                                    <i class="bi bi-eye-fill"></i>

                                    <?php echo number_format($item['views']); ?> Views

                                </div>

                                <div
                                    class="flex items-center gap-2 bg-pink-100 text-pink-600 px-4 py-2 rounded-xl font-semibold">

                                    <i class="bi bi-bookmark-heart-fill"></i>

                                    <?php echo number_format($item['bookmark']); ?> Saved

                                </div>

                            </div>

                            <!-- DETAIL -->
                            <div class="space-y-4 mt-6 text-gray-600">

                                <!-- PROVIDER -->
                                <div class="flex items-center gap-3">

                                    <i class="bi bi-buildings-fill text-[#0047AB]"></i>

                                    <span>

                                        <?php echo htmlspecialchars($item['provider']); ?>

                                    </span>

                                </div>

                                <!-- UNIVERSITAS -->
                                <div class="flex items-center gap-3">

                                    <i class="bi bi-bank2 text-[#0047AB]"></i>

                                    <span>

                                        <?php echo htmlspecialchars($item['universitas']); ?>

                                    </span>

                                </div>

                                <!-- NEGARA -->
                                <div class="flex items-center gap-3">

                                    <i class="bi bi-geo-alt-fill text-[#0047AB]"></i>

                                    <span>

                                        <?php echo htmlspecialchars($item['negara']); ?>

                                    </span>

                                </div>

                                <!-- DEADLINE -->
                                <div class="flex items-center gap-3">

                                    <i class="bi bi-calendar-event-fill text-[#0047AB]"></i>

                                    <span>

                                        Deadline:
                                        <?php echo date('d F Y', strtotime($item['deadline'])); ?>

                                    </span>

                                </div>

                            </div>

                            <!-- STATUS -->
                            <div class="mt-6">

                                <?php

                                $today = date('Y-m-d');

                                if ($item['deadline'] < $today) {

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

                                <a href='detail_beasiswa.php?id=<?php echo $item['id']; ?>'
                                    class="block text-center bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white py-4 rounded-2xl font-bold shadow-xl">

                                    Lihat Detail Beasiswa

                                </a>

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