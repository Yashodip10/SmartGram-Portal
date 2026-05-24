<?php
require_once '../includes/session.php';
require "../database/db.php";

$uploadError = '';
$exist = false;
$row = [];

if (isset($_POST["register"])) {
    $_SESSION['form-data'] = $_POST;
    $name = $_SESSION['name'] = trim($_POST['name']);
    $email = $_SESSION['email'] = trim($_POST['email']);
    $mobile = $_SESSION['mobile'] = trim($_POST['mobile']);
    $password = $_SESSION['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Auto-generate username from email
    $username = $_SESSION['username'] = explode('@', $email)[0] . rand(100, 999);
    $_SESSION['document_type'] = 'Aadhaar / ID Proof';
    $_SESSION['image_path'] = 'assets/profileimg.jpeg';
    $_SESSION['document_path'] = '';

    // Handle document upload for verification
    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['document']['tmp_name'];
        $fileName = basename($_FILES['document']['name']);
        $fileSize = $_FILES['document']['size'];
        $fileMime = mime_content_type($fileTmp);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

        if (!in_array($fileMime, $allowedMimeTypes) || !in_array($fileExtension, $allowedExtensions)) {
            $uploadError = 'Invalid document format. Please upload JPG, PNG, or PDF files only.';
        } elseif ($fileSize > 5 * 1024 * 1024) {
            $uploadError = 'Document is too large. Maximum allowed size is 5 MB.';
        } else {
            $uploadDir = __DIR__ . '/../uploads/documents/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $safeBaseName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($fileName, PATHINFO_FILENAME));
            $targetFileName = $safeBaseName . '_' . time() . '.' . $fileExtension;
            $targetPath = $uploadDir . $targetFileName;
            
            if (move_uploaded_file($fileTmp, $targetPath)) {
                // Store relative URL path instead of absolute filesystem path
                $_SESSION['document_path'] = '/smartgram-portal/uploads/documents/' . $targetFileName;
            } else {
                $uploadError = 'Unable to save uploaded document. Please try again.';
            }
        }
    } else {
        $uploadError = 'Please upload an Aadhaar / ID proof document to continue.';
    }

    if (empty($uploadError)) {
        $sql = "SELECT * FROM `user` WHERE email='$email' OR mobile='$mobile'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $exist = true;
        } else {
            header("location:otpverification.php");
            exit();
        }
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>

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

.register-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #E5E7EB;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
}

.register-header {
    text-align: center;
    margin-bottom: 32px;
}

.register-header .icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.register-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 8px;
}

