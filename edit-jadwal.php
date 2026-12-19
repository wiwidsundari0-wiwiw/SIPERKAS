
<?php
if (isset($_POST["ubah"])) {

    $hari = NULL;
    $tanggal = NULL;

    if ($_POST["jenis_jadwal"] == "rutin") {
        $hari = $_POST["hari"];
    } else {
        $tanggal = $_POST["tanggal"];
    }

    $setvals = [
        "id_ruangan" => $_POST["id_ruangan"],
        "nama_pengguna" => $_POST["nama_pengguna"],
        "keperluan" => $_POST["keperluan"],
        "jenis_jadwal" => $_POST["jenis_jadwal"],
        "hari" => $hari,
        "tanggal" => $tanggal,
        "jam_mulai" => $_POST["jam_mulai"],
        "jam_selesai" => $_POST["jam_selesai"]
    ];

    $condition = [
        "id_jadwal_penggunaan" => $_GET["id"]
    ];

    $ubah = $db->save("jadwal_penggunaan_ruangan", $setvals, $condition);

    if ($ubah == 1) {
        echo "<script>
            alert('Jadwal berhasil diubah!');
            document.location.href='?page=jadwal-penggunaan-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Jadwal gagal diubah!');
        </script>";
    }
}

$id = $_GET["id"];

$where = ["id_jadwal_penggunaan" => $id];

$jadwal = $db->get("jadwal_penggunaan_ruangan", $where);

$data_ruangan = $db->show("ruangan");
?>


<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Edit Jadwal Penggunaan Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Jadwal</h3>
                </div>

                <div class="card-body">
                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <select name="id_ruangan" class="form-select" required>
                                <?php foreach ($data_ruangan as $ruangan) { ?>
                                    <option value="<?= $ruangan["id_ruangan"]; ?>"
                                        <?= ($ruangan["id_ruangan"] == $jadwal["id_ruangan"]) ? "selected" : ""; ?>>
                                        <?= $ruangan["nama_ruangan"]; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Pengguna</label>
                            <input type="text" name="nama_pengguna"
                                class="form-control"
                                value="<?= $jadwal["nama_pengguna"]; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keperluan</label>
                            <textarea name="keperluan" class="form-control" required><?= $jadwal["keperluan"]; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Jadwal</label>
                            <select name="jenis_jadwal" class="form-select" required>
                                <option value="rutin" <?= ($jadwal["jenis_jadwal"] == "rutin") ? "selected" : ""; ?>>Rutin</option>
                                <option value="tambahan" <?= ($jadwal["jenis_jadwal"] == "tambahan") ? "selected" : ""; ?>>Tambahan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-select">
                                <?php
                                $daftar_hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
                                foreach ($daftar_hari as $hari) {
                                ?>
                                    <option value="<?= $hari; ?>"
                                        <?= ($hari == $jadwal["hari"]) ? "selected" : ""; ?>>
                                        <?= $hari; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control"
                                value="<?= $jadwal["tanggal"]; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control"
                                value="<?= $jadwal["jam_mulai"]; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control"
                                value="<?= $jadwal["jam_selesai"]; ?>" required>
                        </div>

                        <button type="submit" name="ubah" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="?page=jadwal-penggunaan-ruangan" class="btn btn-secondary">
                            Batal
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

