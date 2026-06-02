<?php

include 'auth_session.php';

// CEK LOGIN
if (!isLogin()) {

    $_SESSION['error'] = "Silakan login terlebih dahulu.";

    header("Location: ../login.php");
    exit;
}

// CEK ROLE USER
if ($_SESSION['role'] != 'user') {

    $_SESSION['error'] = "Akses ditolak.";

    header("Location: ../login.php");
    exit;
}

?>