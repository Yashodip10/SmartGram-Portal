<?php
require_once '../includes/session.php';
require "../database/db.php"; // Database connection
require '../vendor/autoload.php'; // Load PHPMailer

$otpverified = true;
$msg = "";
if (isset($_POST['forgot'])) {
    unset($_SESSION['otp']);
    $credintials =$_SESSION['credentials']= $_POST['credintials'];
    $sql = "SELECT email FROM `user` WHERE username='$credintials' OR email='$credintials' OR mobile='$credintials'";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $email = $row['email'];

        if (!isset($_SESSION['otp']) || isset($_POST['resend'])) {
            $_SESSION['otp']=$otp = rand(1000, 9999);



            $transport = (new Swift_SmtpTransport('smtp.gmail.com', 465, 'ssl'))
                ->setUsername('patil0005555@gmail.com')
                ->setPassword('ftql bskt tjff pgwa');
            
            $mailer = new Swift_Mailer($transport);
            
            $message = (new Swift_Message('Your OTP'))
                ->setFrom(['patil0005555@gmail.com' => 'SmartGram Portal'])
                ->setTo([$email])
                ->setBody('Your OTP is: '.$otp);
            
            $result = $mailer->send($message);
            if (!$result) {
                echo "<script>alert('Failed to send email.');</script>";
            }
            
        }
    } else {
        $msg = "No account found with these credentials!";
       
    }

}

if(isset($_POST['submit'])){
    $new_password=password_hash($_POST['new_password'],PASSWORD_DEFAULT);
    if($_POST['otp']==$_SESSION['otp']){
        $credentials=$_SESSION['credentials'];
        $otpverified=true;
        $sql="UPDATE `user`   SET password = '$new_password' WHERE email='$credentials'";
        $result=mysqli_query($conn,$sql);
        if($result){
        unset($_SESSION['otp']);
        echo "<script>alert('Password updated successfully')</script>";
        echo "<script>window.location.href='login.php';</script>";
    }
}else{
    $otpverified=false;
}
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #F9FAFB;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.reset-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #E5E7EB;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
}

.reset-header {
    text-align: center;
    margin-bottom: 32px;
}

.reset-header .icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.reset-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 8px;
}

.reset-header p {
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
.form-group input[type="number"],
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
.form-group input[type="number"]:focus,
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

.btn {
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
    margin-bottom: 16px;
}

.btn:hover {
    background: #3730A3;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

#resend {
    background: none;
    border: none;
    color: #4F46E5;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    text-decoration: underline;
    margin-bottom: 24px;
}

#resend:hover {
    color: #3730A3;
}

.error-message {
    background: #FEE2E2;
    color: #DC2626;
    padding: 12px;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #FECACA;
    margin-bottom: 20px;
}

#msg {
    background: #FEE2E2;
    color: #DC2626;
    padding: 12px;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #FECACA;
    margin-bottom: 20px;
}

.back-link {
    text-align: center;
    margin-top: 24px;
}

.back-link a {
    color: #4F46E5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s ease;
}

.back-link a:hover {
    color: #3730A3;
}

@media (max-width: 480px) {
    .reset-container {
        margin: 20px;
        padding: 32px 24px;
    }

    .reset-header h1 {
        font-size: 24px;
    }
}

    </style>
</head>
<body>

    <div class="reset-container">
        <div class="reset-header">
            <span class="icon">🔐</span>
            <h1>Reset Password</h1>
            <p>Enter your email to receive an OTP</p>
        </div>

        <?php if (!isset($_POST['forgot']) && !isset($_POST['submit'])) { ?>
            <form action="" method="post">
                <div class="form-group">
                    <label for="credintials">Email / Username</label>
                    <input type="text" name="credintials" id="credintials" required>
                </div>
                <button type="submit" name="forgot" class="btn">Send OTP</button>
            </form>
        <?php } ?>

        <?php if(isset($_POST['forgot']) || isset($_POST['otp'])) { ?>
            <form id="passwordForm" action="" method="POST">
                <?php if(isset($_POST['submit']) && $otpverified==false){
                    echo '<p id="msg">Invalid OTP</p>';
                } ?>

                <div class="form-group">
                    <label for="otp">Enter OTP</label>
                    <input type="number" name="otp" id="otp" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <div class="password-container">
                        <input type="password" name="new_password" id="new_password" required>
                        <button type="button" onclick="togglePassword('new_password')" class="show-btn">Show</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <div class="password-container">
                        <input type="password" name="confirm_password" id="confirm_password" required onkeyup="validatePassword()">
                        <button type="button" onclick="togglePassword('confirm_password')" class="show-btn">Show</button>
                    </div>
                </div>

                <div class="error-message" id="passwordError">Passwords do not match!</div>

                <button type="submit" name="submit" class="btn">Reset Password</button>
            </form>

            <form action="" method="post">
                <button type="submit" name="resend" id="resend">Resend OTP</button>
            </form>
        <?php } ?>

        <div class="back-link">
            <a href="login.php">← Back to Login</a>
        </div>
    </div>

<script>
    function togglePassword(fieldId) {
        let field = document.getElementById(fieldId);
        field.type = (field.type === "password") ? "text" : "password";
    }

    function validatePassword() {
        let newPassword = document.getElementById("new_password").value;
        let confirmPassword = document.getElementById("confirm_password").value;
        let errorMessage = document.getElementById("passwordError");

        if (newPassword === confirmPassword && newPassword !=="") {
            errorMessage.style.display = "none";
        } else {
            errorMessage.style.display = "block";
        }
    }
</script>

</body>
</html>
