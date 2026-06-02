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
// AMBIL DATA BEASISWA
// ======================================

$stmt = $conn->prepare("
    SELECT judul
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
// SIMPAN NAMA UNTUK NOTIF
// ======================================

$_SESSION['success_delete'] = $scholarship['judul'];

// ======================================
// HAPUS DATA
// ======================================

$delete = $conn->prepare("
    DELETE FROM scholarships
    WHERE id = :id
");

$result = $delete->execute([
    'id' => $id
]);

// ======================================
// REDIRECT
// ======================================

if ($result) {

    header("Location: beasiswa.php");
    exit;

} else {

    echo "
    <script>
        alert('Data gagal dihapus!');
        document.location.href='beasiswa.php';
    </script>
    ";
}