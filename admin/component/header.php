<?php
include 'config/config.php';
include 'component/kop-surat.php';
require "auth.php";
function header_component($title = "My Website")
{
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title><?= $title ?></title>
        <!-- Custom fonts for this template-->
        <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
        <link
            href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
            rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="css/sb-admin-2.min.css" rel="stylesheet">

        <script src="js/jquery-3.7.1.min.js"></script>

        <style>
            .print {
                display: none;
            }

            @media print {

                .print {
                    display: block;
                }

                .no-print {
                    display: none;
                }

                /* Hilangkan elemen-elemen yang tidak perlu saat print */
                #accordionSidebar,
                #aksi,
                .navbar,
                .no-print,
                .pagination,
                footer,
                .sticky-footer,
                form,
                .card-header,
                #pagination-nav {
                    display: none !important;
                    visibility: hidden !important;
                }

                /* Full width agar rapi di kertas */
                #content-wrapper,
                #content,
                .container-fluid,
                .card,
                .card-body {
                    margin: 0 !important;
                    padding: 0 !important;
                    width: 100% !important;
                }

                /* Rapikan tabel */
                table {
                    width: 100% !important;
                    border-collapse: collapse !important;
                    font-size: 12px !important;
                }

                table th,
                table td {
                    border: 1px solid black !important;
                    padding: 6px !important;
                }

                thead {
                    background-color: #e0e0e0 !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>


    <body id="page-top">


    <?php } ?>