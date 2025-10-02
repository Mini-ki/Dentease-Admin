<?php
include "../koneksi.php";
session_start();

$nama_panggilan	= "";
$nama_lengkap   = "";
$umur     		= "";
$spesialis		= "";
$alamat   		= "";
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
    $id_dokter = $_GET['id_dokter'];
	$sql1       = "DELETE FROM konsultasi WHERE id_dokter = '$id_dokter'";
    $q1         = mysqli_query($koneksi,$sql1);
	
    $sql1       = "DELETE FROM dokter WHERE id_dokter = '$id_dokter'";
    $q1         = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error  = "Gagal melakukan delete data";
    }
}
if ($op == 'edit') {
    $id_dokter      = $_GET['id_dokter'];
    $sql1      		= "select * from dokter where id_dokter = '$id_dokter'";
    $q1         	= mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $nama_panggilan	= $r1['nama_panggilan'];
    $nama_lengkap   = $r1['nama_lengkap'];
	$umur			= $r1['umur'];
	$spesialis		= $r1['spesialis'];
    $alamat     	= $r1['alamat'];

    if ($id_dokter == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['submit'])) { 
	$nama_panggilan	= $_POST['nama_panggilan'];
    $nama_lengkap   = $_POST['nama_lengkap'];
	$umur			= $_POST['umur'];
	$spesialis		= $_POST['spesialis'];
	$layanan		= $_POST['layanan'];
    $alamat     	= $_POST['alamat'];

	$q2  	= mysqli_query($koneksi, "SELECT * FROM layanan_dokter WHERE nama_layanan = '$layanan'");
	$data	= mysqli_fetch_array($q2);
	$id_layanan = $data['id_layanan'];

    if ($nama_panggilan && $nama_lengkap && $spesialis && $id_layanan && $umur && $alamat) {
        if ($op == 'edit') { 
            $sql1       = "UPDATE dokter SET nama_panggilan = '$nama_panggilan',nama_lengkap ='$nama_lengkap', spesialis = '$spesialis', id_layanan = '$id_layanan', umur = '$umur', spesialis = '$spesialis', alamat = '$alamat' where id_dokter = '$id_dokter'";
            $q1         = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }
        } else { 
			$username		= $_POST['username'];
			$email			= $_POST['email'];
			$password		= $_POST['password'];
			$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
			$sql1	= "INSERT INTO users(username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', 'dokter')";
			$q1		= mysqli_query($koneksi, $sql1);

			$q2   	= mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
			$data	= mysqli_fetch_array($q2);
			$id_dokter = $data['id_user'];

            $sql3   = "insert into dokter(id_dokter, nama_panggilan,nama_lengkap,umur,spesialis,id_layanan, alamat) values ('$id_dokter','$nama_panggilan','$nama_lengkap','$umur','$spesialis','$id_layanan', '$alamat')";
            $q3     = mysqli_query($koneksi, $sql3);
            if ($q2 && $q1) {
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

	<title>Data Dokter</title>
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
					<h1>DOKTER</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Dokter</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Data Dokter</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="table-data">
				<div class="createData">
					<div class="head">
						<?php
						if($op == 'edit'){
						?>
						<h3>EDIT DATA DOKTER</h3>
						<?php
						}
						else{
						?>
						<h3>TAMBAH DATA DOKTER</h3>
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
                            window.location.href = "dokter.php";
                        </script>
                        <?php
                        }
                        ?>
                        <?php
                        if ($sukses) {
                        ?>
                        <script> 
                            alert("<?php echo $sukses ?>"); 
                            window.location.href = "dokter.php";
                        </script>
                        <?php
                        }
                        ?>
					<form action="" method="POST">
					<?php
					if ($op !== 'edit') {
					?>
							<label for="">Username</label>
							<input type="text" name="username" id="username" value="">

							<label for="">Email</label>
							<input type="text" name="email" id="email" value="">

							<label for="">Password</label>
							<input type="password" id="password" name="password">
					<?php
					}
					?>
							<label for="">Nama Panggilan</label>
							<input type="text" name="nama_panggilan" id="nama_panggilan" value="<?php echo $nama_panggilan ?>">

							<label for="">Nama Lengkap</label>
							<input type="text" name="nama_lengkap" id="nama_lengkap" value="<?php echo $nama_lengkap ?>">

							<label for="">Umur</label>
							<input type="text" name="umur" id="umur" value="<?php echo $umur ?>">

							<label for="">Spesialis</label>
							<input type="text" name="spesialis" id="spesialis" value="<?php echo $spesialis ?>">

							<label for="">Layanan</label>
							<select id="layanan" name="layanan" style="width: 100%; padding: 10px; border: 1px solid; border-radius: 5px;">
								<option value="">-- Pilih Layanan --</option>
								<?php
								$sql2   = "SELECT *
											FROM layanan_dokter
											ORDER BY id_layanan";
								$q2     = mysqli_query($koneksi, $sql2);
								while ($r2 = mysqli_fetch_array($q2)) {
									$nama_layanan_dokter	= $r2['nama_layanan'];
								?>
								<option value="<?php echo $nama_layanan_dokter ?>"><?php echo $nama_layanan_dokter ?></option>
								<?php
								}
								?>
							</select>

							<label for="">Alamat</label>
							<input type="text" name="alamat" id="alamat" value="<?php echo $alamat ?>">

							<input type="submit" value="SUBMIT" name="submit">
						</form>
					</div>
				</div>
				<div class="showTable">
					<div class="head" style="display:block">
						<h3>DATA DOKTER</h3>
						<i class='bx bx-search' ></i>
						<i class='bx bx-filter' ></i>
                        <div class="boxFilter">
                        <form action="" method="GET">
                            <select id="filter" onchange="this.form.submit()" name="filter" style="width: 100%; padding: 5px; border: 1px solid; border-radius: 5px; font-size: 12px;">
                            <option value="" style="text-align: center;">-- Pilih Spesialis --</option>
								<?php
								$sql2   = " SELECT DISTINCT spesialis
											FROM dokter";
								$q2     = mysqli_query($koneksi, $sql2);
								while ($r2 = mysqli_fetch_array($q2)) {
									$spesialis	= $r2['spesialis'];
								?>
								<option value="<?php echo $spesialis ?>"><?php echo $spesialis ?></option>
								<?php
								}
								?>
                            </select>
                        </form>
						</div>
						<form id="searchForm" action="#" method="GET">
                            <div class="form-input">
                                <input type="search" name="searchInput" id="searchInput" placeholder="Search...">
                                <button type="submit"><i class='bx bx-search' styke="color:#FFFFFF"></i></button>
                            </div>
                        </form>
					</div>
					<div class="body">
					<table id="table-information">
								<thead>
									<tr>
										<th scope="col">NO</th>
										<th scope="col">Nama Panggilan</th>
										<th scope="col">Nama Lengkap</th>
										<th scope="col">Umur</th>
										<th scope="col">Spesialis</th>
										<th scope="col">Alamat</th>
										<th scope="col">Rating</th>
										<th scope="col">Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php
									if(isset($_GET['searchInput']) && !empty($_GET['searchInput'])){
                                    $searchInput = $_GET['searchInput'];
                                    $sql   = "SELECT * FROM dokter WHERE nama_panggilan LIKE '%$searchInput%' OR nama_lengkap LIKE '%$searchInput%' ORDER BY id_dokter";
                                    }
                                    else if(isset($_GET['filter']) && !empty($_GET['filter'])){
                                    $filter = $_GET['filter'];
                                    $sql   = "SELECT * FROM dokter WHERE spesialis = '$filter'  ORDER BY id_dokter";
                                    }
                                    else{
                                	$sql   = "SELECT * FROM dokter ORDER BY id_dokter";
									}
									$q     = mysqli_query($koneksi, $sql);
									$urut   = 1;
									while ($r2 = mysqli_fetch_array($q)) {
										$id_dokter		= $r2['id_dokter'];
										$nama_panggilan	= $r2['nama_panggilan'];
										$nama_lengkap	= $r2['nama_lengkap'];
										$umur	    	= $r2['umur'];
										$spesialis	    = $r2['spesialis'];
										$alamat    		= $r2['alamat'];
										$rating			= $r2['alamat']
									?>
										<tr>
											<th scope="row"><?php echo $urut++ ?></th>
											<td scope="row"><?php echo $nama_panggilan ?></td>
											<td scope="row" class="nowrap"><?php echo $nama_lengkap ?></td>
											<td scope="row"><?php echo $umur ?></td>
											<td scope="row"><?php echo $spesialis ?></td>
											<td scope="row"><?php echo $alamat ?></td>
											<td scope="row"><?php echo $rating ?></td>
											<td scope="row" class="nowrap">
												<a href="dokter.php?op=edit&id_dokter=<?php echo $id_dokter ?>"><button type="button" id="button-edit">Edit</button></a>
												<a href="dokter.php?op=delete&id_dokter=<?php echo $id_dokter	?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini??')"><button type="button" id="button-delete">Delete</button></a>            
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
        </main>
    </section>
	<div id="blurbox"></div>
</body>
</html>