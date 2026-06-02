<?php

include 'auth_session.php';

// JIKA BELUM LOGIN
if (!isLogin()) {

    $_SESSION['error'] = "Silakan login terlebih dahulu.";

    header("Location: ../login.php");
    exit;
}

?>