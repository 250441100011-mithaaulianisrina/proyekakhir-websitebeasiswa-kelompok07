<?php

include 'config/app.php';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Tentang | ScholarWorld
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
                linear-gradient(135deg,
                    #0f172a 0%,
                    #1e1b4b 35%,
                    #111827 100%);

            overflow-x: hidden;
        }

        .glass {

            background:
                rgba(255, 255, 255, 0.06);

            backdrop-filter:
                blur(18px);

            border:
                1px solid rgba(255, 255, 255, 0.08);
        }

        .gradient-text {

            background:
                linear-gradient(to right,
                    #c084fc,
                    #60a5fa,
                    #22d3ee);

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-glow {

            position: absolute;
            border-radius: 999px;
            filter: blur(120px);
            opacity: .25;
        }

        .card-hover {
            transition: .4s;
        }

        .card-hover:hover {

            transform:
                translateY(-10px);
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #8b5cf6,
                    #3b82f6);

            border-radius: 999px;
        }

        .shine-card {
            position: relative;
            overflow: hidden;
            transition: .45s ease;
        }

        .shine-card::before {

            content: "";

            position: absolute;

            top: -120%;
            left: -40%;

            width: 80px;
            height: 300%;

            background:
                rgba(255, 255, 255, .08);

            transform: rotate(25deg);

            transition: .7s;
        }

        .shine-card:hover::before {

            left: 140%;
        }

        .shine-card:hover {

            transform:
                translateY(-10px);

            border-color:
                rgba(255, 255, 255, .18);

            box-shadow:
                0 20px 60px rgba(0, 0, 0, .35);
        }

        .equal-card {
            min-height: 320px;
        }
    </style>

</head>

<body>

    <!-- BACKGROUND -->
    <div class="hero-glow
    bg-purple-500
    w-[350px] h-[350px]
    top-0 -left-20">
    </div>

    <div class="hero-glow
    bg-cyan-500
    w-[400px] h-[400px]
    bottom-0 right-0">
    </div>

    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>

    <!-- HERO -->
    <section class="pt-40 pb-28 relative">

        <div class="max-w-7xl
        mx-auto px-6">

            <div class="grid
            lg:grid-cols-2
            gap-14 items-start">

                <!-- LEFT -->
                <div>

                    <div class="inline-flex
                    items-center gap-3
                    px-6 py-3
                    rounded-full
                    glass
                    text-purple-200
                    mb-8">

                        <span class="w-3 h-3
                        bg-pink-400
                        rounded-full
                        animate-pulse">
                        </span>

                        About ScholarWorld

                    </div>

                    <h1 class="text-5xl
                    md:text-7xl
                    font-black
                    text-white
                    leading-tight">

                        Membantu
                        Mahasiswa

                        <span class="gradient-text">

                            Meraih
                            Pendidikan
                            Impian

                        </span>

                    </h1>

                    <p class="text-blue-100
                    text-lg
                    leading-9
                    mt-8">

                        ScholarWorld hadir sebagai platform
                        informasi beasiswa modern yang membantu
                        mahasiswa Indonesia menemukan peluang
                        pendidikan terbaik dari dalam maupun
                        luar negeri secara lebih mudah,
                        cepat, dan terpercaya.

                    </p>

                    <div class="flex
                    flex-wrap gap-5
                    mt-10">

                        <div class="glass
                        rounded-2xl
                        px-6 py-4">

                            <h3 class="text-3xl
                            font-black text-white">

                                41+

                            </h3>

                            <p class="text-cyan-200
                            mt-1">

                                Beasiswa Global

                            </p>

                        </div>

                        <div class="glass
                        rounded-2xl
                        px-6 py-4">

                            <h3 class="text-3xl
                            font-black text-white">

                                33+

                            </h3>

                            <p class="text-cyan-200
                            mt-1">

                                Universitas Dunia

                            </p>

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div>

                    <div class="glass
                    rounded-[42px]
                    p-8 md:p-10
                    relative overflow-hidden">

                        <!-- ORNAMENT -->
                        <div class="absolute
                        -top-24 -right-24
                        w-64 h-64
                        bg-purple-500/20
                        rounded-full
                        blur-3xl">
                        </div>

                        <div class="absolute
                        -bottom-24 -left-24
                        w-64 h-64
                        bg-cyan-500/20
                        rounded-full
                        blur-3xl">
                        </div>

                        <div class="grid
                        md:grid-cols-2
                        gap-6 relative">

                            <!-- CARD -->
                            <div class="glass
                            rounded-[30px]
                            p-8
                            equal-card
                            shine-card
                            flex flex-col">

                                <div class="w-16 h-16
                                rounded-2xl
                                bg-gradient-to-br
                                from-purple-400
                                to-pink-500
                                flex items-center
                                justify-center
                                text-white
                                text-2xl">

                                    <i class="fa-solid fa-lightbulb"></i>

                                </div>

                                <h3 class="text-white
                                text-2xl
                                font-bold
                                mt-7">

                                    Inovatif

                                </h3>

                                <p class="text-slate-300
                                leading-8
                                mt-5">

                                    ScholarWorld menghadirkan
                                    pengalaman pencarian beasiswa
                                    modern dengan tampilan yang
                                    nyaman, cepat, dan mudah
                                    dipahami oleh mahasiswa.

                                </p>

                            </div>

                            <!-- CARD -->
                            <div class="glass
                            rounded-[30px]
                            p-8
                            equal-card
                            shine-card
                            flex flex-col">

                                <div class="w-16 h-16
                                rounded-2xl
                                bg-gradient-to-br
                                from-cyan-400
                                to-blue-500
                                flex items-center
                                justify-center
                                text-white
                                text-2xl">

                                    <i class="fa-solid fa-earth-asia"></i>

                                </div>

                                <h3 class="text-white
                                text-2xl
                                font-bold
                                mt-7">

                                    Global

                                </h3>

                                <p class="text-slate-300
                                leading-8
                                mt-5">

                                    Menyediakan informasi
                                    universitas dan program
                                    beasiswa dari berbagai negara
                                    untuk membuka peluang pendidikan
                                    internasional lebih luas.

                                </p>

                            </div>

                            <!-- CARD -->
                            <div class="glass
                            rounded-[30px]
                            p-8
                            equal-card
                            shine-card
                            flex flex-col">

                                <div class="w-16 h-16
                                rounded-2xl
                                bg-gradient-to-br
                                from-emerald-400
                                to-teal-500
                                flex items-center
                                justify-center
                                text-white
                                text-2xl">

                                    <i class="fa-solid fa-shield-heart"></i>

                                </div>

                                <h3 class="text-white
                                text-2xl
                                font-bold
                                mt-7">

                                    Terpercaya

                                </h3>

                                <p class="text-slate-300
                                leading-8
                                mt-5">

                                    Informasi disusun secara rapi
                                    dan detail sehingga pengguna
                                    dapat mencari peluang beasiswa
                                    dengan lebih aman dan jelas.

                                </p>

                            </div>

                            <!-- CARD -->
                            <div class="glass
                            rounded-[30px]
                            p-8
                            equal-card
                            shine-card
                            flex flex-col">

                                <div class="w-16 h-16
                                rounded-2xl
                                bg-gradient-to-br
                                from-orange-400
                                to-red-500
                                flex items-center
                                justify-center
                                text-white
                                text-2xl">

                                    <i class="fa-solid fa-users"></i>

                                </div>

                                <h3 class="text-white
                                text-2xl
                                font-bold
                                mt-7">

                                    Supportive

                                </h3>

                                <p class="text-slate-300
                                    leading-8
                                    mt-5">

                                    Dibangun untuk membantu
                                    mahasiswa Indonesia berkembang,
                                    menemukan peluang baru,
                                    dan meraih pendidikan impian.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- VISI MISI -->
    <section class="pb-28">

        <div class="max-w-7xl
                 mx-auto px-6">

            <!-- HEADING -->
            <div class="text-center
                    max-w-4xl
                    mx-auto
                    mb-16">

                <h2 class="text-5xl
                    md:text-7xl
                    font-black
                    text-white
                    leading-tight">

                    <span class="text-purple-400">

                        Visi

                    </span>

                    <span class="text-white">

                        &

                    </span>

                    <span class="text-cyan-400">

                        Misi

                    </span>

                </h2>
                <p class="text-slate-300
                        text-lg
                        leading-9
                        mt-8">

                    ScholarWorld dibangun dengan tujuan
                    membantu mahasiswa Indonesia mendapatkan
                    akses informasi beasiswa dan pendidikan
                    global secara lebih mudah, modern,
                    terpercaya, dan nyaman digunakan.
                    Visi dan misi ini menjadi fondasi utama
                    dalam pengembangan platform agar mampu
                    memberikan manfaat nyata bagi generasi muda.

                </p>

            </div>

            <div class="grid
                    lg:grid-cols-2
                    gap-8">

                <!-- VISI -->

                <!-- VISI -->
                <div class="glass
            rounded-[40px]
            p-10
            shine-card">

                    <div class="flex
                items-center gap-5">

                        <div class="w-20 h-20
                    rounded-3xl
                    bg-gradient-to-br
                    from-purple-500
                    to-pink-500
                    flex items-center
                    justify-center
                    text-white
                    text-3xl">

                            <i class="fa-solid fa-eye"></i>

                        </div>

                        <div>

                            <p class="text-purple-300
                        font-semibold">

                                Vision

                            </p>

                            <h2 class="text-4xl
                        font-black text-white">

                                Visi

                            </h2>

                        </div>

                    </div>

                    <p class="text-slate-300
                text-lg
                leading-9
                mt-8">

                        Menjadi platform informasi
                        beasiswa digital terbaik
                        yang mampu membantu mahasiswa
                        Indonesia mendapatkan akses
                        pendidikan global secara lebih
                        mudah, cepat, modern,
                        dan terpercaya.

                    </p>

                    <p class="text-slate-300
                text-lg
                leading-9
                mt-6">

                        ScholarWorld ingin menjadi
                        tempat utama bagi pelajar
                        dan mahasiswa untuk menemukan
                        peluang pendidikan impian,
                        baik di dalam negeri maupun
                        luar negeri.

                    </p>

                </div>

                <!-- MISI -->
                <div class="glass
            rounded-[40px]
            p-10
            shine-card">

                    <div class="flex
                items-center gap-5">

                        <div class="w-20 h-20
                    rounded-3xl
                    bg-gradient-to-br
                    from-cyan-400
                    to-blue-500
                    flex items-center
                    justify-center
                    text-white
                    text-3xl">

                            <i class="fa-solid fa-bullseye"></i>

                        </div>

                        <div>

                            <p class="text-cyan-300
                        font-semibold">

                                Mission

                            </p>

                            <h2 class="text-4xl
                        font-black text-white">

                                Misi

                            </h2>

                        </div>

                    </div>

                    <div class="space-y-7 mt-8">

                        <div class="flex
                    items-start gap-4">

                            <div class="text-cyan-300
                        text-xl mt-1">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                            <p class="text-slate-300
                        text-lg
                        leading-8">

                                Menyediakan informasi
                                beasiswa yang lengkap,
                                terpercaya, dan mudah
                                dipahami oleh pengguna.

                            </p>

                        </div>

                        <div class="flex
                    items-start gap-4">

                            <div class="text-cyan-300
                        text-xl mt-1">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                            <p class="text-slate-300
                        text-lg
                        leading-8">

                                Membantu mahasiswa
                                menemukan universitas
                                dan peluang pendidikan
                                terbaik sesuai impian mereka.

                            </p>

                        </div>

                        <div class="flex
                    items-start gap-4">

                            <div class="text-cyan-300
                        text-xl mt-1">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                            <p class="text-slate-300
                        text-lg
                        leading-8">

                                Menghadirkan pengalaman
                                pencarian beasiswa modern
                                dengan desain yang nyaman,
                                responsif, dan interaktif.

                            </p>

                        </div>

                        <div class="flex
                    items-start gap-4">

                            <div class="text-cyan-300
                        text-xl mt-1">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                            <p class="text-slate-300
                        text-lg
                        leading-8">

                                Menjadi jembatan bagi
                                generasi muda Indonesia
                                untuk meraih pendidikan
                                tingkat global.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- KENAPA DIBUAT -->
    <section class="pb-24">

        <div class="max-w-7xl
        mx-auto px-6">

            <div class="text-center
            max-w-4xl
            mx-auto">

                <h2 class="text-5xl
                font-black text-white">

                    Kenapa
                    <span class="gradient-text">

                        ScholarWorld

                    </span>

                    Dibuat?

                </h2>

                <p class="text-blue-100
                text-lg
                leading-9
                mt-8">

                    Banyak mahasiswa kesulitan menemukan
                    informasi beasiswa yang jelas,
                    terpercaya, dan mudah dipahami.
                    Karena itu ScholarWorld hadir untuk
                    menjadi pusat informasi beasiswa
                    modern dengan tampilan yang nyaman,
                    informatif, dan mudah diakses.

                </p>

            </div>

        </div>

    </section>

    <!-- TARGET -->
    <section class="pb-28">

        <div class="max-w-7xl
        mx-auto px-6">

            <div class="mb-14">

                <h2 class="text-5xl
                font-black text-white">

                    Target Pengguna

                </h2>

                <p class="text-blue-100
                text-lg mt-5">

                    ScholarWorld dirancang untuk berbagai
                    kalangan pelajar dan mahasiswa.

                </p>

            </div>

            <div class="grid
            md:grid-cols-2
            xl:grid-cols-4
            gap-7">

                <!-- CARD -->
                <div class="glass
                rounded-[35px]
                p-8
                card-hover">

                    <div class="w-16 h-16
                    rounded-2xl
                    bg-gradient-to-br
                    from-pink-500
                    to-purple-500
                    flex items-center
                    justify-center
                    text-white
                    text-2xl">

                        <i class="fa-solid fa-school"></i>

                    </div>

                    <h3 class="text-white
                    text-2xl
                    font-bold
                    mt-7">

                        Siswa SMA

                    </h3>

                    <p class="text-blue-100
                    leading-8
                    mt-4">

                        Mencari peluang kuliah dan
                        beasiswa setelah lulus sekolah.

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass
                rounded-[35px]
                p-8
                card-hover">

                    <div class="w-16 h-16
                    rounded-2xl
                    bg-gradient-to-br
                    from-cyan-400
                    to-blue-500
                    flex items-center
                    justify-center
                    text-white
                    text-2xl">

                        <i class="fa-solid fa-user-graduate"></i>

                    </div>

                    <h3 class="text-white
                    text-2xl
                    font-bold
                    mt-7">

                        Mahasiswa

                    </h3>

                    <p class="text-blue-100
                    leading-8
                    mt-4">

                        Menemukan beasiswa exchange,
                        riset, dan studi lanjut.

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass
                rounded-[35px]
                p-8
                card-hover">

                    <div class="w-16 h-16
                    rounded-2xl
                    bg-gradient-to-br
                    from-emerald-400
                    to-teal-500
                    flex items-center
                    justify-center
                    text-white
                    text-2xl">

                        <i class="fa-solid fa-book-open"></i>

                    </div>

                    <h3 class="text-white
                    text-2xl
                    font-bold
                    mt-7">

                        Fresh Graduate

                    </h3>

                    <p class="text-blue-100
                    leading-8
                    mt-4">

                        Melanjutkan pendidikan
                        pascasarjana dengan bantuan dana.

                    </p>

                </div>

                <!-- CARD -->
                <div class="glass
                rounded-[35px]
                p-8
                card-hover">

                    <div class="w-16 h-16
                    rounded-2xl
                    bg-gradient-to-br
                    from-orange-400
                    to-red-500
                    flex items-center
                    justify-center
                    text-white
                    text-2xl">

                        <i class="fa-solid fa-earth-americas"></i>

                    </div>

                    <h3 class="text-white
                    text-2xl
                    font-bold
                    mt-7">

                        Global Learner

                    </h3>

                    <p class="text-blue-100
                    leading-8
                    mt-4">

                        Menjelajahi peluang pendidikan
                        internasional secara luas.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

</body>

</html>