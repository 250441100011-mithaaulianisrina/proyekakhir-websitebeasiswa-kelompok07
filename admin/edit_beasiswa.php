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
// QUERY DATA BEASISWA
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
// UPDATE DATA
// ======================================

if (isset($_POST['update'])) {

    $judul = htmlspecialchars($_POST['judul']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $provider = htmlspecialchars($_POST['provider']);
    $universitas = htmlspecialchars($_POST['universitas']);
    $negara = htmlspecialchars($_POST['negara']);
    $kota = htmlspecialchars($_POST['kota']);
    $jenjang = htmlspecialchars($_POST['jenjang']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $bidang_studi = htmlspecialchars($_POST['bidang_studi']);
    $tipe = htmlspecialchars($_POST['tipe']);
    $kuota = htmlspecialchars($_POST['kuota']);
    $deadline = htmlspecialchars($_POST['deadline']);
    $benefit = htmlspecialchars($_POST['benefit']);
    $syarat = htmlspecialchars($_POST['syarat']);
    $minimum_ipk = htmlspecialchars($_POST['minimum_ipk']);
    $usia_maksimal = htmlspecialchars($_POST['usia_maksimal']);
    $dokumen = htmlspecialchars($_POST['dokumen']);
    $link_pendaftaran = htmlspecialchars($_POST['link_pendaftaran']);

    $update = $conn->prepare("
        UPDATE scholarships SET
            judul = :judul,
            deskripsi = :deskripsi,
            provider = :provider,
            universitas = :universitas,
            negara = :negara,
            kota = :kota,
            jenjang = :jenjang,
            kategori = :kategori,
            bidang_studi = :bidang_studi,
            tipe = :tipe,
            kuota = :kuota,
            deadline = :deadline,
            benefit = :benefit,
            syarat = :syarat,
            minimum_ipk = :minimum_ipk,
            usia_maksimal = :usia_maksimal,
            dokumen = :dokumen,
            link_pendaftaran = :link_pendaftaran
        WHERE id = :id
    ");

    $result = $update->execute([

        'judul' => $judul,
        'deskripsi' => $deskripsi,
        'provider' => $provider,
        'universitas' => $universitas,
        'negara' => $negara,
        'kota' => $kota,
        'jenjang' => $jenjang,
        'kategori' => $kategori,
        'bidang_studi' => $bidang_studi,
        'tipe' => $tipe,
        'kuota' => $kuota,
        'deadline' => $deadline,
        'benefit' => $benefit,
        'syarat' => $syarat,
        'minimum_ipk' => $minimum_ipk,
        'usia_maksimal' => $usia_maksimal,
        'dokumen' => $dokumen,
        'link_pendaftaran' => $link_pendaftaran,
        'id' => $id

    ]);

    if ($result) {

        $_SESSION['success_edit'] = $judul;

        header("Location: detail_beasiswa.php?id=$id");

        exit;

    } else {

        $error = "Data gagal diperbarui!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Edit Beasiswa | ScholarWorld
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

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#050816] via-[#0F0E47] to-[#0047AB] pt-24 pb-20">

        <div class="absolute top-0 left-0 w-[450px] h-[450px] bg-cyan-400/20 rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 right-0 w-[450px] h-[450px] bg-blue-400/20 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="text-center">

                <div
                    class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                    <span class="w-3 h-3 rounded-full bg-yellow-400 animate-pulse"></span>

                    <span class="font-medium text-sm tracking-wide">
                        Admin Edit Scholarship
                    </span>

                </div>

                <h1 class="text-5xl md:text-6xl font-black text-white">

                    Edit
                    <span class="text-[#FFBF00]">
                        Data
                    </span>
                    <span class="text-cyan-300">
                        Beasiswa
                    </span>

                </h1>

                <p class="text-blue-100 text-lg mt-6 max-w-3xl mx-auto leading-9">

                    Edit seluruh informasi beasiswa mulai dari deskripsi,
                    benefit, persyaratan, dokumen,
                    link pendaftaran,
                    hingga informasi lengkap lainnya.

                </p>

            </div>

        </div>

    </section>

    <!-- FORM -->
    <section class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <form method="POST">

                <div class="grid lg:grid-cols-2 gap-10">

                    <!-- LEFT -->
                    <div class="space-y-8">

                        <!-- INFORMASI UTAMA -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                                Informasi Utama

                            </h2>

                            <div class="space-y-6">

                                <!-- JUDUL -->
                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Judul Beasiswa

                                    </label>

                                    <input type="text" name="judul" required value="<?= $scholarship['judul']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                </div>

                                <!-- DESKRIPSI -->
                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Deskripsi

                                    </label>

                                    <textarea name="deskripsi" rows="8" required
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200"><?= $scholarship['deskripsi']; ?></textarea>

                                </div>

                                <!-- PROVIDER -->
                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Provider

                                    </label>

                                    <input type="text" name="provider" required value="<?= $scholarship['provider']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                </div>

                                <!-- UNIVERSITAS -->
                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Universitas

                                    </label>

                                    <input type="text" name="universitas" required
                                        value="<?= $scholarship['universitas']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                </div>

                                <!-- LINK -->
                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Link Pendaftaran

                                    </label>

                                    <input type="url" name="link_pendaftaran" required
                                        value="<?= $scholarship['link_pendaftaran']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                </div>

                            </div>

                        </div>

                        <!-- BENEFIT -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                                Benefit Beasiswa

                            </h2>

                            <textarea name="benefit" rows="6" required
                                class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200"><?= $scholarship['benefit']; ?></textarea>

                            <p class="text-sm text-gray-500 mt-3">

                                Pisahkan benefit dengan tanda koma (,)

                            </p>

                        </div>

                        <!-- PERSYARATAN -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                                Persyaratan

                            </h2>

                            <div class="space-y-6">

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Persyaratan Utama

                                    </label>

                                    <textarea name="syarat" rows="5" required
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200"><?= $scholarship['syarat']; ?></textarea>

                                </div>

                                <div class="grid md:grid-cols-2 gap-5">

                                    <div>

                                        <label class="font-bold text-[#0F0E47] block mb-3">

                                            Minimum IPK

                                        </label>

                                        <input type="text" name="minimum_ipk" required
                                            value="<?= $scholarship['minimum_ipk']; ?>"
                                            class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                    </div>

                                    <div>

                                        <label class="font-bold text-[#0F0E47] block mb-3">

                                            Usia Maksimal

                                        </label>

                                        <input type="number" name="usia_maksimal" required
                                            value="<?= $scholarship['usia_maksimal']; ?>"
                                            class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="space-y-8">

                        <!-- INFORMASI LENGKAP -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                                Informasi Lengkap

                            </h2>

                            <div class="grid md:grid-cols-2 gap-6">

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Negara

                                    </label>

                                    <input type="text" name="negara" required value="<?= $scholarship['negara']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Kota

                                    </label>

                                    <input type="text" name="kota" required value="<?= $scholarship['kota']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Jenjang

                                    </label>

                                    <input type="text" name="jenjang" required value="<?= $scholarship['jenjang']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Kategori

                                    </label>

                                    <input type="text" name="kategori" required value="<?= $scholarship['kategori']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Bidang Studi

                                    </label>

                                    <input type="text" name="bidang_studi" required
                                        value="<?= $scholarship['bidang_studi']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Tipe

                                    </label>

                                    <input type="text" name="tipe" required value="<?= $scholarship['tipe']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Kuota

                                    </label>

                                    <input type="text" name="kuota" required value="<?= $scholarship['kuota']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold text-[#0F0E47] block mb-3">

                                        Deadline

                                    </label>

                                    <input type="date" name="deadline" required value="<?= $scholarship['deadline']; ?>"
                                        class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4">

                                </div>

                            </div>

                        </div>

                        <!-- DOKUMEN -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <h2 class="text-3xl font-black text-[#0F0E47] mb-8">

                                Dokumen Wajib

                            </h2>

                            <textarea name="dokumen" rows="6" required
                                class="w-full bg-[#EEF5FF] border border-[#D9E7FF] rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-200"><?= $scholarship['dokumen']; ?></textarea>

                            <p class="text-sm text-gray-500 mt-3">

                                Pisahkan dokumen dengan tanda koma (,)

                            </p>

                        </div>

                        <!-- BUTTON -->
                        <div class="bg-white rounded-[35px] p-10 shadow-xl">

                            <div class="grid md:grid-cols-2 gap-5">

                                <button type="submit" name="update" class="bg-gradient-to-r from-[#0047AB] via-[#005DFF] to-[#57B9FF]
                                    hover:scale-105 duration-300 text-white font-bold
                                    px-8 py-5 rounded-2xl shadow-2xl">

                                    <i class="bi bi-check-circle-fill mr-2"></i>

                                    Simpan Perubahan

                                </button>

                                <a href="detail_beasiswa.php?id=<?= $id; ?>" class="bg-gradient-to-r from-gray-500 to-gray-700
                                    hover:scale-105 duration-300 text-white font-bold
                                    px-8 py-5 rounded-2xl shadow-2xl text-center">

                                    <i class="bi bi-arrow-left-circle-fill mr-2"></i>

                                    Kembali

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>