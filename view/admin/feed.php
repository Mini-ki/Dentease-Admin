<?php
require '../koneksi.php';                
session_start();

$judul_feed		= "";
$deskripsi	    = "";
$sukses    		= "";
$error      	= "";

$id_admin_login = $_SESSION['user']['id_user'];
$query			= mysqli_query($koneksi, "SELECT role FROM admin WHERE id_admin = '$id_admin_login'");
$data 			= mysqli_fetch_assoc($query);
$role			= $data['role'];

$upload_dir = "../../asset/image/uploads/feed/";
if (!is_dir($upload_dir)) {
	mkdir($upload_dir, 0755, true); 
}

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if($op == 'delete'){
    $id_feed 	= $_GET['id_feed'];
	$sql1       = "DELETE FROM feed WHERE id_feed = '$id_feed'";
    $q1         = mysqli_query($koneksi,$sql1);
	
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error  = "Gagal melakukan delete data";
    }
}
if ($op == 'edit') {
    $id_feed        = $_GET['id_feed'];
    $sql1      		= "SELECT * FROM feed WHERE id_feed = '$id_feed'";
    $q1         	= mysqli_query($koneksi, $sql1);
    $r1         	= mysqli_fetch_array($q1);
    $judul_feed		= $r1['judul_feed'];
    $deskripsi  	= $r1['deskripsi'];
	$status			= $r1['status'];
	$image			= $r1['image'];

    if ($id_feed == '') {
        $error = "Data tidak ditemukan";
    }
}

if (isset($_POST['submit'])) { 
    $judul_feed     = $_POST['judul_feed'];
    $deskripsi      = $_POST['deskripsi'];

    $nomor_terakhir = 0;

    if ($judul_feed && $deskripsi) {
        $file                   = $_FILES['image_file'];
        $file_name              = $file['name'];
        $tmp                    = $file['tmp_name'];
        $ekstensi               = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_name_without_ekstensi = pathinfo($file_name, PATHINFO_FILENAME);

        if ($op == 'edit') {
            if($file && $file['error'] === UPLOAD_ERR_OK){
                if ($image) {
                    $feed_file_name = pathinfo($image, PATHINFO_FILENAME);
                    $pos = strrpos($feed_file_name, '_');
                    if ($pos !== false) {
                        $angka_str = substr($feed_file_name, $pos + 1);
                        if (is_numeric($angka_str)) {
                            $nomor_terakhir = (int)$angka_str;
                        }
                    }
                }
                $nomor_baru = $nomor_terakhir + 1;
                $new_feed_name = $id_admin_login . '_' . $file_name_without_ekstensi . '_' . $nomor_baru . '.' . $ekstensi;
                $sql1 = "UPDATE feed SET judul_feed = '$judul_feed', deskripsi = '$deskripsi', image = '$new_feed_name', id_admin = '$id_admin_login' WHERE id_feed = '$id_feed'";
            }
            else{
               $sql1 = "UPDATE feed SET judul_feed = '$judul_feed', deskripsi = '$deskripsi', id_admin = '$id_admin_login' WHERE id_feed = '$id_feed'";
            }

            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }

        } else {
            $nomor_baru = $nomor_terakhir + 1;
            $new_feed_name = $id_admin_login . '_' . $file_name_without_ekstensi . '_' . $nomor_baru . '.' . $ekstensi;

            $sql3 = "INSERT INTO feed (judul_feed, deskripsi, image, id_admin, created_at) VALUES ('$judul_feed','$deskripsi','$new_feed_name','$id_admin_login', NOW())";
            $q3 = mysqli_query($koneksi, $sql3);
            if ($q3) {
                $sukses = "Berhasil memasukkan data baru";
            } else {
                $error  = "Gagal memasukkan data";
            }
        }

        $point = $upload_dir . $new_feed_name;
        move_uploaded_file($tmp, $point);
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
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">

	<title>Feed</title>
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
                    <h1>FEED</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Feed</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Edit/Tambah Feed</a>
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
                        <h3>EDIT FEED</h3>
                    <?php
                    }
                    else{
                    ?>
                        <h3>TAMBAH FEED</h3>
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
                            window.location.href = "feed.php";
                        </script>
                        <?php
                        }
                        ?>
                        <?php
                        if ($sukses) {
                        ?>
                        <script> 
                            alert("<?php echo $sukses ?>"); 
                            window.location.href = "feed.php";
                        </script>
                        <?php
                        }
                        ?>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <label for="">Judul Feed</label>
                        <input type="text" name="judul_feed" id="judul_feed" value="<?php echo $judul_feed ?>">

                        <label for="">Deskripsi</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" style="width:100%; padding:10px; border: 1px solid; border-radius: 5px;"></textarea>
						<br>
        
                        <label for="">Pilih Gambar</label>
                        <input type="file" name="image_file" id="image_file" accept= "image/*">
                        
                        <input type="submit" value="SUBMIT" name="submit">
                        </form>
                    </div>
                </div>
                <div class="showTable">
                    <div class="head">
                        <h3>DATA FEED</h3>
                    </div>
                    <div class="body">
                        <table id="table-information">
                                <thead>
                                    <tr>
                                        <th scope="col">NO</th>
                                        <th scope="col">Judul Feed</th>
                                        <th scope="col">Deskripsi</th>
                                        <th scope="col">Gambar Feed</th>
										<th scope="col">Admin</th>
										<th scope="col">Created At</th>
										<th scope="col">Update At</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql2   = "SELECT f.id_feed, f.judul_feed, f.deskripsi, f.image, f.created_at, f.update_at, a.nama_admin 
                                               FROM feed AS f
                                               JOIN admin AS a ON a.id_admin = f.id_admin";
                                    $q2     = mysqli_query($koneksi, $sql2);
                                    $urut   = 1;
                                    while ($r2 = mysqli_fetch_array($q2)) {
                                        $id_feed		= $r2['id_feed'];
                                        $judul_feed		= $r2['judul_feed'];
                                        $deskripsi		= $r2['deskripsi'];
                                        $image    		= $r2['image'];
                                        $nama_admin     = $r2['nama_admin'];
                                        $created_at     = $r2['created_at'];
										$update_at     	= $r2['update_at'];
                                        $imageStrng     = "../../asset/image/uploads/feed/" . $image;
                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $urut++ ?></th>
                                            <td scope="row"><?php echo $judul_feed ?></td>
                                            <td scope="row"><?php echo substr($deskripsi, 0, 20) . '...'; ?></td>
                                            <td scope="row"><img src="<?php echo $imageStrng ?>" alt="" style="width:100%"></td>
                                            <td scope="row"><?php echo $nama_admin ?></td>
                                            <td scope="row"><?php echo $created_at ?></td>
                                            <td scope="row"><?php echo $update_at ?></td>
                                            <td scope="row" class="nowrap" >
                                                <a href="feed.php?op=edit&id_feed=<?php echo $id_feed ?>"><button type="button" id="button-edit">Edit</button></a>
                                                <a href="feed.php?op=delete&id_feed=<?php echo $id_feed	?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini??')"><button type="button" id="button-delete">Delete</button></a>            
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