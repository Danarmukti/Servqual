<?php
include "component/header.php";
include "component/footer.php";
header_component("Admin Login Page");

if (isset($_SESSION['loggedin'])) {

    ?>
    <script> window.location.href = 'admin/index.html'</script>
    <?php
}

?>


<body class="bg-gradient-warning">

    <div class="container ">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col">
                                <div class="p-5">
                                    <?= alertMessage() ?>
                                    <div class="text-center">
                                        <h1 class="h2 text-gray-900 mb-4">PENILAIAN PENGUNJUNG TERHADAP KANTOR SERIKAT
                                            PEKERJA
                                        </h1>
                                        <hr>
                                    </div>
                                    <form class="user" method="post" action="code.php">
                                        <div class="text-center">
                                            <h2 class="h4 text-gray-900 mb-4">ADMIN PENILAIAN PENGUNJUNG</h2>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="name" class="form-control form-control-user"
                                                id="exampleInputEmail" placeholder="Username">
                                        </div>

                                        <div class="form-group">
                                            <input type="password" name="password"
                                                class="form-control form-control-user" id="exampleInputPassword"
                                                placeholder="Password">
                                        </div>

                                        <button type="submit" name="loginAdmin"
                                            class="btn btn-primary btn-user btn-block">
                                            Login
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