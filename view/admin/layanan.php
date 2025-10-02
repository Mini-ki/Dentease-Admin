<?php
include "../koneksi.php";
session_start();

$nama_layanan	= "";
$biaya          = "";
$sukses    		= "";
$error      	= "";

$id_admin_login = $_SESSION['user']['id_user'];
$query			= mysqli_query($koneksi, "SELECT role FROM admin WHERE id_admin = '$id_admin_login'");
$data 			= mysqli_fetch_assoc($query);
$role			= $data['role'];


if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if($op == 'delete'){
    $id_layanan = $_GET['id_layanan'];
    $sql1       = "UPDATE dokter SET id_layanan = NULL WHERE id_layanan = '$id_layanan'";
    $q1         = mysqli_query($koneksi,$sql1);

    $sql1       = "DELETE FROM layanan_dokter WHERE id_layanan = '$id_layanan'";
    $q1         = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error  = "Gagal melakukan delete data";
    }
}
if ($op == 'edit') {
    $id_layanan     = $_GET['id_layanan'];
    $sql1      		= "SELECT * FROM pasien WHERE id_layanan = '$id_layanan'";
    $q1         	= mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $nama_layanan	= $r1['nama_layanan'];
    $biaya          = $r1['biaya_layanan'];

    if ($id_layanan == '') {
        $error = "Data tidak ditemukan";
    }
}
if ($op == "status"){
    $id_layanan     = $_GET['id_layanan'];
    $sql1           = "SELECT status FROM layanan_dokter WHERE id_layanan = '$id_layanan'";
    $q1             = mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $status         = $r1['status'];
    if($status == "Aktif"){
        $sql1       = "UPDATE layanan_dokter SET status = 'Nonaktif' WHERE id_layanan = '$id_layanan'";
        $q1         = mysqli_query($koneksi, $sql1);
    }
    else{
        $sql1       = "UPDATE layanan_dokter SET status = 'Aktif' WHERE id_layanan = '$id_layanan'";
        $q1         = mysqli_query($koneksi, $sql1);
    }
    header("Location: layanan.php");
}
if (isset($_POST['submit'])) { 
	$nama_layanan	= $_POST['nama_layanan'];
    $biaya          = $_POST['biaya_layanan'];

    if ($nama_layanan && $biaya) {
        if ($op == 'edit') { 
            $sql1       = "update layanan_dokter set nama_layanan = '$nama_layanan', biaya_layanan ='$biaya' where id_layanan = '$id_layanan'";
            $q1         = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }
        } else { 
            $sql1   = "insert into layanan_dokter(nama_layanan,biaya_layanan,status) values ('$nama_layanan','$biaya','Aktif')";
            $q1     = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses     = "Berhasil memasukkan data baru";
            } else {
                $error      = "Gagal memasukkan data";
            }
        }
    } else {
        $error = "Silakan masukkan semua data";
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

	<title>Layanan Dentease</title>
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
                    <h1>LAYANAN</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Layanan</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Data Layanan</a>
                        </li>
                    </ul>
                </div>
            </div>
            <?php
			$jumlah_perawatanGigi   = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '1'")->fetch_assoc()['total'];
			$jumlah_pemeriksaanGigi = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '2'")->fetch_assoc()['total'];
            $jumlah_pasangBehel     = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '3'")->fetch_assoc()['total'];
            $jumlah_tambalGigi      = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '4'")->fetch_assoc()['total'];
            $jumlah_cabutGigi       = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '5'")->fetch_assoc()['total'];
            $jumlah_pembersihanGigi = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                     JOIN layanan_dokter as ld
                                                     ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                     WHERE d.id_layanan = '6'")->fetch_assoc()['total'];
			?>
			<ul class="box-info">
                <?php
                $sql2   = "SELECT *
                            FROM layanan_dokter
                            ORDER BY id_layanan";
                $q2     = mysqli_query($koneksi, $sql2);
                while ($r2 = mysqli_fetch_array($q2)) {
                    $id_layanan		        = $r2['id_layanan'];
                    $nama_layanan_dokter	= $r2['nama_layanan'];
                    $jumlah_dokter          = $koneksi->query("SELECT COUNT(*) AS total FROM dokter as d 
                                                      JOIN layanan_dokter as ld
                                                      ON ld.id_layanan = d.id_layanan AND ld.status = 'Aktif' 
                                                      WHERE d.id_layanan = '$id_layanan'")->fetch_assoc()['total'];
                ?>
                <?php
                    if($jumlah_dokter > 0){
                ?>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h4><?php echo $nama_layanan_dokter ?></h4>
						<p><?php echo $jumlah_dokter ?></p>
					</span>
				</li>
                <?php
                    }
                ?>
                <?php
                }
                ?>
			</ul>
            <?php
            if($role !== 'operator'){
            ?>
            <div class="table-data">
                <div class="createData">
                    <div class="head">
                        <?php
						if($op == 'edit'){
						?>
						<h3>EDIT DATA LAYANAN</h3>
						<?php
						}
						else{
						?>
						<h3>TAMBAH DATA LAYANAN</h3>
						<?php
						}
						?>
                    </div>
                    <div class="body">
                        <?php
                        if ($error) {
                        ?>
                        <script> 
                            alert("<?php echo $error ?>"); 
                            window.location.href = "layanan.php";
                        </script>
                        <?php
                        }
                        ?>
                        <?php
                        if ($sukses) {
                        ?>
                        <script> 
                            alert("<?php echo $sukses ?>"); 
                            window.location.href = "layanan.php";
                        </script>
                        <?php
                        }
                        ?>
                        <form action="" method="POST">
                            <label for="">Nama Layanan</label>
                            <input type="text" name="nama_layanan" id="nama_layanan" value="<?php echo $nama_layanan ?>">

                            <label for="">Biaya Layanan</label>
                            <input type="text" name="biaya_layanan" id="biaya_layanan" value="<?php echo $biaya ?>">
                         
                            <input type="submit" value="SUBMIT" name="submit">

                        </form>
                    </div>
                </div>
                <div class="showTable">
                    <div class="head">
                        <h3>DATA LAYANAN</h3>
                    </div>
                    <div class="body">
                        <table id="table-information">
                                <thead>
                                    <tr>
                                        <th scope="col">NO</th>
                                        <th scope="col">Nama Layanan</th>
                                        <th scope="col">Biaya Layanan</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql2   = "SELECT *
                                               FROM layanan_dokter
                                               ORDER BY id_layanan";
                                    $q2     = mysqli_query($koneksi, $sql2);
                                    $urut   = 1;
                                    while ($r2 = mysqli_fetch_array($q2)) {
                                        $id_layanan		= $r2['id_layanan'];
                                        $nama_layanan	= $r2['nama_layanan'];
                                        $biaya      	= "Rp. " . $r2['biaya_layanan'];
                                        $status	    	= $r2['status'];
                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $urut++ ?></th>
                                            <td scope="row" class="nowrap" ><?php echo $nama_layanan ?></td>
                                            <td scope="row" class="nowrap"><?php echo $biaya ?></td>
                                            <td scope="row" class="nowrap">
                                                <?php
                                                if($status == "Aktif"){
                                                ?>
                                                    <a href="layanan.php?op=status&id_layanan=<?php echo $id_layanan ?>"><button type="button" id="button-hijau">Aktif</button></a>
                                                <?php
                                                }
                                                else {
                                                ?>
                                                    <a href="layanan.php?op=status&id_layanan=<?php echo $id_layanan ?>"><button type="button" id="button-merah">Non-Aktif</button></a>
                                                <?php
                                                }
                                                ?>
                                            </td>
                                            <td scope="row" class="nowrap" >
                                                <a href="layanan.php?op=edit&id_layanan=<?php echo $id_layanan ?>"><button type="button" id="button-edit">Edit</button></a>
                                                <a href="layanan.php?op=delete&id_layanan=<?php echo $id_layanan?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini??')"><button type="button" id="button-delete">Delete</button></a>            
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
            <?php
            }
            ?>
            <div class="table-data">
				<div class="showTable">
					<div class="head">
                        <h3>JADWAL DOKTER</h3>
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
                            <option value="">-- Pilih Hari --</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            </select>
                        </form>
                        </div>
                    </div>
					<div class="body">
					<table id="table-information">
								<thead>
									<tr>
										<th scope="col">NO</th>
										<th scope="col">Nama Dokter</th>
										<th scope="col">Nama Layanan</th>
                                        <th scope="col">Hari</th>
                                        <th scope="col">Jam Mulai</th>
										<th scope="col">Jam Selesai</th>
									</tr>
								</thead>
								<tbody>
									<?php
                                    if(isset($_GET['searchInput']) && !empty($_GET['searchInput'])){
                                    $searchInput = $_GET['searchInput'];
                                    $sql = "SELECT j.hari, j.jam_mulai, j.jam_selesai, d.nama_lengkap AS nama_dokter, l.nama_layanan
                                            FROM jadwal_dokter AS j
                                            JOIN dokter AS d ON j.id_dokter = d.id_dokter
                                            JOIN layanan_dokter AS l ON l.id_layanan = d.id_layanan AND l.status = 'Aktif'
                                            WHERE d.nama_lengkap LIKE '%$searchInput%'
                                            ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat')";
                                    }
                                    else if(isset($_GET['filter']) && !empty($_GET['filter'])){
                                    $filter = $_GET['filter'];
                                    $sql   = "SELECT j.hari, j.jam_mulai, j.jam_selesai, d.nama_lengkap AS nama_dokter, l.nama_layanan
                                              FROM jadwal_dokter AS j
                                              JOIN dokter AS d ON j.id_dokter = d.id_dokter
                                              JOIN layanan_dokter AS l ON l.id_layanan = d.id_layanan AND l.status = 'Aktif'
                                              WHERE j.hari = '$filter'";
                                    }
                                    else{
                                    $sql   = "SELECT j.hari, j.jam_mulai, j.jam_selesai, d.nama_lengkap AS nama_dokter, l.nama_layanan
                                        FROM jadwal_dokter AS j
                                        JOIN dokter AS d ON j.id_dokter = d.id_dokter
                                        JOIN layanan_dokter AS l ON l.id_layanan = d.id_layanan AND l.status = 'Aktif'
                                        ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat')";
                                    }
									$q     = mysqli_query($koneksi, $sql);
									$urut   = 1;
									while ($r2 = mysqli_fetch_array($q)) {
										$nama_dokter	    = $r2['nama_dokter'];
                                        $nama_layanan       = $r2['nama_layanan'];
                                        $hari	            = $r2['hari'];
                                        $jam_mulai  	    = $r2['jam_mulai'];
                                        $jam_selesai  	    = $r2['jam_selesai'];
									?>
										<tr>
											<th scope="row"><?php echo $urut++ ?></th>
											<td scope="row"><?php echo $nama_dokter ?></td>
											<td scope="row"><?php echo $nama_layanan ?></td>
                                            <td scope="row"><?php echo $hari ?></td>
											<td scope="row"><?php echo $jam_mulai ?></td>
											<td scope="row"><?php echo $jam_selesai ?></td>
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
</html>