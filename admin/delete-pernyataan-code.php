<?php

include("config/config.php");

if (isset($_POST['deletePernyataan'])) {

    $pernyataanId = validate($_POST['deletePernyataanId']);
    $pernyataanData = getById('pernyataan', $pernyataanId, 'pernyataan_id');

    if ($pernyataanId != '') {

        $result = delete('pernyataan', $pernyataanId, 'pernyataan_id');
        $response = 200;

        if ($result) {
            $response = 200;
            redirect('pernyataan.php', 'Data Pernyataan Berhasil Dihapus!', $response);
        } else {
            $response = 400;
            redirect('pernyataan.php', 'Ada kesalahan!', $response);
        }
    } else {
        $response = 400;
        redirect('pernyataan.php', 'Parameter tidak ditemukan!', $response);
    }

}
?>