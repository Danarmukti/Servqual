<?php
include "component/header.php";
include "component/footer.php";

header_component("Data Penilaian");

// Ambil semua pernyataan + nama dimensi
$queryPernyataan = mysqli_query(
    $conn,
    "SELECT 
        p.pernyataan_id,
        p.isi_pernyataan,
        d.dimensi_id,
        d.nama_dimensi
     FROM pernyataan p
     JOIN dimensi d ON p.dimensi_id = d.dimensi_id
     ORDER BY d.dimensi_id ASC, p.pernyataan_id ASC"
);

// --- Penampung nilai per dimensi ---
$dimensiHarapan = [];
$dimensiPersepsi = [];
$dimensiJumlahItem = [];


kop_surat_component("Data Dimensi Detail");
?>
<div id="wrapper">

    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-4 text-gray-800">Data Dimensi Detail</h1>
                    <a href="#" class="no-print d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"
                        onclick="window.print()"><i class="fas fa-download fa-sm text-white-50"></i> Print Laporan </a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Detail Per Dimensi</h6>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive" style="max-height:1000px; overflow-y:auto;">

                            <table class="table table-hover table-bordered">
                                <thead class="sticky-top thead-dark" style="z-index:1020;">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Dimensi</th>
                                        <th class="text-center">Rata-Rata Harapan</th>
                                        <th class="text-center">Rata-Rata Persepsi</th>
                                        <th class="text-center">Gap</th>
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

                                        $id = $p['pernyataan_id'];
                                        $dimID = $p['dimensi_id'];

                                        $harapan = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                                        $q = mysqli_query(
                                            $conn,
                                            "SELECT nilai_harapan, COUNT(*) AS total
                                             FROM penilaian_detail
                                             WHERE pernyataan_id = $id
                                             GROUP BY nilai_harapan"
                                        );

                                        while ($h = mysqli_fetch_assoc($q)) {
                                            $harapan[$h['nilai_harapan']] = $h['total'];
                                        }

                                        $totalH = array_sum($harapan);
                                        $sumH =
                                            $harapan[1] * 1 +
                                            $harapan[2] * 2 +
                                            $harapan[3] * 3 +
                                            $harapan[4] * 4 +
                                            $harapan[5] * 5;

                                        $rHarapan = ($totalH > 0) ? ($sumH / $totalH) : 0;

                                        $persepsi = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                                        $q2 = mysqli_query(
                                            $conn,
                                            "SELECT nilai_persepsi, COUNT(*) AS total
                                             FROM penilaian_detail
                                             WHERE pernyataan_id = $id
                                             GROUP BY nilai_persepsi"
                                        );

                                        while ($h = mysqli_fetch_assoc($q2)) {
                                            $persepsi[$h['nilai_persepsi']] = $h['total'];
                                        }

                                        $totalP = array_sum($persepsi);
                                        $sumP =
                                            $persepsi[1] * 1 +
                                            $persepsi[2] * 2 +
                                            $persepsi[3] * 3 +
                                            $persepsi[4] * 4 +
                                            $persepsi[5] * 5;

                                        $rPersepsi = ($totalP > 0) ? ($sumP / $totalP) : 0;

                                        if (!isset($dimensiHarapan[$dimID])) {
                                            $dimensiHarapan[$dimID] = 0;
                                            $dimensiPersepsi[$dimID] = 0;
                                            $dimensiJumlahItem[$dimID] = 0;
                                        }

                                        $dimensiHarapan[$dimID] += $rHarapan;
                                        $dimensiPersepsi[$dimID] += $rPersepsi;
                                        $dimensiJumlahItem[$dimID]++;

                                        if ($rHarapan > 0 || $rPersepsi > 0) {
                                            $totalRataHarapan += $rHarapan;
                                            $totalRataPersepsi += $rPersepsi;
                                            $totalItem++;
                                        }

                                        // GAP
                                        $gap = $rPersepsi - $rHarapan;
                                        $ket = ($gap >= 0) ? "Sesuai Harapan" : "Tidak Sesuai Harapan";
                                        $color = ($gap >= 0) ? "success" : "danger";
                                        ?>

                                        <?php
                                        $rataTotalHarapan = ($totalItem > 0)
                                            ? number_format($totalRataHarapan / $totalItem, 2)
                                            : 0;

                                        $rataTotalPersepsi = ($totalItem > 0)
                                            ? number_format($totalRataPersepsi / $totalItem, 2)
                                            : 0;
                                        ?>

                                    <?php } ?>
                                    <?php
                                    $dimensiQuery = mysqli_query($conn, "SELECT * FROM dimensi ORDER BY dimensi_id ASC");

                                    while ($d = mysqli_fetch_assoc($dimensiQuery)) {

                                        $id = $d['dimensi_id'];

                                        $rH = isset($dimensiHarapan[$id]) && $dimensiJumlahItem[$id] > 0
                                            ? number_format($dimensiHarapan[$id] / $dimensiJumlahItem[$id], 2)
                                            : 0;

                                        $rP = isset($dimensiPersepsi[$id]) && $dimensiJumlahItem[$id] > 0
                                            ? number_format($dimensiPersepsi[$id] / $dimensiJumlahItem[$id], 2)
                                            : 0;

                                        $gapDim = $rP - $rH;
                                        ?>

                                        <tr>
                                            <td colspan="" class=" font-weight-bold text-center">
                                                <?= $no++ ?>
                                            </td>
                                            <td colspan="" class=" font-weight-bold">
                                                <?= $d['nama_dimensi'] ?>
                                            </td>

                                            <td class=" text-center font-weight-bold"><?= $rH ?></td>
                                            <td class=" text-center font-weight-bold"><?= $rP ?></td>
                                            <td class=" text-center font-weight-bold">
                                                <?= number_format($gapDim, 2) ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="text-<?= $color ?> px-3 py-2">
                                                    <?= $ket ?>
                                                </span>
                                            </td>
                                        </tr>

                                    <?php } ?>
                                </tbody>


                            </table>

                        </div>
                    </div>
                </div>

            </div>
            <div class="print justify-content-end mt-5">
                <div class="d-flex flex-column align-items-end">
                    <p>Jakarta, <?= $tanggal ?></p>
                    <p class="mb-5">Pengurus ASPEK Indonesia</p>
                    <br>
                    <p><strong><?= $namaTTD ?></strong></p>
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