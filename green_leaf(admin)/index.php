<?php
session_start();
include "conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Plant Shop Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('bg1.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: #ffffff;
            padding: 40px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            border-top: 6px solid #2e7d32;
            text-align: center;
        }
        .logo {
            width: 80px;
        }
        h2 {
            color: #2e7d32;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #a5d6a7;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2e7d32;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background: #1b5e20;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">

        <img src="logo1.jpg" alt="Plant Shop Logo" class="logo">

        <h2>Plant Shop Login</h2>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php 
        if(isset($_POST['btnlogin'])){
            $username = $_POST["username"];
            $password = $_POST["password"];

            $sql = "select * from admin where username='$username' and password='$password' ";
            $result = mysqli_query($conn,$sql) or die(mysqli_error($conn));

            if(mysqli_num_rows($result)==0) {
                echo "username and password is not correct";
            }
            else {
                $_SESSION["islogin"]="yes";
                $_SESSION["uname"]=$username;

                echo "<script>window.location='dashboard.php';</script>";
            }
        }
        ?>

        <form action="" method="POST">
            <input type="text" name="username" placeholder="Enter Username" required />
            <input type="password" name="password" placeholder="Enter Password" required />
            <button type="submit" name="btnlogin">Login</button>
        </form>
    </div>
</body>
</html>
