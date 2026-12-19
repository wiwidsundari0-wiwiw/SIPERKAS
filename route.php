<?php
if (isset($_GET['page'])) {
    $page = $_GET['page'];

    if ($page == "dashboard") {
        include "dashboard.php";
    } elseif ($page == "cari-ruangan") {
        include "cari-ruangan.php";
    } elseif ($page == "daftar-ruangan") {
        include "daftar-ruangan.php";
    } elseif ($page == "form-pengaduan") {
        include "form-pengaduan.php";
    } elseif ($page == "riwayat-laporan") {
        include "riwayat-laporan.php";
    }
} else {
    include "dashboard.php";
}
?>