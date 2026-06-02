<?php

// FORMAT TANGGAL INDONESIA
function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $split = explode('-', $tanggal);

    return $split[2] . ' ' .
        $bulan[(int) $split[1]] . ' ' .
        $split[0];
}

// LIMIT TEXT
function limitText($text, $limit = 100)
{
    if (strlen($text) > $limit) {
        return substr($text, 0, $limit) . '...';
    }

    return $text;
}

// DEADLINE BEASISWA
function isDeadlineActive($deadline)
{
    return strtotime($deadline) >= strtotime(date('Y-m-d'));
}

// SANITIZE INPUT
function clean($data)
{
    return htmlspecialchars(trim($data));
}

?>