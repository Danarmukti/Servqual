<?php
include "component/header.php";
include "component/footer.php";
header_component("Login Page");
?>

<body class="bg-gradient-warning">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <?= alertMessage() ?>
                        <div class="row">
                            <div class="col">
                                <div class="p-5">
                                    <div class="text-center">
                                        <img src="assets/img/logo.png" alt="logo"
                                            style="width: 50%; margin-bottom: 1rem;">
                                    </div>
                                    <div class="text-center">
                                        <h1 class="h2 text-gray-900 mb-4">PENILAIAN PENGUNJUNG TERHADAP KANTOR SERIKAT
                                            PEKERJA
                                        </h1>
                                        <hr>
                                    </div>
                                    <form class="user">
                                        <div class="text-center">
                                            <h2 class="h4 text-gray-900 mb-4">MASUK SEBAGAI:</h2>
                                            <hr>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-6 mb-3 mb-sm-0">
                                                <a type="submit" href="admin.php"
                                                    class="btn btn-info btn-user btn-block">
                                                    Admin
                                                </a>
                                            </div>
                                            <div class="col-sm-6 mb-3 mb-sm-0">
                                                <a type="submit" href="pengunjung.php"
                                                    class="btn btn-warning btn-user btn-block">
                                                    Pengunjung
                                                </a>
                                            </div>
                                        </div>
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