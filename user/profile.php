<?php
require "../config.php";
require_once '../includes/session.php';
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: login.php");
    exit();
}
require "../database/db.php";

$username = $_SESSION['username'];
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    // Validate and sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');

    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters";
    }
    
    if (empty($mobile)) {
        $errors[] = "Mobile number is required";
    } elseif (!preg_match('/^\d{10}$/', $mobile)) {
        $errors[] = "Mobile must be a valid 10-digit number";
    }
    
    if (!empty($errors)) {
        $error_message = implode("<br>", $errors);
    } else {
        // Update database - Update only name and mobile (address column may not exist)
        $update_sql = "UPDATE user SET name = ?, mobile = ? WHERE username = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        
        if ($update_stmt) {
            mysqli_stmt_bind_param($update_stmt, "sss", $name, $mobile, $username);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $_SESSION['name'] = $name;
                $success_message = "Profile updated successfully!";
            } else {
                $error_message = "Failed to update profile: " . mysqli_error($conn);
            }
            
            mysqli_stmt_close($update_stmt);
        } else {
            $error_message = "Database error: " . mysqli_error($conn);
        }
    }
}

// Fetch user data
$sql = "SELECT name, email, mobile FROM user WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);

if (!mysqli_stmt_execute($stmt)) {
    die("Query failed: " . mysqli_error($conn));
}

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    die("User not found");
}

