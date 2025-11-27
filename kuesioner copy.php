<?php
include "component/header.php";
include "component/footer.php";
header_component("Kuesioner Page");

// ============================
// PAGINATION & FILTER HANDLING
// ============================
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 100;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1";

// Filter Dimensi
if (!empty($_GET['filter_dimensi'])) {
    $filter_dimensi = validate($_GET['filter_dimensi']);
    $where .= " AND p.dimensi_id = '$filter_dimensi'";
}

// Filter Keyword
if (!empty($_GET['keyword'])) {
    $keyword = validate($_GET['keyword']);
    $where .= " AND p.isi_pernyataan LIKE '%$keyword%'";
}

// ============================
// HITUNG TOTAL DATA
// ============================
$totalQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total 
     FROM pernyataan p 
     JOIN dimensi d ON p.dimensi_id = d.dimensi_id
     $where"
);

$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPages = ceil($totalData / $limit);

// ============================
// QUERY DATA PER HALAMAN
// ============================
$query = mysqli_query(
    $conn,
    "SELECT p.pernyataan_id, p.isi_pernyataan, d.nama_dimensi
     FROM pernyataan p
     JOIN dimensi d ON p.dimensi_id = d.dimensi_id
     $where
     ORDER BY p.pernyataan_id ASC
     LIMIT $limit OFFSET $offset"
);

// Query filter untuk pagination
$params = $_GET;
unset($params['page']);
$filterQuery = http_build_query($params);

?>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Basic Card Example -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <div class="text-center">
                                        <h1 class="h2 text-gray-900 mb-4">PENILAIAN PENGUNJUNG TERHADAP KANTOR SERIKAT
                                            PEKERJA
                                        </h1>
                                    </div>
                                </h6>
                            </div>
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Kuesioner</h6>
                            </div>
                            <div class="card-body">
                                Tujuan dari kuesioner ini adalah untuk mengetahui persepsi dan harapan pengunjung
                                terhadap kualitas pelayanan di Kantor Serikat Pekerja berdasarkan lima dimensi
                                SERVQUAL, yaitu Tangibles, Reliability, Responsiveness, Assurance, dan Empathy.
                            </div>
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Petunjuk Pengisian</h6>
                            </div>
                            <div class="card-body">
                                Beri tanda (✔) pada angka yang sesuai dengan pendapat Anda untuk setiap pernyataan
                                pada kolom Harapan (E) dan Kenyataan (P).
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg ">
                    <div class="card-body p-0">
                        <!-- TABLE -->
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Keterangan</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Skala</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Sangat Tidak Setuju</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Tidak Setuju</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Netral</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Setuju</td>
                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Sangat Setuju</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pertanyaan</th>
                                            <th width="250px">Harapan</th>
                                            <th width="250px">Kenyataan</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($query)) { ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $row['isi_pernyataan']; ?></td>
                                                <td>
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="harapan_<?= $row['pernyataan_id'] ?>"
                                                                id="harapan_<?= $row['pernyataan_id'] ?>_<?= $i ?>"
                                                                value="<?= $i ?>">
                                                            <label class="form-check-label"
                                                                for="harapan_<?= $row['pernyataan_id'] ?>_<?= $i ?>">
                                                                <?= $i ?>
                                                            </label>
                                                        </div>
                                                    <?php endfor; ?>
                                                </td>
                                                <td>
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="kenyataan_<?= $row['pernyataan_id'] ?>"
                                                                id="kenyataan_<?= $row['pernyataan_id'] ?>_<?= $i ?>"
                                                                value="<?= $i ?>">
                                                            <label class="form-check-label"
                                                                for="kenyataan_<?= $row['pernyataan_id'] ?>_<?= $i ?>">
                                                                <?= $i ?>
                                                            </label>
                                                        </div>
                                                    <?php endfor; ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                                <!-- PAGINATION -->
                                <nav>
                                    <ul class="pagination">

                                        <!-- Tombol Previous -->
                                        <li class="page-item <?= ($page <= 1 ? 'disabled' : '') ?>">
                                            <a class="page-link"
                                                href="?page=<?= $page - 1 ?>&<?= $filterQuery ?>#dataTable">Previous</a>
                                        </li>

                                        <?php
                                        $start = max(1, $page - 2);
                                        $end = min($totalPages, $start + 3);

                                        for ($i = $start; $i <= $end; $i++) { ?>
                                            <li class="page-item <?= ($i == $page ? 'active' : '') ?>">
                                                <a class="page-link" href="?page=<?= $i ?>&<?= $filterQuery ?>#dataTable">
                                                    <?= $i ?>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <!-- Tombol Next -->
                                        <li class="page-item <?= ($page >= $totalPages ? 'disabled' : '') ?>">
                                            <a class="page-link"
                                                href="?page=<?= $page + 1 ?>&<?= $filterQuery ?>#dataTable">Next</a>
                                        </li>

                                    </ul>
                                </nav>


                            </div>
                        </div>
                        <!-- Basic Card Example -->
                        <div class="card shadow mb-4">

                        </div>
                        <!-- Nested Row within Card Body -->
                        <div class="row">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    footer_component();
    ?>