<?php
require '../koneksi.php';                
session_start();

$id_admin_login = $_SESSION['user']['id_user'];
$query			= mysqli_query($koneksi, "SELECT role FROM admin WHERE id_admin = '$id_admin_login'");
$data 			= mysqli_fetch_assoc($query);
$role			= $data['role'];

$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : 2024;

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

	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">

	<title>Laporan</title>
</head>
<body>
	<section id="sidebar">
		<div class="head">
			<a href="#" class="profile">
				<img src="../../asset/image/AdminSimpelah.jpg">
			</a>
			<a href="#" class="logoDentease">
				<span class="text">DENTEASE<?php $role ?></span>
			</a>
		</div>
		<ul class="side-menu top">
			<li class="active">
				<a href="dashboardAdmin.php">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<?php
			if($role === 'super_admin'){
			?>
			<li>
				<a href="admin.php">
					<i class='bx bxs-group' ></i>
					<span class="text">Admin</span>
				</a>
			</li>
			<?php
			}
			?>
			<?php
			if($role !== 'operator'){
			?>
			<li>
				<a href="dokter.php">
					<i class='bx bxs-group' ></i>
					<span class="text">Dokter</span>
				</a>
			</li>
			<?php
			}
			?>
			<li>
				<a href="pasien.php">
					<i class='bx bxs-group' ></i>
					<span class="text">Pasien</span>
				</a>
			</li>
			<?php
			if($role !== 'operator'){
			?>
			<li>
				<a href="layanan.php">
					<i class='bx bxs-doughnut-chart' ></i>
					<span class="text">Layanan</span>
				</a>
			</li>
			<?php
			}
			?>
			<li>
				<a href="konsultasi.php">
					<i class='bx bxs-conversation'></i>
					<span class="text">Konsultasi</span>
				</a>
			</li>
			<?php
			if($role !== 'operator'){
			?>
			<li>
				<a href="laporan.php">
					<i class='bx bx-notepad'></i>
					<span class="text">Laporan</span>
				</a>
			</li>
			<li>
                <a href="feed.php">
                    <i class='bx bx-layout'></i>
                    <span class="text">Feed</span>
                </a>
            </li>
			<?php
			}
			?>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="../../index.php" class="logout">
                    <i class='bx bx-log-out'></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	</section>
	<section id="content">
		<nav>
			<i class='bx bx-menu' ></i>
			<a href="#" class="nav-link">Categories</a>
		</nav>
		<main>
		    <div class="head-title">
				<div class="left">
					<h1>LAPORAN</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">LAPORAN</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Grafik Analisis</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="table-data">
				<div class="grafik">
					<div class="head">
						<h3>GRAFIK ANALISIS</h3>
						<i class='bx bx-filter'></i>
						<div class="boxFilter">
							<form action="" method="GET">
								<select id="tahun" onchange="this.form.submit()" name="tahun" style="width: 100%; padding: 5px; border: 1px solid; border-radius: 5px; font-size: 12px;">
								<option value="">-- Pilih Tahun --</option>
								<?php
								$sql2   = "SELECT DISTINCT YEAR(tanggal_konsultasi) AS Year
											FROM konsultasi
											ORDER BY Year";
								$q2     = mysqli_query($koneksi, $sql2);
								while ($r2 = mysqli_fetch_array($q2)) {
									$yearOption	= $r2['Year'];
								?>
								<a href="#"><option value="<?php echo $yearOption ?>"><?php echo $yearOption ?></option></a>
								<?php
								}
								?>
								</select>
							</form>
						</div>
					</div>
                    <canvas id="myLineChart" width="400" height="200"></canvas>
					<a class="btn btn-outline-primary" href="cetakLaporan.php?tahun=<?php echo $tahun ?>" target="_blank" role="button" style="float:right; font-size:15px">Cetak Laporan</a>
				</div>
			</div>
        </main>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.chartData = {
            labels: <?php echo json_encode($bulanList); ?>,
            layananList: <?php echo json_encode($layananList); ?>,
            rawData: <?php echo json_encode($data); ?>
        };
    </script>
	<script src="../../asset/js/admin/laporan.js"></script>
    <script src="../../asset/js/main.js"></script>
</body>
</html>