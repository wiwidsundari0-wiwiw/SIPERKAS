

<?php
if (isset($_POST["kirim"])) {

    $id_ruangan = $_POST["id_ruangan"];
    $isi_laporan = trim($_POST["isi_laporan"]);

    if ($id_ruangan == "" || $isi_laporan == "") {

        $pesan = "Ruangan dan isi pengaduan harus diisi!";

    } else {

        $data = [
            "id_user" => $_SESSION["id_user"],
            "id_ruangan" => $id_ruangan,
            "isi_laporan" => $isi_laporan
        ];

        $db->insert("laporan", $data);

        $pesan = "Pengaduan berhasil dikirim!";
    }
}
?>


<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Form Pengaduan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sampaikan Pengaduan</h3>
                </div>

                <div class="card-body">
                    <?php if (isset($pesan)) { ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($pesan); ?>
                            </div>
                        <?php } ?>
                    <form method="POST" action="">

                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <select name="id_ruangan" class="form-control" required>
                                <option value="">-- Pilih Ruangan --</option>

                                <?php
                                $data_ruangan = $db->show("ruangan");

                                foreach ($data_ruangan as $ruangan) {
                                ?>
                                    <option value="<?php echo $ruangan['id_ruangan']; ?>">
                                       <?php echo htmlspecialchars($ruangan['nama_ruangan']); ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Isi Pengaduan</label>
                            <textarea name="isi_laporan"
                                class="form-control"
                                rows="5"
                                placeholder="Jelaskan ketidaksesuaian penggunaan ruangan..."
                                required></textarea>
                        </div>

                        <button type="submit" name="kirim"
                            class="btn btn-primary">
                            <i class="bi bi-send"></i>
                            Kirim Pengaduan
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>

</main>
