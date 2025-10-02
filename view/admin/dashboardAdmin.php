<?php
session_start();

if(!isset($_SESSION['user'])) {
	header('location:login.php');
}
include "../koneksi.php";

$id_admin_login = $_SESSION['user']['id_user'];
$query			= mysqli_query($koneksi, "SELECT role FROM admin WHERE id_admin = '$id_admin_login'");
$data 			= mysqli_fetch_assoc($query);
$role			= $data['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">

	<title>Admin Dentease</title>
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
	<section id="content">
		<nav>
			<i class='bx bx-menu' ></i>
			<a href="#" class="nav-link">Categories</a>
		</nav>
		<main>
			<div class="head-title">
				<div class="left">
					<h1>Dashboard</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Dashboard</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>
			</div>
			<?php
			$jumlah_dokter = $koneksi->query("SELECT COUNT(*) AS total FROM dokter")->fetch_assoc()['total'];
			$jumlah_pasien = $koneksi->query("SELECT COUNT(*) AS total FROM pasien")->fetch_assoc()['total'];
			$jumlah_konsultasi = $koneksi->query("SELECT COUNT(*) AS total FROM konsultasi")->fetch_assoc()['total'];
			?>
			<ul class="box-info">
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>DOKTER</h3>
						<p><?php echo $jumlah_dokter ?></p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>PASIEN</h3>
						<p><?php echo $jumlah_pasien ?></p>
					</span>
				</li>
				<li>
					<i class='bx bx-notepad'></i>
					<span class="text">
						<h3>KONSULTASI</h3>
						<p><?php echo $jumlah_konsultasi ?></p>
					</span>
				</li>
			</ul>
			<div class="table-data">
				<div class="grafik">
					<div class="head">
						<h3>GRAFIK ANALISIS</h3>
						<i class='bx bx-filter' ></i>
					</div>
                    <canvas id="myLineChart" data-dokter="<?= $jumlah_dokter ?>" data-pasien="<?= $jumlah_pasien ?>" data-konsultasi="<?= $jumlah_konsultasi ?>" width="400" height="200"></canvas>
				</div>
			</div>
		</main>
	</section>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="../../asset/js/admin/dashboardAdmin.js"></script>
	<script src="../../asset/js/main.js"></script>
</body>
</html>