<?php

session_start();

include '../config/app.php';

/* =========================================
   CEK LOGIN ADMIN
========================================= */

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {

    header("Location: ../index.php");
    exit;
}

/* =========================================
   JAWAB PERTANYAAN
========================================= */

if (isset($_POST['kirim_jawaban'])) {

    $id = $_POST['id'];
    $jawaban = htmlspecialchars($_POST['jawaban']);

    if ($jawaban != '') {

        $queryJawab = "
            UPDATE pertanyaan_user
            SET
                jawaban = :jawaban,
                status = 'Sudah Dijawab'
            WHERE id = :id
        ";

        $stmtJawab = $conn->prepare($queryJawab);

        $stmtJawab->bindParam(':jawaban', $jawaban);
        $stmtJawab->bindParam(':id', $id);

        $stmtJawab->execute();

        echo "
        <script>

            alert('Jawaban berhasil dikirim!');

            window.location.href='pertanyaan.php';

        </script>
        ";
    }
}

/* =========================================
   EDIT JAWABAN
========================================= */

if (isset($_POST['edit_jawaban'])) {

    $id = $_POST['id'];

    $jawaban = htmlspecialchars($_POST['jawaban']);

    if ($jawaban != '') {

        $queryEdit = "
            UPDATE pertanyaan_user
            SET
                jawaban = :jawaban,
                status = 'Sudah Dijawab'
            WHERE id = :id
        ";

        $stmtEdit = $conn->prepare($queryEdit);

        $stmtEdit->bindParam(':jawaban', $jawaban);
        $stmtEdit->bindParam(':id', $id);

        $stmtEdit->execute();

        echo "
        <script>

            alert('Jawaban berhasil diperbarui!');

            window.location.href='pertanyaan.php';

        </script>
        ";
    }
}

/* =========================================
   HAPUS PERTANYAAN
========================================= */

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $queryHapus = "
        DELETE FROM pertanyaan_user
        WHERE id = :id
    ";

    $stmtHapus = $conn->prepare($queryHapus);

    $stmtHapus->bindParam(':id', $id);

    $stmtHapus->execute();

    echo "
    <script>

        alert('Pertanyaan berhasil dihapus!');

        window.location.href='pertanyaan.php';

    </script>
    ";
}

/* =========================================
   AMBIL DATA PERTANYAAN
========================================= */

$query = "
    SELECT *
    FROM pertanyaan_user
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($query);

$stmt->execute();

