<?php
require_once '../includes/session.php';
include '../database/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['token_no'])) {
    header("Location: dashboard.php");
    exit();
}

$token_no = $_GET['token_no'];
$user_id = $_SESSION['username'];

// Fetch application data
$sql = "SELECT * FROM birth_certificates WHERE token_no = '$token_no' AND user_id = '$user_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Application not found or access denied.'); window.location.href='dashboard.php';</script>";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Status badge color
$status = $row['status'];
$status_class = '';
$status_text = ucfirst($status);

if ($status == 'pending') {
    $status_class = 'status-pending';
} elseif ($status == 'approved') {
    $status_class = 'status-approved';
} elseif ($status == 'rejected') {
    $status_class = 'status-rejected';
}

// Format date
$requested_date = date('d-m-Y', strtotime($row['requested_date']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth Certificate Application - <?php echo $token_no; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #f5f5f5;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: "SMARTGRAM PORTAL";
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72px;
            color: rgba(0, 0, 0, 0.05);
            z-index: -1;
            white-space: nowrap;
        }

        .application-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .header-logo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .logo-left, .logo-right {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-title {
            margin: 10px 0;
        }

        .header-title h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header-title p {
            font-size: 16px;
            opacity: 0.9;
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fbbf24;
            color: #92400e;
        }

        .status-approved {
            background: #10b981;
            color: white;
        }

        .status-rejected {
            background: #ef4444;
            color: white;
        }

        .divider {
            height: 3px;
            background: #1e3a8a;
            margin: 0;
        }

        .application-title {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .application-title h2 {
            color: #1e293b;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .application-title p {
            color: #64748b;
            font-size: 14px;
        }

        .content {
            padding: 30px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3b82f6;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #3b82f6;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th,
        .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table th {
            background: #f8fafc;
            font-weight: bold;
            color: #374151;
            width: 35%;
            font-size: 14px;
        }

        .data-table td {
            color: #1f2937;
            font-size: 15px;
        }

        .data-table tr:hover {
            background: #f8fafc;
        }

        .documents-section {
            margin-top: 30px;
        }

        .document-item {
            margin-bottom: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .document-title {
            font-weight: bold;
            color: #374151;
            margin-bottom: 5px;
        }

        .document-name {
            color: #6b7280;
            font-style: italic;
        }

        .footer {
            background: #f8fafc;
            padding: 20px 30px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
        }

        .declaration {
            font-size: 14px;
            color: #374151;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .signature-box {
            width: 200px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #374151;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 12px;
            color: #6b7280;
        }

        .action-buttons {
            background: #f8fafc;
            padding: 20px 30px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-outline {
            background: white;
            border: 2px solid #3b82f6;
            color: #3b82f6;
        }

        .btn-outline:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            body::before {
                display: none;
            }

            .action-buttons {
                display: none;
            }

            .application-container {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }

        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }

            .signature-section {
                flex-direction: column;
                gap: 20px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .data-table th,
            .data-table td {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="application-container">
        <!-- Header -->
        <div class="header">
            <div class="header-logo">
                <div class="logo-left">
                    <i class="fas fa-landmark fa-2x"></i>
                </div>
                <div class="status-badge <?php echo $status_class; ?>">
                    <?php echo $status_text; ?>
                </div>
                <div class="logo-right">
                    <i class="fas fa-file-alt fa-2x"></i>
                </div>
            </div>
            <div class="header-title">
                <h1>Government of Maharashtra</h1>
                <p>SmartGram Portal</p>
            </div>
            <div style="font-size: 12px; opacity: 0.8;">
                Application ID: <?php echo $token_no; ?>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Application Title -->
        <div class="application-title">
            <h2><i class="fas fa-baby"></i> BIRTH CERTIFICATE APPLICATION FORM</h2>
            <p>Application submitted on: <?php echo $requested_date; ?></p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Applicant Details Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-user"></i> Applicant Details
                </div>
                <table class="data-table">
                    <tr>
                        <th>Applicant Name</th>
                        <td><?php echo htmlspecialchars($row['name_of_child']); ?></td>
                    </tr>
                    <tr>
                        <th>Mobile Number</th>
                        <td><?php echo htmlspecialchars($row['mobile_no']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?></td>
                    </tr>
                </table>
            </div>

            <!-- Child Details Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-baby"></i> Child Details
                </div>
                <table class="data-table">
                    <tr>
                        <th>Name of Child</th>
                        <td><?php echo htmlspecialchars($row['name_of_child']); ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo htmlspecialchars($row['date_of_birth']); ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo htmlspecialchars($row['sex']); ?></td>
                    </tr>
                </table>
            </div>

            <!-- Place of Birth Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-map-marker-alt"></i> Place of Birth
                </div>
                <table class="data-table">
                    <tr>
                        <th>Hospital/Home Name</th>
                        <td><?php echo htmlspecialchars($row['place_of_birth']); ?></td>
                    </tr>
                    <tr>
                        <th>Village/City</th>
                        <td><?php echo htmlspecialchars($row['village_of_birth']); ?></td>
                    </tr>
                    <tr>
                        <th>Taluka</th>
                        <td><?php echo htmlspecialchars($row['birth_tal']); ?></td>
                    </tr>
                    <tr>
                        <th>District</th>
                        <td><?php echo htmlspecialchars($row['birth_dist']); ?></td>
                    </tr>
                    <tr>
                        <th>State</th>
                        <td>Maharashtra</td>
                    </tr>
                </table>
            </div>

            <!-- Parent Details Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-users"></i> Parent Details
                </div>
                <table class="data-table">
                    <tr>
                        <th>Father Name</th>
                        <td><?php echo htmlspecialchars($row['name_of_father']); ?></td>
                    </tr>
                    <tr>
                        <th>Father Aadhaar</th>
                        <td><?php echo htmlspecialchars($row['father_aadhar_no']); ?></td>
                    </tr>
                    <tr>
                        <th>Mother Name</th>
                        <td><?php echo htmlspecialchars($row['name_of_mother']); ?></td>
                    </tr>
                    <tr>
                        <th>Mother Aadhaar</th>
                        <td><?php echo htmlspecialchars($row['mother_aadhar_no']); ?></td>
                    </tr>
                </table>
            </div>

            <!-- Address Details Section -->
            <div class="section">
                <div class="section-title">
                    <i class="fas fa-home"></i> Address Details
                </div>
                <table class="data-table">
                    <tr>
                        <th>Full Address</th>
                        <td><?php echo htmlspecialchars($row['permanent_address']); ?></td>
                    </tr>
                    <tr>
                        <th>Pincode</th>
                        <td><?php echo htmlspecialchars($row['pin_code']); ?></td>
                    </tr>
                </table>
            </div>

            <!-- Uploaded Documents Section -->
            <div class="section documents-section">
                <div class="section-title">
                    <i class="fas fa-file-upload"></i> Uploaded Documents
                </div>
                <div class="document-item">
                    <div class="document-title">Father's Aadhaar Card</div>
                    <div class="document-name">Document uploaded successfully</div>
                </div>
                <div class="document-item">
                    <div class="document-title">Mother's Aadhaar Card</div>
                    <div class="document-name">Document uploaded successfully</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="declaration">
                <strong>Declaration:</strong> This is a system-generated application form. All information provided is true and correct to the best of my knowledge.
            </div>
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line">Applicant Signature</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">Date: <?php echo $requested_date; ?></div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="javascript:window.print()" class="btn btn-outline">
                <i class="fas fa-print"></i> Print Application
            </a>
            <a href="<?php echo str_replace('C:/xampp/htdocs', 'http://localhost', $row['application_form']); ?>" class="btn btn-primary" target="_blank">
                <i class="fas fa-download"></i> Download PDF
            </a>
            <a href="dashboard.php" class="btn btn-success">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Print functionality
        function printApplication() {
            window.print();
        }
    </script>
</body>
</html>