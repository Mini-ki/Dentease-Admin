<?php
include "../koneksi.php";
session_start();

$nama_admin 	= "";
$role           = "";
$noHp   		= "";
$sukses    		= "";
$error      	= "";

$id_admin_login = $_SESSION['user']['id_user'];
$query		    = mysqli_query($koneksi, "SELECT role FROM admin WHERE id_admin = '$id_admin_login'");
$data 		    = mysqli_fetch_assoc($query);
$role		    = $data['role'];

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if($op == 'delete'){
    $id_admin  = $_GET['id_admin'];
    $sql1       = "DELETE FROM admin WHERE id_admin = '$id_admin'";
    $q1         = mysqli_query($koneksi,$sql1);

    $sql1       = "DELETE FROM users WHERE id_user = '$id_admin'";
    $q1         = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error  = "Gagal melakukan delete data";
    }
}
if ($op == 'edit') {
    $id_admin       = $_GET['id_admin'];
    $sql1      		= "SELECT * FROM admin WHERE id_admin = '$id_admin'";
    $q1         	= mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $nama_admin 	= $r1['nama_admin'];
    $noHp     	    = $r1['noHp'];
    $role_admin     = $r1['role'];

    if ($id_admin == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['submit'])) { 
    $username		= $_POST['username'];
	$email			= $_POST['email'];
	$password		= $_POST['password'];
	$nama_admin 	= $_POST['nama_admin'];
    $noHp           = $_POST['noHp'];
	$role_admin		= $_POST['role_admin'];

    if ($nama_admin && $noHp && $role_admin) {
        if ($op == 'edit') { 
            $sql1       = "UPDATE admin SET nama_admin = '$nama_admin', noHp ='$noHp', role = '$role_admin' WHERE id_admin = '$id_admin'";
            $q1         = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }
        } else { 
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
			$sql1	= "INSERT INTO users(username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', 'admin')";
			$q1		= mysqli_query($koneksi, $sql1);

			$q2   	= mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND role = 'admin'");
			$data	= mysqli_fetch_array($q2);
			$id_admin = $data['id_user'];

            $sql3   = "INSERT INTO admin(id_admin, nama_admin,noHp,role) VALUES ('$id_admin','$nama_admin','$noHp','$role_admin')";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">

	<title>Data Admin</title>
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
                    <h1>ADMIN</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Admin</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Data Admin</a>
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
                        <h3>EDIT DATA ADMIN</h3>
                    <?php
                    }
                    else{
                    ?>
                        <h3>TAMBAH DATA ADMIN</h3>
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
                            window.location.href = "admin.php";
                        </script>
                        <?php
                        }
                        ?>
                        <?php
                        if ($sukses) {
                        ?>
                        <script> 
                            alert("<?php echo $sukses ?>"); 
                            window.location.href = "admin.php";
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
                    
                        <label for="">Nama Admin</label>
                        <input type="text" name="nama_admin" id="nama_admin" value="<?php echo $nama_admin ?>">

                        <label for="">No Hp</label>
                        <input type="text" name="noHp" id="noHp" value="<?php echo $noHp ?>">
                        <br>
                        <br>
                        <select id="role_admin" name="role_admin" style="width: 100%; padding: 10px; border: 1px solid; border-radius: 5px;">
							<option value="">-- Pilih Role --</option>
							<option value="admin">Admin</option>
							<option value="operator">Operator</option>
						</select>
                        
                        <input type="submit" value="SUBMIT" name="submit">
                        </form>
                    </div>
                </div>
                <div class="showTable">
                    <div class="head">
                        <h3>DATA ADMIN</h3>
                    </div>
                    <div class="body">
                        <table id="table-information">
                                <thead>
                                    <tr>
                                        <th scope="col">NO</th>
                                        <th scope="col">Nama Admin</th>
                                        <th scope="col">No Hp</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql2   = "SELECT * FROM admin WHERE role != 'super_admin'";
                                    $q2     = mysqli_query($koneksi, $sql2);
                                    $urut   = 1;
                                    while ($r2 = mysqli_fetch_array($q2)) {
                                        $id_admin		= $r2['id_admin'];
                                        $nama_admin 	= $r2['nama_admin'];
                                        $noHp       	= $r2['noHp'];
                                        $role	    	= $r2['role'];   
                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $urut++ ?></th>
                                            <td scope="row"><?php echo $nama_admin ?></td>
                                            <td scope="row"><?php echo $noHp ?></td>
                                            <td scope="row"><?php echo $role ?></td>
                                            <td scope="row" class="nowrap" >
                                                <a href="admin.php?op=edit&id_admin=<?php echo $id_admin ?>"><button type="button" id="button-edit">Edit</button></a>
                                                <a href="admin.php?op=delete&id_admin=<?php echo $id_admin	?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini??')"><button type="button" id="button-delete">Delete</button></a>            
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