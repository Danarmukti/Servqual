<?php

$halaman = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'], '/') + 1);

?>

<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <img src="img/logo-white.png" alt="logo" style="width: 100%;">
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= $halaman == 'index.php' ? 'active bg-gray-900' : ''; ?> ">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Kelola
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item <?= $halaman == 'dimensi.php' ? 'active bg-gray-900' : ''; ?> ">
        <a class="nav-link " href="dimensi.php">
            <i class="fas fa-fw fa-cog"></i>
            <span>Dimensi</span>
        </a>
    </li>

    <li
        class="nav-item <?= ($halaman == 'pernyataan.php') || ($halaman == 'tambah-pernyataan.php') ? 'active bg-gray-900' : ''; ?> ">
        <a class="nav-link " href="pernyataan.php">
            <i class="fas fa-question-circle"></i>
            <span>Pernyataan/Item</span>
        </a>
    </li>

    <li
        class="nav-item <?= ($halaman == 'pengunjung.php') || ($halaman == 'tambah-pengunjung.php') ? 'active bg-gray-900' : ''; ?>">
        <a class="nav-link " href="pengunjung.php">
            <i class="fas fa-users"></i>
            <span>Pengunjung</span>
        </a>
    </li>


    <!-- Nav Item - Utilities Collapse Menu -->
    <li
        class="nav-item <?= ($halaman == 'responden.php') || ($halaman == 'responden-detail.php') || ($halaman == 'penilaian-detail.php') || ($halaman == 'servqual.php') || ($halaman == 'dimensi-detail.php') ? 'active bg-gray-900' : ''; ?>">
        <a class="nav-link <?= ($halaman == 'responden.php') || ($halaman == 'responden-detail.php') || ($halaman == 'penilaian-detail.php') || ($halaman == 'servqual.php') || ($halaman == 'dimensi-detail.php') ? '' : 'collapsed'; ?>"
            href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Laporan</span>
        </a>
        <div id="collapseUtilities"
            class="collapse <?= ($halaman == 'responden.php') || ($halaman == 'responden-detail.php') || ($halaman == 'penilaian-detail.php') || ($halaman == 'servqual.php') || ($halaman == 'dimensi-detail.php') ? 'show' : ''; ?>"
            aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Laporan:</h6>
                <a class="collapse-item <?= ($halaman == 'dimensi-detail.php') ? 'active' : ''; ?>"
                    href="dimensi-detail.php">Dimensi</a>
                <a class="collapse-item <?= ($halaman == 'responden.php') || ($halaman == 'responden-detail.php') ? 'active' : ''; ?>"
                    href="responden.php">Responden</a>
                <a class="collapse-item <?= $halaman == 'penilaian-detail.php' ? 'active' : ''; ?>"
                    href="penilaian-detail.php">Penilaian Detail</a>
                <a class="collapse-item <?= $halaman == 'servqual.php' ? 'active' : ''; ?>" href="servqual.php">
                    Servqual</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link btn btn-danger" href="logout.php">
            <i class="fas fa-sign-out-alt fa-sm fa-fw text-gray-400"></i>
            <span class="">Logout</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>