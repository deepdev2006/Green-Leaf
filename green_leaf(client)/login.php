<?php
include 'conn.php';

if (isset($_POST["submit"])) {
		$uname=$_POST['username'];
		$pwd=$_POST['password'];
                
        $sql="select * from signin where username='$uname' && password='$pwd'";
        $result=mysqli_query($conn, $sql);

        if($result->num_rows==1){
            echo "<script>
			alert('login');
			window.location.href='http://localhost/project/Template1%20-%20Copy/';
			</script>";
        }
	}
    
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

        <img src="./images/logo1.jpg" alt="Plant Shop Logo" class="logo">

        <h2>Plant Shop Login</h2>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required />
            <input type="password" name="password" placeholder="Enter Password" required />
            <input type="submit" class="button" value="submit" name="submit">
        </form>

        <p style="margin-top:15px;">
            Don't have an account? 
            <a href="signup.php" style="color:#2e7d32; font-weight:bold;">Sign up</a>
        </p>
    </div>
</body>
</html>
