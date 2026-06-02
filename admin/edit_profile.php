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

    header("Location: ../login.php");
    exit;

}

// ======================================
// AMBIL DATA ADMIN
// ======================================

$id_admin = $_SESSION['id_user'];

$query = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id_admin
]);

$admin = $query->fetch();

// ======================================
// VALIDASI DATA ADMIN
// ======================================

if (!$admin) {

    echo "Data admin tidak ditemukan.";
    exit;

}

// ======================================
// VARIABLE
// ======================================

$errors = [];

$success = "";

// ======================================
// UPDATE PROFILE
// ======================================

if (isset($_POST['update_profile'])) {

    // ======================================
    // AMBIL DATA
    // ======================================

    $nama_lengkap =
        trim($_POST['nama_lengkap']);

    $username =
        trim($_POST['username']);

    $email =
        trim($_POST['email']);

    $password =
        trim($_POST['password']);

    $confirm_password =
        trim($_POST['confirm_password']);

    $jenis_kelamin =
        trim($_POST['jenis_kelamin']);

    $tanggal_lahir =
        trim($_POST['tanggal_lahir']);

    $no_hp =
        trim($_POST['no_hp']);

    $universitas =
        trim($_POST['universitas']);

    $jurusan =
        trim($_POST['jurusan']);

    $jenjang =
        trim($_POST['jenjang']);

    $alamat =
        trim($_POST['alamat']);

    $bio =
        trim($_POST['bio']);

    $status =
        trim($_POST['status']);

    // ======================================
    // VALIDASI NAMA
    // ======================================

    if (empty($nama_lengkap)) {

        $errors['nama_lengkap'] =
            "Nama lengkap wajib diisi.";

    } elseif (strlen($nama_lengkap) < 3) {

        $errors['nama_lengkap'] =
            "Nama lengkap minimal 3 karakter.";

    }

    // ======================================
    // VALIDASI USERNAME
    // ======================================

    if (empty($username)) {

        $errors['username'] =
            "Username wajib diisi.";

    } elseif (preg_match('/\s/', $username)) {

        $errors['username'] =
            "Username tidak boleh mengandung spasi.";

    } elseif (strlen($username) < 4) {

        $errors['username'] =
            "Username minimal 4 karakter.";

    }

    // ======================================
    // VALIDASI EMAIL
    // ======================================

    if (empty($email)) {

        $errors['email'] =
            "Email wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors['email'] =
            "Format email tidak valid.";

    }

    // ======================================
    // VALIDASI PASSWORD
    // ======================================

    if (!empty($password)) {

        if (strlen($password) < 8) {

            $errors['password'] =
                "Password minimal 8 karakter.";

        }

        if (empty($confirm_password)) {

            $errors['confirm_password'] =
                "Konfirmasi password wajib diisi.";

        } elseif ($password != $confirm_password) {

            $errors['confirm_password'] =
                "Konfirmasi password tidak sama.";

        }

    }

    // ======================================
    // VALIDASI NO HP
    // ======================================

    if (empty($no_hp)) {

        $errors['no_hp'] =
            "Nomor HP wajib diisi.";

    }

    // ======================================
    // VALIDASI BIO
    // ======================================

    if (strlen($bio) < 20) {

        $errors['bio'] =
            "Bio minimal 20 karakter.";

    }

    // ======================================
    // CEK EMAIL DUPLICATE
    // ======================================

    $cekEmail = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = :email
        AND id != :id
    ");

    $cekEmail->execute([
        'email' => $email,
        'id' => $id_admin
    ]);

    if ($cekEmail->fetch()) {

        $errors['email'] =
            "Email sudah digunakan.";

    }

    // ======================================
    // CEK USERNAME DUPLICATE
    // ======================================

    $cekUsername = $conn->prepare("
        SELECT id
        FROM users
        WHERE username = :username
        AND id != :id
    ");

    $cekUsername->execute([
        'username' => $username,
        'id' => $id_admin
    ]);

    if ($cekUsername->fetch()) {

        $errors['username'] =
            "Username sudah digunakan.";

    }

    // ======================================
    // VALIDASI FOTO
    // ======================================

    $foto = $admin['foto'];

    if (!empty($_FILES['foto']['name'])) {

        $namaFile =
            $_FILES['foto']['name'];

        $tmpName =
            $_FILES['foto']['tmp_name'];

        $size =
            $_FILES['foto']['size'];

        $ext =
            strtolower(pathinfo(
                $namaFile,
                PATHINFO_EXTENSION
            ));

        $allowed =
            ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {

            $errors['foto'] =
                "Format foto tidak didukung.";

        } elseif ($size > 2 * 1024 * 1024) {

            $errors['foto'] =
                "Ukuran foto maksimal 2MB.";

        } else {

            $foto =
                time() . '_' . $namaFile;

            move_uploaded_file(
                $tmpName,
                "../assets/images/" . $foto
            );

        }

    }

    // ======================================
    // JIKA TIDAK ADA ERROR
    // ======================================

    if (empty($errors)) {

        // ======================================
        // UPDATE DENGAN PASSWORD
        // ======================================

        if (!empty($password)) {

            $hashPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $update = $conn->prepare("
                UPDATE users
                SET
                    nama_lengkap = :nama_lengkap,
                    username = :username,
                    email = :email,
                    password = :password,
                    foto = :foto,
                    jenis_kelamin = :jenis_kelamin,
                    tanggal_lahir = :tanggal_lahir,
                    no_hp = :no_hp,
                    universitas = :universitas,
                    jurusan = :jurusan,
                    jenjang = :jenjang,
                    alamat = :alamat,
                    bio = :bio,
                    status = :status
                WHERE id = :id
            ");

            $update->execute([

                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'email' => $email,
                'password' => $hashPassword,
                'foto' => $foto,
                'jenis_kelamin' => $jenis_kelamin,
                'tanggal_lahir' => $tanggal_lahir,
                'no_hp' => $no_hp,
                'universitas' => $universitas,
                'jurusan' => $jurusan,
                'jenjang' => $jenjang,
                'alamat' => $alamat,
                'bio' => $bio,
                'status' => $status,
                'id' => $id_admin

            ]);

        } else {

            // ======================================
            // UPDATE TANPA PASSWORD
            // ======================================

            $update = $conn->prepare("
                UPDATE users
                SET
                    nama_lengkap = :nama_lengkap,
                    username = :username,
                    email = :email,
                    foto = :foto,
                    jenis_kelamin = :jenis_kelamin,
                    tanggal_lahir = :tanggal_lahir,
                    no_hp = :no_hp,
                    universitas = :universitas,
                    jurusan = :jurusan,
                    jenjang = :jenjang,
                    alamat = :alamat,
                    bio = :bio,
                    status = :status
                WHERE id = :id
            ");

            $update->execute([

                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'email' => $email,
                'foto' => $foto,
                'jenis_kelamin' => $jenis_kelamin,
                'tanggal_lahir' => $tanggal_lahir,
                'no_hp' => $no_hp,
                'universitas' => $universitas,
                'jurusan' => $jurusan,
                'jenjang' => $jenjang,
                'alamat' => $alamat,
                'bio' => $bio,
                'status' => $status,
                'id' => $id_admin

            ]);

        }

        // ======================================
        // UPDATE SESSION
        // ======================================

        $_SESSION['nama_lengkap'] =
            $nama_lengkap;

        $_SESSION['username'] =
            $username;

        $_SESSION['email'] =
            $email;

        $_SESSION['foto'] =
            $foto;

        // ======================================
        // SUCCESS
        // ======================================

        $success =
            "Profile admin berhasil diperbarui.";

        // REFRESH DATA ADMIN

        $query->execute([
            'id' => $id_admin
        ]);

        $admin = $query->fetch();

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Edit Profile Admin | ScholarWorld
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

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {

            overflow-x: hidden;

            background:
                linear-gradient(135deg,
                    #0F0E47 0%,
                    #272757 30%,
                    #0047AB 65%,
                    #57B9FF 100%);

        }

        .glass {

            background:
                rgba(255, 255, 255, .10);

            border:
                1px solid rgba(255, 255, 255, .15);

            backdrop-filter:
                blur(20px);

            box-shadow:
                0 10px 40px rgba(0, 0, 0, .25);

        }

        .input {

            width: 100%;

            padding: 18px 22px;

            border-radius: 22px;

            outline: none;

            color: white;

            background:
                rgba(255, 255, 255, .08);

            border:
                1px solid rgba(255, 255, 255, .12);

            transition: .3s;

        }

        .input:focus {

            border-color: #90D5FF;

            box-shadow:
                0 0 0 5px rgba(144, 213, 255, .18);

        }

        .input::placeholder {

            color: #dbeafe;

        }

        select.input option {

            background: #1e1b4b;
            color: white;

        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .25;

        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {

            background:
                linear-gradient(to bottom,
                    #90D5FF,
                    #57B9FF);

            border-radius: 999px;

        }
    </style>

</head>

<body>

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-300 w-[400px] h-[400px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <div class="glow bg-purple-500 w-[300px] h-[300px] top-1/2 left-1/2">
    </div>

    <!-- CONTENT -->
    <section class="py-20 relative z-10">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="mb-12">

                <a href="profile.php"
                    class="inline-flex items-center gap-3 text-cyan-100 hover:text-white duration-300 mb-7">

                    <i class="fa-solid fa-arrow-left"></i>

                    Kembali ke Profile Admin

                </a>

                <div class="flex flex-wrap items-center justify-between gap-6">

                    <div>

                        <div class="inline-flex items-center gap-3
                            bg-white/10
                            border border-white/10
                            px-5 py-3 rounded-full
                            text-cyan-100 mb-6">

                            <i class="fa-solid fa-shield-halved"></i>

                            Administrator Settings Panel

                        </div>

                        <h1 class="text-5xl font-black text-white leading-tight">

                            Edit Profile Admin

                        </h1>

                        <p class="text-blue-100 mt-5 text-lg max-w-3xl leading-8">

                            Kelola seluruh data administrator ScholarWorld
                            mulai dari informasi personal, keamanan akun,
                            hingga foto profile dengan tampilan modern dan premium.

                        </p>

                    </div>

                </div>

            </div>

            <!-- FORM -->
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="grid xl:grid-cols-[420px_1fr] gap-10">

                    <!-- SIDEBAR -->
                    <div class="space-y-8">

                        <!-- PROFILE CARD -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="text-center">

                                <div class="relative inline-block">

                                    <img id="previewImage" src="../assets/images/<?php echo $admin['foto']; ?>" class="w-56 h-56 rounded-full
                                        object-cover object-top
                                        border-[6px]
                                        border-cyan-300
                                        shadow-[0_20px_60px_rgba(144,213,255,.45)]">

                                    <div class="absolute bottom-4 right-4
                                        w-12 h-12 rounded-full
                                        bg-emerald-400
                                        border-4 border-[#272757]
                                        flex items-center justify-center
                                        text-[#0F0E47]">

                                        <i class="fa-solid fa-check"></i>

                                    </div>

                                </div>

                                <h2 class="text-3xl font-black text-white mt-8">

                                    <?php echo $admin['nama_lengkap']; ?>

                                </h2>

                                <p class="text-cyan-100 mt-2 text-lg">

                                    <?php echo $admin['username']; ?>

                                </p>

                                <div class="inline-flex items-center gap-3
                                    mt-6 px-5 py-3 rounded-full
                                    bg-emerald-400/15 border border-emerald-300/20
                                    text-emerald-200 text-sm font-semibold">

                                    <span class="w-3 h-3 bg-emerald-400 rounded-full animate-pulse">
                                    </span>

                                    <?php echo $admin['status']; ?>

                                </div>

                            </div>

                            <!-- UPLOAD -->
                            <div class="mt-10">

                                <label class="text-white font-semibold block mb-4">

                                    Upload Foto Baru

                                </label>

                                <input type="file" name="foto" id="foto" class="input">

                                <?php if (isset($errors['foto'])): ?>

                                    <p class="text-red-200 mt-3 text-sm">

                                        <?php echo $errors['foto']; ?>

                                    </p>

                                <?php endif; ?>

                            </div>

                            <!-- SECURITY -->
                            <div class="mt-8 rounded-3xl
                                bg-gradient-to-r
                                from-cyan-400/10
                                via-blue-500/10
                                to-purple-500/10
                                border border-white/10
                                p-6">

                                <div class="flex items-start gap-4">

                                    <div class="w-14 h-14 rounded-2xl
                                        bg-cyan-300/20
                                        flex items-center justify-center
                                        text-cyan-100 text-xl">

                                        <i class="fa-solid fa-lock"></i>

                                    </div>

                                    <div>

                                        <h3 class="text-white font-bold text-lg">

                                            Security Center

                                        </h3>

                                        <p class="text-blue-100 text-sm leading-7 mt-2">

                                            Gunakan password yang kuat dan
                                            rutin perbarui data administrator
                                            untuk menjaga keamanan sistem.

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- FORM CONTENT -->
                    <div class="space-y-8">

                        <!-- PERSONAL -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="flex items-center gap-5 mb-10">

                                <div class="w-16 h-16 rounded-3xl
                                    bg-gradient-to-br
                                    from-cyan-300 to-blue-500
                                    flex items-center justify-center
                                    text-[#0F0E47]
                                    text-2xl shadow-xl">

                                    <i class="fa-solid fa-user"></i>

                                </div>

                                <div>

                                    <h2 class="text-3xl font-black text-white">

                                        Informasi Personal

                                    </h2>

                                    <p class="text-blue-100 mt-1">

                                        Kelola data utama administrator

                                    </p>

                                </div>

                            </div>

                            <div class="grid md:grid-cols-2 gap-7">

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Nama Lengkap
                                    </label>

                                    <input type="text" name="nama_lengkap" value="<?php echo $admin['nama_lengkap']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Username
                                    </label>

                                    <input type="text" name="username" value="<?php echo $admin['username']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Email
                                    </label>

                                    <input type="email" name="email" value="<?php echo $admin['email']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Nomor HP
                                    </label>

                                    <input type="text" name="no_hp" value="<?php echo $admin['no_hp']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Jenis Kelamin
                                    </label>

                                    <select name="jenis_kelamin" class="input">

                                        <option value="Laki-laki" <?php if ($admin['jenis_kelamin'] == 'Laki-laki')
                                            echo 'selected'; ?>>

                                            Laki-laki

                                        </option>

                                        <option value="Perempuan" <?php if ($admin['jenis_kelamin'] == 'Perempuan')
                                            echo 'selected'; ?>>

                                            Perempuan

                                        </option>

                                    </select>

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Tanggal Lahir
                                    </label>

                                    <input type="date" name="tanggal_lahir"
                                        value="<?php echo $admin['tanggal_lahir']; ?>" class="input">

                                </div>

                            </div>

                        </div>

                        <!-- AKADEMIK -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="flex items-center gap-5 mb-10">

                                <div class="w-16 h-16 rounded-3xl
                                    bg-gradient-to-br
                                    from-purple-300 to-blue-500
                                    flex items-center justify-center
                                    text-[#0F0E47]
                                    text-2xl shadow-xl">

                                    <i class="fa-solid fa-building-columns"></i>

                                </div>

                                <div>

                                    <h2 class="text-3xl font-black text-white">

                                        Informasi Akademik

                                    </h2>

                                    <p class="text-blue-100 mt-1">

                                        Data universitas dan pendidikan

                                    </p>

                                </div>

                            </div>

                            <div class="grid md:grid-cols-2 gap-7">

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Universitas
                                    </label>

                                    <input type="text" name="universitas" value="<?php echo $admin['universitas']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Jurusan
                                    </label>

                                    <input type="text" name="jurusan" value="<?php echo $admin['jurusan']; ?>"
                                        class="input">

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Jenjang
                                    </label>

                                    <select name="jenjang" class="input">

                                        <option value="D2" <?php if ($admin['jenjang'] == 'D2')
                                            echo 'selected'; ?>>
                                            D2
                                        </option>

                                        <option value="D3" <?php if ($admin['jenjang'] == 'D3')
                                            echo 'selected'; ?>>
                                            D3
                                        </option>

                                        <option value="D4" <?php if ($admin['jenjang'] == 'D4')
                                            echo 'selected'; ?>>
                                            D4
                                        </option>

                                        <option value="S1" <?php if ($admin['jenjang'] == 'S1')
                                            echo 'selected'; ?>>
                                            S1
                                        </option>

                                        <option value="S2" <?php if ($admin['jenjang'] == 'S2')
                                            echo 'selected'; ?>>
                                            S2
                                        </option>

                                        <option value="S3" <?php if ($admin['jenjang'] == 'S3')
                                            echo 'selected'; ?>>
                                            S3
                                        </option>

                                        <option value="S3" <?php if ($admin['jenjang'] == 'S3')
                                            echo 'selected'; ?>>
                                            S3
                                        </option>

                                        <option value="Non-Degree" <?php if ($admin['jenjang'] == 'Non-Degree')
                                            echo 'selected'; ?>>
                                            Non-Degree
                                        </option>

                                    </select>

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Status Akun
                                    </label>

                                    <select name="status" class="input">

                                        <option value="Aktif" <?php if ($admin['status'] == 'Aktif')
                                            echo 'selected'; ?>>

                                            Aktif

                                        </option>

                                        <option value="Nonaktif" <?php if ($admin['status'] == 'Nonaktif')
                                            echo 'selected'; ?>>

                                            Nonaktif

                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <!-- BIO -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="grid md:grid-cols-2 gap-7">

                                <div class="md:col-span-2">

                                    <label class="text-white block mb-3 font-semibold">
                                        Alamat Lengkap
                                    </label>

                                    <textarea name="alamat" rows="4"
                                        class="input"><?php echo $admin['alamat']; ?></textarea>

                                </div>

                                <div class="md:col-span-2">

                                    <label class="text-white block mb-3 font-semibold">
                                        Bio Administrator
                                    </label>

                                    <textarea name="bio" rows="6" class="input"><?php echo $admin['bio']; ?></textarea>

                                </div>

                            </div>

                        </div>

                        <!-- PASSWORD -->
                        <div class="glass rounded-[35px] p-10">

                            <div class="flex items-center gap-5 mb-10">

                                <div class="w-16 h-16 rounded-3xl
                                    bg-gradient-to-br
                                    from-pink-300 to-purple-500
                                    flex items-center justify-center
                                    text-[#0F0E47]
                                    text-2xl shadow-xl">

                                    <i class="fa-solid fa-key"></i>

                                </div>

                                <div>

                                    <h2 class="text-3xl font-black text-white">

                                        Keamanan Password

                                    </h2>

                                    <p class="text-blue-100 mt-1">

                                        Kosongkan jika tidak ingin mengganti password

                                    </p>

                                </div>

                            </div>

                            <div class="grid md:grid-cols-2 gap-7">

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Password Baru
                                    </label>

                                    <div class="relative">

                                        <input type="password" name="password" id="password" class="input pr-14"
                                            placeholder="Masukkan password baru">

                                        <button type="button" id="togglePassword"
                                            class="absolute right-5 top-1/2 -translate-y-1/2 text-cyan-100">

                                            <i class="fa-solid fa-eye"></i>

                                        </button>

                                    </div>

                                </div>

                                <div>

                                    <label class="text-white block mb-3 font-semibold">
                                        Konfirmasi Password
                                    </label>

                                    <div class="relative">

                                        <input type="password" name="confirm_password" id="confirmPassword"
                                            class="input pr-14" placeholder="Konfirmasi password baru">

                                        <button type="button" id="toggleConfirmPassword"
                                            class="absolute right-5 top-1/2 -translate-y-1/2 text-cyan-100">

                                            <i class="fa-solid fa-eye"></i>

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <!-- RULE -->
                            <div class="mt-8 rounded-3xl
                                bg-white/5
                                border border-white/10
                                p-6">

                                <h3 class="text-white font-bold text-lg mb-4">

                                    Password Requirement

                                </h3>

                                <div class="grid md:grid-cols-2 gap-4 text-blue-100">

                                    <div>• Minimal 8 karakter</div>
                                    <div>• Gunakan huruf besar</div>
                                    <div>• Gunakan huruf kecil</div>
                                    <div>• Gunakan angka & simbol</div>

                                </div>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="flex flex-wrap gap-5">

                            <button type="submit" name="update_profile" class="px-10 py-5 rounded-2xl
                                bg-gradient-to-r
                                from-cyan-300
                                via-blue-400
                                to-purple-500
                                text-[#0F0E47]
                                font-black
                                text-lg
                                hover:scale-105
                                duration-300
                                shadow-2xl">

                                <i class="fa-solid fa-floppy-disk mr-3"></i>

                                Simpan Perubahan

                            </button>

                            <a href="profile.php" class="px-10 py-5 rounded-2xl
                                border border-white/20
                                bg-white/5
                                text-white
                                font-bold
                                hover:bg-white/10
                                duration-300">

                                Batal

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

    <!-- PREVIEW IMAGE -->
    <script>

        const fotoInput =
            document.getElementById('foto');

        const previewImage =
            document.getElementById('previewImage');

        fotoInput.addEventListener(
            'change',
            function (e) {

                const file =
                    e.target.files[0];

                if (file) {

                    previewImage.src =
                        URL.createObjectURL(file);

                }

            }
        );

    </script>

    <!-- SHOW PASSWORD -->
    <script>

        const password =
            document.getElementById('password');

        const confirmPassword =
            document.getElementById('confirmPassword');

        const togglePassword =
            document.getElementById('togglePassword');

        const toggleConfirmPassword =
            document.getElementById('toggleConfirmPassword');

        togglePassword.addEventListener(
            'click',
            () => {

                const type =
                    password.getAttribute('type') === 'password'
                        ? 'text'
                        : 'password';

                password.setAttribute(
                    'type',
                    type
                );

            }
        );

        toggleConfirmPassword.addEventListener(
            'click',
            () => {

                const type =
                    confirmPassword.getAttribute('type') === 'password'
                        ? 'text'
                        : 'password';

                confirmPassword.setAttribute(
                    'type',
                    type
                );

            }
        );

    </script>

    <!-- SUCCESS -->
    <?php if ($success): ?>

        <script>

            Swal.fire({

                icon: 'success',

                title: 'Berhasil',

                text: '<?php echo $success; ?>',

                background: '#272757',

                color: '#fff',

                confirmButtonColor: '#57B9FF'

            });

        </script>

    <?php endif; ?>

</body>

</html>