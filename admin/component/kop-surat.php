<?php
function kop_surat_component($title = "My Website")
{ ?>
    <div class="print row">
        <div class="col-12 text-center">
            <img src="img/logo.png" alt="Logo" style="width: 400px;" class="logo mb-2">
            <p>Jl. Kebagusan Raya RT.1/RW.7 no. 2, Kec. Ps. Minggu, Kota Jakarta Selatan, DKI Jakarta 12550</p>

        </div>
        <div class="col-3"></div>
    </div>
    <div class="print row">
        <div class="col">
            <hr style="height: 3px; background: #000;">
        </div>
    </div>

    <div class="print title text-center mb-4">
        <h2>Laporan <?= $title ?></h2>
    </div>
    <?php
} ?>