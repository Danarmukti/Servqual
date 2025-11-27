<?php
include "component/header.php";
include "component/footer.php";

header_component("Dashboard Page");

$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

$offset = ($page - 1) * $limit;

$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pernyataan");
$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPages = ceil($totalData / $limit);

$query = mysqli_query(
    $conn,
    "SELECT p.pernyataan_id, p.isi_pernyataan, d.nama_dimensi
     FROM pernyataan p
     JOIN dimensi d ON p.dimensi_id = d.dimensi_id
     ORDER BY p.pernyataan_id ASC
     LIMIT $limit OFFSET $offset"
);
?>

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <?php
    include "component/sidebar.php";
    ?>

    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php
            include "component/navbar.php";
            ?>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                <div id="alert">

                </div>
                <script>
                    function showAlert(message) {
                        const alertBox = document.getElementById('alert');
                        alertBox.innerHTML = message;
                        alertBox.style.display = 'block';

                        setTimeout(() => {
                            alertBox.style.opacity = '0';
                            setTimeout(() => {
                                alertBox.style.display = 'none';
                                alertBox.style.opacity = '1';
                            }, 200);
                        }, 2000);
                    }

                    showAlert(`<?= alertMessage() ?>`);
                </script>
                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Pernyataan/Item</h1>
                    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                            class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                </div>



                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <div class="row d-flex justify-content-between align-items-center m-1">
                            <h6 class="m-0 font-weight-bold text-primary">Ubah Data Pernyataan</h6>
                            <a href="pernyataan.php" class="btn btn-primary btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        $option = mysqli_query($conn, "SELECT * FROM dimensi");

                        if (isset($_GET['pernyataan_id'])) {

                            $pernyataan_id = validate($_GET['pernyataan_id']);

                            $pernyataanQuery = mysqli_query(
                                $conn,
                                "SELECT * FROM pernyataan WHERE pernyataan_id='$pernyataan_id' LIMIT 1"
                            );

                            if (mysqli_num_rows($pernyataanQuery) > 0) {
                                $pernyataanData = mysqli_fetch_assoc($pernyataanQuery);
                            } else {
                                echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
                                exit();
                            }
                            ?>

                            <form class="user" method="POST" action="update-pernyataan-code.php">
                                <input type="hidden" name="pernyataan_id" value="<?= $pernyataanData['pernyataan_id'] ?>">

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="exampleFormControlSelect1">Dimensi</label>
                                        <select class="form-control" name="dimensi" id="exampleFormControlSelect1" required>

                                            <?php while ($row = mysqli_fetch_assoc($option)) { ?>
                                                <option value="<?= $row['dimensi_id'] ?>"
                                                    <?= ($row['dimensi_id'] == $pernyataanData['dimensi_id']) ? 'selected' : '' ?>>
                                                    <?= $row['nama_dimensi'] ?>
                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <input class="d-none" name="pernyataanId" value="<?= $_GET['pernyataan_id'] ?>">
                                        <label for="">Pernyataan</label>
                                        <textarea rows="5" name="isi_pernyataan" class="form-control"
                                            required><?= htmlspecialchars($pernyataanData['isi_pernyataan']) ?></textarea>
                                    </div>
                                </div>

                                <div class="row mt-5 justify-content-end">
                                    <div class="col-md-3">
                                        <button type="submit" name="updatePernyataan"
                                            class="btn btn-primary btn-user btn-block">
                                            Ubah
                                        </button>
                                    </div>
                                </div>
                            </form>

                        <?php } else { ?>
                            <div class="alert alert-warning">Parameter ID tidak ditemukan.</div>
                        <?php } ?>
                    </div>

                </div>


            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; ASPEK INDONESIA <?= date("Y") ?></span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->


<?php
footer_component();
?>