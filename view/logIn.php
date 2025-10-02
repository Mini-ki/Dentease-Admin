<?php
session_start();
include "koneksi.php";

?>

<!DOCTYPE html>
<head>
    <title>DENTEASE</title>
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php
    $status = '';
    $role = '';

    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = $_POST['password'];

        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_array($query);
            if (password_verify($password, $data['password'])) {
                $_SESSION['user'] = $data;
                $role = $data['role'];
                $status = 'success';
            } else {
                $status = 'failed';
            }
        } else {
            $status = 'failed';
        }
    }
    ?>
    <div id="loginStatus" data-status="<?php echo $status; ?>"></div>
    <div id="loginRole" data-role="<?php echo $role; ?>"></div>

    <nav>
        <div class="header">
           <div class="logoDentease">
                <img src="../asset/image/Logo Dentease.svg" alt="logoDentease">
            </div>
            <div class="menu">
                <ul>
                    <li>
                        <a href="../index.php">HOME</a>
                    </li>
                    <li>
                        <a href="#">LOGIN</a>
                    </li>
                    <li>
                        <a href="signUp.php">SIGN UP</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="wrapper">
        <section class="login">
            <img class= "imageMenu" src="../asset/image/Dental Health.jpg" alt="DentalHealth">
            <div class="kolomform">
                <h1>Welcome Back!!</h1>
                <h2>Login</h2>
                <form id="kolomLogin" method="post" autocomplete="off">
                    <label for="">Username</label>
                    <input type="text" placeholder="" id="usernameLogin" name='username'>
                    <label for="">Password</label>
                    <input type="password" placeholder="" id="passwordLogin" name='password'>
                    <input type="submit" value="Submit">
                </form>
            </div>
        </section>
    </div>
    <div class="errorBoxWrapper">
        <div id="errorBox">
            Invalid Username or Password. Please try again!!
        </div>
    </div>
    <div class="iconSuksesWrapper" id="iconLogInSukses">
        <i class="fa-solid fa-circle-check checkIcon"></i>
    </div>
    <script src="../asset/js/logIn.js"></script>
</body>
</html>
