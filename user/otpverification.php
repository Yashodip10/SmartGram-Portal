<?php
require_once '../includes/session.php';
require "../database/db.php"; // Database connection file

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php'; // Load PHPMailer

$otpverified = true;
$email = $_SESSION['email'] ?? '';
// Generate OTP if not set or user requests resend
if (!isset($_SESSION['otp']) || isset($_POST['resend'])) {
    
unset($_SESSION['otp']);
    $otp= $_SESSION['otp'] = rand(1000, 9999);
     $_SESSION['otp_expiry'] = time() + 300; // OTP expires in 5 minutes



     $transport = (new Swift_SmtpTransport('smtp.gmail.com', 465, 'ssl'))
         ->setUsername('patil0005555@gmail.com')
         ->setPassword('ftql bskt tjff pgwa');
     
     $mailer = new Swift_Mailer($transport);
     
     $message = (new Swift_Message('Digi-Gram OTP'))
         ->setFrom(['patil0005555@gmail.com' => 'SmartGram Portal'])
         ->setTo([$email])
        ->setBody(
"Hello ".ucwords($_SESSION['name']).",\n\n".
"Welcome to SmartGram Portal.\n\n".

"Your One-Time Password (OTP) for account verification is:\n\n".

"OTP: ".$otp."\n\n".

"This OTP is valid for 5 minutes.\n\n".

"Please do not share this OTP with anyone for security reasons.\n\n".

"If you did not request this verification, please ignore this email.\n\n".

"Regards,\n".
"SmartGram Portal Team"
);
     
     $result = $mailer->send($message);
     if (!$result) {
         echo "Failed to send email.";
     } 
     
 }


// Handle OTP Submission
if (isset($_POST['otp-submit-btn'])) {
    if ($_POST['otp'] == $_SESSION['otp']) {
        // Convert absolute paths to web URLs if needed
        $documentPath = $_SESSION['document_path'];
        if (strpos($documentPath, '/') === 0 || strpos($documentPath, 'http') === 0) {
            // Already a web path
        } else {
            // Convert absolute filesystem path to web URL
            $documentPath = str_replace('\\', '/', $documentPath);
            $documentPath = preg_replace('#^[A-Za-z]:/xampp/htdocs(/SmartGram-Portal)?#i', '/smartgram-portal', $documentPath);
            if (strpos($documentPath, '/smartgram-portal') !== 0) {
                $documentPath = '/smartgram-portal' . (strpos($documentPath, '/') === 0 ? $documentPath : '/' . $documentPath);
            }
        }
        
        // Insert user data into database
        $sql = "INSERT INTO `user` (`name`,`username`, `password`, `mobile`, `email`, `image_path`, `document_path`,`document_type`) 
                VALUES ('{$_SESSION['name']}', '{$_SESSION['username']}', '{$_SESSION['password']}', '{$_SESSION['mobile']}', 
                        '{$_SESSION['email']}', '{$_SESSION['image_path']}', '{$documentPath}', '{$_SESSION['document_type']}')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('Your Request is submitted Successfully for Approval')</script>";
            unset($_SESSION['otp']);
            echo "<script>window.location.href='login.php';</script>";
            exit();
        }
    } else {
        $otpverified = false; // OTP verification failed
    }
} 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>otp verification</title>
    <!-- <link rel="stylesheet" href="../css/register.css"> -->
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

.otp-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #E5E7EB;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
}

.otp-header {
    text-align: center;
    margin-bottom: 32px;
}

.otp-header .icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.otp-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 8px;
}

.otp-header p {
    color: #6B7280;
    font-size: 14px;
}

.otp-inputs {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 24px;
}

.otp-input {
    width: 50px;
    height: 50px;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    text-align: center;
    font-size: 24px;
    font-weight: 600;
    color: #1F2937;
    background-color: #F9FAFB;
    transition: all 0.2s ease;
    outline: none;
}

.otp-input:focus {
    border-color: #4F46E5;
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
    background-color: white;
}

