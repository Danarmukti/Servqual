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

kop_surat_component("Data Penilaian Detail");

?>

<div id="wrapper">

    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-4 text-gray-800">Data Penilaian Detail</h1>
                    <a href="print-penilaian-detail.php" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-download fa-sm text-white-50"></i> Print Laporan
                    </a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Detail Penilaian
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 1000px; overflow-y: auto; overflow-x: auto;">
                            <table class="table table-hover table-bordered">

                                <thead class="sticky-top thead-dark" style="z-index: 1020;">
                                    <tr class="">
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
                                    <tr class="">
                                        <th class="h6 text-center">Sangat Tidak Setuju</th>
                                        <th class="h6 text-center">Tidak Setuju</th>
                                        <th class="h6 text-center">Netral</th>
                                        <th class="h6 text-center">Setuju</th>
                                        <th class="h6 text-center">Sangat Setuju</th>
                                        <th class="h6 text-center">Sangat Tidak Setuju</th>
                                        <th class="h6 text-center">Tidak Setuju</th>
                                        <th class="h6 text-center">Netral</th>
                                        <th class="h6 text-center">Setuju</th>
                                        <th class="h6 text-center">Sangat Setuju</th>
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

                                        // Hitung rata-rata persepsi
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
                                            <td class="text-center font-weight-bold">
                                                <?= $rataPersepsi - $rataHarapan ?>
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
                                    <tr class="">
                                        <td colspan="8" class="table-dark text-center font-weight-bold">Rata-Rata
                                            Total Harapan
                                        </td>
                                        <td class="table-dark text-center font-weight-bold"><?= $rataHarapanTotal ?>
                                        </td>
                                        <td colspan="5" class="table-dark text-center font-weight-bold">Rata-Rata
                                            Total
                                            Persepsi
                                        </td>
                                        <td class="table-dark text-center font-weight-bold">
                                            <?= $rataPersepsiTotal ?>
                                        </td>
                                        <td class="table-dark text-center font-weight-bold">
                                            <?= $rataPersepsiTotal - $rataHarapanTotal ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>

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