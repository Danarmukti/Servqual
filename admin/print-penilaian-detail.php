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

    <div class="title">Laporan Hasil Penilaian Detail</div>

    <div class="container row">
        <table class="">
            <thead class="sticky-top " style="z-index: 1020;">
                <tr>
                    <th rowspan="2" class="text-center">No</th>
                    <th rowspan="2"> Dimensi</th>
                    <th rowspan="2" style="width: 250px;">Isi Pernyataan
                    </th>
                    <th colspan="5" class="text-center">Nilai Harapan</th>
                    <th rowspan="2" class="text-center">Rata-Rata Harapan</th>
                    <th colspan="5" class="text-center">Nilai Persepsi</th>
                    <th rowspan="2" class="text-center">Rata-Rata Persepsi</th>
                    <th rowspan="2" class="text-center">GAP</th>
                </tr>
                <tr>
                    <th class="text-center"><span>Sangat Tidak Setuju </span></th>
                    <th class="text-center"><span>Tidak Setuju </span></th>
                    <th class="text-center"><span>Netral </span></th>
                    <th class="text-center"><span>Setuju </span></th>
                    <th class="text-center"><span>Sangat Setuju </span></th>
                    <th class="text-center"><span>Sangat Tidak Setuju </span></th>
                    <th class="text-center"><span>Tidak Setuju </span></th>
                    <th class="text-center"><span>Netral </span></th>
                    <th class="text-center"><span>Setuju </span></th>
                    <th class="text-center"><span>Sangat Setuju </span></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;

                $totalRataHarapan = 0;
                $totalRataPersepsi = 0;
                $totalItem = 0;

                while ($p = mysqli_fetch_assoc($queryPernyataan)) {

                    $pernyataan_id = $p['pernyataan_id'];

                    $harapan = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                    $qHarapan = mysqli_query(
                        $conn,
                        "SELECT nilai_harapan, COUNT(*) AS total
                                                        FROM penilaian_detail
                                                        WHERE pernyataan_id = $pernyataan_id
                                                        GROUP BY nilai_harapan"
                    );

                    while ($h = mysqli_fetch_assoc($qHarapan)) {
                        $harapan[$h['nilai_harapan']] = $h['total'];
                    }

                    $totalHarapan = array_sum($harapan);
                    $sumHarapan =
                        ($harapan[1] * 1) +
                        ($harapan[2] * 2) +
                        ($harapan[3] * 3) +
                        ($harapan[4] * 4) +
                        ($harapan[5] * 5);

                    $rataHarapan = ($totalHarapan > 0)
                        ? number_format($sumHarapan / $totalHarapan, 2)
                        : 0;

                    $persepsi = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                    $qPersepsi = mysqli_query(
                        $conn,
                        "SELECT nilai_persepsi, COUNT(*) AS total
                                                        FROM penilaian_detail
                                                        WHERE pernyataan_id = $pernyataan_id
                                                        GROUP BY nilai_persepsi"
                    );

                    while ($h = mysqli_fetch_assoc($qPersepsi)) {
                        $persepsi[$h['nilai_persepsi']] = $h['total'];
                    }

                    $totalPersepsi = array_sum($persepsi);
                    $sumPersepsi =
                        ($persepsi[1] * 1) +
                        ($persepsi[2] * 2) +
                        ($persepsi[3] * 3) +
                        ($persepsi[4] * 4) +
                        ($persepsi[5] * 5);

                    $rataPersepsi = ($totalPersepsi > 0)
                        ? number_format($sumPersepsi / $totalPersepsi, 2)
                        : 0;


                    if ($rataHarapan > 0) {
                        $totalRataHarapan += $rataHarapan;
                    }

                    if ($rataPersepsi > 0) {
                        $totalRataPersepsi += $rataPersepsi;
                    }

                    if ($rataHarapan > 0 || $rataPersepsi > 0) {
                        $totalItem++;
                    }

                    ?>

                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $p['nama_dimensi']; ?></td>
                        <td><?= $p['isi_pernyataan']; ?></td>

                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <td class="text-center"><?= $harapan[$i]; ?></td>
                        <?php endfor; ?>

                        <td class="text-center font-weight-bold"><?= $rataHarapan ?></td>

                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <td class="text-center"><?= $persepsi[$i]; ?></td>
                        <?php endfor; ?>

                        <td class="text-center font-weight-bold"><?= $rataPersepsi ?></td>
                        <td
                            class="text-center font-weight-bold text-<?= ($rataPersepsi - $rataHarapan) > 0 ? 'success' : 'danger' ?>">
                            <?= $rataPersepsi - $rataHarapan ?>
                        </td>


                    </tr>
                <?php } ?>
            </tbody>
            <?php
            $rataHarapanTotal = ($totalItem > 0)
                ? number_format($totalRataHarapan / $totalItem, 2)
                : 0;

            $rataPersepsiTotal = ($totalItem > 0)
                ? number_format($totalRataPersepsi / $totalItem, 2)
                : 0;
            ?>
            <tr class="">
                <td colspan="8" class=" text-center font-weight-bold">Rata-Rata
                    Total Harapan
                </td>
                <td class=" text-center font-weight-bold"><?= $rataHarapanTotal ?>
                </td>
                <td colspan="5" class=" text-center font-weight-bold">Rata-Rata
                    Total
                    Persepsi
                </td>
                <td class=" text-center font-weight-bold">
                    <?= $rataPersepsiTotal ?>
                </td>
                <td
                    class=" text-center font-weight-bold text-<?= ($rataPersepsiTotal - $rataHarapanTotal) > 0 ? 'success' : 'danger' ?>">
                    <?= $rataPersepsiTotal - $rataHarapanTotal ?>
                </td>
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