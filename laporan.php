
<?php
$data_laporan = $db->sql("SELECT * FROM laporan ORDER BY tanggal_laporan_masuk DESC");
$data_users = $db->show("users");
$data_ruangan = $db->show("ruangan");
$no = 1;
?>


<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
        	<h1 class="mb-0 fs-3">Laporan Mahasiswa</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Laporan</h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Isi Laporan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($data_laporan as $laporan) { ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?php foreach ($data_users as $user) {
                                                if ($user["id_user"] == $laporan["id_user"]) {
                                                    echo $user["nama"];
                                                }
                                            } ?>
                                        </td>

                                        <td>
                                            <?php foreach ($data_ruangan as $ruangan) {
                                                if ($ruangan["id_ruangan"] == $laporan["id_ruangan"]) {
                                                    echo $ruangan["nama_ruangan"];
                                                }
                                            } ?>
                                        </td>

                                        <td>
                                            <?= date("d-m-Y H:i", strtotime($laporan["tanggal_laporan_masuk"])); ?>
                                        </td>

                                        <td><?= $laporan["isi_laporan"]; ?></td>

                                        <td><?= ucfirst($laporan["status"]); ?>
                                        	
                                        </td>
                                        <td>
                                        	<a href="?page=detail-laporan&id=<?= $laporan["id_laporan"]; ?>"class="btn btn-primary btn-sm">
                                        		<i class="bi bi-eye"></i> Detail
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
    </div>
</main>
