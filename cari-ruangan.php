
<?php
$data_ruangan = $db->show("ruangan");
$hasil_pencarian = [];

if (isset($_GET["keyword"])) {

    $keyword = $_GET["keyword"];

    foreach ($data_ruangan as $ruangan) {

        if (
            stripos($ruangan["nama_ruangan"], $keyword) !== false ||
            stripos($ruangan["gedung"], $keyword) !== false
        ) {
            $hasil_pencarian[] = $ruangan;
        }
    }
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Cari Ruangan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pencarian Ruangan</h3>
                </div>

                <div class="card-body">
                    <form method="GET" action="">

                        <input type="hidden" name="page"
                            value="cari-ruangan">

                        <div class="row">
                            <div class="col-md-8">
                                <input type="text"
                                    name="keyword"
                                    class="form-control"
                                    placeholder="Masukkan nama ruangan atau gedung..."
                                    value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                            </div>

                            <div class="col-md-4">
                                <button type="submit"
                                    class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                    Cari Ruangan
                                </button>
                            </div>
                        </div>

                    </form>

<?php if (isset($_GET["keyword"])) { ?>

    <h5 class="mt-4">Hasil Pencarian</h5>

    <?php if (count($hasil_pencarian) > 0) { ?>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Ruangan</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Kapasitas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($hasil_pencarian as $ruangan) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $ruangan["nama_ruangan"]; ?></td>
                        <td><?php echo $ruangan["gedung"]; ?></td>
                        <td><?php echo $ruangan["lantai"]; ?></td>
                        <td><?php echo $ruangan["kapasitas"]; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        
<h5 class="mt-4">Jadwal Penggunaan Ruangan</h5>

<?php
foreach ($hasil_pencarian as $ruangan) {

    $jadwal_ruangan = $db->getWhere(
        "jadwal_penggunaan_ruangan",
        ["id_ruangan" => $ruangan["id_ruangan"]]
    );
?>

    <div class="card mb-3">
        <div class="card-header">
            <strong><?php echo $ruangan["nama_ruangan"]; ?></strong>
        </div>

        <div class="card-body">

            <?php if (count($jadwal_ruangan) > 0) { ?>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Keperluan</th>
                            <th>Hari / Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($jadwal_ruangan as $jadwal) { ?>
                            <tr>
                                <td><?php echo $jadwal["nama_pengguna"]; ?></td>
                                <td><?php echo $jadwal["keperluan"]; ?></td>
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
                                    <?php echo date("H:i", strtotime($jadwal["jam_mulai"])); ?>
                                    -
                                    <?php echo date("H:i", strtotime($jadwal["jam_selesai"])); ?>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>

            <?php } else { ?>

                <p class="text-muted mb-0">
                    Belum ada jadwal penggunaan ruangan.
                </p>

            <?php } ?>

        </div>
    </div>

<?php } ?>


    <?php } else { ?>

        <div class="alert alert-warning">
            Ruangan yang dicari tidak ditemukan.
        </div>

    <?php } ?>

<?php } ?>

                </div>
            </div>

        </div>
    </div>

</main>
