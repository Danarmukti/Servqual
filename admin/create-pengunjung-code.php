<?php

include("config/config.php");


if (isset($_POST['tambahPengunjung'])) {
    $nama = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);

    if ($nama != '' && $email != '') {
        $data = [
            'nama' => $nama,
            'email' => $email,
            'phone' => $phone,
        ];

        $result = insert('users', $data);
        if ($result) {
            $response = 200;
            redirect('pengunjung.php', 'Pengunjung Berhasil Ditambah!', $response);
        } else {
            $response = 400;
            redirect('tambah-pengunjung.php', 'Ada kesalahan!', $response);
        }
    } else {
        $response = 400;
        redirect('tambah-pengunjung.php', 'Isi semua field!', $response);
    }

}

?>