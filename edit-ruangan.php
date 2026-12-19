<?php
if (isset($_POST["ubah"])) {

    $setvals = [
        "id_kategori_ruangan" => $_POST["id_kategori_ruangan"],
        "nama_ruangan" => $_POST["nama_ruangan"],
        "gedung" => $_POST["gedung"],
        "lantai" => $_POST["lantai"],
        "kapasitas" => $_POST["kapasitas"],
        "keterangan" => $_POST["keterangan"]
    ];

    $condition = [
        "id_ruangan" => $_GET["id"]
    ];

    $ubah = $db->save("ruangan", $setvals, $condition);

    if ($ubah == 1) {
        echo "<script>
            alert('Data ruangan berhasil diubah!');
            document.location.href='?page=data-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Data ruangan gagal diubah!');
        </script>";
    }
}

$id = $_GET["id"];

$where = [
    "id_ruangan" => $id
];

$data_ruangan = $db->get("ruangan", $where);
$data_kategori = $db->show("kategori_ruangan");
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Edit Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Ruangan</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Ruangan</label>
                            <input type="text" name="nama_ruangan"
                                class="form-control"
                                value="<?= $data_ruangan["nama_ruangan"]; ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori Ruangan</label>
                            <select name="id_kategori_ruangan"
                                class="form-select" required>

                                <?php foreach ($data_kategori as $kategori) { ?>
                                    <option value="<?= $kategori["id_kategori_ruangan"]; ?>"
                                        <?= $kategori["id_kategori_ruangan"] == $data_ruangan["id_kategori_ruangan"] ? "selected" : ""; ?>>
                                        <?= $kategori["nama_kategori_ruangan"]; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gedung</label>
                            <input type="text" name="gedung"
                                class="form-control"
                                value="<?= $data_ruangan["gedung"]; ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lantai</label>
                            <input type="text" name="lantai"
                                class="form-control"
                                value="<?= $data_ruangan["lantai"]; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas"
                                class="form-control"
                                value="<?= $data_ruangan["kapasitas"]; ?>"
                                min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                class="form-control"
                                rows="3"><?= $data_ruangan["keterangan"]; ?></textarea>
                        </div>

                        <button type="submit" name="ubah"
                            class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="?page=data-ruangan"
                            class="btn btn-secondary">Batal</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>