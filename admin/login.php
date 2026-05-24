<?php
require_once '../includes/session.php';
unset($_SESSION['otp']);
require "../database/db.php";
$failed=false;
if(isset($_POST['admin'])){
$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM `admin` WHERE username='$username' && password='$password';";
$result=mysqli_Query($conn , $sql);
$row=mysqli_fetch_array($result);

if($row){
    $_SESSION['admin']=$username;
    $_SESSION['admin_id']=$row['id'];
    header("Location:admin.php?key=Dashboard");

}

else{
    $failed=true;
    $_SESSION['admin'] ='0';
}}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartGram Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Poppins', sans-serif;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .main-container {
            width: 100%;
            height: auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 100%;
            max-width: 360px;
            padding: 0;
        }

        .login-container form {
            background: #1e293b;
            border-radius: 10px;
            padding: 48px 32px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.24);
            border: 1px solid rgba(100, 116, 139, 0.2);
        }

        .form-head {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 8px 0;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .form-subtitle {
            font-size: 14px;
            color: #cbd5e1;
            text-align: center;
            margin: 0 0 32px 0;
            font-weight: 400;
        }

        .msg-box {
            margin-bottom: 24px;
            min-height: 24px;
        }

        .msg {
            margin: 0;
            padding: 0;
            color: #ef4444;
            font-size: 13px;
            font-weight: 500;
            text-align: center;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 16px;
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
            background-color: #1e293b;
        }

        input::placeholder {
            color: #64748b;
        }

        .password-container {
            position: relative;
            margin-bottom: 16px;
        }

        .password-container input {
            margin-bottom: 0;
            padding-right: 44px;
        }

        #show-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            font-weight: 600;
            font-size: 12px;
            user-select: none;
            transition: color 0.2s ease;
        }

        #show-btn:hover {
            color: #94a3b8;
        }

        .admin-security-msg {
            font-size: 12px;
            color: gray;
            text-align: center;
            margin-bottom: 24px;
            font-weight: 500;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px 16px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 0;
            text-transform: capitalize;
            letter-spacing: 0.25px;
        }

        input[type="submit"]:hover {
            background-color: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.16);
        }

        input[type="submit"]:active {
            background-color: #1e40af;
            transform: translateY(1px);
        }

        .security-notice {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(100, 116, 139, 0.2);
            font-size: 12px;
            color: #64748b;
            text-align: center;
            letter-spacing: 0.3px;
        }

        .security-notice::before {
            content: '🔒 ';
            margin-right: 4px;
        }

        @media (max-width: 480px) {
            .login-container form {
                padding: 40px 24px;
            }

            .form-head {
                font-size: 24px;
            }

            .form-subtitle {
                font-size: 13px;
                margin-bottom: 24px;
            }

            input[type="text"],
            input[type="password"] {
                padding: 11px 14px;
                font-size: 16px;
                margin-bottom: 14px;
            }

            input[type="submit"] {
                padding: 11px 14px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="login-container">
            <form action="login.php" method="POST">
                <h1 class="form-head">SmartGram Admin Panel</h1>
                <p class="form-subtitle">Secure access for authorized personnel</p>
                
                <div class="msg-box">
                    <?php 
                    if($failed){
                        echo '<p class="msg">Wrong username or password</p>';
                    }
                    ?>
                </div>

                <input type="text" placeholder="Username or Email" name="username" id="username" required>
                
                <div class="password-container">
                    <input type="password" placeholder="Password" name="password" id="password" required>
                    <span id="show-btn" onclick="togglePassword('password')">Show</span>
                </div>

                <div class="admin-security-msg">🔒 Admin access is restricted</div>

                <input type="submit" name="admin" id="log-in" value="Log In">

                <div class="security-notice">Authorized personnel only</div>
            </form>
        </div>
    </div>
    
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const button = document.getElementById('show-btn');
            if (field.type === "password") {
                field.type = "text";
                button.textContent = "Hide";
            } else {
                field.type = "password";
                button.textContent = "Show";
            }
        }
    </script>
</body>
</html>