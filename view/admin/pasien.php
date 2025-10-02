<?php
include "../koneksi.php";
session_start();

$nama_panggilan	= "";
$nama_lengkap   = "";
$umur     		= "";
$alamat   		= "";
$noHp   		= "";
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
    $id_pasien  = $_GET['id_pasien'];
    $sql1       = "DELETE FROM konsultasi WHERE id_pasien = '$id_pasien'";
    $q1         = mysqli_query($koneksi,$sql1);

    $sql1       = "DELETE FROM pasien WHERE id_pasien = '$id_pasien'";
    $q1         = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error  = "Gagal melakukan delete data";
    }
}
if ($op == 'edit') {
    $id_pasien      = $_GET['id_pasien'];
    $sql1      		= "select * from pasien where id_pasien = '$id_pasien'";
    $q1         	= mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $nama_panggilan	= $r1['nama_panggilan'];
    $nama_lengkap   = $r1['nama_lengkap'];
	$umur			= $r1['umur'];
    $alamat     	= $r1['alamat'];
    $noHp     	    = $r1['noHp'];

    if ($id_pasien == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['submit'])) { 
    $username		= $_POST['username'];
	$email			= $_POST['email'];
	$password		= $_POST['password'];
	$nama_panggilan	= $_POST['nama_panggilan'];
    $nama_lengkap   = $_POST['nama_lengkap'];
	$umur			= $_POST['umur'];
    $alamat     	= $_POST['alamat'];
    $noHp     	    = $_POST['noHp'];

    if ($nama_panggilan && $nama_lengkap && $umur && $alamat && $noHp) {
        if ($op == 'edit') { 
            $sql1       = "update pasien set nama_panggilan = '$nama_panggilan',nama_lengkap ='$nama_lengkap',umur = '$umur', alamat = '$alamat', noHp = '$noHp' where id_pasien = '$id_pasien'";
            $q1         = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }
        } else { 
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
			$sql1	= "INSERT INTO users(username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', 'pasien')";
			$q1		= mysqli_query($koneksi, $sql1);

			$q2   	= mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND role = 'pasien'");
			$data	= mysqli_fetch_array($q2);
			$id_pasien = $data['id_user'];

            $sql3   = "INSERT INTO pasien(id_pasien, nama_panggilan,nama_lengkap,umur, alamat, noHp) values ('$id_pasien','$nama_panggilan','$nama_lengkap','$umur','$alamat', '$noHp')";
            $q3     = mysqli_query($koneksi, $sql3);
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
	<title>Data Pasien</title>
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
                    <h1>PASIEN</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Pasien</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Data Pasien</a>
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
                        <h3>EDIT DATA PASIEN</h3>
                    <?php
                    }
                    else{
                    ?>
                        <h3>TAMBAH DATA PASIEN</h3>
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
                            window.location.href = "pasien.php";
                        </script>
                        <?php
                        }
                        ?>
                        <?php
                        if ($sukses) {
                        ?>
                        <script> 
                            alert("<?php echo $sukses ?>"); 
                            window.location.href = "pasien.php";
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

                        <label for="">Alamat</label>
                        <input type="text" name="alamat" id="alamat" value="<?php echo $alamat ?>">

                        <label for="">No Hp</label>
                        <input type="text" name="noHp" id="noHp" value="<?php echo $noHp ?>">
                        
                        <input type="submit" value="SUBMIT" name="submit">
                        </form>
                    </div>
                </div>
                <div class="showTable">
                    <div class="head" style="display:block">
						<h3>DATA PASIEN</h3>
						<i class='bx bx-search' ></i>
						<i class='bx bx-filter' ></i>
                        <div class="boxFilter">
                        <form action="" method="GET">
                            <select id="filter" onchange="this.form.submit()" name="filter" style="width: 100%; padding: 5px; border: 1px solid; border-radius: 5px; font-size: 12px;">
                            <option value="" style="text-align: center;">-- Pilih Status Konsultasi --</option>
                            <option value="Ada">Ada</option>
                            <option value="Tidak Ada">Tidak Ada</option>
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
                                        <th scope="col">Alamat</th>
                                        <th scope="col">No Hp</th>
                                        <th scope="col">Konsultasi</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if(isset($_GET['searchInput']) && !empty($_GET['searchInput'])){
                                    $searchInput = $_GET['searchInput'];
                                    $sql   = "SELECT 
                                                    p.id_pasien, 
                                                    p.nama_panggilan, 
                                                    p.nama_lengkap, 
                                                    p.umur, 
                                                    p.alamat, 
                                                    p.noHp, 
                                                    k.status AS statusKonsul, 
                                                    k.id_konsultasi
                                                FROM pasien AS p
                                                LEFT JOIN (
                                                    SELECT k1.*
                                                    FROM konsultasi k1
                                                    INNER JOIN (
                                                        SELECT id_pasien, MAX(id_konsultasi) AS max_konsul
                                                        FROM konsultasi
                                                        GROUP BY id_pasien
                                                    ) k2 ON k1.id_pasien = k2.id_pasien AND k1.id_konsultasi = k2.max_konsul
                                                ) AS k ON k.id_pasien = p.id_pasien
                                                WHERE p.nama_panggilan LIKE '%$searchInput%' OR p.nama_lengkap LIKE '%$searchInput%'
                                                ORDER BY p.id_pasien"; 
                                    }
                                    else if(isset($_GET['filter']) && !empty($_GET['filter'])){
                                    $filter = $_GET['filter'];
                                    if($filter === 'Ada'){
                                        $sql   = "SELECT 
                                                    p.id_pasien, 
                                                    p.nama_panggilan, 
                                                    p.nama_lengkap, 
                                                    p.umur, 
                                                    p.alamat, 
                                                    p.noHp, 
                                                    k.status AS statusKonsul, 
                                                    k.id_konsultasi
                                                FROM pasien AS p
                                                LEFT JOIN (
                                                    SELECT k1.*
                                                    FROM konsultasi k1
                                                    INNER JOIN (
                                                        SELECT id_pasien, MAX(id_konsultasi) AS max_konsul
                                                        FROM konsultasi
                                                        GROUP BY id_pasien
                                                    ) k2 ON k1.id_pasien = k2.id_pasien AND k1.id_konsultasi = k2.max_konsul
                                                ) AS k ON k.id_pasien = p.id_pasien
                                                WHERE k.status = 'Sedang Konsultasi' OR k.status = 'Belum'
                                                ORDER BY p.id_pasien"; 
                                    }
                                    else{
                                         $sql   = "SELECT 
                                                    p.id_pasien, 
                                                    p.nama_panggilan, 
                                                    p.nama_lengkap, 
                                                    p.umur, 
                                                    p.alamat, 
                                                    p.noHp, 
                                                    k.status AS statusKonsul, 
                                                    k.id_konsultasi
                                                FROM pasien AS p
                                                LEFT JOIN (
                                                    SELECT k1.*
                                                    FROM konsultasi k1
                                                    INNER JOIN (
                                                        SELECT id_pasien, MAX(id_konsultasi) AS max_konsul
                                                        FROM konsultasi
                                                        GROUP BY id_pasien
                                                    ) k2 ON k1.id_pasien = k2.id_pasien AND k1.id_konsultasi = k2.max_konsul
                                                ) AS k ON k.id_pasien = p.id_pasien
                                                WHERE k.status = 'Sudah Selesai'
                                                ORDER BY p.id_pasien"; 
                                    }
                                    
                                    }
                                    else{
                                    $sql   = "SELECT 
                                                    p.id_pasien, 
                                                    p.nama_panggilan, 
                                                    p.nama_lengkap, 
                                                    p.umur, 
                                                    p.alamat, 
                                                    p.noHp, 
                                                    k.status AS statusKonsul, 
                                                    k.id_konsultasi
                                                FROM pasien AS p
                                                LEFT JOIN (
                                                    SELECT k1.*
                                                    FROM konsultasi k1
                                                    INNER JOIN (
                                                        SELECT id_pasien, MAX(id_konsultasi) AS max_konsul
                                                        FROM konsultasi
                                                        GROUP BY id_pasien
                                                    ) k2 ON k1.id_pasien = k2.id_pasien AND k1.id_konsultasi = k2.max_konsul
                                                ) AS k ON k.id_pasien = p.id_pasien
                                                ORDER BY p.id_pasien"; 
									}
                                    $q     = mysqli_query($koneksi, $sql);
                                    $urut   = 1;
                                    while ($r2 = mysqli_fetch_array($q)) {
                                        $id_pasien		= $r2['id_pasien'];
                                        $nama_panggilan	= $r2['nama_panggilan'];
                                        $nama_lengkap	= $r2['nama_lengkap'];
                                        $umur	    	= $r2['umur'];
                                        $alamat    		= $r2['alamat'];
                                        $noHp           = $r2['noHp'];
                                        $statusKonsul   = $r2['statusKonsul'];
                                        $konsultasi     = "";
                                        if ($statusKonsul == "Belum" || $statusKonsul == "Sedang Konsultasi"){
                                            $konsultasi     = "Ada";
                                        }
                                        else{
                                            $konsultasi     = "Tidak Ada";
                                        }
                                        
                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $urut++ ?></th>
                                            <td scope="row"><?php echo $nama_panggilan ?></td>
                                            <td scope="row" class="nowrap"><?php echo $nama_lengkap ?></td>
                                            <td scope="row"><?php echo $umur ?></td>
                                            <td scope="row"><?php echo $alamat ?></td>
                                            <td scope="row"><?php echo $noHp ?></td>
                                            <td scope="row"><?php echo $konsultasi ?></td>
                                            <td scope="row" class="nowrap" >
                                                <a href="pasien.php?op=edit&id_pasien=<?php echo $id_pasien ?>"><button type="button" id="button-edit">Edit</button></a>
                                                <a href="pasien.php?op=delete&id_pasien=<?php echo $id_pasien	?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini??')"><button type="button" id="button-delete">Delete</button></a>            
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
    <script src="../../asset/js/main.js"></script>
</body>
</html>