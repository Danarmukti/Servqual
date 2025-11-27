<?php

include("config/config.php");

if (isset($_POST['deletePengunjung'])) {

    $pengunjungId = validate($_POST['deletePengunjungId']);
    $pengunjungData = getById('users', $pengunjungId, 'user_id');

    if ($pengunjungId != '') {

        $result = delete('users', $pengunjungId, 'user_id');
        $response = 200;

        if ($result) {
            $response = 200;
            redirect('pengunjung.php', 'Data Pengunjung Berhasil Dihapus!', $response);
        } else {
            $response = 400;
            redirect('pengunjung.php', 'Ada kesalahan!', $response);
        }
    } else {
        $response = 400;
        redirect('pengunjung.php', 'Parameter tidak ditemukan!', $response);
    }

}
?>