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
// CEK ID USER
// ======================================

if (!isset($_GET['id'])) {

    echo "

    <script>

        alert('ID user tidak ditemukan!');

        document.location.href = 'users.php';

    </script>

    ";

    exit;
}

$id = $_GET['id'];

// ======================================
// CEK USER
// ======================================

$query = $conn->prepare("
    SELECT *
    FROM users
    WHERE id = :id
");

$query->execute([
    'id' => $id
]);

$user = $query->fetch(PDO::FETCH_ASSOC);

// ======================================
// JIKA USER TIDAK ADA
// ======================================

if (!$user) {

    echo "

    <script>

        alert('User tidak ditemukan!');

        document.location.href = 'users.php';

    </script>

    ";

    exit;
}

// ======================================
// HAPUS FOTO
// ======================================

if ($user['foto'] != '') {

    $pathFoto = '../assets/images/' . $user['foto'];

    if (file_exists($pathFoto)) {

        unlink($pathFoto);
    }
}

// ======================================
// HAPUS USER
// ======================================

$hapus = $conn->prepare("
    DELETE FROM users
    WHERE id = :id
");

$hapus->execute([
    'id' => $id
]);

// ======================================
// BERHASIL
// ======================================

echo "

<script>

    alert('User berhasil dihapus!');

    document.location.href = 'users.php';

</script>

";

?>