.register-header p {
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
.form-group input[type="email"],
.form-group input[type="tel"],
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
.form-group input[type="email"]:focus,
.form-group input[type="tel"]:focus,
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

.password-strength {
    font-size: 12px;
    color: #6B7280;
    margin-top: 4px;
}

.register-btn {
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

.register-btn:hover {
    background: linear-gradient(135deg, #3730A3, #4F46E5);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.register-btn:disabled {
    background: #9CA3AF;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.login-link {
    text-align: center;
    font-size: 14px;
    color: #6B7280;
}

.login-link a {
    color: #4F46E5;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease;
}

.login-link a:hover {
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

@media (max-width: 480px) {
    .register-container {
        margin: 20px;
        padding: 32px 24px;
    }

    .register-header h1 {
        font-size: 24px;
    }
}

    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <span class="icon">📝</span>
            <h1>Create Account</h1>
            <p>Join the SmartGram Portal</p>
        </div>

        <form action="register.php" method="post" enctype="multipart/form-data" id="registerForm">
            <?php
            if (isset($_POST['register'])) {
                if (!empty($uploadError)) {
                    echo '<p class="error-message">' . htmlspecialchars($uploadError, ENT_QUOTES, 'UTF-8') . '</p>';
                } elseif ($exist) {
                    if ($row['email'] == $email) {
                        echo '<p class="error-message">Email is already registered</p>';
                    } elseif ($row['mobile'] == $mobile) {
                        echo '<p class="error-message">Mobile number is already registered</p>';
                    }
                }
            }
            ?>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" required
                       value="<?php if(isset($_POST['register'])){echo $_SESSION['name'];}?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" required
                       value="<?php if(isset($_POST['register'])){echo $_SESSION['email'];}?>">
            </div>

            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="tel" name="mobile" id="mobile" required maxlength="10"
                       value="<?php if(isset($_POST['register'])){echo $_SESSION['mobile'];}?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" name="password" id="password" required minlength="6">
                    <button type="button" class="show-btn" onclick="togglePassword('password')">Show</button>
                </div>
                <div class="password-strength" id="passwordStrength">Minimum 6 characters required</div>
            </div>

            <div class="form-group">
                <label for="cmpass">Confirm Password</label>
                <div class="password-container">
                    <input type="password" name="cmpass" id="confirmPassword" required>
                    <button type="button" class="show-btn" onclick="togglePassword('confirmPassword')">Show</button>
                </div>
                <div class="error-message" id="passwordError" style="display: none;">Passwords do not match!</div>
            </div>

            <div class="form-group">
                <label for="document">Aadhaar / ID Proof</label>
                <input type="file" name="document" id="document" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>

            <button type="submit" name="register" class="register-btn" id="registerBtn">
                Create Account
            </button>

            <div class="login-link">
                Already have an account? <a href="login.php">Sign in here</a>
            </div>
        </form>
    </div>
   
</body>
<script>
function togglePassword(fieldId) {
    let field = document.getElementById(fieldId);
    field.type = field.type === "password" ? "text" : "password";
}

function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validateMobile(mobile) {
    const mobileRegex = /^\d{10}$/;
    return mobileRegex.test(mobile);
}

function checkPasswordStrength(password) {
    const strengthElement = document.getElementById('passwordStrength');
    if (password.length < 6) {
        strengthElement.textContent = 'Password must be at least 6 characters';
        strengthElement.style.color = '#DC2626';
        return false;
    } else if (password.length < 8) {
        strengthElement.textContent = 'Password strength: Weak';
        strengthElement.style.color = '#D97706';
        return true;
    } else {
        strengthElement.textContent = 'Password strength: Strong';
        strengthElement.style.color = '#059669';
        return true;
    }
}

function validatePassword() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const errorElement = document.getElementById('passwordError');

    if (password !== confirmPassword) {
        errorElement.style.display = 'block';
        return false;
    } else {
        errorElement.style.display = 'none';
        return true;
    }
}

function validateForm() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const mobile = document.getElementById('mobile').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const documentInput = document.getElementById('document');
    const registerBtn = document.getElementById('registerBtn');

    let isValid = true;

    // Name validation
    if (name.length < 2) {
        isValid = false;
    }

    // Email validation
    if (!validateEmail(email)) {
        isValid = false;
    }

    // Mobile validation
    if (!validateMobile(mobile)) {
        isValid = false;
    }

    // Password validation
    if (!checkPasswordStrength(password)) {
        isValid = false;
    }

    // Confirm password validation
    if (!validatePassword()) {
        isValid = false;
    }

    // Document file validation
    if (!documentInput || documentInput.files.length === 0) {
        isValid = false;
    }
    return isValid;
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const textInputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="password"]');
    const fileInput = document.getElementById('document');
    const registerBtn = document.getElementById('registerBtn');

    // Add event listeners for text/email/phone/password fields
    textInputs.forEach(input => {
        input.addEventListener('input', validateForm);
        input.addEventListener('blur', validateForm);
    });

    // Add explicit event listener for file input
    if (fileInput) {
        fileInput.addEventListener('change', validateForm);
    }

    // Initial validation
registerBtn.disabled = false;
form.addEventListener('submit', function(e) {

    if (!validateForm()) {
        e.preventDefault();
        alert("Please fill all fields correctly");
    }

});
});
</script>
</html>


