<?php
include "component/header.php";
include "component/footer.php";
header_component("Pengunjung Page");
?>

<body class="bg-gradient-warning">

    <div class="container ">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <?= alertMessage() ?>
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h2 text-gray-900 mb-4">PENILAIAN PENGUNJUNG TERHADAP KANTOR SERIKAT
                                            PEKERJA
                                        </h1>
                                        <hr>
                                    </div>
                                    <form class="user" action="pengunjung-code.php" method="POST">
                                        <div class="text-center">
                                            <h2 class="h4 text-gray-900 mb-4">PENILAIAN PENGUNJUNG</h2>
                                        </div>
                                        <div class="form-group">
                                            <h3 class="h6 text-gray-900 mb-4">Masuk Sebagai : Pengunjung</h3>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="name" class="form-control form-control-user"
                                                id="exampleInputEmail" placeholder="Nama Lengkap">
                                        </div>
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user"
                                                id="exampleInputEmail" aria-describedby="emailHelp" placeholder="Email">
                                        </div>
                                        <div class="form-group">
                                            <input type="number" name="phone" class="form-control form-control-user"
                                                id="exampleInputEmail" placeholder="No. Telp">
                                        </div>

                                        <div class="form-group">
                                            <input type="datetime-local" name="tanggal"
                                                class="form-control form-control-user" id="exampleInputPassword"
                                                placeholder="Tanggal" value="<?php echo date('Y-m-d\TH:i'); ?>">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="keperluan" class="form-control form-control-user"
                                                id="exampleInputEmail" placeholder="Keperluan">
                                        </div>
                                        <button type="submit" name="tambahPengunjung" href="#"
                                            class="btn btn-primary btn-user btn-block">
                                            Lanjut
                                        </button>
                                        <a href="index.php" class="btn btn-danger btn-user btn-block">
                                            Kembali
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    footer_component();
    ?>