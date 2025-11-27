<?php

include("config/config.php");
session_start();

if (isset($_POST['tambahPengunjung'])) {
    $nama = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);

    $_SESSION['pengunjung'] = [
        'name' => validate($_POST['name']),
        'email' => validate($_POST['email']),
        'phone' => validate($_POST['phone']),
        'tanggal' => validate($_POST['tanggal'])
    ];

    header("Location: kuesioner.php");

}

if (isset($_POST['batal'])) {

    unset($_SESSION['pengunjung']);
    header("Location: pengunjung.php");

}

?>