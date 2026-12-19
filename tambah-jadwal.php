<?php
if (isset($_POST["simpan"])) {

    $hari = NULL;
    $tanggal = NULL;

    if ($_POST["jenis_jadwal"] == "rutin") {
        $hari = $_POST["hari"];
    } else {
        $tanggal = $_POST["tanggal"];
    }

    $data = [
        "id_ruangan" => $_POST["id_ruangan"],
        "nama_pengguna" => $_POST["nama_pengguna"],
        "keperluan" => $_POST["keperluan"],
        "jenis_jadwal" => $_POST["jenis_jadwal"],
        "hari" => $hari,
        "tanggal" => $tanggal,
        "jam_mulai" => $_POST["jam_mulai"],
        "jam_selesai" => $_POST["jam_selesai"],
        "status" => "aktif"
    ];

    $simpan = $db->insert("jadwal_penggunaan_ruangan", $data);

    if ($simpan == 1) {
        echo "<script>
            alert('Jadwal berhasil ditambahkan!');
            document.location.href='?page=jadwal-penggunaan-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Jadwal gagal ditambahkan!');
        </script>";
    }
}

$data_ruangan = $db->show("ruangan");
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Tambah Jadwal</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Jadwal Penggunaan Ruangan</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <select name="id_ruangan" class="form-select" required>
                                <option value="">Pilih Ruangan</option>

                                <?php foreach ($data_ruangan as $ruangan) { ?>
                                    <option value="<?= $ruangan["id_ruangan"]; ?>">
                                        <?= $ruangan["nama_ruangan"]; ?> - <?= $ruangan["gedung"]; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Pengguna</label>
                            <input type="text" name="nama_pengguna"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keperluan</label>
                            <textarea name="keperluan"
                                class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Jadwal</label>
                            <select name="jenis_jadwal" class="form-select" required>
                                <option value="">Pilih Jenis Jadwal</option>
                                <option value="rutin">Rutin</option>
                                <option value="tambahan">Tambahan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hari (untuk jadwal rutin)</label>
                            <select name="hari" class="form-select">
                                <option value="">Pilih Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal (untuk jadwal tambahan)</label>
                            <input type="date" name="tanggal" class="form-control">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai"
                                    class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>

                        <a href="?page=jadwal-penggunaan-ruangan"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>