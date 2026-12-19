
<?php
$data_laporan = $db->sql("SELECT * FROM laporan ORDER BY tanggal_laporan_masuk DESC");
$data_ruangan = $db->show("ruangan");

$no = 1;
$id_user = $_SESSION["id_user"];
?>

<main class="app-main">
	<div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Riwayat Laporan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
        	<div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Laporan Saya</h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Ruangan</th>
                                    <th>Isi Laporan</th>
                                    <th>Status</th>
                                    <th>Tanggapan Admin</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                foreach ($data_laporan as $laporan) {

                                    if ($laporan["id_user"] == $id_user) {
                                    	$nama_ruangan = "-";
                                    	foreach ($data_ruangan as $ruangan) {
                                            if ($ruangan["id_ruangan"] == $laporan["id_ruangan"]) {
                                                $nama_ruangan = $ruangan["nama_ruangan"];
                                                break;
                                            }
                                        }

                                        if ($laporan["status"] == "baru") {
                                            $warna_status = "danger";
                                            $nama_status = "Baru";
                                        } elseif ($laporan["status"] == "diproses") {
                                            $warna_status = "warning";
                                            $nama_status = "Diproses";
                                        } else {
                                            $warna_status = "success";
                                            $nama_status = "Selesai";
                                        }
                                ?>

                                <tr>
                                    <td><?php echo $no++; ?></td>

                                    <td>
                                        <?php echo date("d-m-Y H:i", strtotime($laporan["tanggal_laporan_masuk"])); ?>
                                    </td>

                                    <td><?php echo $nama_ruangan; ?></td>

                                    <td><?php echo htmlspecialchars($laporan["isi_laporan"]); ?></td>
                                    <td>
                                        <span class="badge text-bg-<?php echo $warna_status; ?>">
                                            <?php echo $nama_status; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php
                                        echo $laporan["tanggapan"] != ""
                                        ? htmlspecialchars($laporan["tanggapan"])
                                        : "-";
                                        ?>
                                    </td>
                                </tr>

                                <?php
                                    }
                                }

                                if ($no == 1) {
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada laporan yang kamu kirim.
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

