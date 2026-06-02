<?php

session_start();

// HAPUS SEMUA SESSION
session_unset();

// HANCURKAN SESSION
session_destroy();

// KEMBALI KE HALAMAN UTAMA
header("Location: index.php");

exit;

?>