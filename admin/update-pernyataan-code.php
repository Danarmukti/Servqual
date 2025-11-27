<?php

include("config/config.php");

if (isset($_POST['updatePernyataan'])) {

    $pernyataanId = validate($_POST['pernyataanId']);
    $pernyataanData = getById('pernyataan', $pernyataanId, 'pernyataan_id');

    $dimensi = validate($_POST['dimensi']);
    $isi_pernyataan = validate($_POST['isi_pernyataan']);

    $dimensi_int_id = intval($dimensi);

    if ($dimensi_int_id != 0 && $isi_pernyataan != '') {

        $data = [
            'dimensi_id' => $dimensi_int_id,
            'isi_pernyataan' => $isi_pernyataan,
        ];

        $result = update('pernyataan', $pernyataanId, $data, 'pernyataan_id');

        if ($result) {
            redirect('pernyataan.php', 'Pernyataan Berhasil Diubah!', 200);
        } else {
            redirect('pernyataan.php', 'Ada kesalahan!', 400);
        }

    } else {
        redirect('edit-pernyataan.php?pernyataan_id=' . $pernyataanId, 'Isi semua field!', 400);
    }
}
?>