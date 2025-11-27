<?php
include "component/header.php";
include "component/footer.php";

header_component("Dashboard Page");


$query = mysqli_query(
    $conn,
    "SELECT d.dimensi_id, d.nama_dimensi, d.deskripsi,
            COUNT(p.pernyataan_id) AS jumlah_item
            FROM dimensi d
            LEFT JOIN pernyataan p ON d.dimensi_id = p.dimensi_id
            GROUP BY d.dimensi_id
            ORDER BY d.dimensi_id ASC"
);

kop_surat_component("Data Dimensi");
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
                    <h1 class="h3 mb-0 text-gray-800">Dimensi</h1>
                    <a href="#" class="no-print d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"
                        onclick="window.print()"><i class="fas fa-download fa-sm text-white-50"></i> Print Laporan </a>
                </div>


                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Data Dimensi SERVQUAL</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Dimensi</th>
                                        <th>Deskripsi</th>
                                        <th>Item</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Dimensi</th>
                                        <th>Deskripsi</th>
                                        <th>Item</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                                        <tr>
                                            <td><?= $row['dimensi_id']; ?></td>
                                            <td><?= $row['nama_dimensi'] ?>
                                            </td>
                                            <td><?= $row['deskripsi']; ?></td>
                                            <td><?= $row['jumlah_item'] ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->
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