<?php

// ======================================
// MEMULAI SESSION
// ======================================

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

// ======================================
// MENCEGAH CACHE HALAMAN LOGIN
// ======================================

header("Cache-Control: no-cache, no-store, must-revalidate");

header("Pragma: no-cache");

header("Expires: 0");

// ======================================
// CEK SESSION LOGIN
// ======================================

if (!function_exists('isLogin')) {

    function isLogin()
    {

        return isset($_SESSION['login']);

    }

}

// ======================================
// AMBIL DATA USER
// ======================================

if (!function_exists('user')) {

    function user()
    {

        return $_SESSION ?? null;

    }

}

?>