<?php

include("config/config.php");

if (isset($_POST['editPengunjung'])) {

    $userId = validate($_POST['userId']);
    $userData = getById('users', $userId, 'user_id');

    $nama = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);

    $user_int_id = intval($userId);

    if ($nama != '' && $email != '') {
        $data = [
            'nama' => $nama,
            'email' => $email,
            'phone' => $phone,
        ];

        $result = update('users', $userId, $data, 'user_id');

        if ($result) {
            redirect('pengunjung.php', 'Data Pengunjung Berhasil Diubah!', 200);
        } else {
            redirect('edit-pengunjung.php', 'Ada kesalahan!', 400);
        }

    } else {
        redirect('edit-pengunjung?user_id=' . $userId, 'Isi semua field!', 400);
    }
}
?>