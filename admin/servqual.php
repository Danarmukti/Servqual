<?php
include "component/header.php";
include "component/footer.php";

header_component("Data Penilaian");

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

<div id="wrapper">

    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Data Servqual Detail</h1>
                    <a href="print-servqual.php" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-download fa-sm text-white-50"></i> Print Laporan
                    </a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Detail Servqual</h6>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive" style="max-height:1000px; overflow-y:auto; overflow-x:auto;">

                            <table class="table table-hover table-bordered">

                                <thead class="sticky-top thead-dark" style="z-index:1020;">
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

                                        while ($row = mysqli_fetch_assoc($qHarapan)) {
                                            $harapan[$row['nilai_harapan']] = $row['total'];
                                        }

                                        $totalHarapan = array_sum($harapan);
                                        $sumHarapan =
                                            $harapan[1] * 1 +
                                            $harapan[2] * 2 +
                                            $harapan[3] * 3 +
                                            $harapan[4] * 4 +
                                            $harapan[5] * 5;

                                        $rataHarapan = ($totalHarapan > 0)
                                            ? ($sumHarapan / $totalHarapan)
                                            : 0;

                                        $persepsi = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                                        $qPersepsi = mysqli_query(
                                            $conn,
                                            "SELECT nilai_persepsi, COUNT(*) AS total
                                                 FROM penilaian_detail
                                                 WHERE pernyataan_id = $pernyataan_id
                                                 GROUP BY nilai_persepsi"
                                        );

                                        while ($row = mysqli_fetch_assoc($qPersepsi)) {
                                            $persepsi[$row['nilai_persepsi']] = $row['total'];
                                        }

                                        $totalPersepsi = array_sum($persepsi);
                                        $sumPersepsi =
                                            $persepsi[1] * 1 +
                                            $persepsi[2] * 2 +
                                            $persepsi[3] * 3 +
                                            $persepsi[4] * 4 +
                                            $persepsi[5] * 5;

                                        $rataPersepsi = ($totalPersepsi > 0)
                                            ? ($sumPersepsi / $totalPersepsi)
                                            : 0;

                                        if ($rataHarapan > 0 || $rataPersepsi > 0) {
                                            $totalRataHarapan += $rataHarapan;
                                            $totalRataPersepsi += $rataPersepsi;
                                            $totalItem++;
                                        }

                                        $gap = $rataPersepsi - $rataHarapan;
                                        $ket = ($gap >= 0) ? "Sesuai Harapan" : "Tidak Sesuai Harapan";
                                        $color = ($gap >= 0) ? "success" : "danger";
                                        ?>

                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= $p['nama_dimensi']; ?></td>
                                            <td><?= $p['isi_pernyataan']; ?></td>

                                            <td class="text-center font-weight-bold">
                                                <?= number_format($rataHarapan, 2) ?>
                                            </td>

                                            <td class="text-center font-weight-bold">
                                                <?= number_format($rataPersepsi, 2) ?>
                                            </td>

                                            <td class="text-center font-weight-bold">
                                                <?= number_format($gap, 2) ?>
                                            </td>

                                            <td class="text-center">
                                                <span class="badge badge-<?= $color ?> px-3 py-2">
                                                    <?= $ket ?>
                                                </span>
                                            </td>
                                        </tr>

                                    <?php } ?>
                                </tbody>

                                <tfoot class="thead-dark">
                                    <?php
                                    $rataHarapanTotal = ($totalItem > 0)
                                        ? number_format($totalRataHarapan / $totalItem, 2)
                                        : 0;

                                    $rataPersepsiTotal = ($totalItem > 0)
                                        ? number_format($totalRataPersepsi / $totalItem, 2)
                                        : 0;
                                    ?>

                                    <tr>
                                        <td colspan="3" class="table-dark text-center font-weight-bold">
                                            Rata-Rata Total
                                        </td>
                                        <td class="table-dark text-center font-weight-bold">
                                            <?= $rataHarapanTotal ?>
                                        </td>
                                        <td class="table-dark text-center font-weight-bold">
                                            <?= $rataPersepsiTotal ?>
                                        </td>
                                        <td class="table-dark text-center font-weight-bold">
                                            <?= $rataPersepsiTotal - $rataHarapanTotal ?>
                                        </td>
                                        <td class="table-dark">
                                            <span class="badge badge-<?= $color ?> px-3 py-2">
                                                <?= $rataPersepsiTotal - $rataHarapanTotal > 0 ? "Sesuai Harapan" : "Tidak Sesuai Harapan" ?>
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>

                            </table>

                        </div>
                    </div>
                </div>

            </div>

            <footer class="sticky-footer bg-white">
                <div class="text-center my-auto">
                    <span>Copyright © ASPEK INDONESIA <?= date("Y") ?></span>
                </div>
            </footer>

        </div>
    </div>

</div>

<?php footer_component(); ?>