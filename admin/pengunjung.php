<?php
include "component/header.php";
include "component/footer.php";

header_component("Dashboard Page");

$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// filter role user
$where = "WHERE role = 'user'";

// Filter Keyword
if (!empty($_GET['keyword'])) {
    $keyword = validate($_GET['keyword']);
    $where .= " AND nama LIKE '%$keyword%'";
}

// --- Hitung total data ---
$totalQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users $where"
);
$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPages = ceil($totalData / $limit);

// --- Ambil data user ---
$query = mysqli_query(
    $conn,
    "SELECT user_id, nama, email, username, phone, role
     FROM users
     $where
     ORDER BY user_id ASC
     LIMIT $limit OFFSET $offset"
);

// Agar pagination tetap membawa query GET lainnya
$params = $_GET;
unset($params['page']);
$filterQuery = http_build_query($params);

kop_surat_component("Data Pengunjung");

?>

<div id="wrapper">

    <!-- Sidebar -->
    <?php include "component/sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include "component/navbar.php"; ?>

            <div class="container-fluid">

                <!-- Alert -->
                <div id="alert"></div>

                <script>
                    function showAlert(message) {
                        if (message.trim() === "") return;

                        const box = document.getElementById('alert');
                        box.innerHTML = message;
                        box.style.display = 'block';

                        setTimeout(() => {
                            box.style.opacity = '0';
                            setTimeout(() => {
                                box.style.display = 'none';
                                box.style.opacity = '1';
                            }, 200);
                        }, 2500);
                    }
                    showAlert(`<?= alertMessage() ?>`);
                </script>


                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Pengunjung</h1>
                    <a href="" class="no-print btn btn-primary btn-sm shadow-sm" onclick="window.print(); ">
                        <i class="fas fa-download fa-sm text-white-50"></i> Print Laporan
                    </a>
                </div>

                <!-- Card -->
                <div class="card shadow mb-4">

                    <div class="card-header py-3">

                        <!-- Title + Limit + Add Button -->
                        <div class="row d-flex justify-content-between align-items-center m-1">
                            <h6 class="m-0 font-weight-bold text-primary">Data Pengunjung</h6>

                            <a href="tambah-pengunjung.php" class="btn btn-primary btn-icon-split">
                                <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                                <span class="text">Tambah Pengunjung</span>
                            </a>
                        </div>

                        <!-- FILTER -->
                        <div class="row d-flex justify-content-between align-items-center m-1">
                            <!-- Limit -->
                            <form method="GET" class="mb-3">
                                <div class="form-inline">

                                    <label class="mr-2">Tampilkan:</label>

                                    <select name="limit" class="form-control" onchange="this.form.submit()">
                                        <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                                        <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                                        <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                                        <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                                        <option value="999" <?= $limit == 999 ? 'selected' : '' ?>>Semua</option>
                                    </select>

                                    <input type="hidden" name="page" value="1">

                                    <?php if (!empty($_GET['keyword'])) { ?>
                                        <input type="hidden" name="keyword" value="<?= $_GET['keyword']; ?>">
                                    <?php } ?>

                                </div>
                            </form>
                            <form method="GET" class="form-inline mb-3">

                                <!-- Keyword -->
                                <input type="text" name="keyword" class="form-control mr-2"
                                    placeholder="Cari Pengunjung" value="<?= $_GET['keyword'] ?? '' ?>">

                                <button class="btn btn-info" type="submit">Filter</button>
                                <a href="pengunjung.php" class="btn btn-secondary ml-2">Reset</a>

                            </form>

                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No Id</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No Telp</th>
                                        <th width="120px" class="no-print">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <script>
                                        $(function () {
                                            $('[data-toggle="tooltip"]').tooltip()
                                            $('[data-Hapustoggle="tooltip"]').tooltip()
                                        })
                                    </script>
                                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                                        <tr>
                                            <td><?= $row['user_id']; ?></td>
                                            <td><?= $row['nama']; ?></td>
                                            <td><?= $row['email']; ?></td>
                                            <td><?= $row['phone']; ?></td>

                                            <td class="no-print text-center">
                                                <a href="edit-pengunjung.php?user_id=<?= $row['user_id']; ?>"
                                                    class="btn btn-info btn-circle" title="Edit" data-toggle="tooltip"
                                                    data-placement="top">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <a href="#" class="btn btn-danger btn-circle deleteBtn" data-toggle="modal"
                                                    data-target="#deleteModal" data-Hapustoggle="tooltip"
                                                    data-placement="top" data-iddelete="<?= $row['user_id']; ?>"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>

                            </table>

                            <!-- PAGINATION -->
                            <nav id="pagination-nav">
                                <ul class="pagination pagination-sm justify-content-end">

                                    <!-- Previous -->
                                    <li class="page-item <?= ($page <= 1 ? 'disabled' : '') ?>">
                                        <a class="page-link"
                                            href="?page=<?= $page - 1 ?>&<?= $filterQuery ?>#pagination-nav">Sebelumnya</a>
                                    </li>

                                    <?php
                                    // Maksimal 4 angka pagination
                                    $maxVisible = 4;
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

                                    <!-- Next -->
                                    <li class="page-item <?= ($page >= $totalPages ? 'disabled' : '') ?>">
                                        <a class="page-link"
                                            href="?page=<?= $page + 1 ?>&<?= $filterQuery ?>#pagination-nav">Selanjutnya</a>
                                    </li>

                                </ul>
                            </nav>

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

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="text-center my-auto">
                        <span>Copyright © ASPEK INDONESIA <?= date("Y") ?></span>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal">
        <div class="modal-dialog">
            <form method="POST" action="delete-pengunjung-code.php">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Menghapus Pernyataan</h5>
                        <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
                    </div>

                    <input id="delete-id" name="deletePengunjungId" type="hidden">

                    <div class="modal-body">
                        Yakin ingin menghapus data ini secara permanen?
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" name="deletePengunjung">Hapus</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</div>

<script>
    const deleteButtons = document.querySelectorAll('.deleteBtn');
    const idDeleteInput = document.getElementById('delete-id');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            idDeleteInput.value = this.getAttribute('data-iddelete');
        });
    });
</script>

<?php
footer_component();
?>