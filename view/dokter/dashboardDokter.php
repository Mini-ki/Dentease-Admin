<?php
session_start();

if(!isset($_SESSION['user'])) {
	header('location:login.php');
}
include "../koneksi.php";

$id_user = $_SESSION['user']['id_user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="../../asset/css/admin/dasboardAdmin.css">

	<title>Admin Dentease</title>
</head>
<body>
    <p><?php echo $id_user ?></p>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="../../asset/js/admin/dashboardAdmin.js"></script>
	<script src="../../asset/js/main.js"></script>
</body>
</html>