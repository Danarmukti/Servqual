<?php
include "config/config.php";

$queryPernyataan = mysqli_query(
    $conn,
    "SELECT 
        p.pernyataan_id,
        p.isi_pernyataan,
        d.nama_dimensi
    FROM pernyataan p
    JOIN dimensi d ON p.dimensi_id = d.dimensi_id
    ORDER BY d.dimensi_id ASC, p.pernyataan_id ASC"
);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Print Data Servqual</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <script src="js/jquery-3.7.1.min.js"></script>
    <style>
        table th,
        table td {
            border: 0.5px solid rgba(000, 000, 000, 0.1) !important;
            padding: 6px !important;
        }

        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="no-print p-4" style="text-align:right; margin-bottom:10px;">
        <button onclick="window.print()" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Print
        </button>
    </div>

    <div class="row">
        <div class="col-12 text-center">
            <img src="img/logo.png" alt="Logo" style="width: 400px;" class="logo mb-2">
            <p>Jl. Kebagusan Raya RT.1/RW.7 no. 2, Kec. Ps. Minggu, Kota Jakarta Selatan, DKI Jakarta 12550</p>

        </div>
        <div class="col-3"></div>
    </div>
    <div class="row">
        <div class="col">
            <hr style="height: 3px; background: #000;">
        </div>
    </div>

    <div class="title">Laporan Hasil Servqual</div>

    <div class="row justify-content-center">

        <table class="">
            <thead class="thead-dark">
                <tr>
                    <th class="text-center">No</th>
                    <th>Dimensi</th>
                    <th style="width:250px;">Isi Pernyataan</th>
                    <th class="text-center">Rata-Rata Harapan</th>
                    <th class="text-center">Rata-Rata Persepsi</th>
                    <th class="text-center">Servqual</th>
                    <th class="text-center">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                $totalHarapan = 0;
                $totalPersepsi = 0;
                $totalItem = 0;

                while ($p = mysqli_fetch_assoc($queryPernyataan)) {

                    $pernyataan_id = $p['pernyataan_id'];

                    // Hitung Harapan
                    $harapan = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                    $qHarapan = mysqli_query(
                        $conn,
                        "SELECT nilai_harapan, COUNT(*) AS total
                    FROM penilaian_detail
                    WHERE pernyataan_id=$pernyataan_id
                    GROUP BY nilai_harapan"
                    );
                    while ($h = mysqli_fetch_assoc($qHarapan)) {
                        $harapan[$h['nilai_harapan']] = $h['total'];
                    }

                    $sumHarapan = $harapan[1] * 1 + $harapan[2] * 2 + $harapan[3] * 3 + $harapan[4] * 4 + $harapan[5] * 5;
                    $totalH = array_sum($harapan);
                    $rHarapan = ($totalH > 0) ? $sumHarapan / $totalH : 0;

                    // Hitung Persepsi
                    $persepsi = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                    $qPersepsi = mysqli_query(
                        $conn,
                        "SELECT nilai_persepsi, COUNT(*) AS total
                    FROM penilaian_detail
                    WHERE pernyataan_id=$pernyataan_id
                    GROUP BY nilai_persepsi"
                    );
                    while ($h = mysqli_fetch_assoc($qPersepsi)) {
                        $persepsi[$h['nilai_persepsi']] = $h['total'];
                    }

                    $sumPersepsi = $persepsi[1] * 1 + $persepsi[2] * 2 + $persepsi[3] * 3 + $persepsi[4] * 4 + $persepsi[5] * 5;
                    $totalP = array_sum($persepsi);
                    $rPersepsi = ($totalP > 0) ? $sumPersepsi / $totalP : 0;

                    // Total rata-rata
                    if ($rHarapan > 0 || $rPersepsi > 0) {
                        $totalHarapan += $rHarapan;
                        $totalPersepsi += $rPersepsi;
                        $totalItem++;
                    }

                    $gap = $rPersepsi - $rHarapan;
                    $ket = ($gap >= 0) ? "Sesuai Harapan" : "Tidak Sesuai Harapan";
                    $color = ($gap >= 0) ? "success" : "danger";
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $p['nama_dimensi']; ?></td>
                        <td><?= $p['isi_pernyataan']; ?></td>
                        <td class="text-center font-weight-bold"><?= number_format($rHarapan, 2) ?></td>
                        <td class="text-center font-weight-bold"><?= number_format($rPersepsi, 2) ?></td>
                        <td class="text-center font-weight-bold"><?= number_format($gap, 2) ?></td>
                        <td class="text-center font-weight-bold text-<?= $color ?>"><?= $ket ?></td>
                    </tr>
                <?php } ?>
            </tbody>

            <tfoot>
                <?php
                $rTotalHarapan = ($totalItem > 0) ? number_format($totalHarapan / $totalItem, 2) : 0;
                $rTotalPersepsi = ($totalItem > 0) ? number_format($totalPersepsi / $totalItem, 2) : 0;
                ?>
                <tr>
                    <th class="text-center font-weight-bold" colspan="3">Rata-Rata Total</th>
                    <th class="text-center font-weight-bold"><?= $rTotalHarapan ?></th>
                    <th class="text-center font-weight-bold"><?= $rTotalPersepsi ?></th>
                    <th class="text-center font-weight-bold"><?= number_format($rTotalPersepsi - $rTotalHarapan, 2) ?>
                    </th>
                    <th class="text-center font-weight-bold text-<?= $color ?>"><?= $ket ?></td>
                    </th>
                </tr>
            </tfoot>

        </table>



    </div>
    <div class="d-flex justify-content-end mt-5">

        <div class="d-flex flex-column align-items-end">
            <p>Jakarta, <?= $tanggal ?></p>
            <p class="mb-5">Pengurus ASPEK Indonesia</p>
            <br>
            <p><strong><?= $namaTTD ?></strong></p>
        </div>
    </div>


</body>

</html>