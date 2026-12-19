
<?php
if (isset($_GET['page'])) {
    $page = $_GET['page'];

    if ($page == "dashboard") {
        include "dashboard.php";
    } elseif ($page == "data-ruangan") {
        include "data-ruangan.php";
    } elseif ($page == "tambah-ruangan") {
        include "tambah-ruangan.php";   
    } elseif ($page == "edit-ruangan") {
    include "edit-ruangan.php";
    } elseif ($page == "kategori-ruangan") {
    include "kategori-ruangan.php";
    } elseif ($page == "tambah-kategori") {
    include "tambah-kategori.php";
    } elseif ($page == "edit-kategori") {
    include "edit-kategori.php";
    } elseif ($page == "jadwal-penggunaan-ruangan") {
    include "jadwal-penggunaan-ruangan.php";
    } elseif ($page == "tambah-jadwal") {
    include "tambah-jadwal.php";
    }  elseif ($page == "edit-jadwal") {
    include "edit-jadwal.php";
    }  elseif ($page == "laporan") {
    include "laporan.php";
    }   elseif ($page == "detail-laporan") {
    include "detail-laporan.php";



}

    

} else {
    include "dashboard.php";
}
?>
