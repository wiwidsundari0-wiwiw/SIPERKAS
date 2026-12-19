<?php
if (isset($_POST["ubah"])) {

    $setvals = [
        "nama_kategori_ruangan" => $_POST["nama_kategori_ruangan"],
        "keterangan" => $_POST["keterangan"]
    ];

    $condition = [
        "id_kategori_ruangan" => $_GET["id"]
    ];

    $ubah = $db->save("kategori_ruangan", $setvals, $condition);

    if ($ubah == 1) {
        echo "<script>
            alert('Kategori berhasil diubah!');
            document.location.href='?page=kategori-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Kategori gagal diubah!');
        </script>";
    }
}

$id = $_GET["id"];
$where = [
    "id_kategori_ruangan" => $id
];

$data_kategori = $db->get("kategori_ruangan", $where);
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Edit Kategori Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Kategori</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text"
                                name="nama_kategori_ruangan"
                                class="form-control"
                                value="<?= $data_kategori["nama_kategori_ruangan"]; ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                class="form-control"
                                rows="3"><?= $data_kategori["keterangan"]; ?></textarea>
                        </div>

                        <button type="submit" name="ubah"
                            class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="?page=kategori-ruangan"
                            class="btn btn-secondary">Batal</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>