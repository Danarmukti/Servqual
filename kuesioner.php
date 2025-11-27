<?php
include "component/header.php";
include "component/footer.php";

header_component("Kuesioner Page");

if (!isset($_SESSION['pengunjung'])) {
    echo "<script>alert('Silakan isi identitas terlebih dahulu'); window.location='pengunjung.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /// =========================================================
    // CEK APAKAH DATA PENGUNJUNG ADA DI SESSION
    // =========================================================

    $pengunjung = $_SESSION['pengunjung'];

    $nama = mysqli_real_escape_string($conn, $pengunjung['name']);
    $email = mysqli_real_escape_string($conn, $pengunjung['email']);
    $phone = mysqli_real_escape_string($conn, $pengunjung['phone']);
    $tanggal_input = mysqli_real_escape_string($conn, $pengunjung['tanggal']);

    // =========================================================
    // 1. SIMPAN PENGUNJUNG KE TABEL USERS
    // =========================================================

    // Cek apakah email sudah pernah digunakan
    $cekEmail = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email' LIMIT 1");

    if (mysqli_num_rows($cekEmail) > 0) {
        // jika email sudah ada, ambil user_id
        $user = mysqli_fetch_assoc($cekEmail);
        $user_id = $user['user_id'];
    } else {
        // user baru → masukkan ke database
        mysqli_query($conn, "
            INSERT INTO users (nama, email, phone, role)
            VALUES ('$nama', '$email', '$phone', 'user')
        ");
        $user_id = mysqli_insert_id($conn);
    }


    // =========================================================
    // 2. SIMPAN PENILAIAN
    // =========================================================

    mysqli_query($conn, "
        INSERT INTO penilaian (user_id, tanggal)
        VALUES ('$user_id', '$tanggal_input')
    ");

    $penilaian_id = mysqli_insert_id($conn);


    // =========================================================
    // 3. SIMPAN DETAIL PENILAIAN
    // =========================================================

    foreach ($_POST['harapan'] as $pernyataan_id => $nilai_harapan) {

        $nilai_persepsi = $_POST['persepsi'][$pernyataan_id];
        $gap = $nilai_persepsi - $nilai_harapan;

        mysqli_query($conn, "
            INSERT INTO penilaian_detail
            (penilaian_id, pernyataan_id, nilai_harapan, nilai_persepsi, gap)
            VALUES ('$penilaian_id', '$pernyataan_id', '$nilai_harapan', '$nilai_persepsi', '$gap')
        ");
    }


    // =========================================================
    // 4. HAPUS SESSION PENGUNJUNG AGAR TIDAK DOUBLE SUBMIT
    // =========================================================
    unset($_SESSION['pengunjung']);
    redirect('pengunjung.php', 'Penilaian berhasil disimpan. Terima kasih atas partisipasi Anda!', 200);
}

$dimensiQuery = mysqli_query($conn, " SELECT * FROM dimensi ORDER BY dimensi_id ASC ");
?>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-end my-3">
            <form action="pengunjung.php" method="post">
                <button class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
                    <span class="text">Kembali</span>
                </button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-2">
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
                <div class="card o-hidden border-0 shadow-lg my-2">
                    <div class="card-body p-0">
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
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card o-hidden border-0 shadow-lg my-2">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h2 class="text-gray-900">
                                PENILAIAN PENGUNJUNG TERHADAP KANTOR SERIKAT PEKERJA
                            </h2>
                            <hr>
                        </div>

                        <form action="" method="POST">

                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <h4 class="text-primary text-center">Kuesioner Pelayanan</h4>
                                </div>
                                <div class="card-body">
                                    Silakan berikan penilaian Anda dengan memilih angka (1–5) untuk kolom Harapan (E)
                                    dan Kenyataan (P).
                                </div>
                            </div>

                            <?php while ($dim = mysqli_fetch_assoc($dimensiQuery)) { ?>
                                <div class="card shadow mb-4">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="m-0"><?= strtoupper($dim['nama_dimensi']); ?></h5>
                                    </div>

                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="40">No</th>
                                                    <th>Pernyataan</th>
                                                    <th width="200">Harapan (E)</th>
                                                    <th width="200">Kenyataan (P)</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php
                                                $pernyataanQuery = mysqli_query(
                                                    $conn,
                                                    "SELECT * FROM pernyataan WHERE dimensi_id = {$dim['dimensi_id']} ORDER BY pernyataan_id ASC"
                                                );

                                                $no = 1;
                                                while ($p = mysqli_fetch_assoc($pernyataanQuery)) { ?>
                                                    <tr>
                                                        <td><?= $no++; ?></td>
                                                        <td><?= $p['isi_pernyataan']; ?></td>

                                                        <!-- HARAPAN -->
                                                        <td>
                                                            <div class="d-flex justify-content-between">
                                                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                                                    <label>
                                                                        <input type="radio"
                                                                            name="harapan[<?= $p['pernyataan_id']; ?>]"
                                                                            value="<?= $i ?>" required> <?= $i ?>
                                                                    </label>
                                                                <?php } ?>
                                                            </div>
                                                        </td>

                                                        <!-- PERSEPSI -->
                                                        <td>
                                                            <div class="d-flex justify-content-between">
                                                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                                                    <label>
                                                                        <input type="radio"
                                                                            name="persepsi[<?= $p['pernyataan_id']; ?>]"
                                                                            value="<?= $i ?>" required> <?= $i ?>
                                                                    </label>
                                                                <?php } ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php } ?>

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            <?php } ?>

                            <button type="submit" class="btn btn-info btn-lg btn-block mb-5">
                                Simpan Penilaian
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php footer_component(); ?>
</body>

</html>