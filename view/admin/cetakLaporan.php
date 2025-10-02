<?php
include "../koneksi.php";
session_start();

$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$layananList = [];
$res = $koneksi->query("SELECT DISTINCT id_layanan, nama_layanan FROM layanan_dokter ORDER BY id_layanan");
while ($row = $res->fetch_assoc()) {
    $layananList[] = $row['nama_layanan'];
}

$bulanList = [];
for ($m = 1; $m <= 12; $m++) {
    $bulanList[] = sprintf("$tahun-%02d", $m);
}

$sql = "SELECT
        DATE_FORMAT(k.tanggal_konsultasi, '%Y-%m') AS bulan,
        ld.nama_layanan AS layanan,
        COUNT(*) AS total
        FROM konsultasi AS k
        JOIN dokter AS d  ON d.id_dokter   = k.id_dokter
        JOIN layanan_dokter AS ld  ON ld.id_layanan  = d.id_layanan
        WHERE k.tanggal_konsultasi >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
        AND ld.status = 'Aktif'
		AND YEAR(k.tanggal_konsultasi) = '$tahun'           
        GROUP BY bulan, layanan
        ORDER BY bulan, layanan
        ";
$q = $koneksi->query($sql);

$data = [];
while ($r = $q->fetch_assoc()) {
    $data[$r['bulan']][$r['layanan']] = (int)$r['total'];
}

foreach ($layananList as $l) {
    foreach ($bulanList as $bln) {
        $data[$bln][$l] = $data[$bln][$l] ?? 0;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CETAK LAPORAN</title>

    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body style = " text-align: center;  font-family: 'Times New Roman', Times, serif;">
    <div class="header">
        <h1>DENTEASE</h1>
        <h2>KLINIK KESEHATAN GIGI</h2>
        <p>Alamat: Jl. MataramJaya No 12, Kota Mataram, Nusa Tenggara Barat</p>
        <p>Email: dentease@gmail.com</p>
        <div class="lineHeader" style="border-bottom: 5px solid black; margin-bottom: 5px;"></div>
        <div class="lineHeader" style = " border-bottom: 3px solid black; "></div>
        <br>
    </div>
    <div class="table-data">
        <h2>LAPORAN DATA KONSULTASI DENTEASE</h2>
        <br>
        <table class="table table-bordered" style="font-size: 12px">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Layanan</th>
                    <th>Januari</th>
                    <th>Februari</th>
                    <th>Maret</th>
                    <th>April</th>
                    <th>Mei</th>
                    <th>Juni</th>
                    <th>Juli</th>
                    <th>Agustus</th>
                    <th>September</th>
                    <th>Oktober</th>
                    <th>November</th>
                    <th>Desember</th>
                </tr>
            </thead>
                <tbody>
                    <?php
                    $query      =  "SELECT 
                                    l.nama_layanan AS layanan,
                                    SUM(MONTH(k.tanggal_konsultasi) = 1 AND YEAR(k.tanggal_konsultasi) = $tahun) AS Jan,
                                    SUM(MONTH(k.tanggal_konsultasi) = 2 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Feb,
                                    SUM(MONTH(k.tanggal_konsultasi) = 3 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Mar,
                                    SUM(MONTH(k.tanggal_konsultasi) = 4 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Apr,
                                    SUM(MONTH(k.tanggal_konsultasi) = 5 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Mei,
                                    SUM(MONTH(k.tanggal_konsultasi) = 6 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Jun,
                                    SUM(MONTH(k.tanggal_konsultasi) = 7 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Jul,
                                    SUM(MONTH(k.tanggal_konsultasi) = 8 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Agu,
                                    SUM(MONTH(k.tanggal_konsultasi) = 9 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Sep,
                                    SUM(MONTH(k.tanggal_konsultasi) = 10 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Okt,
                                    SUM(MONTH(k.tanggal_konsultasi) = 11 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Nov,
                                    SUM(MONTH(k.tanggal_konsultasi) = 12 AND YEAR(k.tanggal_konsultasi) = $tahun ) AS Des
                                    FROM layanan_dokter AS l
                                    LEFT JOIN dokter AS d ON l.id_layanan = d.id_layanan
                                    LEFT JOIN konsultasi AS k ON k.id_dokter = d.id_dokter
                                    GROUP BY l.nama_layanan";
                    $connect    = mysqli_query($koneksi, $query);
                    $urut   = 1;
                    while ($dataQuery = mysqli_fetch_array($connect)) {
                        $nama_layanan	= $dataQuery['layanan'];
                        $jan            = $dataQuery['Jan'];
                        $feb            = $dataQuery['Feb'];
                        $mar            = $dataQuery['Mar'];
                        $apr            = $dataQuery['Apr'];
                        $mei            = $dataQuery['Mei'];
                        $jun            = $dataQuery['Jun'];
                        $jul            = $dataQuery['Jul'];
                        $agu            = $dataQuery['Agu'];
                        $sep            = $dataQuery['Sep'];
                        $okt            = $dataQuery['Okt'];
                        $nov            = $dataQuery['Nov'];
                        $des            = $dataQuery['Des'];
                    ?>
                        <tr>
                            <td><?php echo $urut++ ?></td>
                            <td><?php echo $nama_layanan ?></td>
                            <td><?php echo $jan ?></td>
                            <td><?php echo $feb ?></td>
                            <td><?php echo $mar ?></td>
                            <td><?php echo $apr ?></td>
                            <td><?php echo $mei ?></td>
                            <td><?php echo $jun ?></td>
                            <td><?php echo $jul ?></td>
                            <td><?php echo $agu ?></td>
                            <td><?php echo $sep ?></td>
                            <td><?php echo $okt ?></td>
                            <td><?php echo $nov ?></td>
                            <td><?php echo $des ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
        </table>
        <br>
        <div class="grafik">
            <div class="head">
                <h3>GRAFIK KONSULTASI</h3>
            </div>
            <br>
            <canvas id="myLineChart" width="400" height="200"></canvas>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.chartData = {
            labels: <?php echo json_encode($bulanList); ?>,
            layananList: <?php echo json_encode($layananList); ?>,
            rawData: <?php echo json_encode($data); ?>
        };
    </script>
	<script src="../../asset/js/admin/laporan.js"></script>
    <script>
        setTimeout(() => {
            window.print();
        }, 500); 
    </script>
</body>
</html>