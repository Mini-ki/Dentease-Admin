<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DENTEASE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav>
        <div class="header">
            <div class="logoDentease">
                <img src="../asset/image/Logo Dentease.svg" alt="logoDentease">
            </div>
            <div class="menu">
                <ul>
                    <li><a href="../index.php">HOME</a></li>
                    <li><a href="logIn.php">LOGIN</a></li>
                    <li><a href="#">SIGN UP</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="wrapper">
        <section class="signup">
            <img class="imageMenu" src="../asset/image/Dental Health.jpg" alt="Dental Ilustration">
            <div class="kolomform" style="margin-top: 0px;">
                <h1>Hello, Welcome!!</h1>
                <h2>Sign-Up</h2>
                <?php     
                $status = "";
        
                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
                    $username = trim($_POST['username']);
                    $email = trim($_POST['email']);
                    $password = $_POST['password'];
                    $confirmPassword = $_POST['confirmPassword'];
                    $role = 'pasien';
                   
                    if ($username && $email && $password && $confirmPassword && $password === $confirmPassword) {
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', '$role')";
                        $result = mysqli_query($koneksi, $sql);
                        if($result){
                            $status = "success";
                        }
                        else{
                            $status = "failed";
                        }
                    }
                }
                ?>
                <div id="signUpStatus" data-status="<?php echo $status; ?>"></div>

                <form action="" id="kolomSignUp" method="post"  autocomplete="off">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username">
                    <span class="errorText" id="errorUsername"></span>

                    <label for="email">Email</label>
                    <input type="text" id="email" name="email">
                    <span class="errorText" id="errorEmail"></span>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <span class="errorText" id="errorPassword"></span>
                    
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword">
                    <span class="errorText" id="errorConfirmPassword"></span>

                    <input type="submit" name="submit" value="Submit">
                </form>
            </div>
        </section>
    </div>
    <div class="iconSuksesWrapper" id="iconSignUpSukses">
        <i class="fa-solid fa-circle-check checkIcon"></i>
    </div>
    <script src="../asset/js/signUp.js"></script>
</body>
</html>