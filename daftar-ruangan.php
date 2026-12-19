
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Daftar Ruangan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Ruangan</h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Ruangan</th>
                                    <th>Kategori</th>
                                    <th>Gedung</th>
                                    <th>Lantai</th>
                                    <th>Kapasitas</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $data = $db->show("ruangan");
                                $hari_ini = date("l");
                                $daftar_hari = [
                                	"Monday" => "Senin",
                                	"Tuesday" => "Selasa",
                                	 "Wednesday" => "Rabu",
                                	 "Thursday" => "Kamis",
                                	 "Friday" => "Jumat",
                                	  "Saturday" => "Sabtu",
                                	  "Sunday" => "Minggu"
                                	];
                                	$hari_ini = $daftar_hari[$hari_ini];
                                	$tanggal_ini = date("Y-m-d");
                                	$jam_sekarang = date("H:i:s");

                                $no = 1;

                                foreach ($data as $ruangan) {
                                    $kategori = $db->getWhere(
                                        "kategori_ruangan",
                                        ["id_kategori_ruangan" => $ruangan["id_kategori_ruangan"]]
                                    );
                                    $jadwal_ruangan = $db->getWhere(
                                    	"jadwal_penggunaan_ruangan",
                                    	["id_ruangan" => $ruangan["id_ruangan"]]
                                    );
                                    $status_ruangan = "Tersedia";
                                    foreach ($jadwal_ruangan as $jadwal) {

                                    	if (
                                    		($jadwal["jenis_jadwal"] == "rutin" && $jadwal["hari"] == $hari_ini) ||
                                    		($jadwal["jenis_jadwal"] == "tambahan" && $jadwal["tanggal"] == $tanggal_ini)
                                    	) {
                                    		if (
                                    			$jam_sekarang >= $jadwal["jam_mulai"] &&
                                    			$jam_sekarang < $jadwal["jam_selesai"]
                                    		) {
                                    			$status_ruangan = "Sedang Digunakan";
                                    			break;
                                    		}
                                    	}
                                    }
    


                                ?>
                                   <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($ruangan["nama_ruangan"]); ?></td>
                                    <td><?php echo htmlspecialchars($kategori[0]["nama_kategori_ruangan"]); ?></td>
                                     <td><?php echo htmlspecialchars($ruangan["gedung"]); ?></td>
                                     <td><?php echo htmlspecialchars($ruangan["lantai"]); ?></td>
                                     <td><?php echo htmlspecialchars($ruangan["kapasitas"]); ?></td>
                                     <td><?php echo htmlspecialchars($ruangan["keterangan"]); ?></td>
                                     <td>
                                        <?php if ($status_ruangan == "Sedang Digunakan") { ?>
                                            <span class="badge text-bg-danger">Sedang Digunakan</span>
                                        <?php } else { ?>
                                         <span class="badge text-bg-success">Tersedia</span>
                                     <?php } ?>
                                 </td>
                             </tr>

                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</main>


                                