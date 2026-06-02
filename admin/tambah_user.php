<?php

include '../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================
// CEK LOGIN
// ======================================

if (!isset($_SESSION['login'])) {

    header("Location: ../login.php");
    exit;
}

// ======================================
// CEK ROLE ADMIN
// ======================================

if ($_SESSION['role'] != 'admin') {

    header("Location: ../index.php");
    exit;
}

// ======================================
// VALIDASI ERROR
// ======================================

$error = [];

// ======================================
// TAMBAH ADMIN
// ======================================

if (isset($_POST['tambah'])) {

    $nama_lengkap = trim(htmlspecialchars($_POST['nama_lengkap']));
    $username = trim(htmlspecialchars($_POST['username']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password_input = $_POST['password'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $no_hp = trim(htmlspecialchars($_POST['no_hp']));
    $universitas = trim(htmlspecialchars($_POST['universitas']));
    $jurusan = trim(htmlspecialchars($_POST['jurusan']));
    $jenjang = $_POST['jenjang'];
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $bio = trim(htmlspecialchars($_POST['bio']));
    $status = $_POST['status'];

    // ======================================
    // VALIDASI INPUT
    // ======================================

    if ($nama_lengkap == '') {

        $error[] = "Nama lengkap wajib diisi!";
    }

    if ($username == '') {

        $error[] = "Username wajib diisi!";

    } elseif (strlen($username) < 4) {

        $error[] = "Username minimal 4 karakter!";
    }

    if ($email == '') {

        $error[] = "Email wajib diisi!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error[] = "Format email tidak valid!";
    }

    if ($password_input == '') {

        $error[] = "Password wajib diisi!";

    } elseif (strlen($password_input) < 8) {

        $error[] = "Password minimal 8 karakter!";
    }

    if ($jenis_kelamin == '') {

        $error[] = "Jenis kelamin wajib dipilih!";
    }

    if ($tanggal_lahir == '') {

        $error[] = "Tanggal lahir wajib diisi!";
    }

    if ($no_hp == '') {

        $error[] = "Nomor HP wajib diisi!";

    } elseif (!preg_match('/^[0-9]+$/', $no_hp)) {

        $error[] = "Nomor HP hanya boleh angka!";
    }

    if ($universitas == '') {

        $error[] = "Universitas wajib diisi!";
    }

    if ($jurusan == '') {

        $error[] = "Jurusan wajib diisi!";
    }

    if ($jenjang == '') {

        $error[] = "Jenjang wajib dipilih!";
    }

    if ($alamat == '') {

        $error[] = "Alamat wajib diisi!";
    }

    if ($bio == '') {

        $error[] = "Bio wajib diisi!";
    }

    if ($status == '') {

        $error[] = "Status wajib dipilih!";
    }

    // ======================================
    // VALIDASI USERNAME
    // ======================================

    $cekUsername = $conn->prepare("
        SELECT *
        FROM users
        WHERE username = :username
    ");

    $cekUsername->execute([
        'username' => $username
    ]);

    if ($cekUsername->rowCount() > 0) {

        $error[] = "Username sudah digunakan!";
    }

    // ======================================
    // VALIDASI EMAIL
    // ======================================

    $cekEmail = $conn->prepare("
        SELECT *
        FROM users
        WHERE email = :email
    ");

    $cekEmail->execute([
        'email' => $email
    ]);

    if ($cekEmail->rowCount() > 0) {

        $error[] = "Email sudah digunakan!";
    }

    // ======================================
    // VALIDASI FOTO
    // ======================================

    if ($_FILES['foto']['error'] == 4) {

        $error[] = "Foto admin wajib diupload!";

    } else {

        $namaFile = $_FILES['foto']['name'];
        $tmpName = $_FILES['foto']['tmp_name'];
        $sizeFile = $_FILES['foto']['size'];

        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];

        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, $ekstensiValid)) {

            $error[] = "Format foto harus JPG, JPEG, PNG, atau WEBP!";
        }

        if ($sizeFile > 5000000) {

            $error[] = "Ukuran foto maksimal 5MB!";
        }
    }

    // ======================================
    // JIKA TIDAK ADA ERROR
    // ======================================

    if (count($error) == 0) {

        $password = password_hash(
            $password_input,
            PASSWORD_DEFAULT
        );

        $namaBaru = time() . '_' . $namaFile;

        move_uploaded_file(
            $tmpName,
            '../assets/images/' . $namaBaru
        );

        $query = $conn->prepare("
            INSERT INTO users
            (
                nama_lengkap,
                username,
                email,
                password,
                role,
                foto,
                jenis_kelamin,
                tanggal_lahir,
                no_hp,
                universitas,
                jurusan,
                jenjang,
                alamat,
                bio,
                status,
                created_at
            )

            VALUES
            (
                :nama_lengkap,
                :username,
                :email,
                :password,
                'admin',
                :foto,
                :jenis_kelamin,
                :tanggal_lahir,
                :no_hp,
                :universitas,
                :jurusan,
                :jenjang,
                :alamat,
                :bio,
                :status,
                NOW()
            )
        ");

        $query->execute([

            'nama_lengkap' => $nama_lengkap,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'foto' => $namaBaru,
            'jenis_kelamin' => $jenis_kelamin,
            'tanggal_lahir' => $tanggal_lahir,
            'no_hp' => $no_hp,
            'universitas' => $universitas,
            'jurusan' => $jurusan,
            'jenjang' => $jenjang,
            'alamat' => $alamat,
            'bio' => $bio,
            'status' => $status

        ]);

        echo "

        <script>

            alert('Admin berhasil ditambahkan!');

            document.location.href = 'manage_users.php';

        </script>

        ";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Tambah Admin | ScholarWorld
    </title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
    <?php include '../includes/admin_navbar.php'; ?>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F0E47] via-[#272757] to-[#0047AB] pt-40 pb-24">

        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-400/20 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="max-w-3xl">

                <div
                    class="inline-flex items-center gap-3 bg-white/10 border border-white/10 px-5 py-3 rounded-full text-white backdrop-blur-md mb-8">

                    <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>

                    <span class="font-medium text-sm tracking-wide">
                        ScholarWorld Administration
                    </span>

                </div>

                <h1 class="text-5xl md:text-7xl font-black leading-tight text-white">

                    Tambah
                    <span class="text-[#42EAFF]">
                        Admin
                    </span>
                    <span class="text-[#FFBF00]">ScholarWorld</span>
                    Baru

                </h1>

                <p class="text-blue-100 text-lg leading-9 mt-8 max-w-2xl text-justify">

                    Tambahkan administrator baru untuk membantu mengelola
                    platform ScholarWorld secara aman, profesional,
                    dan terstruktur.

                </p>

            </div>

        </div>

    </section>

    <!-- FORM -->
    <section class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div
                class="bg-white rounded-[40px] shadow-[0_20px_60px_rgba(15,14,71,0.08)] border border-gray-100 overflow-hidden">

                <div class="p-10 border-b border-gray-100">

                    <h2 class="text-4xl font-black text-[#0F0E47]">
                        Form Tambah Admin
                    </h2>

                    <p class="text-gray-500 mt-3">
                        Lengkapi seluruh data administrator baru
                    </p>

                </div>

                <!-- VALIDASI ERROR -->
                <?php if (!empty($error)): ?>

                    <div class="mb-8 bg-red-50 border border-red-200 text-red-700 rounded-3xl p-6">

                        <div class="flex items-center gap-3 mb-4">

                            <i class="bi bi-exclamation-triangle-fill text-2xl"></i>

                            <h3 class="font-bold text-lg">
                                Terjadi Kesalahan!
                            </h3>

                        </div>

                        <ul class="space-y-2 ml-2">

                            <?php foreach ($error as $err): ?>

                                <li class="flex items-start gap-2">

                                    <span class="mt-1">
                                        •
                                    </span>

                                    <span>
                                        <?php echo $err; ?>
                                    </span>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="p-10">

                    <div class="grid lg:grid-cols-2 gap-8">

                        <!-- NAMA -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Nama Lengkap
                            </label>

                            <input type="text" name="nama_lengkap"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-cyan-200">

                        </div>

                        <!-- USERNAME -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Username
                            </label>

                            <input type="text" name="username"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-cyan-200">

                        </div>

                        <!-- EMAIL -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Email
                            </label>

                            <input type="email" name="email"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-cyan-200">

                        </div>

                        <!-- PASSWORD -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Password
                            </label>

                            <input type="password" name="password"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-cyan-200">

                        </div>

                        <!-- FOTO -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Foto Admin
                            </label>

                            <input type="file" name="foto"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                        </div>

                        <!-- JENIS KELAMIN -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                                <option value="">
                                    -- Pilih --
                                </option>

                                <option value="Laki-laki">
                                    Laki-laki
                                </option>

                                <option value="Perempuan">
                                    Perempuan
                                </option>

                            </select>

                        </div>

                        <!-- TANGGAL -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Tanggal Lahir
                            </label>

                            <input type="date" name="tanggal_lahir"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                        </div>

                        <!-- NO HP -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                No HP
                            </label>

                            <input type="text" name="no_hp"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                        </div>

                        <!-- UNIVERSITAS -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Universitas
                            </label>

                            <input type="text" name="universitas"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                        </div>

                        <!-- JURUSAN -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Jurusan
                            </label>

                            <input type="text" name="jurusan"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                        </div>

                        <!-- JENJANG -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Jenjang
                            </label>

                            <select name="jenjang"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                                <option value="">
                                    -- Pilih --
                                </option>
                                <option value="D2">D2</option>
                                <option value="D3">D3</option>
                                <option value="D4">D4</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                                <option value="Non-Degree">Non-Degree</option>

                            </select>

                        </div>

                        <!-- STATUS -->
                        <div>

                            <label class="font-semibold text-[#0F0E47] block mb-3">
                                Status
                            </label>

                            <select name="status"
                                class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4">

                                <option value="Aktif">
                                    Aktif
                                </option>

                                <option value="Tidak Aktif">
                                    Tidak Aktif
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- ALAMAT -->
                    <div class="mt-8">

                        <label class="font-semibold text-[#0F0E47] block mb-3">
                            Alamat
                        </label>

                        <textarea name="alamat" rows="4"
                            class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 resize-none"></textarea>

                    </div>

                    <!-- BIO -->
                    <div class="mt-8">

                        <label class="font-semibold text-[#0F0E47] block mb-3">
                            Bio
                        </label>

                        <textarea name="bio" rows="5"
                            class="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-5 py-4 resize-none"></textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        <button type="submit" name="tambah"
                            class="bg-gradient-to-r from-[#0047AB] to-[#57B9FF] hover:scale-105 duration-300 text-white font-bold px-10 py-5 rounded-2xl shadow-xl">

                            <i class="bi bi-person-plus-fill mr-2"></i>

                            Tambah Admin

                        </button>

                        <a href="users.php"
                            class="bg-gray-200 hover:bg-gray-300 duration-300 text-gray-700 font-bold px-10 py-5 rounded-2xl">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include '../includes/admin_footer.php'; ?>

</body>

</html>