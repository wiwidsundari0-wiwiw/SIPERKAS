  
<?php
date_default_timezone_set('Asia/Jakarta');

// Menghitung total ruangan
$data_ruangan = $db->show("ruangan");
$total_ruangan = count($data_ruangan);

// Mengambil seluruh jadwal
$data_jadwal = $db->show("jadwal_penggunaan_ruangan");

// Mengambil hari dan tanggal sekarang
$hari_ini = date("l");
$tanggal_hari_ini = date("Y-m-d");
$jam_sekarang = date("H:i:s");

// Mengubah nama hari Inggris menjadi Indonesia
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

// Menghitung ruangan yang sedang digunakan
$ruangan_digunakan = [];

foreach ($data_jadwal as $jadwal) {

    if ($jadwal["status"] == "aktif") {

        if (
            ($jadwal["jenis_jadwal"] == "rutin" &&
             $jadwal["hari"] == $hari_ini) ||

            ($jadwal["jenis_jadwal"] == "tambahan" &&
             $jadwal["tanggal"] == $tanggal_hari_ini)
        ) {

            if (
                $jam_sekarang >= $jadwal["jam_mulai"] &&
                $jam_sekarang < $jadwal["jam_selesai"]
            ) {

                if (!in_array(
                    $jadwal["id_ruangan"],
                    $ruangan_digunakan
                )) {
                    $ruangan_digunakan[] = $jadwal["id_ruangan"];
                }
            }
        }
    }
}

// Menghitung total ruangan yang digunakan dan tersedia
$total_digunakan = count($ruangan_digunakan);
$total_tersedia = $total_ruangan - $total_digunakan;

// Menghitung total laporan
$data_laporan = $db->sql("SELECT * FROM laporan ORDER BY tanggal_laporan_masuk DESC");
$total_laporan = count($data_laporan);
$total_laporan_baru = 0;

 foreach ($data_laporan as $laporan) {
    if ($laporan["status"] == "baru") {
        $total_laporan_baru++;
    }
  }

$data_users = $db->show("users");
?>




  <main class="app-main">
<div class="app-content-header">
        <div class="container-fluid">
        	<div class="row">
        		<div class="col-sm-6">
            <h1 class="mb-0 fs-3">Dashboard</h1>
        </div>
    </div>
</div>
</div>
		
<div class="app-content">
        <div class="container-fluid">

<div class="row g-3 mb-4">

  <!-- Total Ruangan -->
  <div class="col-lg-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="rounded-3 p-3 me-3"
             style="background-color: #EAF2F7; color: #2878A5;">
          <i class="bi bi-door-open fs-3"></i>
        </div>
        <div>
          <h3 class="mb-0"><?php echo $total_ruangan; ?></h3>
          <p class="text-secondary mb-0">Total Ruangan</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Ruangan Tersedia -->
  <div class="col-lg-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="rounded-3 p-3 me-3"
             style="background-color: #E8F5EC; color: #25865A;">
          <i class="bi bi-check-circle fs-3"></i>
        </div>
        <div>
          <h3 class="mb-0"><?php echo $total_tersedia; ?></h3>
          <p class="text-secondary mb-0">Ruangan Tersedia</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Ruangan Digunakan -->
  <div class="col-lg-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="rounded-3 p-3 me-3"
             style="background-color: #FFF4DF; color: #C18A22;">
          <i class="bi bi-person-workspace fs-3"></i>
        </div>
        <div>
          <h3 class="mb-0"><?php echo $total_digunakan; ?></h3>
          <p class="text-secondary mb-0">Ruangan Digunakan</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Laporan Masuk -->
  <div class="col-lg-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center">
        <div class="rounded-3 p-3 me-3"
             style="background-color: #FCEBEC; color: #C34E4E;">
          <i class="bi bi-clipboard-check fs-3"></i>
        </div>
        <div>
          <h3 class="mb-0"><?php echo $total_laporan_baru; ?></h3>
          <p class="text-secondary mb-0">Laporan Belum Diproses</p>
        </div>
      </div>
    </div>
  </div>