// Sanitize for display
$name = htmlspecialchars($user['name']);
$email = htmlspecialchars($user['email']);
$mobile = htmlspecialchars($user['mobile']);
$address = htmlspecialchars($user['address'] ?? '');
$masked_aadhaar = 'Not provided';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SmartGram Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #F8FAFC;
            color: #1E293B;
        }

        /* Navbar styles copied from nav.php */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center !important;
            min-height: 70px;
            position: sticky;
            top: 0;
            padding: 0 30px;
            background-color: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(10px);
            width: 100%;
            z-index: 999;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
            border-bottom: 1px solid rgba(226, 232, 240, 0.12);
        }

        .navbar .logo h1 {
            color: #ffffff;
            font-weight: 700;
            font-size: 24px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            text-shadow: none;
        }

        .nav-links ul {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links ul li a {
            text-decoration: none;
            color: #f5f7fa;
            padding: 10px 14px;
            font-weight: 550;
            font-size: 16px;
            position: relative;
            transition: color 0.25s ease;
        }

        .nav-links ul li a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: #6366F1;
            transition: width 0.25s ease;
        }

        .nav-links ul li a:hover {
            color: #ffffff;
        }

        .nav-links ul li a:hover::after,
        .nav-links ul li a.active::after {
            width: 100%;
        }

        .nav-links ul li a.active {
            color: #ffffff;
            font-weight: 700;
        }

        .profile-container {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .profile-container:hover {
            background-color: rgba(99, 102, 241, 0.1);
        }

        .profile-container .user-icon {
            font-size: 22px;
            color: #f5f7fa;
        }

        .profile-container .username {
            font-size: 16px;
            color: #f5f7fa;
            font-weight: 550;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 85px;
            right: 30px;
            background-color: rgba(15, 23, 42, 0.95);
            border-radius: 12px;
            box-shadow: 0px 12px 24px rgba(15, 23, 42, 0.18);
            min-width: 190px;
            z-index: 1000;
            padding: 8px 0;
            overflow-y: hidden;
        }

        .dropdown-menu .profile-links {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: rgb(255, 255, 255) !important;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .dropdown-menu .profile-links:hover {
            color: #6366F1 !important;
            background-color: rgba(99, 102, 241, 0.08);
            text-shadow: none;
        }

        .dropdown-menu .profile-links i {
            margin-right: 8px;
            width: 16px;
        }

        .show {
            display: block;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0 15px;
            }
            .nav-links ul {
                flex-wrap: wrap;
            }
            .profile-container .username {
                display: none;
            }
            .dropdown-menu {
                right: 15px;
            }
        }

        .navbar {
            position: fixed !important;
            top: 0 !important;
            left: 0;
            width: 100%;
            z-index: 9999;
            background: #1e293b;
        }

        body {
            padding-top: 70px !important;
        }

        /* Profile page styles */
        .profile-container-main {
            display: flex;
            min-height: calc(100vh - 70px);
            background-color: #F8FAFC;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1E293B, #334155);
            color: white;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h3 {
            margin-bottom: 30px;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: #CBD5E1;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #6366F1;
            color: white;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            border: 1px solid #E2E8F0;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header h2 {
            color: #1E293B;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .profile-header p {
            color: #64748B;
            font-size: 16px;
        }

        .profile-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-group {
            margin-bottom: 20px;
        }

        .detail-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .detail-group .value {
            font-size: 16px;
            color: #1E293B;
            padding: 10px 15px;
            background-color: #F8FAFC;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }

        .detail-group input {
            width: 100%;
            font-size: 16px;
            color: #1E293B;
            padding: 12px 15px;
            background-color: #FFFFFF;
            border-radius: 8px;
            border: 2px solid #E2E8F0;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .detail-group input:focus {
            outline: none;
            border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .detail-group input:disabled {
            background-color: #F8FAFC;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background-color: #D1FAE5;
            color: #065F46;
            border: 1px solid #6EE7B7;
        }

        .alert-error {
            background-color: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FCA5A5;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(135deg, #3730A3, #4F46E5);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background-color: #E2E8F0;
            color: #1E293B;
        }

        .btn-secondary:hover:not(:disabled) {
            background-color: #CBD5E1;
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .hidden {
            display: none;
        }

        .edit-btn {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
            text-align: center;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, #3730A3, #4F46E5);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        @media (max-width: 768px) {
            .profile-container-main {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 20px;
            }
            .main-content {
                padding: 20px;
            }
            .profile-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><h1>SmartGram Portal</h1></div>
        <div class="nav-links">
            <ul>
                <li><a href="<?php echo BASE_URL; ?>index.php#main"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>index.php#about"> <i class="fa-solid fa-circle-info"></i> About</a></li>
                <li><a href="<?php echo BASE_URL; ?>notice/notice.php"> <i class="fa-solid fa-bullhorn"></i> Notice</a></li>
                <li><a href="<?php echo BASE_URL; ?>services/services.php?key=Services"><i class="fa-solid fa-desktop"></i> Services</a></li>
                <li><a href="<?php echo BASE_URL; ?>citizen-corner/citizen-corner.php"><i class="fa-solid fa-users"></i> Citizen Corner</a></li>
                <li>
                    <div class='profile-container' onclick='toggleDropdown()'>
                        <i class='fas fa-user-circle user-icon'></i>
                        <span class='username'><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                        <div class='dropdown-menu' id='dropdownMenu'>
                            <a href='<?php echo BASE_URL; ?>user/profile.php' class='profile-links'><i class='fa-solid fa-user'></i> Profile</a>
                            <a href='<?php echo BASE_URL; ?>user/change_password.php' class='profile-links'><i class='fa-solid fa-key'></i> Change Password</a>
                            <a href='<?php echo BASE_URL; ?>user/logout.php' class='profile-links'><i class='fa-solid fa-sign-out-alt'></i> Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="profile-container-main">
        <div class="sidebar">
            <h3>User Dashboard</h3>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>user/profile.php" class="active"><i class="fa-solid fa-user"></i> Profile Overview</a></li>
                <li><a href="<?php echo BASE_URL; ?>user/dashboard.php"><i class="fa-solid fa-list"></i> My Requests</a></li>
                <li><a href="<?php echo BASE_URL; ?>user/change_password.php"><i class="fa-solid fa-key"></i> Change Password</a></li>
                <li><a href="<?php echo BASE_URL; ?>user/logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="profile-card">
                <div class="profile-header">
                    <h2 id="headerName"><?php echo $name; ?></h2>
                    <p>User Profile Information</p>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fa-solid fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form id="profileForm" method="POST">
                    <div class="profile-details">
                        <div class="detail-group">
                            <label>Full Name</label>
                            <div class="value" id="nameDisplay"><?php echo $name; ?></div>
                            <input type="text" id="nameInput" name="name" value="<?php echo $name; ?>" disabled class="hidden">
                        </div>
                        <div class="detail-group">
                            <label>Email Address</label>
                            <div class="value"><?php echo $email; ?></div>
                        </div>
                        <div class="detail-group">
                            <label>Mobile Number</label>
                            <div class="value" id="mobileDisplay"><?php echo $mobile; ?></div>
                            <input type="tel" id="mobileInput" name="mobile" value="<?php echo $mobile; ?>" disabled class="hidden" pattern="\d{10}">
                        </div>
                        <div class="detail-group">
                            <label>Aadhaar Number</label>
                            <div class="value"><?php echo $masked_aadhaar; ?></div>
                        </div>
                        <div class="detail-group" style="grid-column: span 2;">
                            <label>Address</label>
                            <div class="value" id="addressDisplay"><?php echo $address ?: 'Not provided'; ?></div>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" id="editBtn" class="btn btn-primary" onclick="enableEdit()">
                            <i class="fa-solid fa-edit"></i> Edit Profile
                        </button>
                        <button type="submit" id="saveBtn" name="save_profile" class="btn btn-primary hidden" onclick="return validateForm()">
                            <i class="fa-solid fa-save"></i> Save Changes
                        </button>
                        <button type="button" id="cancelBtn" class="btn btn-secondary hidden" onclick="cancelEdit()">
                            <i class="fa-solid fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("show");
        }

        function enableEdit() {
            document.getElementById('nameInput').disabled = false;
            document.getElementById('mobileInput').disabled = false;

            document.getElementById('nameDisplay').classList.add('hidden');
            document.getElementById('mobileDisplay').classList.add('hidden');

            document.getElementById('nameInput').classList.remove('hidden');
            document.getElementById('mobileInput').classList.remove('hidden');

            document.getElementById('editBtn').classList.add('hidden');
            document.getElementById('saveBtn').classList.remove('hidden');
            document.getElementById('cancelBtn').classList.remove('hidden');

            document.getElementById('nameInput').focus();
        }

        function cancelEdit() {
            // Reset form
            document.getElementById('profileForm').reset();

            document.getElementById('nameInput').disabled = true;
            document.getElementById('mobileInput').disabled = true;

            document.getElementById('nameDisplay').classList.remove('hidden');
            document.getElementById('mobileDisplay').classList.remove('hidden');

            document.getElementById('nameInput').classList.add('hidden');
            document.getElementById('mobileInput').classList.add('hidden');

            document.getElementById('editBtn').classList.remove('hidden');
            document.getElementById('saveBtn').classList.add('hidden');
            document.getElementById('cancelBtn').classList.add('hidden');
        }

        function validateForm() {
            const name = document.getElementById('nameInput').value.trim();
            const mobile = document.getElementById('mobileInput').value.trim();

            if (!name) {
                alert('Name is required');
                return false;
            }

            if (name.length < 3) {
                alert('Name must be at least 3 characters');
                return false;
            }

            if (!mobile) {
                alert('Mobile number is required');
                return false;
            }

            if (!/^\d{10}$/.test(mobile)) {
                alert('Mobile must be a valid 10-digit number');
                return false;
            }

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.nav-links ul li a');
            const currentPath = window.location.pathname;
            const currentHash = window.location.hash;

            links.forEach(link => {
                const url = new URL(link.href, window.location.origin);
                const isSamePage = url.pathname === currentPath;

                if (isSamePage) {
                    if (url.hash && url.hash === currentHash) {
                        link.classList.add('active');
                    } else if (!url.hash && !currentHash) {
                        link.classList.add('active');
                    } else if (!url.hash && currentPath.endsWith('/profile.php')) {
                        link.classList.add('active');
                    }
                }
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.animation = 'slideDown 0.3s ease reverse';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>