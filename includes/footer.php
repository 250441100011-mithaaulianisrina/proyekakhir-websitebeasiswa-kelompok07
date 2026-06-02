<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../config/app.php';

/* =========================================
   LOGIN CHECK
========================================= */

$isLogin = isset($_SESSION['login']);

$userId = $_SESSION['id'] ?? 0;

/* =========================================
   AMBIL PERTANYAAN USER
========================================= */

$dataPertanyaan = [];

if ($isLogin) {

    $queryPertanyaan = "
        SELECT *
        FROM pertanyaan_user
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ";

    $stmtPertanyaan = $conn->prepare($queryPertanyaan);

    $stmtPertanyaan->bindParam(':user_id', $userId);

    $stmtPertanyaan->execute();

    $dataPertanyaan = $stmtPertanyaan->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================================
   EDIT PERTANYAAN USER
========================================= */

if (isset($_POST['edit_pertanyaan'])) {

    $idPertanyaan = $_POST['id_pertanyaan'];

    $pertanyaanBaru = htmlspecialchars($_POST['pertanyaan_baru']);

    if ($pertanyaanBaru != '') {

        $updatePertanyaan = "
            UPDATE pertanyaan_user
            SET
                pertanyaan = :pertanyaan,
                status = 'Menunggu Jawaban',
                jawaban = ''
            WHERE id = :id
            AND user_id = :user_id
        ";

        $stmtUpdate = $conn->prepare($updatePertanyaan);

        $stmtUpdate->bindParam(':pertanyaan', $pertanyaanBaru);
        $stmtUpdate->bindParam(':id', $idPertanyaan);
        $stmtUpdate->bindParam(':user_id', $userId);

        $stmtUpdate->execute();

        echo "
        <script>

            alert('Pertanyaan berhasil diperbarui!');

            window.location.href = window.location.href;

        </script>
        ";

        exit;
    }
}

/* =========================================
   KIRIM PERTANYAAN
========================================= */

if (isset($_POST['kirim_pertanyaan'])) {

    if (!$isLogin) {

        echo <<<HTML
<script>

    // BACKGROUND OVERLAY
    const overlay = document.createElement('div');

    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100%';
    overlay.style.height = '100%';
    overlay.style.background = 'rgba(2,6,23,.75)';
    overlay.style.backdropFilter = 'blur(8px)';
    overlay.style.zIndex = '999999';
    overlay.style.display = 'flex';
    overlay.style.alignItems = 'center';
    overlay.style.justifyContent = 'center';
    overlay.style.opacity = '0';
    overlay.style.transition = '.4s ease';

    // POPUP BOX
    const popup = document.createElement('div');

    popup.style.width = '90%';
    popup.style.maxWidth = '430px';
    popup.style.background = 'linear-gradient(135deg,#0F172A,#111C44)';
    popup.style.border = '1px solid rgba(255,255,255,.08)';
    popup.style.borderRadius = '32px';
    popup.style.padding = '40px 32px';
    popup.style.textAlign = 'center';
    popup.style.boxShadow = '0 25px 80px rgba(0,0,0,.45)';
    popup.style.transform = 'scale(.7)';
    popup.style.transition = '.4s ease';

    popup.innerHTML = `
    
        <div style="
            width:90px;
            height:90px;
            margin:auto;
            border-radius:28px;
            background:linear-gradient(135deg,#22D3EE,#8B5CF6);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:42px;
            color:#020617;
            margin-bottom:24px;
            box-shadow:0 10px 30px rgba(34,211,238,.35);
        ">

            <i class="bi bi-shield-lock-fill"></i>

        </div>

        <h2 style="
            font-size:30px;
            font-weight:900;
            color:white;
            margin-bottom:16px;
        ">

            Login Diperlukan

        </h2>

        <p style="
            color:#CBD5E1;
            line-height:1.9;
            font-size:15px;
        ">

            Kamu harus login terlebih dahulu
            untuk mengirim pertanyaan kepada
            tim ScholarWorld.

        </p>

        <div style="
            margin-top:28px;
            padding:14px 20px;
            border-radius:18px;
            background:rgba(255,255,255,.05);
            color:#67E8F9;
            font-size:14px;
            border:1px solid rgba(255,255,255,.06);
        ">

            Mengarahkan ke halaman login...

        </div>

    `;

    overlay.appendChild(popup);

    document.body.appendChild(overlay);

    setTimeout(() => {

        overlay.style.opacity = '1';

        popup.style.transform = 'scale(1)';

    }, 50);

    // REDIRECT
    setTimeout(() => {

        window.location.href = 'login.php';

    }, 2500);

</script>
HTML;

        exit;
    }

    $nama = htmlspecialchars($_SESSION['nama']);
    $email = htmlspecialchars($_SESSION['email']);
    $pertanyaan = htmlspecialchars($_POST['pertanyaan']);

    if ($pertanyaan != '') {

        $insert = "
            INSERT INTO pertanyaan_user
            (
                user_id,
                nama,
                email,
                pertanyaan,
                jawaban,
                status
            )
            VALUES
            (
                :user_id,
                :nama,
                :email,
                :pertanyaan,
                '',
                'Menunggu Jawaban'
            )
        ";

        $stmt = $conn->prepare($insert);

        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':pertanyaan', $pertanyaan);

        $stmt->execute();

        echo "
        <script>
            alert('Pertanyaan berhasil dikirim ke tim ScholarWorld!');
            window.location.href = window.location.href;
        </script>
        ";
        exit;
    }
}