</div>


<!-- Tabel Jadwal -->
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header">
        <h3 class="card-title">Jadwal Penggunaan Ruangan Hari Ini</h3>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>Nama Ruangan</th>
              <th>Pengguna</th>
              <th>Waktu</th>
              <th>Keperluan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
           <?php
           $no = 1;

           foreach ($data_jadwal as $jadwal) {
            $jadwal_hari_ini = false;

            if(
              $jadwal["jenis_jadwal"] == "rutin" &&
              $jadwal["hari"] ==$hari_ini
            ){
              $jadwal_hari_ini = true;
            }
            if (
              $jadwal["jenis_jadwal"] == "tambahan" &&
              $jadwal["tanggal"] == $tanggal_hari_ini
            ){
              $jadwal_hari_ini = true;
            }

              if(
                $jadwal_hari_ini &&
                $jadwal["status"] == "aktif"
              ){

                $nama_ruangan = "-";

                foreach ($data_ruangan as $ruangan) {
                  if ($ruangan["id_ruangan"] == $jadwal["id_ruangan"]) {
                    $nama_ruangan = $ruangan["nama_ruangan"];
                    break;
                  }
                }
                 if ($jam_sekarang < $jadwal["jam_mulai"]) {
                  $status_jadwal = "Akan digunakan";
                  $warna_status = "warning";
                } elseif ($jam_sekarang < $jadwal["jam_selesai"]) {
                  $status_jadwal = "Sedang digunakan";
                  $warna_status = "success";
                } else {
                  $status_jadwal = "Selesai";
                   $warna_status = "secondary";
                 }
                 ?>

                 <tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $nama_ruangan; ?></td>
    <td><?php echo $jadwal["nama_pengguna"]; ?></td>
    <td>
        <?php echo date("H:i", strtotime($jadwal["jam_mulai"])); ?>
        -
        <?php echo date("H:i", strtotime($jadwal["jam_selesai"])); ?>
    </td>
    <td><?php echo $jadwal["keperluan"]; ?></td>
    <td>
        <span class="badge text-bg-<?php echo $warna_status; ?>">
            <?php echo $status_jadwal; ?>
        </span>
    </td>
</tr>

                    <?php
                  }
                }
                if ($no == 1) {
                  ?>
                  <tr>
                    <td colspan="6" class="text-center">
                      Belum ada jadwal penggunaan ruangan yang tercatat hari ini.
                    </td>
                  </tr>
                  <?php
                }
                ?>
              </tbody>
        </table>
      </div>

      <div class="card-footer">
        <a href="?page=jadwal-penggunaan-ruangan" class="btn btn-sm btn-primary">
          Lihat Semua Jadwal
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Tabel Laporan -->
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header">
        <h3 class="card-title">Laporan Terbaru</h3>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>Tanggal</th>
              <th>Pelapor</th>
              <th>Ruangan</th>
              <th>Isi Laporan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
             <?php
             $no = 1;

             foreach (array_slice($data_laporan, 0, 5) as $laporan) {
              $nama_pelapor = "-";

              foreach ($data_users as $users) {
                if ($users["id_user"] == $laporan["id_user"]) {
                  $nama_pelapor = $users["nama"];
                  break;
                }
              }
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
                     <td><?php echo $nama_pelapor; ?></td>
                     <td><?php echo $nama_ruangan; ?></td>
                     <td><?php echo $laporan["isi_laporan"]; ?></td>
                     <td>
                      <span class="badge text-bg-<?php echo $warna_status; ?>">
                        <?php echo $nama_status; ?>
                      </span>
                    </td>
                  </tr>

                  <?php
                }
                if ($no == 1) {
                ?>
                <tr>
                  <td colspan="6" class="text-center">
                   Belum ada laporan yang tercatat.
                 </td>
                 </tr>
                 <?php
               }
               ?>
          </tbody>
        </table>
      </div>
      <div class="card-footer">
        <a href="?page=laporan" class="btn btn-sm btn-primary">
          Lihat Semua Laporan
        </a>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</main>
      