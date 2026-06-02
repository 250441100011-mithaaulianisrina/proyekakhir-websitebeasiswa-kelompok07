<?php

include 'auth_session.php';

// CEK LOGIN
if (!isLogin()) {

    $_SESSION['error'] = "Silakan login terlebih dahulu.";

    header("Location: ../login.php");
    exit;
}

// CEK ROLE
if ($_SESSION['role'] != 'admin') {

    $_SESSION['error'] = "Akses ditolak.";

    header("Location: ../login.php");
    exit;
}

?>