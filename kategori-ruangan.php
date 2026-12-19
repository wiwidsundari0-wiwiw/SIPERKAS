<?php
if (isset($_GET["hapus"])) {

    $where = [
        "id_kategori_ruangan" => $_GET["hapus"]
    ];

    $hapus = $db->del("kategori_ruangan", $where);

    if ($hapus > 0) {
        echo "<script>
            alert('Kategori berhasil dihapus!');
            document.location.href='?page=kategori-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Kategori gagal dihapus!');
        </script>";
    }
}

$data_kategori = $db->show("kategori_ruangan");
$no = 1;
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Kategori Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Kategori</h3>

                    <a href="?page=tambah-kategori" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($data_kategori as $kategori) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $kategori["nama_kategori_ruangan"]; ?></td>
                                    <td><?= $kategori["keterangan"]; ?></td>
                                    <td>
                                        <a href="?page=edit-kategori&id=<?= $kategori["id_kategori_ruangan"]; ?>"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="?page=kategori-ruangan&hapus=<?= $kategori["id_kategori_ruangan"]; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apa anda yakin ingin menghapus kategori ini?')">
                                                 <i class="bi bi-trash3"></i> Hapus
                                             </a>

                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>