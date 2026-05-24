<?php
require_once '../includes/session.php';
include '../database/db.php';
if (!isset($_SESSION['logged'])) {
    header('location:login.php');
    exit();
}

    if(isset($_POST['new_password'])){
        $username=$_SESSION['username'];
        $current_password=$_POST['current_password'];
        $new_password=$_POST['new_password'];
        $confirm_password=$_POST['confirm_password'];
        
        $sql="SELECT * FROM `user` WHERE username='$username'";
        $result=mysqli_query($conn,$sql);
        $row=mysqli_fetch_assoc($result);
        if($row){
            if(!password_verify($current_password,$row['password'])){
                echo "<script>alert('Current Password does not match')</script>";
            }
            elseif(password_verify($new_password,$row['password'])){
                echo "<script>alert('New password cannot be the same as the current password!')</script>";
            }
            else{
                $new_password=password_hash($new_password,PASSWORD_DEFAULT);
                $sql="UPDATE `user`   SET password = '$new_password' WHERE username='$username'";
        $result=mysqli_query($conn,$sql);
        if($result){
            echo "<script>alert('Password updated successfully')</script>";
            echo "<script>window.location.href='../index.php';</script>";
        }
        else{
            echo "not";
        }
            }
        }
        else{
            echo "not2";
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

.change-password-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #E5E7EB;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
}

.change-password-header {
    text-align: center;
    margin-bottom: 32px;
}

.change-password-header .icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.change-password-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 8px;
}

.change-password-header p {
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

.form-group input[type="password"] {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.2s ease;
    background-color: #F9FAFB;
}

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

.error-message {
    color: #DC2626;
    font-size: 14px;
    display: none;
    margin-top: -10px;
    margin-bottom: 20px;
}

.change-password-btn {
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

.change-password-btn:hover {
    background: linear-gradient(135deg, #3730A3, #4F46E5);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.change-password-btn:disabled {
    background: #9CA3AF;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.back-link {
    text-align: center;
    font-size: 14px;
    color: #6B7280;
}

.back-link a {
    color: #4F46E5;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease;
}

.back-link a:hover {
    color: #3730A3;
}

@media (max-width: 480px) {
    .change-password-container {
        margin: 20px;
        padding: 32px 24px;
    }

    .change-password-header h1 {
        font-size: 24px;
    }
}

    </style>
</head>
<body>
    <div class="change-password-container">
        <div class="change-password-header">
            <span class="icon">🔒</span>
            <h1>Change Password</h1>
            <p>Update your account password securely</p>
        </div>

        <form id="passwordForm" action="change_password.php" method="POST">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <div class="password-container">
                    <input type="password" placeholder="Enter your current password" id="current_password" name="current_password" required>
                    <button type="button" class="show-btn" onclick="togglePassword('current_password')">Show</button>
                </div>
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <div class="password-container">
                    <input type="password" placeholder="Enter your new password" id="new_password" name="new_password" required>
                    <button type="button" class="show-btn" onclick="togglePassword('new_password')">Show</button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <div class="password-container">
                    <input type="password" placeholder="Confirm your new password" id="confirm_password" name="confirm_password" required onkeyup="validatePassword()">
                    <button type="button" class="show-btn" onclick="togglePassword('confirm_password')">Show</button>
                </div>
                <span class="error-message" id="passwordError">Passwords do not match!</span>
            </div>

            <button type="submit" class="change-password-btn" id="submitBtn" disabled>Update Password</button>
        </form>

        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    </div>

<script>
    function togglePassword(fieldId) {
        let field = document.getElementById(fieldId);
        field.type = field.type === "password" ? "text" : "password";
    }

    function validatePassword() {
        let newPassword = document.getElementById("new_password").value;
        let confirmPassword = document.getElementById("confirm_password").value;
        let errorMessage = document.getElementById("passwordError");
        let submitBtn = document.getElementById("submitBtn");

        if (newPassword === confirmPassword && newPassword !== "") {
            errorMessage.style.display = "none";
            submitBtn.disabled = false;
        } else {
            errorMessage.style.display = "block";
            submitBtn.disabled = true;
        }
    }
</script>

</body>
</html>
