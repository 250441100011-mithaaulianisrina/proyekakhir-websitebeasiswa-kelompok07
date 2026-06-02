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
// AMBIL DATA USER
// ======================================

$id_user = $_SESSION['id_user'];

$query = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id_user
]);

$user = $query->fetch();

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

    // ======================================
    // VALIDASI NAMA
    // ======================================

    if (empty($nama_lengkap)) {

        $errors['nama_lengkap'] =
            "Nama lengkap wajib diisi.";

    } elseif (strlen($nama_lengkap) < 3) {

        $errors['nama_lengkap'] =
            "Nama lengkap minimal 3 karakter.";

    } elseif (!preg_match("/^[a-zA-Z\s.'-]+$/", $nama_lengkap)) {

        $errors['nama_lengkap'] =
            "Nama lengkap hanya boleh huruf.";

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

    } elseif (strlen($username) > 30) {

        $errors['username'] =
            "Username maksimal 30 karakter.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {

        $errors['username'] =
            "Username hanya boleh huruf, angka, dan underscore.";

    }

    // ======================================
    // VALIDASI EMAIL
    // ======================================

    if (empty($email)) {

        $errors['email'] =
            "Email wajib diisi.";

    } elseif (preg_match('/\s/', $email)) {

        $errors['email'] =
            "Email tidak boleh mengandung spasi.";

    } elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errors['email'] =
            "Format email tidak valid.";

    } elseif (strlen($email) > 100) {

        $errors['email'] =
            "Email maksimal 100 karakter.";

    }

    // ======================================
    // VALIDASI PASSWORD
    // ======================================

    if (!empty($password)) {

        if (strlen($password) < 8) {

            $errors['password'] =
                "Password minimal 8 karakter.";

        } elseif (!preg_match('/[A-Z]/', $password)) {

            $errors['password'] =
                "Password wajib ada huruf besar.";

        } elseif (!preg_match('/[a-z]/', $password)) {

            $errors['password'] =
                "Password wajib ada huruf kecil.";

        } elseif (!preg_match('/[0-9]/', $password)) {

            $errors['password'] =
                "Password wajib ada angka.";

        } elseif (!preg_match('/[\W]/', $password)) {

            $errors['password'] =
                "Password wajib ada simbol.";

        }

        // ======================================
        // CONFIRM PASSWORD
        // ======================================

        if (empty($confirm_password)) {

            $errors['confirm_password'] =
                "Konfirmasi password wajib diisi.";

        } elseif ($password != $confirm_password) {

            $errors['confirm_password'] =
                "Konfirmasi password tidak sama.";

        }

    }

    // ======================================
    // VALIDASI JENIS KELAMIN
    // ======================================

    if (empty($jenis_kelamin)) {

        $errors['jenis_kelamin'] =
            "Jenis kelamin wajib dipilih.";

    }

    // ======================================
    // VALIDASI TANGGAL LAHIR
    // ======================================

    if (empty($tanggal_lahir)) {

        $errors['tanggal_lahir'] =
            "Tanggal lahir wajib diisi.";

    }

    // ======================================
    // VALIDASI NOMOR HP
    // ======================================

    if (empty($no_hp)) {

        $errors['no_hp'] =
            "Nomor HP wajib diisi.";

    } elseif (!preg_match('/^[0-9]+$/', $no_hp)) {

        $errors['no_hp'] =
            "Nomor HP hanya boleh angka.";

    } elseif (strlen($no_hp) < 10) {

        $errors['no_hp'] =
            "Nomor HP minimal 10 digit.";

    }

    // ======================================
    // VALIDASI UNIVERSITAS
    // ======================================

    if (empty($universitas)) {

        $errors['universitas'] =
            "Universitas wajib diisi.";

    }

    // ======================================
    // VALIDASI JURUSAN
    // ======================================

    if (empty($jurusan)) {

        $errors['jurusan'] =
            "Jurusan wajib diisi.";

    }

    // ======================================
    // VALIDASI JENJANG
    // ======================================

    if (empty($jenjang)) {

        $errors['jenjang'] =
            "Jenjang wajib dipilih.";

    }

    // ======================================
    // VALIDASI ALAMAT
    // ======================================

    if (empty($alamat)) {

        $errors['alamat'] =
            "Alamat wajib diisi.";

    }

    // ======================================
    // VALIDASI BIO
    // ======================================

    if (empty($bio)) {

        $errors['bio'] =
            "Bio wajib diisi.";

    } elseif (strlen($bio) < 20) {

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
        'id' => $id_user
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
        'id' => $id_user
    ]);

    if ($cekUsername->fetch()) {

        $errors['username'] =
            "Username sudah digunakan.";

    }

    // ======================================
    // VALIDASI FOTO
    // ======================================

    $foto = $user['foto'];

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
        // UPDATE PASSWORD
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
                    jenis_kelamin = :jenis_kelamin,
                    tanggal_lahir = :tanggal_lahir,
                    no_hp = :no_hp,
                    universitas = :universitas,
                    jurusan = :jurusan,
                    jenjang = :jenjang,
                    alamat = :alamat,
                    bio = :bio,
                    foto = :foto
                WHERE id = :id
            ");

            $update->execute([

                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'email' => $email,
                'password' => $hashPassword,
                'jenis_kelamin' => $jenis_kelamin,
                'tanggal_lahir' => $tanggal_lahir,
                'no_hp' => $no_hp,
                'universitas' => $universitas,
                'jurusan' => $jurusan,
                'jenjang' => $jenjang,
                'alamat' => $alamat,
                'bio' => $bio,
                'foto' => $foto,
                'id' => $id_user

            ]);

        } else {

            // ======================================
            // TANPA PASSWORD
            // ======================================

            $update = $conn->prepare("
                UPDATE users
                SET
                    nama_lengkap = :nama_lengkap,
                    username = :username,
                    email = :email,
                    jenis_kelamin = :jenis_kelamin,
                    tanggal_lahir = :tanggal_lahir,
                    no_hp = :no_hp,
                    universitas = :universitas,
                    jurusan = :jurusan,
                    jenjang = :jenjang,
                    alamat = :alamat,
                    bio = :bio,
                    foto = :foto
                WHERE id = :id
            ");

            $update->execute([

                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'email' => $email,
                'jenis_kelamin' => $jenis_kelamin,
                'tanggal_lahir' => $tanggal_lahir,
                'no_hp' => $no_hp,
                'universitas' => $universitas,
                'jurusan' => $jurusan,
                'jenjang' => $jenjang,
                'alamat' => $alamat,
                'bio' => $bio,
                'foto' => $foto,
                'id' => $id_user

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
            "Profile berhasil diperbarui.";

        // REFRESH DATA USER

        $query->execute([
            'id' => $id_user
        ]);

        $user = $query->fetch();

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Edit Profile | ScholarWorld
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
            background: #020617;
            overflow-x: hidden;
        }

        .glass {

            background:
                rgba(255, 255, 255, .06);

            border:
                1px solid rgba(255, 255, 255, .08);

            backdrop-filter:
                blur(20px);

        }

        .input {

            width: 100%;

            padding: 18px 22px;

            border-radius: 20px;

            outline: none;

            color: white;

            background:
                rgba(255, 255, 255, .06);

            border:
                1px solid rgba(255, 255, 255, .1);

            transition: .3s;

        }

        select.input {

            color: white;

            background:
                rgba(255, 255, 255, .06);

        }

        select.input option {

            background: #0f172a;

            color: white;

        }

        .input:focus {

            border-color: #42EAFF;

            box-shadow:
                0 0 0 4px rgba(66, 234, 255, .12);

        }

        .input::placeholder {

            color: #94a3b8;

        }

        .glow {

            position: absolute;

            border-radius: 999px;

            filter: blur(120px);

            opacity: .25;

        }
    </style>

</head>

<body>

    <!-- BACKGROUND -->
    <div class="glow bg-cyan-400 w-[350px] h-[350px] top-0 left-0">
    </div>

    <div class="glow bg-blue-500 w-[350px] h-[350px] bottom-0 right-0">
    </div>

    <!-- SECTION -->
    <section class="py-20 relative">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="mb-12">

                <a href="profile.php"
                    class="inline-flex items-center gap-3 text-cyan-300 mb-6 hover:translate-x-2 duration-300">

                    <i class="fa-solid fa-arrow-left"></i>

                    Kembali ke Profile

                </a>

                <h1 class="text-5xl font-black text-white">

                    Edit Profile

                </h1>

                <p class="text-blue-100 mt-5 text-lg">

                    Kelola informasi akun dan profile ScholarWorld milikmu.

                </p>

            </div>

            <!-- FORM -->
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="grid lg:grid-cols-3 gap-10">

                    <!-- LEFT -->
                    <div class="glass rounded-[35px] p-10 h-fit">

                        <div class="text-center">

                            <img id="previewImage" src="../assets/images/<?php echo $user['foto']; ?>" class="w-52 h-52 rounded-full mx-auto
                            object-cover object-top
                            border-4 border-cyan-400 shadow-[0_15px_50px_rgba(34,211,238,.45)]">

                            <h2 class="text-2xl font-black text-white mt-8">

                                <?php echo $user['nama_lengkap']; ?>

                            </h2>

                            <p class="text-cyan-200 mt-2">

                                <?php echo $user['username']; ?>

                            </p>

                        </div>

                        <!-- FOTO -->
                        <div class="mt-10">

                            <label class="text-white font-semibold block mb-4">

                                Upload Foto Baru

                            </label>

                            <input type="file" name="foto" id="foto" class="input">

                            <?php if (isset($errors['foto'])): ?>

                                <p class="text-red-300 mt-3 text-sm">

                                    <?php echo $errors['foto']; ?>

                                </p>

                            <?php endif; ?>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="lg:col-span-2 glass rounded-[35px] p-10">

                        <div class="grid md:grid-cols-2 gap-7">

                            <!-- NAMA -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Nama Lengkap

                                </label>

                                <input type="text" name="nama_lengkap" value="<?php echo $user['nama_lengkap']; ?>"
                                    class="input">

                            </div>

                            <!-- USERNAME -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Username

                                </label>

                                <input type="text" name="username" value="<?php echo $user['username']; ?>"
                                    class="input">

                            </div>

                            <!-- EMAIL -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Email

                                </label>

                                <input type="email" name="email" value="<?php echo $user['email']; ?>" class="input">

                            </div>

                            <!-- NO HP -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Nomor HP

                                </label>

                                <input type="text" name="no_hp" value="<?php echo $user['no_hp']; ?>" class="input">

                            </div>

                            <!-- TANGGAL -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Tanggal Lahir

                                </label>

                                <input type="date" name="tanggal_lahir" value="<?php echo $user['tanggal_lahir']; ?>"
                                    class="input">

                            </div>

                            <!-- JK -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Jenis Kelamin

                                </label>

                                <select name="jenis_kelamin" class="input">

                                    <option value="Laki-laki" <?php if ($user['jenis_kelamin'] == 'Laki-laki')
                                        echo 'selected'; ?>>

                                        Laki-laki

                                    </option>

                                    <option value="Perempuan" <?php if ($user['jenis_kelamin'] == 'Perempuan')
                                        echo 'selected'; ?>>

                                        Perempuan

                                    </option>

                                </select>

                            </div>

                            <!-- UNIVERSITAS -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Universitas

                                </label>

                                <input type="text" name="universitas" value="<?php echo $user['universitas']; ?>"
                                    class="input">

                            </div>

                            <!-- JURUSAN -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Jurusan

                                </label>

                                <input type="text" name="jurusan" value="<?php echo $user['jurusan']; ?>" class="input">

                            </div>

                            <!-- JENJANG -->
                            <div class="md:col-span-2">

                                <label class="text-white block mb-3 font-semibold">

                                    Jenjang

                                </label>

                                <select name="jenjang" class="input">

                                    <option value="D2" <?php if ($user['jenjang'] == 'D2')
                                        echo 'selected'; ?>>

                                        D2

                                    </option>

                                    <option value="D3" <?php if ($user['jenjang'] == 'D3')
                                        echo 'selected'; ?>>

                                        D3

                                    </option>

                                    <option value="D4" <?php if ($user['jenjang'] == 'D4')
                                        echo 'selected'; ?>>

                                        D4

                                    </option>

                                    <option value="S1" <?php if ($user['jenjang'] == 'S1')
                                        echo 'selected'; ?>>

                                        S1

                                    </option>

                                    <option value="S2" <?php if ($user['jenjang'] == 'S2')
                                        echo 'selected'; ?>>

                                        S2

                                    </option>

                                    <option value="S3" <?php if ($user['jenjang'] == 'S3')
                                        echo 'selected'; ?>>

                                        S3

                                    </option>

                                    <option value="Non-Degree" <?php if ($user['jenjang'] == 'Non-Degree')
                                        echo 'selected'; ?>>

                                        Non-Degree

                                    </option>


                                </select>

                            </div>

                            <!-- ALAMAT -->
                            <div class="md:col-span-2">

                                <label class="text-white block mb-3 font-semibold">

                                    Alamat

                                </label>

                                <textarea name="alamat" rows="4" class="input"><?php echo $user['alamat']; ?></textarea>

                            </div>

                            <!-- BIO -->
                            <div class="md:col-span-2">

                                <label class="text-white block mb-3 font-semibold">

                                    Bio

                                </label>

                                <textarea name="bio" rows="5" class="input"><?php echo $user['bio']; ?></textarea>

                            </div>

                            <!-- PASSWORD -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Password Baru

                                </label>

                                <div class="relative">

                                    <input type="password" name="password" id="password"
                                        placeholder="Kosongkan jika tidak ingin mengganti password" class="input pr-14">

                                    <button type="button" id="togglePassword"
                                        class="absolute right-5 top-1/2 -translate-y-1/2 text-cyan-300 text-lg">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </div>

                                <?php if (isset($errors['password'])): ?>

                                    <p class="text-red-300 text-sm mt-3">

                                        <?php echo $errors['password']; ?>

                                    </p>

                                <?php endif; ?>

                                <!-- RULE PASSWORD -->
                                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 mt-4">

                                    <h4 class="text-white font-bold mb-3">

                                        Password harus memiliki:

                                    </h4>

                                    <ul class="space-y-2 text-sm text-blue-100">

                                        <li>• Minimal 8 karakter</li>

                                        <li>• Minimal 1 huruf besar</li>

                                        <li>• Minimal 1 huruf kecil</li>

                                        <li>• Minimal 1 angka</li>

                                        <li>• Minimal 1 simbol</li>

                                    </ul>

                                </div>

                            </div>

                            <!-- KONFIRMASI PASSWORD -->
                            <div>

                                <label class="text-white block mb-3 font-semibold">

                                    Konfirmasi Password

                                </label>

                                <div class="relative">

                                    <input type="password" name="confirm_password" id="confirmPassword"
                                        placeholder="Konfirmasi password baru" class="input pr-14">

                                    <button type="button" id="toggleConfirmPassword"
                                        class="absolute right-5 top-1/2 -translate-y-1/2 text-cyan-300 text-lg">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </div>

                                <?php if (isset($errors['confirm_password'])): ?>

                                    <p class="text-red-300 text-sm mt-3">

                                        <?php echo $errors['confirm_password']; ?>

                                    </p>

                                <?php endif; ?>

                            </div>

                            <!-- BUTTON -->
                            <div class="flex flex-wrap gap-5 mt-12">

                                <button type="submit" name="update_profile" class="bg-gradient-to-r from-cyan-400 to-blue-500
                                px-10 py-5 rounded-2xl text-[#020617]
                                font-black hover:scale-105 duration-300 shadow-2xl">

                                    <i class="fa-solid fa-floppy-disk mr-2"></i>

                                    Simpan Perubahan

                                </button>

                                <a href="profile.php" class="border border-cyan-300
                                px-10 py-5 rounded-2xl text-cyan-200
                                font-bold hover:bg-cyan-300
                                hover:text-[#020617]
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

    <script>

        // ======================================
        // SHOW / HIDE PASSWORD
        // ======================================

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

        // ======================================
        // VALIDASI FOTO CLIENT
        // ======================================

        fotoInput.addEventListener(
            'change',
            function () {

                const file =
                    this.files[0];

                if (!file) return;

                const allowed =
                    ['image/jpeg', 'image/png', 'image/webp'];

                if (!allowed.includes(file.type)) {

                    Swal.fire({

                        icon: 'error',

                        title: 'Format Tidak Didukung',

                        text: 'Foto harus JPG, PNG, atau WEBP',

                        background: '#0f172a',

                        color: '#fff',

                        confirmButtonColor: '#06b6d4'

                    });

                    this.value = '';
                    return;

                }

                if (file.size > 2 * 1024 * 1024) {

                    Swal.fire({

                        icon: 'error',

                        title: 'Ukuran Terlalu Besar',

                        text: 'Ukuran foto maksimal 2MB',

                        background: '#0f172a',

                        color: '#fff',

                        confirmButtonColor: '#06b6d4'

                    });

                    this.value = '';
                    return;

                }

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

                background: '#0f172a',

                color: '#fff',

                confirmButtonColor: '#06b6d4'

            });

        </script>

    <?php endif; ?>

</body>

</html>