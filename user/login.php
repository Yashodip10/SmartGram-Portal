<?php
require_once '../includes/session.php';
unset($_SESSION['otp']);
require "../database/db.php";
$failed=false;
$reject=false;
$pending=false;

if(isset($_POST['login'])){
$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM `user` WHERE (username='$username' OR email='$username' OR mobile='$username')";
$result=mysqli_Query($conn , $sql);

$row=mysqli_fetch_assoc($result);

if($row){
    if(password_verify($password,$row['password'])){
    if($row['approval']=='approved'){
   $_SESSION['logged']=true;
$_SESSION['user_id']=$row['username'];
$_SESSION['username']=$row['username'];
$_SESSION['name']=$row['name'];
$_SESSION['profile_image_path']=$row['image_path'];
header("Location: ../index.php");
exit;
}

elseif($row['approval']=='rejected'){
    
unset($_POST['username']);
    unset($_POST['password']);

    $reject=true;
}
elseif($row['approval']=='pending'){
    unset($_POST['username']);
    unset($_POST['password']);
    $pending=true;
}
    }
else{
    $failed=true;
    $_SESSION['logged'] ='0';
}
}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
    <!-- <link rel="stylesheet" href="../css/login.css"> -->

    <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #F9FAFB 0%, #EEF2FF 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #E5E7EB;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
}

.login-header {
    text-align: center;
    margin-bottom: 32px;
}

.login-header .icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.login-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 8px;
}

.login-header p {
    color: #6B7280;
    font-size: 14px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.form-group input[type="text"],
.form-group input[type="password"] {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.2s ease;
    background-color: #F9FAFB;
}

.form-group input[type="text"]:focus,
.form-group input[type="password"]:focus {
    outline: none;
    border-color: #4F46E5;
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
    background-color: white;
}

.password-container {
    position: relative;
}

.password-container input {
    padding-right: 50px;
}

.show-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9CA3AF;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: color 0.2s ease;
}

.show-btn:hover {
    color: #4F46E5;
}

.checkbox-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    font-size: 14px;
    color: #374151;
    cursor: pointer;
}

.checkbox-group input[type="checkbox"] {
    margin-right: 8px;
    accent-color: #4F46E5;
}

.forgot-link {
    color: #4F46E5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s ease;
}

.forgot-link:hover {
    color: #3730A3;
}

.login-btn {
    width: 100%;
    background: linear-gradient(135deg, #4F46E5, #6366F1);
    color: white;
    border: none;
    padding: 14px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 24px;
}

.login-btn:hover {
    background: linear-gradient(135deg, #3730A3, #4F46E5);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.register-link {
    text-align: center;
    font-size: 14px;
    color: #6B7280;
}

.register-link a {
    color: #4F46E5;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease;
}

.register-link a:hover {
    color: #3730A3;
}

.msg-box {
    margin-bottom: 20px;
}

.msg {
    background: #FEE2E2;
    color: #DC2626;
    padding: 12px;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #FECACA;
}

@media (max-width: 480px) {
    .login-container {
        margin: 20px;
        padding: 32px 24px;
    }

    .login-header h1 {
        font-size: 24px;
    }
}

    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <span class="icon">🏛️</span>
            <h1>SmartGram Portal</h1>
            <p>Sign in to access your account</p>
        </div>

        <form action="login.php" method="POST">
            <div class="msg-box">
                <?php
                if($failed){
                    echo'<p class="msg">Wrong Username or Password</p>';
                    unset($_POST['username']);
                    unset($_POST['password']);
                }

                if($reject){
                    echo '<p class="msg">Your account has been blocked</p>';
                    unset($_POST['username']);
                    unset($_POST['password']);
                }
                if($pending){
                    echo '<p class="msg">Your account is under approval</p>';
                    unset($_POST['username']);
                    unset($_POST['password']);
                }
                ?>
            </div>

            <div class="form-group">
                <label for="username">Email or Username</label>
                <input type="text" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" name="password" id="password" required>
                    <button type="button" class="show-btn" onclick="togglePassword('password')">Show</button>
                </div>
            </div>

            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
                <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" name="login" class="login-btn">Sign In</button>

            <div class="register-link">
                Don't have an account? <a href="./register.php">Register here</a>
            </div>
        </form>
    </div>
    <script>  
    function togglePassword(fieldId) {
        let field = document.getElementById(fieldId);
        field.type = field.type === "password" ? "text" : "password";
    }
    </script>
</body>
</html>