
<?php
if (isset($_POST["ubah"])) {

    $setvals = [
        "status" => $_POST["status"],
        "tanggapan" => $_POST["tanggapan"]
    ];

    $condition = [
        "id_laporan" => $_GET["id"]
    ];

    $ubah = $db->save("laporan", $setvals, $condition);

    if ($ubah == 1) {
        echo "<script>
            alert('Laporan berhasil diperbarui!');
            document.location.href='?page=laporan';
        </script>";
    } else {
        echo "<script>
            alert('Laporan gagal diperbarui!');
        </script>";
    }
}

$id = $_GET["id"];

$where = ["id_laporan" => $id];

$laporan = $db->get("laporan", $where);

$data_users = $db->show("users");
$data_ruangan = $db->show("ruangan");
?>


<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Detail Laporan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Laporan</h3>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" value="<?php
                            foreach ($data_users as $user) {
                                if ($user["id_user"] == $laporan["id_user"]) {
                                    echo $user["nama"];
                                }
                            }
                        ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ruangan</label>
                        <input type="text" class="form-control" value="<?php
                            foreach ($data_ruangan as $ruangan) {
                                if ($ruangan["id_ruangan"] == $laporan["id_ruangan"]) {
                                    echo $ruangan["nama_ruangan"];
                                }
                            }
                        ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Laporan</label>
                        <input type="text" class="form-control"
                            value="<?= date("d-m-Y H:i", strtotime($laporan["tanggal_laporan_masuk"])); ?>"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi Laporan</label>
                        <textarea class="form-control" rows="4" readonly><?= $laporan["isi_laporan"]; ?></textarea>
                    </div>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Status Laporan</label>
                            <select name="status" class="form-select" required>
                                <option value="baru" <?= ($laporan["status"] == "baru") ? "selected" : ""; ?>>Baru</option>
                                <option value="diproses" <?= ($laporan["status"] == "diproses") ? "selected" : ""; ?>>Diproses</option>
                                <option value="selesai" <?= ($laporan["status"] == "selesai") ? "selected" : ""; ?>>Selesai</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggapan Admin</label>
                            <textarea name="tanggapan" class="form-control" rows="4"><?= $laporan["tanggapan"]; ?></textarea>
                        </div>

                        <button type="submit" name="ubah" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="?page=laporan" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
