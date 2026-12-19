<?php
if (isset($_GET["hapus"])) {
    $where = ["id_jadwal_penggunaan" => $_GET["hapus"]];

    $hapus = $db->del("jadwal_penggunaan_ruangan", $where);

    if ($hapus > 0) {
        echo "<script>
            alert('Jadwal berhasil dihapus!');
            document.location.href='?page=jadwal-penggunaan-ruangan';
        </script>";
    } else {
        echo "<script>
            alert('Jadwal gagal dihapus!');
        </script>";
    }
}


$data_jadwal = $db->show("jadwal_penggunaan_ruangan");
$data_ruangan = $db->show("ruangan");
$no = 1;
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Jadwal Penggunaan Ruangan</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Jadwal</h3>

                    <a href="?page=tambah-jadwal" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Ruangan</th>
                                    <th>Pengguna</th>
                                    <th>Keperluan</th>
                                    <th>Jenis Jadwal</th>
                                    <th>Hari / Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($data_jadwal as $jadwal) { ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?php
                                            foreach ($data_ruangan as $ruangan) {
                                                if ($ruangan["id_ruangan"] == $jadwal["id_ruangan"]) {
                                                    echo $ruangan["nama_ruangan"];
                                                }
                                            }
                                            ?>
                                        </td>

                                        <td><?= $jadwal["nama_pengguna"]; ?></td>
                                        <td><?= $jadwal["keperluan"]; ?></td>
                                        <td><?= ucfirst($jadwal["jenis_jadwal"]); ?></td>

                                        <td>
                                            <?php
                                            if ($jadwal["jenis_jadwal"] == "rutin") {
                                                echo $jadwal["hari"];
                                            } else {
                                                echo date("d-m-Y", strtotime($jadwal["tanggal"]));
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <?= date("H:i", strtotime($jadwal["jam_mulai"])); ?>
                                            -
                                            <?= date("H:i", strtotime($jadwal["jam_selesai"])); ?>
                                        </td>

                                        <td><?= ucfirst($jadwal["status"]); ?></td> 
                                        <td>
                                            <a href="?page=edit-jadwal&id=<?= $jadwal["id_jadwal_penggunaan"]; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                        

                                        <a href="?page=jadwal-penggunaan-ruangan&hapus=<?= $jadwal["id_jadwal_penggunaan"]; ?>"
                                         class="btn btn-danger btn-sm"
                                         onclick="return confirm('Apa anda yakin ingin menghapus jadwal ini?')">
                                         <i class="bi bi-trash"></i> Hapus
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
