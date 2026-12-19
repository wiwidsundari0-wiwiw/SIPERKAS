<?php
if (isset($_POST["simpan"])) {

    $data = [
        "nama_kategori_ruangan" => $_POST["nama_kategori_ruangan"],
        "keterangan" => $_POST["keterangan"]
    ];

    $simpan = $db->insert("kategori_ruangan", $data);

    if ($simpan == 1) {
        echo "<script>
            alert('Kategori ruangan berhasil ditambahkan!');
            document.location.href='?page=kategori-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Kategori ruangan gagal ditambahkan!');
        </script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Tambah Kategori Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Kategori</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text"
                                name="nama_kategori_ruangan"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                class="form-control"
                                rows="3"></textarea>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>

                        <a href="?page=kategori-ruangan"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>