.otp-input.filled {
    border-color: #4F46E5;
    background-color: white;
}

.verify-btn {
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

.verify-btn:hover {
    background: linear-gradient(135deg, #3730A3, #4F46E5);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.resend-section {
    text-align: center;
    margin-bottom: 24px;
}

.resend-link {
    color: #4F46E5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s ease;
}

.resend-link:hover {
    color: #3730A3;
}

.resend-link.disabled {
    color: #9CA3AF;
    cursor: not-allowed;
}

.timer {
    display: block;
    font-size: 12px;
    color: #6B7280;
    margin-top: 4px;
}

.back-link {
    text-align: center;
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
    .otp-container {
        margin: 20px;
        padding: 32px 24px;
    }

    .otp-header h1 {
        font-size: 24px;
    }
}

    </style>
</head>

<body>
    <div class="otp-container">
        <div class="otp-header">
            <span class="icon">🔐</span>
            <h1>OTP Verification</h1>
            <p>Enter the 4-digit code sent to your email</p>
        </div>

        <?php if(isset($_POST['otp-submit-btn']) && $otpverified==false){
            echo '<p class="error-message">Invalid OTP. Please try again.</p>';
        } ?>

        <form action="otpverification.php" method="POST" id="otpForm">
            <div class="otp-inputs">
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
            </div>

            <input type="hidden" name="otp" id="otpValue">

            <button type="submit" name="otp-submit-btn" class="verify-btn">Verify OTP</button>
        </form>

        <div class="resend-section">
            <a href="#" class="resend-link" id="resendLink" onclick="resendOTP()">Resend OTP</a>
            <span class="timer" id="timer">Resend in 30s</span>
        </div>

        <div class="back-link">
            <a href="register.php">← Back to Register</a>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpInputs = document.querySelectorAll('.otp-input');
    const otpValue = document.getElementById('otpValue');
    const resendLink = document.getElementById('resendLink');
    const timerElement = document.getElementById('timer');
    let timer = 30;
    let timerInterval;

    // Auto-focus and navigation for OTP inputs
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function(e) {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');

            // Auto-focus next input
            if (this.value && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }

            // Mark as filled
            if (this.value) {
                this.classList.add('filled');
            } else {
                this.classList.remove('filled');
            }

            // Update hidden input value
            updateOTPValue();
        });

        input.addEventListener('keydown', function(e) {
            // Handle backspace
            if (e.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const pasteArray = paste.split('').filter(char => /[0-9]/.test(char));

            pasteArray.forEach((digit, i) => {
                if (index + i < otpInputs.length) {
                    otpInputs[index + i].value = digit;
                    otpInputs[index + i].classList.add('filled');
                }
            });

            // Focus next empty input or last input
            const nextEmpty = Array.from(otpInputs).find(input => !input.value);
            if (nextEmpty) {
                nextEmpty.focus();
            } else {
                otpInputs[otpInputs.length - 1].focus();
            }

            updateOTPValue();
        });
    });

    function updateOTPValue() {
        const otp = Array.from(otpInputs).map(input => input.value).join('');
        otpValue.value = otp;
    }

    // Resend timer
    function startTimer() {
        timer = 30;
        resendLink.classList.add('disabled');
        resendLink.style.pointerEvents = 'none';

        timerInterval = setInterval(() => {
            timerElement.textContent = `Resend in ${timer}s`;
            timer--;

            if (timer < 0) {
                clearInterval(timerInterval);
                timerElement.textContent = '';
                resendLink.classList.remove('disabled');
                resendLink.style.pointerEvents = 'auto';
            }
        }, 1000);
    }

    // Start timer on page load
    startTimer();

    // Resend OTP function
    window.resendOTP = function() {
        document.getElementById('resendForm').submit();
    };

    // Focus first input on load
    otpInputs[0].focus();
});
</script>

<!-- Hidden form for resend functionality -->
<form id="resendForm" action="otpverification.php" method="post" style="display: none;">
    <input type="hidden" name="resend" value="1">
</form>
</body>
</html>