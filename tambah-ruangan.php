<?php
if (isset($_POST["simpan"])) {

    $data = [
        "id_kategori_ruangan" => $_POST["id_kategori_ruangan"],
        "nama_ruangan" => $_POST["nama_ruangan"],
        "gedung" => $_POST["gedung"],
        "lantai" => $_POST["lantai"],
        "kapasitas" => $_POST["kapasitas"],
        "keterangan" => $_POST["keterangan"]
    ];

    $simpan = $db->insert("ruangan", $data);

    if ($simpan == 1) {
        echo "<script>
            alert('Data ruangan berhasil ditambahkan!');
            document.location.href='?page=data-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Data ruangan gagal ditambahkan!');
        </script>";
    }
}

$data_kategori = $db->show("kategori_ruangan");
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Tambah Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Ruangan</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Ruangan</label>
                            <input type="text" name="nama_ruangan"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori Ruangan</label>
                            <select name="id_kategori_ruangan"
                                class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($data_kategori as $kategori) { ?>
                                    <option value="<?= $kategori["id_kategori_ruangan"]; ?>">
                                        <?= $kategori["nama_kategori_ruangan"]; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gedung</label>
                            <input type="text" name="gedung"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lantai</label>
                            <input type="text" name="lantai"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas"
                                class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>

                        <a href="?page=data-ruangan"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>