?>

<!-- =========================================
     FOOTER SCHOLARWORLD FULL PREMIUM
========================================= -->

<footer id="kontak" class="relative overflow-hidden
    bg-gradient-to-br
    from-[#050816]
    via-[#0F172A]
    to-[#111C44]
    text-white
    mt-24
    border-t border-white/10">

    <!-- =========================================
         BACKGROUND EFFECT
    ========================================= -->

    <div class="absolute inset-0 overflow-hidden pointer-events-none">

        <div class="absolute -top-20 -left-20
        w-[450px] h-[450px]
        bg-cyan-500/10
        blur-[140px]
        rounded-full animate-pulse">
        </div>

        <div class="absolute top-1/2 left-1/2
        -translate-x-1/2 -translate-y-1/2
        w-[600px] h-[600px]
        bg-blue-500/10
        blur-[180px]
        rounded-full">
        </div>

        <div class="absolute bottom-0 right-0
        w-[400px] h-[400px]
        bg-purple-500/10
        blur-[140px]
        rounded-full">
        </div>

    </div>

    <!-- =========================================
         ICON CDN
    ========================================= -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- =========================================
         STYLE
    ========================================= -->

    <style>
        html {
            scroll-behavior: smooth;
        }

        .footer-glass {

            background: rgba(255, 255, 255, .05);

            backdrop-filter: blur(20px);

            border: 1px solid rgba(255, 255, 255, .08);
        }

        .footer-hover {

            transition: .35s ease;
        }

        .footer-hover:hover {

            transform: translateY(-6px);
        }

        .chat-panel {

            transform: translateX(120%);

            transition: .45s ease;
        }

        .chat-panel.active {

            transform: translateX(0);
        }

        .popup-overlay {

            opacity: 0;
            visibility: hidden;

            transition: .4s ease;
        }

        .popup-overlay.active {

            opacity: 1;
            visibility: visible;
        }

        .popup-box {

            transform: scale(.7);

            transition: .4s ease;
        }

        .popup-overlay.active .popup-box {

            transform: scale(1);
        }

        .float-button {

            opacity: 0;
            visibility: hidden;

            transform: translateY(30px);

            transition: .35s ease;
        }

        .float-button.show {

            opacity: 1;
            visibility: visible;

            transform: translateY(0);
        }

        body::-webkit-scrollbar {

            width: 10px;
        }

        body::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #22D3EE,
                    #8B5CF6);

            border-radius: 999px;
        }
    </style>

    <!-- =========================================
         TOP CONTENT
    ========================================= -->

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-20">

        <!-- =========================================
             HEADER
        ========================================= -->

        <div class="text-center mb-20">

            <div class="inline-flex items-center gap-3
            px-7 py-3 rounded-full
            footer-glass mb-8">

                <span class="w-3 h-3 rounded-full
                bg-cyan-400 animate-pulse">
                </span>

                <span class="tracking-[0.25em]
                uppercase text-sm font-semibold text-cyan-200">

                    ScholarWorld Support Center

                </span>

            </div>

            <h1 class="text-5xl md:text-7xl
            font-black leading-tight">

                Hubungi Tim

                <span class="
                bg-gradient-to-r
                from-cyan-300
                via-blue-400
                to-purple-400
                bg-clip-text
                text-transparent">

                    ScholarWorld

                </span>

            </h1>

            <p class="max-w-4xl mx-auto
            text-slate-300 leading-9
            text-lg mt-10">

                ScholarWorld menyediakan layanan bantuan,
                konsultasi program scholarship,
                informasi universitas internasional,
                serta dukungan akademik untuk seluruh pengguna.
                Ajukan pertanyaanmu langsung kepada tim kami
                melalui fitur support interaktif modern berikut ini.

            </p>

        </div>

        <!-- =========================================
             ASK BOX
        ========================================= -->

        <div class="footer-glass
        rounded-[40px]
        p-8 md:p-12
        mb-24
        relative overflow-hidden">

            <div class="absolute top-0 right-0
            w-72 h-72
            bg-cyan-500/10
            blur-[120px]
            rounded-full">
            </div>

            <div class="grid lg:grid-cols-2 gap-12
            items-center relative z-10">

                <!-- =========================================
                     LEFT
                ========================================= -->

                <div>

                    <span class="uppercase tracking-[0.3em]
                    text-cyan-300 text-sm font-bold">

                        Interactive Scholarship Help

                    </span>

                    <h2 class="text-4xl md:text-5xl
                    font-black leading-tight mt-5">

                        Tanya Apa Saja Tentang

                        <span class="
                        bg-gradient-to-r
                        from-cyan-300
                        via-blue-400
                        to-purple-400
                        bg-clip-text
                        text-transparent">

                            Beasiswa

                        </span>

                    </h2>

                    <p class="text-slate-300
                    leading-8 mt-8 text-lg">

                        Kamu dapat bertanya seputar
                        pendaftaran beasiswa,
                        dokumen persyaratan,
                        universitas tujuan,
                        fully funded scholarship,
                        hingga konsultasi program internasional.

                    </p>

                    <!-- INFO BOX -->

                    <div class="grid md:grid-cols-2 gap-5 mt-10">

                        <!-- FAST RESPONSE -->

                        <div class="footer-glass
                        rounded-3xl p-6
                        footer-hover">

                            <div class="w-14 h-14 rounded-2xl
                            bg-cyan-400/15
                            flex items-center justify-center
                            text-cyan-300 text-2xl">

                                <i class="bi bi-chat-dots-fill"></i>

                            </div>

                            <h3 class="font-bold text-xl mt-5">

                                Fast Response

                            </h3>

                            <p class="text-slate-400
                            text-sm leading-7 mt-3">

                                Pertanyaan akan dijawab
                                langsung oleh admin ScholarWorld.

                            </p>

                        </div>

                        <!-- SECURE -->

                        <div class="footer-glass
                        rounded-3xl p-6
                        footer-hover">

                            <div class="w-14 h-14 rounded-2xl
                            bg-purple-400/15
                            flex items-center justify-center
                            text-purple-300 text-2xl">

                                <i class="bi bi-shield-check"></i>

                            </div>

                            <h3 class="font-bold text-xl mt-5">

                                Secure System

                            </h3>

                            <p class="text-slate-400
                            text-sm leading-7 mt-3">

                                Semua pertanyaan tersimpan
                                aman di sistem database ScholarWorld.

                            </p>

                        </div>

                    </div>

                </div>

                <!-- =========================================
                     RIGHT FORM
                ========================================= -->

                <div class="footer-glass
                rounded-[35px]
                p-8 border border-white/10">

                    <div class="flex items-center gap-4 mb-8">

                        <div class="w-16 h-16 rounded-3xl
                        bg-gradient-to-br
                        from-cyan-400
                        via-blue-500
                        to-purple-500
                        flex items-center justify-center
                        text-[#020617] text-3xl">

                            <i class="bi bi-send-fill"></i>

                        </div>

                        <div>

                            <h3 class="text-3xl font-black">

                                Kirim Pertanyaan

                            </h3>

                            <p class="text-slate-400 mt-1">

                                ScholarWorld Support Team

                            </p>

                        </div>

                    </div>

                    <!-- FORM -->

                    <form method="POST">

                        <textarea name="pertanyaan" rows="7"
                            placeholder="Tulis pertanyaanmu tentang beasiswa, universitas, atau scholarship internasional..."
                            class="w-full rounded-[28px]
                            bg-white/5
                            border border-white/10
                            px-6 py-5
                            outline-none
                            text-white
                            placeholder:text-slate-500
                            focus:border-cyan-400/40
                            resize-none"></textarea>

                        <button type="submit" name="kirim_pertanyaan" class="mt-6 w-full
                            inline-flex items-center justify-center gap-3
                            px-7 py-5 rounded-3xl
                            bg-gradient-to-r
                            from-cyan-400
                            via-blue-500
                            to-purple-500
                            text-[#020617]
                            font-black text-lg
                            hover:scale-[1.02]
                            duration-300">

                            <i class="bi bi-send-fill"></i>

                            Kirim Pertanyaan

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- =========================================
             FOOTER GRID
        ========================================= -->

        <div class="grid grid-cols-1
        md:grid-cols-2
        lg:grid-cols-[1.5fr_1fr_1fr_1fr]
        gap-12">

            <!-- =========================================
                 BRAND
            ========================================= -->

            <div>

                <div class="mb-6">

                    <h2 class="text-5xl font-black tracking-wide">

                        ScholarWorld

                    </h2>

                    <p class="text-sm text-cyan-200 mt-3 tracking-wide">

                        Scholarship Information Platform

                    </p>

                </div>

                <p class="text-gray-300
                leading-8 text-[15px]
                max-w-sm text-justify">

                    ScholarWorld merupakan platform informasi beasiswa modern
                    yang membantu mahasiswa menemukan berbagai program
                    beasiswa dalam negeri maupun luar negeri secara lengkap,
                    cepat, terpercaya, dan terstruktur.

                </p>

                <!-- STATS -->

                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div class="footer-glass
                    rounded-2xl p-4
                    footer-hover">

                        <h3 class="text-2xl font-bold text-cyan-300">

                            41+

                        </h3>

                        <p class="text-sm text-gray-300 mt-1">

                            Program Beasiswa

                        </p>

                    </div>

                    <div class="footer-glass
                    rounded-2xl p-4
                    footer-hover">

                        <h3 class="text-2xl font-bold text-cyan-300">

                            33+

                        </h3>

                        <p class="text-sm text-gray-300 mt-1">

                            Universitas Dunia

                        </p>

                    </div>

                </div>

                <!-- SOCIAL -->

                <div class="flex gap-4 mt-8">

                    <a href="https://www.instagram.com/scholarworld?igsh=MXRyZGFhb2s3Y3h4Mw==" target="_blank" class="w-11 h-11 rounded-2xl
                        border border-white/10
                        bg-white/10
                        backdrop-blur-md
                        hover:bg-cyan-400
                        hover:-translate-y-1
                        duration-300
                        flex items-center justify-center
                        text-lg shadow-lg">

                        <i class="bi bi-instagram"></i>

                    </a>

                    <a href="https://x.com/SJSUscholarwork" target="_blank" class="w-11 h-11 rounded-2xl
                        border border-white/10
                        bg-white/10
                        backdrop-blur-md
                        hover:bg-cyan-400
                        hover:-translate-y-1
                        duration-300
                        flex items-center justify-center
                        text-lg shadow-lg">

                        <i class="bi bi-twitter-x"></i>

                    </a>

                    <a href="https://www.facebook.com/share/1BQwFSPE1R/" target="_blank" class="w-11 h-11 rounded-2xl
                        border border-white/10
                        bg-white/10
                        backdrop-blur-md
                        hover:bg-cyan-400
                        hover:-translate-y-1
                        duration-300
                        flex items-center justify-center
                        text-lg shadow-lg">

                        <i class="bi bi-facebook"></i>

                    </a>

                    <a href="https://youtube.com/@scholarshipworld0?si=4TduJ_caZsAf9LFg" target="_blank" class="w-11 h-11 rounded-2xl
                        border border-white/10
                        bg-white/10
                        backdrop-blur-md
                        hover:bg-cyan-400
                        hover:-translate-y-1
                        duration-300
                        flex items-center justify-center
                        text-lg shadow-lg">

                        <i class="bi bi-youtube"></i>

                    </a>

                </div>

            </div>

            <!-- =========================================
                 NAVIGASI
            ========================================= -->

            <div>

                <h3 class="text-2xl font-black text-cyan-300">

                    Navigasi

                </h3>

                <div class="w-16 h-1 rounded-full
                bg-cyan-400 mt-4 mb-8">
                </div>

                <p class="text-sm text-gray-400
                leading-6 mb-6 text-justify">

                    Akses halaman utama ScholarWorld dengan mudah dan cepat.

                </p>

                <ul class="space-y-5 text-gray-300">

                    <li>

                        <a href="index.php" class="flex items-center gap-3
                            hover:text-cyan-300
                            hover:translate-x-1
                            duration-300">

                            <i class="bi bi-house-door-fill text-cyan-300"></i>

                            Home

                        </a>

                    </li>

                    <li>

                        <a href="beasiswa.php" class="flex items-center gap-3
                            hover:text-cyan-300
                            hover:translate-x-1
                            duration-300">

                            <i class="bi bi-mortarboard-fill text-cyan-300"></i>

                            Daftar Beasiswa

                        </a>

                    </li>

                    <li>

                        <a href="tentang.php" class="flex items-center gap-3
                            hover:text-cyan-300
                            hover:translate-x-1
                            duration-300">

                            <i class="bi bi-info-circle-fill text-cyan-300"></i>

                            Tentang Kami

                        </a>

                    </li>

                    <li>

                        <a href="#kontak" class="flex items-center gap-3
                            hover:text-cyan-300
                            hover:translate-x-1
                            duration-300">

                            <i class="bi bi-telephone-fill text-cyan-300"></i>

                            Kontak

                        </a>

                    </li>

                </ul>

            </div>

            <!-- =========================================
                 KATEGORI
            ========================================= -->

            <div>

                <h3 class="text-2xl font-black text-purple-300">

                    Kategori

                </h3>

                <div class="w-16 h-1 rounded-full
                bg-purple-400 mt-4 mb-8">
                </div>

                <p class="text-sm text-gray-400
                leading-6 mb-6 text-justify">

                    Temukan berbagai jenis program scholarship internasional.

                </p>

                <ul class="space-y-4 text-gray-300">

                    <li class="flex items-center gap-3
                    hover:text-cyan-300 duration-300">

                        <i class="bi bi-dot text-cyan-300 text-xl"></i>

                        Fully Funded

                    </li>

                    <li class="flex items-center gap-3
                    hover:text-cyan-300 duration-300">

                        <i class="bi bi-dot text-cyan-300 text-xl"></i>

                        Partially Funded

                    </li>

                    <li class="flex items-center gap-3
                    hover:text-cyan-300 duration-300">

                        <i class="bi bi-dot text-cyan-300 text-xl"></i>

                        Exchange Program

                    </li>

                    <li class="flex items-center gap-3
                    hover:text-cyan-300 duration-300">

                        <i class="bi bi-dot text-cyan-300 text-xl"></i>

                        Internship

                    </li>

                </ul>

            </div>

            <!-- =========================================
                 KONTAK
            ========================================= -->

            <div>

                <h3 class="text-2xl font-black text-pink-300">

                    Hubungi Kami

                </h3>

                <div class="w-16 h-1 rounded-full
                bg-pink-400 mt-4 mb-8">
                </div>

                <p class="text-sm text-gray-400
                leading-6 mb-6 text-justify">

                    Hubungi tim ScholarWorld untuk informasi,
                    bantuan, dan kerja sama lebih lanjut.

                </p>

                <div class="space-y-5">

                    <!-- EMAIL -->

                    <a href="mailto:scholarworld@gmail.com" class="flex items-start gap-4
                        text-gray-300
                        hover:text-cyan-300
                        duration-300 group">

                        <div class="w-11 h-11 rounded-2xl
                        bg-white/10
                        border border-white/10
                        flex items-center justify-center
                        group-hover:bg-cyan-400
                        duration-300">

                            <i class="bi bi-envelope-fill text-lg"></i>

                        </div>

                        <div>

                            <p class="text-sm text-gray-400">

                                Email

                            </p>

                            <p>

                                scholarworld@gmail.com

                            </p>

                        </div>

                    </a>

                    <!-- WHATSAPP -->

                    <a href="https://wa.me/6282220004944" target="_blank" class="flex items-start gap-4
                        text-gray-300
                        hover:text-cyan-300
                        duration-300 group">

                        <div class="w-11 h-11 rounded-2xl
                        bg-white/10
                        border border-white/10
                        flex items-center justify-center
                        group-hover:bg-cyan-400
                        duration-300">

                            <i class="bi bi-whatsapp text-lg"></i>

                        </div>

                        <div>

                            <p class="text-sm text-gray-400">

                                WhatsApp

                            </p>

                            <p>

                                082220004944

                            </p>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- =========================================
         COPYRIGHT
    ========================================= -->

    <div class="relative z-10">

        <div class="h-px w-full
        bg-gradient-to-r
        from-transparent
        via-white/20
        to-transparent mb-2">
        </div>

        <div class="max-w-7xl mx-auto
        px-6 py-6
        flex flex-col md:flex-row
        items-center justify-between gap-4
        text-sm text-gray-300">

            <p>

                © 2026 ScholarWorld. All Rights Reserved.

            </p>

            <p class="text-gray-400 text-center">

                Empowering Students Through Scholarship Opportunities.

            </p>

        </div>

    </div>

    <!-- =========================================
         FLOAT CHAT BUTTON
    ========================================= -->

    <button id="openChat" class="float-button fixed
        bottom-24 right-6 z-50
        w-16 h-16 rounded-full
        bg-gradient-to-r
        from-cyan-400
        via-blue-500
        to-purple-500
        shadow-2xl shadow-cyan-500/30
        hover:scale-110 duration-300
        flex items-center justify-center
        text-[#020617] text-3xl">

        <i class="bi bi-chat-dots-fill"></i>

    </button>

    <!-- =========================================
         BACK TO TOP
    ========================================= -->

    <a href="#top" id="backToTop" class="float-button fixed
        bottom-6 right-6 z-50
        w-14 h-14 rounded-full
        bg-gradient-to-r
        from-cyan-400
        via-blue-500
        to-purple-500
        hover:scale-110 duration-300
        flex items-center justify-center
        shadow-2xl shadow-cyan-500/30">

        <i class="bi bi-arrow-up
        text-2xl text-[#020617]"></i>

    </a>

    <!-- =========================================
     CHAT PANEL
========================================= -->

    <div id="chatPanel" class="chat-panel fixed
    top-0 right-0 z-[999]
    w-full md:w-[430px]
    h-screen
    bg-[#071226]
    border-l border-white/10
    shadow-2xl
    flex flex-col">

        <!-- =========================================
         TOP HEADER
    ========================================= -->

        <div class="flex items-center justify-between
    px-7 py-6 border-b border-white/10">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-3xl
            bg-gradient-to-r
            from-cyan-400
            to-purple-500
            flex items-center justify-center
            text-[#020617] text-2xl">

                    <i class="bi bi-chat-square-dots-fill"></i>

                </div>

                <div>

                    <h3 class="text-2xl font-black">

                        Pusat Pertanyaan

                    </h3>

                    <p class="text-slate-400 text-sm mt-1">

                        Riwayat pertanyaan user

                    </p>

                </div>

            </div>

            <button id="closeChat" class="text-3xl text-slate-400
            hover:text-white duration-300">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <!-- =========================================
         CHAT CONTENT
    ========================================= -->

        <div class="flex-1 overflow-y-auto px-5 py-6 space-y-6">

            <?php if (!$isLogin): ?>

                <!-- BELUM LOGIN -->

                <div class="text-center mt-20">

                    <div class="w-24 h-24 mx-auto
                rounded-full
                bg-white/5
                border border-white/10
                flex items-center justify-center
                text-5xl text-cyan-300">

                        <i class="bi bi-lock-fill"></i>

                    </div>

                    <h3 class="text-2xl font-black mt-6">

                        Login Diperlukan

                    </h3>

                    <p class="text-slate-400 leading-7 mt-4">

                        Login terlebih dahulu
                        untuk melihat pertanyaanmu.

                    </p>

                </div>

            <?php else: ?>

                <?php if (count($dataPertanyaan) > 0): ?>

                    <?php foreach ($dataPertanyaan as $row): ?>

                        <div class="space-y-4">

                            <!-- PERTANYAAN -->

                            <div class="flex justify-end">

                                <div class="max-w-[85%]
                                    rounded-[28px]
                                    rounded-br-md
                                    px-5 py-4
                                    bg-gradient-to-r
                                    from-cyan-400
                                    to-blue-500
                                    text-[#020617]">

                                    <div class="flex items-center justify-between mb-3 gap-3">

                                        <div class="flex items-center gap-2">

                                            <i class="bi bi-person-fill"></i>

                                            <span class="font-bold text-sm">

                                                Kamu

                                            </span>

                                        </div>

                                        <!-- BUTTON EDIT -->

                                        <?php if ($row['status'] != 'Sudah Dijawab'): ?>

                                            <button onclick="openEditModal(
                                                '<?= $row['id']; ?>',
                                                `<?= htmlspecialchars($row['pertanyaan'], ENT_QUOTES); ?>`
                                            )" class="w-9 h-9 rounded-xl
                                            bg-[#020617]/20
                                            hover:bg-[#020617]/40
                                            duration-300
                                            flex items-center justify-center
                                            text-[#020617]">

                                                <i class="bi bi-pencil-square"></i>

                                            </button>

                                        <?php endif; ?>

                                    </div>

                                    <p class="leading-7 text-[15px]">

                                        <?= nl2br(htmlspecialchars($row['pertanyaan'])) ?>

                                    </p>

                                </div>

                            </div>

                            <!-- JAWABAN -->

                            <div class="flex justify-start">

                                <div class="max-w-[85%]
                                    rounded-[28px]
                                    rounded-bl-md
                                    px-5 py-4
                                    bg-white/5
                                    border border-white/10
                                    backdrop-blur-xl">

                                    <div class="flex items-center gap-3 mb-3">

                                        <div class="w-10 h-10 rounded-2xl
                                            bg-gradient-to-r
                                            from-purple-400
                                            to-pink-400
                                            flex items-center justify-center
                                            text-[#020617]">

                                            <i class="bi bi-shield-fill-check"></i>

                                        </div>

                                        <div>

                                            <p class="font-bold text-white text-sm">

                                                Admin ScholarWorld

                                            </p>

                                            <p class="text-xs text-slate-400">

                                                <?= $row['status'] ?>

                                            </p>

                                        </div>

                                    </div>

                                    <?php if ($row['jawaban'] != ''): ?>

                                        <p class="text-slate-200
                                            leading-7 text-[15px]">

                                            <?= nl2br(htmlspecialchars($row['jawaban'])) ?>

                                        </p>

                                    <?php else: ?>

                                        <div class="flex items-center gap-3
                                            text-yellow-300 text-sm">

                                            <div class="w-3 h-3 rounded-full
                                              bg-yellow-400 animate-pulse"></div>

                                            Menunggu jawaban admin...

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <!-- BELUM ADA PERTANYAAN -->

                    <div class="text-center mt-20">

                        <div class="w-24 h-24 mx-auto
                            rounded-full
                            bg-white/5
                            border border-white/10
                            flex items-center justify-center
                            text-5xl text-cyan-300">

                            <i class="bi bi-chat-left-dots-fill"></i>

                        </div>

                        <h3 class="text-2xl font-black mt-6 text-white">

                            Belum Ada Pertanyaan

                        </h3>

                        <p class="text-slate-400 leading-7 mt-4">

                            Kamu belum mengirim pertanyaan apapun.

                        </p>

                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

    <!-- =========================================
     MODAL EDIT PERTANYAAN
========================================= -->

    <div id="editModal" class="fixed inset-0 z-[99999]
    bg-black/70 backdrop-blur-md
    hidden items-center justify-center p-5">

        <div class="w-full max-w-2xl
    rounded-[35px]
    bg-[#071226]
    border border-white/10
    shadow-2xl shadow-cyan-500/20
    overflow-hidden">

            <!-- HEADER -->

            <div class="p-8 border-b border-white/10">

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-4">

                        <div class="w-16 h-16 rounded-3xl
                    bg-gradient-to-r
                    from-cyan-400
                    to-purple-500
                    flex items-center justify-center
                    text-[#020617] text-3xl">

                            <i class="bi bi-pencil-square"></i>

                        </div>

                        <div>

                            <h2 class="text-3xl font-black text-white">

                                Edit Pertanyaan

                            </h2>

                            <p class="text-slate-400 mt-1">

                                Perbarui pertanyaan scholarship milikmu

                            </p>

                        </div>

                    </div>

                    <button onclick="closeEditModal()" class="text-3xl text-slate-400 hover:text-white duration-300">

                        <i class="bi bi-x-lg"></i>

                    </button>

                </div>

            </div>

            <!-- FORM -->

            <form method="POST" class="p-8">

                <input type="hidden" name="id_pertanyaan" id="editId">

                <div>

                    <label class="block
                text-sm font-semibold
                text-cyan-300 mb-4">

                        Pertanyaan Baru

                    </label>

                    <textarea name="pertanyaan_baru" id="editTextarea" rows="9" required class="w-full
                    rounded-[28px]
                    bg-white/5
                    border border-white/10
                    px-6 py-5
                    outline-none
                    resize-none
                    text-white
                    placeholder:text-slate-500
                    focus:border-cyan-400/40"></textarea>

                </div>

                <!-- BUTTON -->

                <div class="grid md:grid-cols-2 gap-5 mt-8">

                    <button type="button" onclick="closeEditModal()" class="py-5 rounded-3xl
                    bg-white/5
                    border border-white/10
                    text-white font-bold
                    hover:bg-white/10
                    duration-300">

                        Batal

                    </button>

                    <button type="submit" name="edit_pertanyaan"
                        onclick="return confirm('Simpan perubahan pertanyaan ini?')" class="py-5 rounded-3xl
                    bg-gradient-to-r
                    from-cyan-400
                    via-blue-500
                    to-purple-500
                    text-[#020617]
                    font-black
                    hover:scale-[1.02]
                    duration-300">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>
    <!-- =========================================
         JAVASCRIPT
    ========================================= -->

    <script>

        const openChat = document.getElementById('openChat');
        const closeChat = document.getElementById('closeChat');
        const chatPanel = document.getElementById('chatPanel');

        if (openChat) {

            openChat.addEventListener('click', () => {

                chatPanel.classList.add('active');

            });

        }

        if (closeChat) {

            closeChat.addEventListener('click', () => {

                chatPanel.classList.remove('active');

            });

        }

        /* =========================================
           FLOAT BUTTON ONLY FOOTER AREA
        ========================================= */

        const footer = document.getElementById('kontak');

        const floatButtons = document.querySelectorAll('.float-button');

        window.addEventListener('scroll', () => {

            const footerTop = footer.offsetTop;

            const scrollY = window.scrollY + window.innerHeight;

            if (scrollY >= footerTop + 150) {

                floatButtons.forEach(btn => {

                    btn.classList.add('show');

                });

            } else {

                floatButtons.forEach(btn => {

                    btn.classList.remove('show');

                });

            }

        });

        /* =========================================
   EDIT MODAL
========================================= */

        const editModal =
            document.getElementById('editModal');

        const editTextarea =
            document.getElementById('editTextarea');

        const editId =
            document.getElementById('editId');

        function openEditModal(id, pertanyaan) {

            editModal.classList.remove('hidden');

            editModal.classList.add('flex');

            editTextarea.value = pertanyaan;

            editId.value = id;
        }

        function closeEditModal() {

            editModal.classList.remove('flex');

            editModal.classList.add('hidden');
        }

    </script>

</footer>