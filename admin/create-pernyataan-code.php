<?php

include("config/config.php");


if (isset($_POST['tambahPernyataan'])) {
    // ini sudah berupa dimensi_id
    $dimensi_int_id = intval($_POST['dimensi']);
    $isi_pernyataan = validate($_POST['isi_pernyataan']);

    if ($dimensi_int_id != '' && $isi_pernyataan != '') {

        $data = [
            'dimensi_id' => $dimensi_int_id,
            'isi_pernyataan' => $isi_pernyataan,
        ];

        $result = insert('pernyataan', $data);

        if ($result) {
            redirect('pernyataan.php', 'Pernyataan Berhasil diTambahkan!', 200);
        } else {
            redirect('pernyataan.php', 'Ada kesalahan!', 400);
        }

    } else {
        redirect('tambah-pernyataan.php', 'Isi semua field!', 400);
    }
}



?>