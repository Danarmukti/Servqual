<?php
include "component/header.php";
include "component/footer.php";
header_component("Dashboard Page");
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
                    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                </div>
                <div class="d-sm-flex align-items-center justify-content-center mb-4">
                    <h1 class="h3 mb-0 text-gray-900 text-center">Simulasi Program Penilaian Para Pengunjung
                        Terhadap Kantor
                        Serikat
                        Pekerja Menggunakan Metode SERVQUAL
                    </h1>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-bottom-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Responden</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?= getCount('penilaian'); ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-bottom-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Dimensi</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?= getCount('dimensi'); ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-cog fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-bottom-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Pernyataan/item
                                        </div>
                                        <div class="row no-gutters align-items-center">
                                            <div class="col-auto">
                                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                    <?= getCount('pernyataan'); ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-question-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Content Row -->
                <div class="row">
                    <!-- Area Chart -->
                    <div class="col-12">
                        <?php
                        $q = mysqli_query($conn, "
                                SELECT nilai_harapan, COUNT(*) AS total
                                FROM penilaian_detail
                                GROUP BY nilai_harapan
                            ");

                        $total = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

                        while ($r = mysqli_fetch_assoc($q)) {
                            $total[$r['nilai_harapan']] = $r['total'];
                        }
                        ?>

                        <?php
                        $qHarapan = mysqli_query($conn, "
                                SELECT nilai_harapan, COUNT(*) AS total
                                FROM penilaian_detail
                                GROUP BY nilai_harapan
                            ");

                        $totalHarapan = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                        while ($r = mysqli_fetch_assoc($qHarapan)) {
                            $totalHarapan[$r['nilai_harapan']] = $r['total'];
                        }

                        $qPersepsi = mysqli_query($conn, "
                                SELECT nilai_persepsi, COUNT(*) AS total
                                FROM penilaian_detail
                                GROUP BY nilai_persepsi
                            ");

                        $totalPersepsi = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                        while ($p = mysqli_fetch_assoc($qPersepsi)) {
                            $totalPersepsi[$p['nilai_persepsi']] = $p['total'];
                        }
                        ?>


                        <!-- Bar Chart -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Chart Pilihan Responden</h6>
                            </div>
                            <div class="card-body">
                                <div class="chart-bar">
                                    <canvas id="myBarChart"></canvas>
                                </div>
                                <hr>
                                <div
                                    class="d-md-none mt-4 text-start small align-items-md-center justify-content-between small d-flex flex-md-row flex-column">
                                    <h6>Nilai Harapan:</h6>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-success"></i> Sangat Setuju:
                                        <?= $totalHarapan[5] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-info"></i> Setuju: <?= $totalHarapan[4] ?>

                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-secondary"></i> Netral:
                                        <?= $totalHarapan[3] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-warning"></i> Tidak Setuju:
                                        <?= $totalHarapan[2] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-danger"></i> Sangat Tidak Setuju:
                                        <?= $totalHarapan[1] ?>
                                    </span>
                                </div>
                                <div
                                    class="d-md-none mt-4 text-start align-items-md-center justify-content-between small d-flex flex-md-row flex-column">
                                    <h6>Nilai Persepsi:</h6>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-success"></i> Sangat Setuju:
                                        <?= $totalPersepsi[5] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-info"></i> Setuju: <?= $totalPersepsi[4] ?>

                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-secondary"></i> Netral:
                                        <?= $totalPersepsi[3] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-warning"></i> Tidak Setuju:
                                        <?= $totalPersepsi[2] ?>
                                    </span>
                                    <span class="mr-5">
                                        <i class="fas fa-circle text-danger"></i> Sangat Tidak Setuju:
                                        <?= $totalPersepsi[1] ?>
                                    </span>
                                </div>
                            </div>
                        </div>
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


<div class="d-none">
    <input type="text" id="persepsi1" value="<?= $totalPersepsi[1] ?>">
    <input type="text" id="persepsi2" value="<?= $totalPersepsi[2] ?>">
    <input type="text" id="persepsi3" value="<?= $totalPersepsi[3] ?>">
    <input type="text" id="persepsi4" value="<?= $totalPersepsi[4] ?>">
    <input type="text" id="persepsi5" value="<?= $totalPersepsi[5] ?>">
</div>
<div class="d-none">
    <input type="text" id="harapan1" value="<?= $totalHarapan[1] ?>">
    <input type="text" id="harapan2" value="<?= $totalHarapan[2] ?>">
    <input type="text" id="harapan3" value="<?= $totalHarapan[3] ?>">
    <input type="text" id="harapan4" value="<?= $totalHarapan[4] ?>">
    <input type="text" id="harapan5" value="<?= $totalHarapan[5] ?>">
</div>

<?php
footer_component();
?>