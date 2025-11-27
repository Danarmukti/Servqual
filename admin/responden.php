<?php
include "component/header.php";
include "component/footer.php";

header_component("Data Penilaian");


$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1 ";

// Filter tanggal mulai
if (!empty($_GET['start_date'])) {
    $start_date = validate($_GET['start_date']);
    $where .= " AND DATE(p.tanggal) >= '$start_date'";
}

// Filter tanggal akhir
if (!empty($_GET['end_date'])) {
    $end_date = validate($_GET['end_date']);
    $where .= " AND DATE(p.tanggal) <= '$end_date'";
}

if (!empty($_GET['keyword'])) {
    $keyword = validate($_GET['keyword']);
    $where .= " AND u.nama LIKE '%$keyword%'";
}

$totalQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM penilaian p
     JOIN users u ON p.user_id = u.user_id
     $where"
);

$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPages = ceil($totalData / $limit);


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
     $where
     ORDER BY p.penilaian_id DESC
    LIMIT $limit OFFSET $offset"
);


$params = $_GET;
unset($params['page']);
$filterQuery = http_build_query($params);


kop_surat_component("Data Responden");
?>

<div id="wrapper">

    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Data Responden</h1>
                    <a href="" class="no-print btn btn-primary btn-sm shadow-sm" onclick="window.print(); ">
                        <i class="fas fa-download fa-sm text-white-50"></i> Print Laporan
                    </a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Hasil Pengisian Kuesioner Pengunjung
                        </h6>

                    </div>

                    <div class="row d-flex justify-content-between align-items-center m-1">

                        <!-- Limit -->
                        <form method="GET" class="mb-3 ">
                            <div class="form-inline">

                                <label class="mr-2">Tampilkan:</label>

                                <select name="limit" class="form-control" onchange="this.form.submit()">
                                    <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                                    <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                                    <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                                    <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                                </select>

                                <?php if (!empty($_GET['keyword'])) { ?>
                                    <input type="hidden" name="keyword" value="<?= $_GET['keyword']; ?>">
                                <?php } ?>

                            </div>
                        </form>
                        <form method="GET" class="form-inline mb-3">
                            <label class="mr-2">Dari:</label>
                            <input type="date" name="start_date" class="form-control mr-2"
                                value="<?= $_GET['start_date'] ?? '' ?>">

                            <label class="mr-2">Sampai:</label>
                            <input type="date" name="end_date" class="form-control mr-2"
                                value="<?= $_GET['end_date'] ?? '' ?>">
                            <!-- Keyword -->
                            <input type="text" name="keyword" class="form-control mr-2" placeholder="Cari Responden..."
                                value="<?= $_GET['keyword'] ?? '' ?>">

                            <button class="btn btn-info" type="submit">Filter</button>
                            <a href="responden.php" class="btn btn-secondary ml-2">Reset</a>

                        </form>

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
                                        <th id="aksi">Aksi</th>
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

                                            <td id="aksi" class="text-center">
                                                <a href="responden-detail.php?penilaian_id=<?= $row['penilaian_id']; ?>"
                                                    class="btn btn-info btn-sm">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                            <nav id="pagination-nav">
                                <ul class="pagination pagination-sm  justify-content-end">


                                    <li class="page-item <?= ($page <= 1 ? 'disabled' : '') ?>">
                                        <a class="page-link"
                                            href="?page=<?= $page - 1 ?>&<?= $filterQuery ?>#pagination-nav">Sebelumnya</a>
                                    </li>

                                    <?php

                                    $maxVisible = 2;
                                    $startPage = max(1, $page - 1);
                                    $endPage = min($totalPages, $startPage + ($maxVisible - 1));

                                    if ($endPage - $startPage < $maxVisible - 1) {
                                        $startPage = max(1, $endPage - ($maxVisible - 1));
                                    }

                                    if ($startPage > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?page=1&' . $filterQuery . '#pagination-nav">1</a></li>';
                                        if ($startPage > 2)
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }

                                    for ($i = $startPage; $i <= $endPage; $i++) {
                                        $active = ($i == $page) ? 'active' : '';
                                        echo '<li class="page-item ' . $active . '">
                                                    <a class="page-link" href="?page=' . $i . '&' . $filterQuery . '#pagination-nav">' . $i . '</a>
                                                </li>';
                                    }

                                    if ($endPage < $totalPages) {
                                        if ($endPage < $totalPages - 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '&' . $filterQuery . '#pagination-nav">' . $totalPages . '</a></li>';
                                    }
                                    ?>


                                    <li class="page-item <?= ($page >= $totalPages ? 'disabled' : '') ?>">
                                        <a class="page-link"
                                            href="?page=<?= $page + 1 ?>&<?= $filterQuery ?>#pagination-nav">Selanjutnya</a>
                                    </li>

                                </ul>
                            </nav>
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