$dataPertanyaan = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Admin Pertanyaan | ScholarWorld
    </title>

    <!-- TAILWIND -->

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GOOGLE FONT -->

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

        body {

            background:
                radial-gradient(circle at top left,
                    rgba(6, 182, 212, .15),
                    transparent 30%),

                radial-gradient(circle at bottom right,
                    rgba(139, 92, 246, .18),
                    transparent 30%),

                #020617;

            overflow-x: hidden;
        }

        ::-webkit-scrollbar {

            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background: linear-gradient(to bottom,
                    #22D3EE,
                    #8B5CF6);

            border-radius: 999px;
        }

        .glass {

            background: rgba(255, 255, 255, .05);

            backdrop-filter: blur(24px);

            border: 1px solid rgba(255, 255, 255, .08);
        }

        .cardHover {

            transition: .35s ease;
        }

        .cardHover:hover {

            transform: translateY(-6px);
        }
    </style>

</head>

<body class="text-white">

    <!-- NAVBAR -->

    <?php include '../includes/admin_navbar.php'; ?>

    <!-- =========================================
         WRAPPER
    ========================================= -->

    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- =========================================
             HEADER
        ========================================= -->

        <div class="relative overflow-hidden
        rounded-[40px]
        glass
        p-10 md:p-14 mb-10">

            <!-- GLOW -->

            <div class="absolute top-0 left-0
            w-[350px] h-[350px]
            bg-cyan-500/10
            blur-[120px]
            rounded-full">
            </div>

            <div class="absolute bottom-0 right-0
            w-[350px] h-[350px]
            bg-purple-500/10
            blur-[120px]
            rounded-full">
            </div>

            <div class="relative z-10">

                <div class="inline-flex items-center gap-3
                px-6 py-3 rounded-full
                bg-cyan-400/10
                border border-cyan-400/20
                mb-8">

                    <div class="w-3 h-3 rounded-full
                    bg-cyan-400 animate-pulse">
                    </div>

                    <span class="uppercase
                    tracking-[0.25em]
                    text-xs
                    text-cyan-300
                    font-bold">

                        ScholarWorld Administration Center

                    </span>

                </div>

                <h1 class="text-5xl md:text-7xl
                font-black leading-tight">

                    Kelola Seluruh

                    </br>

                    <span class="bg-gradient-to-r
                    from-cyan-300
                    via-blue-400
                    to-purple-400
                    bg-clip-text
                    text-transparent">

                        Pertanyaan User

                    </span>

                </h1>

                <p class="max-w-5xl
                text-slate-300
                leading-9
                text-lg mt-10">

                    Halaman administrator ini digunakan untuk melihat,
                    mengelola, membalas, serta memonitor seluruh aktivitas
                    pertanyaan pengguna ScholarWorld secara profesional.
                    Admin dapat memberikan respon cepat, memantau status
                    jawaban, serta menjaga kualitas layanan bantuan
                    scholarship agar tetap responsif, terpercaya,
                    modern, dan terorganisir dengan baik.

                </p>

                <!-- STATS -->

                <div class="grid md:grid-cols-3 gap-6 mt-12">

                    <!-- TOTAL -->

                    <div class="glass rounded-3xl p-6 cardHover">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-slate-400 text-sm">

                                    Total Pertanyaan

                                </p>

                                <h2 class="text-4xl font-black mt-3">

                                    <?= count($dataPertanyaan); ?>

                                </h2>

                            </div>

                            <div class="w-16 h-16 rounded-3xl
                            bg-cyan-400/15
                            text-cyan-300
                            flex items-center justify-center
                            text-3xl">

                                <i class="fa-solid fa-comments"></i>

                            </div>

                        </div>

                    </div>

                    <!-- SUDAH -->

                    <div class="glass rounded-3xl p-6 cardHover">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-slate-400 text-sm">

                                    Sudah Dijawab

                                </p>

                                <h2 class="text-4xl font-black mt-3 text-emerald-300">

                                    <?= count(array_filter($dataPertanyaan, fn($x) => $x['status'] == 'Sudah Dijawab')); ?>

                                </h2>

                            </div>

                            <div class="w-16 h-16 rounded-3xl
                            bg-emerald-400/15
                            text-emerald-300
                            flex items-center justify-center
                            text-3xl">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                        </div>

                    </div>

                    <!-- MENUNGGU -->

                    <div class="glass rounded-3xl p-6 cardHover">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-slate-400 text-sm">

                                    Menunggu Jawaban

                                </p>

                                <h2 class="text-4xl font-black mt-3 text-yellow-300">

                                    <?= count(array_filter($dataPertanyaan, fn($x) => $x['status'] == 'Menunggu Jawaban')); ?>

                                </h2>

                            </div>

                            <div class="w-16 h-16 rounded-3xl
                            bg-yellow-400/15
                            text-yellow-300
                            flex items-center justify-center
                            text-3xl">

                                <i class="fa-solid fa-clock"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- =========================================
             LIST PERTANYAAN
        ========================================= -->

        <div class="space-y-10">

            <?php foreach ($dataPertanyaan as $row): ?>

                <div class="glass
                rounded-[35px]
                overflow-hidden
                border border-white/10
                shadow-2xl shadow-cyan-500/5">

                    <!-- TOP -->

                    <div class="p-8 border-b border-white/10">

                        <div class="flex flex-col lg:flex-row
                        lg:items-center
                        lg:justify-between gap-6">

                            <!-- USER -->

                            <div class="flex items-start gap-5">

                                <div class="w-20 h-20 rounded-[28px]
                                bg-gradient-to-br
                                from-cyan-400
                                via-blue-500
                                to-purple-500
                                flex items-center justify-center
                                text-[#020617]
                                text-3xl
                                shadow-2xl shadow-cyan-500/20">

                                    <i class="fa-solid fa-user"></i>

                                </div>

                                <div>

                                    <h2 class="text-3xl font-black">

                                        <?= $row['nama']; ?>

                                    </h2>

                                    <p class="text-cyan-300 mt-2">

                                        <?= $row['email']; ?>

                                    </p>

                                    <div class="flex flex-wrap gap-3 mt-5">

                                        <span class="px-4 py-2 rounded-full
                                        bg-white/5
                                        border border-white/10
                                        text-sm text-slate-300">

                                            User ID :
                                            <?= $row['user_id']; ?>

                                        </span>

                                        <span class="px-4 py-2 rounded-full
                                        bg-white/5
                                        border border-white/10
                                        text-sm text-slate-300">

                                            <?= $row['created_at']; ?>

                                        </span>

                                    </div>

                                </div>

                            </div>

                            <!-- STATUS -->

                            <div>

                                <?php if ($row['status'] == 'Sudah Dijawab'): ?>

                                    <div class="inline-flex items-center gap-3
                                    px-6 py-4 rounded-2xl
                                    bg-emerald-500/10
                                    border border-emerald-400/20">

                                        <div class="w-3 h-3 rounded-full
                                        bg-emerald-400 animate-pulse">
                                        </div>

                                        <span class="font-bold text-emerald-300">

                                            Sudah Dijawab

                                        </span>

                                    </div>

                                <?php else: ?>

                                    <div class="inline-flex items-center gap-3
                                    px-6 py-4 rounded-2xl
                                    bg-yellow-500/10
                                    border border-yellow-400/20">

                                        <div class="w-3 h-3 rounded-full
                                        bg-yellow-400 animate-pulse">
                                        </div>

                                        <span class="font-bold text-yellow-300">

                                            Menunggu Jawaban

                                        </span>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                    <!-- CONTENT -->

                    <div class="grid lg:grid-cols-2 gap-0">

                        <!-- PERTANYAAN -->

                        <div class="p-8 border-r border-white/10">

                            <div class="flex items-center gap-4 mb-8">

                                <div class="w-16 h-16 rounded-3xl
                                bg-cyan-400/15
                                text-cyan-300
                                flex items-center justify-center
                                text-2xl">

                                    <i class="fa-solid fa-envelope-open-text"></i>

                                </div>

                                <div>

                                    <h3 class="text-3xl font-black">

                                        Pertanyaan User

                                    </h3>

                                    <p class="text-slate-400 mt-1">

                                        Pesan dan konsultasi scholarship

                                    </p>

                                </div>

                            </div>

                            <div class="glass
                            rounded-[28px]
                            p-7
                            leading-9
                            text-slate-200
                            text-[16px]">

                                <?= nl2br(htmlspecialchars($row['pertanyaan'])); ?>

                            </div>

                        </div>

                        <!-- JAWABAN -->

                        <div class="p-8">

                            <div class="flex items-center gap-4 mb-8">

                                <div class="w-16 h-16 rounded-3xl
                                bg-purple-400/15
                                text-purple-300
                                flex items-center justify-center
                                text-2xl">

                                    <i class="fa-solid fa-reply"></i>

                                </div>

                                <div>

                                    <h3 class="text-3xl font-black">

                                        Jawaban Admin

                                    </h3>

                                    <p class="text-slate-400 mt-1">

                                        Respon resmi dari ScholarWorld

                                    </p>

                                </div>

                            </div>

                            <?php if ($row['jawaban'] != ''): ?>

                                <form method="POST">

                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                    <textarea name="jawaban" rows="9" class="w-full
                                        rounded-[28px]
                                        bg-white/5
                                        border border-white/10
                                        px-6 py-5
                                        outline-none
                                        resize-none
                                        text-white
                                        placeholder:text-slate-500
                                        focus:border-cyan-400/40"><?= htmlspecialchars($row['jawaban']); ?></textarea>

                                    <!-- BUTTON ACTION -->

                                    <div class="grid md:grid-cols-2 gap-4 mt-6">

                                        <!-- EDIT -->

                                        <button type="submit" name="edit_jawaban"
                                            onclick="return confirm('Perbarui jawaban ini?')" class="inline-flex items-center justify-center gap-3
                                            px-7 py-5 rounded-3xl
                                            bg-gradient-to-r
                                            from-amber-400
                                            via-orange-500
                                            to-red-500
                                            text-white
                                            font-black text-lg
                                            hover:scale-[1.02]
                                            duration-300
                                            shadow-2xl shadow-orange-500/20">

                                            <i class="fa-solid fa-pen-to-square"></i>

                                            Edit Jawaban

                                        </button>

                                        <!-- HAPUS -->

                                        <a href="pertanyaan.php?hapus=<?= $row['id']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus pertanyaan ini?')" class="inline-flex items-center justify-center gap-3
                                            px-7 py-5 rounded-3xl
                                            bg-gradient-to-r
                                            from-rose-500
                                            via-pink-500
                                            to-red-500
                                            text-white
                                            font-black text-lg
                                            hover:scale-[1.02]
                                            duration-300
                                            shadow-2xl shadow-red-500/20">

                                            <i class="fa-solid fa-trash"></i>

                                            Hapus Pertanyaan

                                        </a>

                                    </div>

                                </form>

                            <?php else: ?>

                                <!-- FORM -->

                                <form method="POST">

                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                    <textarea name="jawaban" rows="9" required
                                        placeholder="Tulis jawaban profesional untuk membantu user mengenai pertanyaan scholarship, universitas, dokumen persyaratan, motivation letter, CV, interview, atau program internasional lainnya..."
                                        class="w-full
                                        rounded-[28px]
                                        bg-white/5
                                        border border-white/10
                                        px-6 py-5
                                        outline-none
                                        resize-none
                                        text-white
                                        placeholder:text-slate-500
                                        focus:border-cyan-400/40"></textarea>

                                    <button type="submit" name="kirim_jawaban"
                                        onclick="return confirm('Kirim jawaban sekarang?')" class="mt-6 w-full
                                        inline-flex items-center justify-center gap-4
                                        px-7 py-5 rounded-3xl
                                        bg-gradient-to-r
                                        from-cyan-400
                                        via-blue-500
                                        to-purple-500
                                        text-[#020617]
                                        font-black text-lg
                                        hover:scale-[1.02]
                                        duration-300
                                        shadow-2xl shadow-cyan-500/30">

                                        <i class="fa-solid fa-paper-plane"></i>

                                        Kirim Jawaban Sekarang

                                    </button>

                                    <a href="pertanyaan.php?hapus=<?= $row['id']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus pertanyaan ini?')" class="mt-4 w-full
                                        inline-flex items-center justify-center gap-4
                                        px-7 py-5 rounded-3xl
                                        bg-gradient-to-r
                                        from-rose-500
                                        via-pink-500
                                        to-red-500
                                        text-white
                                        font-black text-lg
                                        hover:scale-[1.02]
                                        duration-300
                                        shadow-2xl shadow-red-500/20">

                                        <i class="fa-solid fa-trash"></i>

                                        Hapus Pertanyaan User

                                    </a>

                                </form>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>