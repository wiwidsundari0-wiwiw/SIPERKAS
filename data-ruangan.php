<?php
if (isset($_GET["hapus"])) {

    $where = [
        "id_ruangan" => $_GET["hapus"]
    ];

    $hapus = $db->del("ruangan", $where);

    if ($hapus > 0) {
        echo "<script>
            alert('Data ruangan berhasil dihapus!');
            document.location.href='?page=data-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Data ruangan gagal dihapus!');
        </script>";
    }
}
$data_ruangan = $db->show("ruangan");
$data_kategori = $db->show("kategori_ruangan");

if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $hasil_pencarian = [];

    foreach ($data_ruangan as $ruangan) {
        if (
            stripos($ruangan["nama_ruangan"], $keyword) !== false ||
            stripos($ruangan["gedung"], $keyword) !== false ||
            stripos($ruangan["lantai"], $keyword) !== false
        ) {
            $hasil_pencarian[] = $ruangan;
        }
    }

    $data_ruangan = $hasil_pencarian;
}

$no = 1;

?>


<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Ruangan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Ruangan</h3>

                    <div>
                        <a href="?page=kategori-ruangan" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-grid me-1"></i> Kategori Ruangan
                        </a>

                    <a href="?page=tambah-ruangan" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Ruangan
                    </a>
                </div>
            </div>

                <div class="card-body">
                    <form method="get" class="mb-3">
                        <input type="hidden" name="page" value="data-ruangan">
                        <div class="input-group" style="max-width: 400px;">
                            <input type="text" name="keyword" class="form-control"
                             placeholder="Cari nama ruangan, gedung, atau lantai..."
                             value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">

                             <button type="submit" name="cari" class="btn btn-primary">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Ruangan</th>
                                    <th>Kategori</th>
                                    <th>Gedung</th>
                                    <th>Lantai</th>
                                    <th>Kapasitas</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                        <tbody>
                            <?php if (count($data_ruangan ) > 0) { ?> 
                          <?php foreach ($data_ruangan as $ruangan) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $ruangan["nama_ruangan"]; ?></td> 
                                <td>
                                    <?php
                                            foreach ($data_kategori as $kategori) {
                                                if ($kategori["id_kategori_ruangan"] == $ruangan["id_kategori_ruangan"]) {
                                                    echo $kategori["nama_kategori_ruangan"];
                                                }

                                            }
                                            ?>
                                        </td>
                                        <td><?=$ruangan["gedung"]; ?></td>
                                         <td><?= $ruangan["lantai"]; ?></td>
                                          <td><?= $ruangan["kapasitas"]; ?> orang</td>
                                           <td><?= $ruangan["keterangan"]; ?>
                                               <td>
                                                <a href="?page=edit-ruangan&id=<?= $ruangan["id_ruangan"]; ?>"
                                                 class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="?page=data-ruangan&hapus=<?= $ruangan["id_ruangan"]; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apa anda yakin ingin menghapus ruangan ini?')">
                                                    <i class="bi bi-trash3"></i> Hapus
                                                </a>

                                            </td>
                                           </td>
                                       </tr>
                                   <?php } ?>
                                   <?php } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Data ruangan tidak ditemukan.
                                        </td>
                                    </tr>
                                <?php } ?>
                               </tbody>
                           </table>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </main>



                                      

                    