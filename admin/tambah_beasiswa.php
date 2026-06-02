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
// FUNCTION SLUG
// ======================================

function createSlug($text)
{
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    $text = trim($text, '-');

    return $text;
}

// ======================================
// ALERT
// ======================================

$success = false;
$error = false;
$errorMessage = "";

// ======================================
// TAMBAH DATA
// ======================================

if (isset($_POST['submit'])) {

    // ======================================
    // AMBIL DATA
    // ======================================

    $judul = trim(htmlspecialchars($_POST['judul']));
    $provider = trim(htmlspecialchars($_POST['provider']));
    $universitas = trim(htmlspecialchars($_POST['universitas']));
    $negara = trim(htmlspecialchars($_POST['negara']));
    $kota = trim(htmlspecialchars($_POST['kota']));
    $jenjang = trim(htmlspecialchars($_POST['jenjang']));
    $tipe = trim(htmlspecialchars($_POST['tipe']));
    $kategori = trim(htmlspecialchars($_POST['kategori']));
    $bidang_studi = trim(htmlspecialchars($_POST['bidang_studi']));
    $deskripsi = trim(htmlspecialchars($_POST['deskripsi']));
    $benefit = trim(htmlspecialchars($_POST['benefit']));
    $syarat = trim(htmlspecialchars($_POST['syarat']));
    $dokumen = trim(htmlspecialchars($_POST['dokumen']));
    $kuota = trim(htmlspecialchars($_POST['kuota']));
    $minimum_ipk = trim(htmlspecialchars($_POST['minimum_ipk']));
    $usia_maksimal = trim(htmlspecialchars($_POST['usia_maksimal']));
    $deadline = trim(htmlspecialchars($_POST['deadline']));
    $tanggal_mulai = trim(htmlspecialchars($_POST['tanggal_mulai']));
    $tanggal_selesai = trim(htmlspecialchars($_POST['tanggal_selesai']));
    $link_pendaftaran = trim(htmlspecialchars($_POST['link_pendaftaran']));
    $status = trim(htmlspecialchars($_POST['status']));
    $featured = trim(htmlspecialchars($_POST['featured']));
    $bulan = trim(htmlspecialchars($_POST['bulan']));

    // ======================================
    // AUTO DATA
    // ======================================

    $slug = createSlug($judul);

    $views = 0;
    $bookmark = 0;

    $created_by = $_SESSION['id'] ?? 2;

    // ======================================
    // VALIDASI
    // ======================================

    if (
        empty($judul) ||
        empty($provider) ||
        empty($universitas) ||
        empty($negara) ||
        empty($kota) ||
        empty($jenjang) ||
        empty($tipe) ||
        empty($kategori) ||
        empty($bidang_studi) ||
        empty($deskripsi) ||
        empty($benefit) ||
        empty($syarat) ||
        empty($dokumen) ||
        empty($kuota) ||
        empty($minimum_ipk) ||
        empty($usia_maksimal) ||
        empty($deadline) ||
        empty($tanggal_mulai) ||
        empty($tanggal_selesai) ||
        empty($link_pendaftaran)
    ) {

        $error = true;
        $errorMessage = "Semua field wajib diisi!";
    }

    // ======================================
    // VALIDASI TANGGAL
    // ======================================
    elseif ($tanggal_mulai > $tanggal_selesai) {

        $error = true;
        $errorMessage = "Tanggal mulai tidak boleh melebihi tanggal selesai!";
    }

    // ======================================
    // VALIDASI IPK
    // ======================================
    elseif ($minimum_ipk < 0 || $minimum_ipk > 4) {

        $error = true;
        $errorMessage = "Minimum IPK harus di antara 0 - 4!";
    }

    // ======================================
    // VALIDASI LINK
    // ======================================
    elseif (!filter_var($link_pendaftaran, FILTER_VALIDATE_URL)) {

        $error = true;
        $errorMessage = "Link pendaftaran tidak valid!";
    } else {

        // ======================================
        // INSERT DATA
        // ======================================

        $query = $conn->prepare("

            INSERT INTO scholarships (

                judul,
                slug,
                provider,
                universitas,
                negara,
                kota,
                jenjang,
                tipe,
                kategori,
                bidang_studi,
                deskripsi,
                benefit,
                syarat,
                dokumen,
                kuota,
                minimum_ipk,
                usia_maksimal,
                deadline,
                tanggal_mulai,
                tanggal_selesai,
                link_pendaftaran,
                views,
                bookmark,
                status,
                featured,
                bulan,
                created_by

            )

            VALUES (

                :judul,
                :slug,
                :provider,
                :universitas,
                :negara,
                :kota,
                :jenjang,
                :tipe,
                :kategori,
                :bidang_studi,
                :deskripsi,
                :benefit,
                :syarat,
                :dokumen,
                :kuota,
                :minimum_ipk,
                :usia_maksimal,
                :deadline,
                :tanggal_mulai,
                :tanggal_selesai,
                :link_pendaftaran,
                :views,
                :bookmark,
                :status,
                :featured,
                :bulan,
                :created_by

            )

        ");

        $result = $query->execute([

            'judul' => $judul,
            'slug' => $slug,
            'provider' => $provider,
            'universitas' => $universitas,
            'negara' => $negara,
            'kota' => $kota,
            'jenjang' => $jenjang,
            'tipe' => $tipe,
            'kategori' => $kategori,
            'bidang_studi' => $bidang_studi,
            'deskripsi' => $deskripsi,
            'benefit' => $benefit,
            'syarat' => $syarat,
            'dokumen' => $dokumen,
            'kuota' => $kuota,
            'minimum_ipk' => $minimum_ipk,
            'usia_maksimal' => $usia_maksimal,
            'deadline' => $deadline,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'link_pendaftaran' => $link_pendaftaran,
            'views' => $views,
            'bookmark' => $bookmark,
            'status' => $status,
            'featured' => $featured,
            'bulan' => $bulan,
            'created_by' => $created_by

        ]);

        if ($result) {

            $success = true;

        } else {

            $error = true;
            $errorMessage = "Data gagal ditambahkan!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Tambah Beasiswa | ScholarWorld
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
        body {
            background:
                radial-gradient(circle at top left, #5B21B6 0%, transparent 30%),
                radial-gradient(circle at bottom right, #0EA5E9 0%, transparent 30%),
                linear-gradient(135deg, #020617 0%, #0F172A 50%, #111827 100%);
        }

        body::-webkit-scrollbar {
            width: 10px;
        }

        body::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #7C3AED, #06B6D4);
            border-radius: 999px;
        }

        .glass {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        select option {
            color: black;
        }

        input[type="number"] {
            color: white;
            color-scheme: dark;
        }

        input[type="date"] {
            color-scheme: dark;
        }

        .input-error {
            border: 2px solid #ef4444 !important;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.4);
        }

        .fade-out {
            opacity: 0;
            transition: 0.5s;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px rgba(255, 255, 255, 0.1) inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>

</head>

<body class="font-poppins min-h-screen overflow-x-hidden text-white">

    <!-- NAVBAR -->
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- ALERT SUCCESS -->
    <?php if ($success): ?>

        <div id="successAlert" class="fixed top-8 right-8 z-50 bg-gradient-to-r from-emerald-500 to-green-600
            text-white px-8 py-5 rounded-3xl shadow-2xl flex items-start gap-4 min-w-[380px] animate-bounce">

            <!-- ICON -->
            <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center flex-shrink-0">

                <i class="bi bi-check-lg text-3xl text-green-600"></i>

            </div>

            <!-- TEXT -->
            <div class="flex-1">

                <h1 class="font-black text-lg">
                    Beasiswa Berhasil Ditambahkan
                </h1>

                <p class="text-sm text-green-100 mt-1">
                    Data beasiswa baru berhasil masuk ke database
                </p>

            </div>

            <!-- BUTTON CLOSE -->
            <button type="button" onclick="document.getElementById('successAlert').style.display='none'"
                class="text-white hover:text-green-200 text-2xl font-bold leading-none">

                &times;

            </button>

        </div>

        <script>

            setTimeout(() => {

                const alertBox = document.getElementById('successAlert');

                if (alertBox) {

                    alertBox.classList.add('fade-out');

                    setTimeout(() => {

                        alertBox.style.display = 'none';
                        window.location.href = "beasiswa.php";

                    }, 500);

                }

            }, 3000);

        </script>

    <?php endif; ?>

    <!-- ALERT ERROR -->
    <?php if ($error): ?>

        <div id="errorAlert"
            class="fixed top-8 right-8 z-50 bg-red-500 text-white px-8 py-5 rounded-3xl shadow-2xl flex items-start gap-4 min-w-[380px]">

            <!-- ICON -->
            <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center flex-shrink-0">

                <i class="bi bi-x-lg text-3xl text-red-500"></i>

            </div>

            <!-- TEXT -->
            <div class="flex-1">

                <h1 class="font-black text-lg">
                    Gagal Menambahkan
                </h1>

                <p class="text-sm mt-1 leading-6">
                    <?= $errorMessage; ?>
                </p>

            </div>

            <!-- BUTTON CLOSE -->
            <button type="button" onclick="document.getElementById('errorAlert').style.display='none'"
                class="text-white hover:text-red-200 text-2xl font-bold leading-none">

                &times;

            </button>

        </div>

    <?php endif; ?>

    <!-- HERO -->
    <section class="pt-28 pb-16 relative overflow-hidden">

        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-purple-500/30 blur-3xl rounded-full">
        </div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/30 blur-3xl rounded-full">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="text-center">

                <div class="inline-flex items-center gap-3 px-6 py-3 rounded-full glass mb-8">

                    <span class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse"></span>

                    <span class="font-semibold tracking-wide">
                        ADMIN CREATE SCHOLARSHIP
                    </span>

                </div>

                <h1 class="text-6xl md:text-7xl font-black leading-tight">

                    Tambah
                    <span class="text-cyan-400">
                        Beasiswa
                    </span>

                    <br>

                    <span
                        class="bg-gradient-to-r from-purple-400 via-pink-400 to-cyan-400 bg-clip-text text-transparent">

                        ScholarWorld Management

                    </span>

                </h1>

                <p class="max-w-3xl mx-auto text-slate-300 text-lg mt-8 leading-9">

                    Tambahkan data beasiswa lengkap dengan validasi modern,
                    desain futuristik,
                    serta sistem input profesional yang langsung terhubung ke database.

                </p>

            </div>

        </div>

    </section>

    <!-- VALIDATION ALERT -->
    <div id="validationAlert" class="hidden fixed top-8 left-1/2 -translate-x-1/2 z-50
bg-red-500/20 backdrop-blur-xl border border-red-400/30
text-white px-8 py-6 rounded-3xl shadow-2xl w-[90%] max-w-2xl">

        <!-- BUTTON CLOSE -->
        <button type="button" onclick="document.getElementById('validationAlert').classList.add('hidden')"
            class="absolute top-4 right-5 text-white text-3xl font-bold hover:text-red-300 duration-200">

            &times;

        </button>

        <div class="flex items-start gap-4">

            <div class="w-14 h-14 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">

                <i class="bi bi-exclamation-triangle-fill text-2xl"></i>

            </div>

            <div class="w-full">

                <h1 class="font-black text-2xl mb-3">
                    Validasi Form Gagal
                </h1>

                <ul id="validationList" class="space-y-2 text-red-100 text-sm">
                </ul>

            </div>

        </div>

    </div>
    <!-- FORM -->
    <section class="pb-20">

        <div class="max-w-7xl mx-auto px-6">

            <form method="POST" id="scholarshipForm">

                <div class="grid lg:grid-cols-2 gap-10">

                    <!-- LEFT -->
                    <div class="space-y-8">

                        <!-- INFORMASI UTAMA -->
                        <div class="glass rounded-[35px] p-10 shadow-2xl">

                            <h2 class="text-3xl font-black mb-8 text-cyan-300">

                                Informasi Utama

                            </h2>

                            <div class="space-y-6">

                                <?php

                                $fields = [

                                    ['Judul Beasiswa', 'judul'],
                                    ['Provider', 'provider'],
                                    ['Universitas', 'universitas'],
                                    ['Negara', 'negara'],
                                    ['Kota', 'kota'],
                                    ['Bidang Studi', 'bidang_studi']

                                ];

                                foreach ($fields as $field):

                                    ?>

                                    <div>

                                        <label class="font-bold block mb-3">

                                            <?= $field[0]; ?>

                                        </label>

                                        <input type="text" name="<?= $field[1]; ?>"
                                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-cyan-500/30">

                                    </div>

                                <?php endforeach; ?>

                                <!-- DESKRIPSI -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Deskripsi

                                    </label>

                                    <textarea name="deskripsi" rows="8"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-cyan-500/30"></textarea>

                                </div>

                            </div>

                        </div>

                        <!-- BENEFIT -->
                        <div class="glass rounded-[35px] p-10">

                            <h2 class="text-3xl font-black mb-8 text-pink-300">

                                Benefit & Persyaratan

                            </h2>

                            <div class="space-y-6">

                                <div>

                                    <label class="font-bold block mb-3">
                                        Benefit
                                    </label>

                                    <textarea name="benefit" rows="5"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4"></textarea>

                                </div>

                                <div>

                                    <label class="font-bold block mb-3">
                                        Persyaratan
                                    </label>

                                    <textarea name="syarat" rows="5"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4"></textarea>

                                </div>

                                <div>

                                    <label class="font-bold block mb-3">
                                        Dokumen
                                    </label>

                                    <textarea name="dokumen" rows="5"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4"></textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="space-y-8">

                        <!-- DETAIL -->
                        <div class="glass rounded-[35px] p-10">

                            <h2 class="text-3xl font-black mb-8 text-yellow-300">

                                Detail Beasiswa

                            </h2>

                            <div class="grid md:grid-cols-2 gap-6">

                                <!-- JENJANG -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Jenjang

                                    </label>

                                    <select name="jenjang"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                        <option value="">
                                            Pilih Jenjang
                                        </option>

                                        <option value="D2">
                                            D2
                                        </option>

                                        <option value="D3">
                                            D3
                                        </option>

                                        <option value="D4">
                                            D4
                                        </option>

                                        <option value="S1">
                                            S1
                                        </option>

                                        <option value="S2">
                                            S2
                                        </option>

                                        <option value="S3">
                                            S3
                                        </option>

                                        <option value="Non-Degree">
                                            Non-Degree
                                        </option>

                                    </select>

                                </div>

                                <!-- TIPE -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Tipe

                                    </label>

                                    <select name="tipe"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                        <option value="">
                                            Pilih Tipe
                                        </option>

                                        <option value="Fully Funded">
                                            Fully Funded
                                        </option>

                                        <option value="Partially Funded">
                                            Partially Funded
                                        </option>

                                        <option value="Mentoring">
                                            Mentoring
                                        </option>

                                        <option value="Riset">
                                            Riset
                                        </option>

                                        <option value="Exchange">
                                            Exchange
                                        </option>

                                        <option value="Pelatihan / Studi Singkat">
                                            Pelatihan / Studi Singkat
                                        </option>

                                        <option value="Self Funded">
                                            Self Funded
                                        </option>

                                        <option value="Pendanaan Project">
                                            Pendanaan Project
                                        </option>

                                        <option value="Internship">
                                            Internship
                                        </option>

                                    </select>

                                </div>

                                <!-- KATEGORI -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Kategori

                                    </label>

                                    <input type="text" name="kategori"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <!-- KUOTA -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Kuota

                                    </label>

                                    <input type="number" name="kuota"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <!-- IPK -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Minimum IPK

                                    </label>

                                    <input type="number" step="0.01" name="minimum_ipk"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <!-- USIA -->
                                <div>

                                    <label class="font-bold block mb-3">

                                        Usia Maksimal

                                    </label>

                                    <input type="number" name="usia_maksimal"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                            </div>

                        </div>

                        <!-- TANGGAL -->
                        <div class="glass rounded-[35px] p-10">

                            <h2 class="text-3xl font-black mb-8 text-emerald-300">

                                Timeline Pendaftaran

                            </h2>

                            <div class="space-y-6">

                                <div>

                                    <label class="font-bold block mb-3">

                                        Tanggal Mulai

                                    </label>

                                    <input type="date" name="tanggal_mulai"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold block mb-3">

                                        Deadline

                                    </label>

                                    <input type="date" name="deadline"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <div>

                                    <label class="font-bold block mb-3">

                                        Tanggal Selesai

                                    </label>

                                    <input type="date" name="tanggal_selesai"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                            </div>

                        </div>

                        <!-- STATUS -->
                        <div class="glass rounded-[35px] p-10">

                            <h2 class="text-3xl font-black mb-8 text-orange-300">

                                Pengaturan Tambahan

                            </h2>

                            <div class="space-y-6">

                                <div>

                                    <label class="font-bold block mb-3">

                                        Link Pendaftaran

                                    </label>

                                    <input type="url" name="link_pendaftaran"
                                        class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                </div>

                                <div class="grid md:grid-cols-3 gap-5">

                                    <div>

                                        <label class="font-bold block mb-3">

                                            Status

                                        </label>

                                        <select name="status"
                                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                            <option value="Buka">
                                                Buka
                                            </option>

                                            <option value="Tutup">
                                                Tutup
                                            </option>

                                        </select>

                                    </div>

                                    <div>

                                        <label class="font-bold block mb-3">

                                            Featured

                                        </label>

                                        <select name="featured"
                                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                            <option value="Ya">
                                                Ya
                                            </option>

                                            <option value="Tidak">
                                                Tidak
                                            </option>

                                        </select>

                                    </div>

                                    <div>

                                        <label class="font-bold block mb-3">

                                            Bulan

                                        </label>

                                        <input type="text" name="bulan"
                                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-5 py-4">

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="grid md:grid-cols-2 gap-5">

                                <button type="submit" name="submit" class="bg-gradient-to-r from-cyan-500 via-blue-500 to-purple-600
                                    hover:scale-105 duration-300 text-white
                                    font-black text-lg px-8 py-5 rounded-2xl shadow-2xl">

                                    <i class="bi bi-stars mr-3"></i>

                                    Tambah Beasiswa

                                </button>

                                <a href="beasiswa.php" class="bg-gradient-to-r from-gray-700 to-gray-900
                                    hover:scale-105 duration-300 text-white
                                    font-black text-lg px-8 py-5 rounded-2xl shadow-2xl text-center">

                                    <i class="bi bi-arrow-left-circle-fill mr-3"></i>

                                    Kembali

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

    <script>

        const form = document.getElementById('scholarshipForm');

        form.addEventListener('submit', function (e) {

            const validationList = document.getElementById('validationList');
            const validationAlert = document.getElementById('validationAlert');

            validationList.innerHTML = '';

            let errors = [];

            // HAPUS ERROR LAMA
            document.querySelectorAll('input, textarea, select').forEach(field => {
                field.classList.remove('input-error');
            });

            // AMBIL FIELD
            const fields = {

                judul: 'Judul Beasiswa',
                provider: 'Provider',
                universitas: 'Universitas',
                negara: 'Negara',
                kota: 'Kota',
                bidang_studi: 'Bidang Studi',
                deskripsi: 'Deskripsi',
                benefit: 'Benefit',
                syarat: 'Persyaratan',
                dokumen: 'Dokumen',
                kategori: 'Kategori',
                bulan: 'Bulan',
                link_pendaftaran: 'Link Pendaftaran'

            };

            // VALIDASI KOSONG
            for (const key in fields) {

                const field = document.querySelector(`[name="${key}"]`);

                if (!field.value.trim()) {

                    errors.push(`${fields[key]} wajib diisi`);
                    field.classList.add('input-error');

                }

            }

            // VALIDASI SELECT
            ['jenjang', 'tipe'].forEach(name => {

                const field = document.querySelector(`[name="${name}"]`);

                if (field.value === '') {

                    errors.push(`${name} wajib dipilih`);
                    field.classList.add('input-error');

                }

            });

            // VALIDASI NUMBER
            const kuota = document.querySelector('[name="kuota"]');
            const ipk = document.querySelector('[name="minimum_ipk"]');
            const usia = document.querySelector('[name="usia_maksimal"]');

            if (!kuota.value || kuota.value <= 0) {

                errors.push('Kuota harus lebih dari 0');
                kuota.classList.add('input-error');

            }

            if (!ipk.value || ipk.value < 0 || ipk.value > 4) {

                errors.push('Minimum IPK harus antara 0 - 4');
                ipk.classList.add('input-error');

            }

            if (!usia.value || usia.value <= 0) {

                errors.push('Usia maksimal tidak valid');
                usia.classList.add('input-error');

            }

            // VALIDASI TANGGAL
            const mulai = document.querySelector('[name="tanggal_mulai"]');
            const selesai = document.querySelector('[name="tanggal_selesai"]');

            if (!mulai.value) {

                errors.push('Tanggal mulai wajib diisi');
                mulai.classList.add('input-error');

            }

            if (!selesai.value) {

                errors.push('Tanggal selesai wajib diisi');
                selesai.classList.add('input-error');

            }

            if (mulai.value && selesai.value && mulai.value > selesai.value) {

                errors.push('Tanggal mulai tidak boleh melebihi tanggal selesai');

                mulai.classList.add('input-error');
                selesai.classList.add('input-error');

            }

            // VALIDASI URL
            const link = document.querySelector('[name="link_pendaftaran"]');

            try {

                new URL(link.value);

            } catch {

                errors.push('Link pendaftaran tidak valid');
                link.classList.add('input-error');

            }

            // JIKA ADA ERROR
            if (errors.length > 0) {

                e.preventDefault();

                validationAlert.classList.remove('hidden');

                errors.forEach(error => {

                    validationList.innerHTML += `
                <li class="flex items-center gap-2">
                    <i class="bi bi-x-circle-fill text-red-300"></i>
                    ${error}
                </li>
            `;

                });

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            }

        });

    </script>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>