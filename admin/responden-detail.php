<?php
include "component/header.php";
include "component/footer.php";

header_component("Data Penilaian");

$penilaian_id = $_GET['penilaian_id'];
// Query ambil data penilaian + user
$query = mysqli_query(
    $conn,
    "SELECT 
        p.penilaian_id,
        p.tanggal,
        u.user_id,
        u.nama,
        u.email,
        u.phone
     FROM penilaian p
     JOIN users u ON p.user_id = u.user_id
     WHERE penilaian_id = $penilaian_id
     ORDER BY p.penilaian_id DESC"
);
$queryPenilaian = mysqli_query(
    $conn,
    "SELECT * FROM 
    penilaian_detail 
    JOIN pernyataan ON penilaian_detail.pernyataan_id = pernyataan.pernyataan_id
    WHERE penilaian_id = $penilaian_id "
);


kop_surat_component("Data Detail Responden");
?>

<div id="wrapper">

    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-4 text-gray-800">Detail Data Penilaian Responden</h1>
                    <a href="" class="no-print btn btn-primary btn-sm shadow-sm" onclick="window.print(); ">
                        <i class="fas fa-download fa-sm text-white-50"></i> Print Laporan
                    </a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header row d-flex justify-content-between align-items-center m-1">
                        <h6 class="m-0 font-weight-bold text-primary">Data Pengunjung</h6>


                        <a href="responden.php" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-arrow-left"></i>
                            </span>
                            <span class="text">Kembali</span>
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No HP</th>
                                        <th>Tanggal Mengisi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($query)) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['nama']; ?></td>
                                            <td><?= $row['email']; ?></td>
                                            <td><?= $row['phone']; ?></td>
                                            <td><?= formatTanggal($row['tanggal']); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Detail Hasil Penilaian
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pernyataan</th>
                                        <th>Nilai Harapan</th>
                                        <th>Nilai Persepsi</th>
                                        <th>GAP</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($queryPenilaian)) { ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['isi_pernyataan']; ?></td>
                                            <td><?= $row['nilai_harapan']; ?></td>
                                            <td><?= $row['nilai_persepsi']; ?></td>
                                            <td>
                                                <h6
                                                    class="text-center font-weight-bold text-<?= $row['gap'] < 0 ? 'danger' : 'success'; ?>">
                                                    <?= $row['gap']; ?>
                                                </h6>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="d-flex justify-content-end mt-5">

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