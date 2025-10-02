<?php
include "../koneksi.php";
session_start();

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
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">
	<title>Konsultasi</title>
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
					<h1>KONSULTASI</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Konsultasi</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Data Konsultasi</a>
						</li>
					</ul>
				</div>
			</div>
            <?php
			$jumlah_konsultasiSelesai = $koneksi->query("SELECT COUNT(*) AS total FROM konsultasi WHERE status = 'Sudah Selesai'")->fetch_assoc()['total'];
			$jumlah_konsultasiSedangKonsultasi = $koneksi->query("SELECT COUNT(*) AS total FROM konsultasi WHERE status = 'Sedang Konsultasi'")->fetch_assoc()['total'];
			$jumlah_konsultasiBelum = $koneksi->query("SELECT COUNT(*) AS total FROM konsultasi WHERE status = 'Belum'")->fetch_assoc()['total'];
			?>
			<ul class="box-info konsultasi">
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>KONSULTASI</h3>
                        <h5>SUDAH SELESAI</h5>
						<p><?php echo $jumlah_konsultasiSelesai ?></p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>KONSULTASI</h3>
                        <h5>BELUM SELESAI</h5>
						<p><?php echo $jumlah_konsultasiBelum ?></p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>KONSULTASI</h3>
                        <h5>SEDANG BERLANGSUNG</h5>
						<p><?php echo $jumlah_konsultasiSedangKonsultasi ?></p>
					</span>
				</li>
			</ul>
			<div class="table-data">
				<div class="showTable">
					<div class="head">
						<h3>DATA KONSULTASI</h3>
						<i class='bx bx-search' ></i>
                        <form id="searchForm" action="#" method="GET">
                            <div class="form-input">
                                <input type="search" name="searchInput" id="searchInput" placeholder="Search...">
                                <button type="submit"><i class='bx bx-search' styke="color:#FFFFFF"></i></button>
                            </div>
                        </form>
						<i class='bx bx-filter' ></i>
                        <div class="boxFilter">
                        <form action="" method="GET">
                            <select id="filter" onchange="this.form.submit()" name="filter" style="width: 100%; padding: 5px; border: 1px solid; border-radius: 5px; font-size: 12px;">
                            <option value="">-- Pilih Status --</option>
                            <option value="Sudah Selesai">Selesai</option>
                            <option value="Sedang Konsultasi">Sedang Konsultasi</option>
                            <option value="Belum">Belum Selesai</option>
                            </select>
                        </form>
                        </div>
					</div>
					<div class="body">
					<table id="table-information">
								<thead>
									<tr>
										<th scope="col">NO</th>
										<th scope="col">Nama Pasien</th>
										<th scope="col">Nama Dokter</th>
                                        <th scope="col">Nama Layanan</th>
										<th scope="col">Tanggal Konsultasi</th>
										<th scope="col">Status</th>
										<th scope="col">Status Pembayaran</th>
									</tr>
								</thead>
								<tbody>
									<?php
									if(isset($_GET['searchInput']) && !empty($_GET['searchInput'])){
                                    $searchInput = $_GET['searchInput'];
                                    $sql   = "SELECT k.tanggal_konsultasi, k.status, k.status_pembayaran, d.nama_lengkap AS nama_dokter, p.nama_lengkap AS nama_pasien, ld.nama_layanan AS nama_layanan FROM konsultasi AS k
                                               JOIN dokter AS d ON d.id_dokter = k.id_dokter
                                               JOIN pasien AS p ON p.id_pasien = k.id_pasien
                                               JOIN layanan_dokter as ld ON d.id_layanan = ld.id_layanan
											   WHERE d.nama_lengkap LIKE '%$searchInput%' OR p.nama_lengkap LIKE '%$searchInput%'
                                               ORDER BY FIELD(k.status, 'Sedang Konsultasi', 'Belum', 'Sudah Selesai'), k.tanggal_konsultasi DESC;";
                                    }
                                    else if(isset($_GET['filter']) && !empty($_GET['filter'])){
                                    $filter = $_GET['filter'];
                                    $sql   = "SELECT k.tanggal_konsultasi, k.status, k.status_pembayaran, d.nama_lengkap AS nama_dokter, p.nama_lengkap AS nama_pasien, ld.nama_layanan AS nama_layanan FROM konsultasi AS k
                                               JOIN dokter AS d ON d.id_dokter = k.id_dokter
                                               JOIN pasien AS p ON p.id_pasien = k.id_pasien
                                               JOIN layanan_dokter as ld ON d.id_layanan = ld.id_layanan
                                               WHERE k.status = '$filter'";
                                    }
                                    else{
                                    $sql   = "SELECT k.tanggal_konsultasi, k.status, k.status_pembayaran, d.nama_lengkap AS nama_dokter, p.nama_lengkap AS nama_pasien, ld.nama_layanan AS nama_layanan FROM konsultasi AS k
                                               JOIN dokter AS d ON d.id_dokter = k.id_dokter
                                               JOIN pasien AS p ON p.id_pasien = k.id_pasien
                                               JOIN layanan_dokter as ld ON d.id_layanan = ld.id_layanan
                                               ORDER BY FIELD(k.status, 'Sedang Konsultasi', 'Belum', 'Sudah Selesai'), k.tanggal_konsultasi DESC;";
									}
									$q     = mysqli_query($koneksi, $sql);
									$urut   = 1;
									while ($r2 = mysqli_fetch_array($q)) {
										$nama_dokter	    = $r2['nama_dokter'];
										$nama_pasien	    = $r2['nama_pasien'];
                                        $nama_layanan       = $r2['nama_layanan'];
                                        $tanggal_konsultasi = $r2['tanggal_konsultasi'];
                                        $status             = $r2['status'];
										$status_pembayaran  = $r2['status_pembayaran'];
									?>
										<tr>
											<th scope="row"><?php echo $urut++ ?></th>
											<td scope="row"><?php echo $nama_pasien ?></td>
											<td scope="row"><?php echo $nama_dokter ?></td>
                                            <td scope="row"><?php echo $nama_layanan ?></td>
											<td scope="row"><?php echo $tanggal_konsultasi ?></td>
											<td scope="row"><?php echo $status ?></td>
											<td scope="row"><?php echo $status_pembayaran ?></td>
										</tr>
									<?php
									}
									?>
								</tbody>
						
							</table>
					</div>
				</div>
			</div>
        </main>
    </section>
    <script src="../../asset/js/main.js"></script>
</body>