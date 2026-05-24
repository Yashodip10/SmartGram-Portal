<?php
/**
 * View Certificate Display Page
 * Detects certificate type from token_no and displays corresponding certificate
 */

require_once '../includes/session.php';
require_once '../database/db.php';

// Check if user is logged in
if (!isset($_SESSION['logged'])) {
    header('location: ../user/login.php');
    exit;
}

// Get token from URL
$token_no = isset($_GET['token']) ? trim($_GET['token']) : '';

if (empty($token_no)) {
    echo "<div style='text-align: center; padding: 40px; color: #d32f2f; font-family: Poppins, sans-serif;'>";
    echo "<h2>Error: No certificate token provided</h2>";
    echo "<p><a href='javascript:history.back()' style='color: #1976d2; text-decoration: none;'>Go Back</a></p>";
    echo "</div>";
    exit;
}

// Function to detect certificate type from token_no
function detectCertificateType($token_no)
{
    $token_lower = strtolower($token_no);
    
    if (strpos($token_lower, 'noc') === 0) {
        return ['type' => 'noc', 'table' => 'noc_certificates'];
    }
    if (strpos($token_lower, 'birth') === 0) {
        return ['type' => 'birth', 'table' => 'birth_certificates'];
    }
    if (strpos($token_lower, 'death') === 0) {
        return ['type' => 'death', 'table' => 'death_certificates'];
    }
    if (strpos($token_lower, 'marriage') === 0) {
        return ['type' => 'marriage', 'table' => 'marriage_certificates'];
    }
    if (strpos($token_lower, 'residential') === 0) {
        return ['type' => 'residential', 'table' => 'residential_certificates'];
    }
    if (strpos($token_lower, 'senior') === 0) {
        return ['type' => 'senior_citizen', 'table' => 'senior_citizen_certificates'];
    }
    
    return null;
}

// Detect certificate type
$cert_info = detectCertificateType($token_no);
$logo = "../certificate/assets/logo.jpeg";
$ashok = "../certificate/assets/ashok.jpeg";
$stamp = "../certificate/assets/stamp.jpg";
$sign = "../certificate/assets/sign.jpg";
$qr = "../certificate/assets/qr.jpeg";

if (!$cert_info) {
    echo "<div style='text-align: center; padding: 40px; color: #d32f2f; font-family: Poppins, sans-serif;'>";
    echo "<h2>Error: Unknown certificate type</h2>";
    echo "<p>Token format not recognized</p>";
    echo "<p><a href='javascript:history.back()' style='color: #1976d2; text-decoration: none;'>Go Back</a></p>";
    echo "</div>";
    exit;
}

$table = $cert_info['table'];
$type = $cert_info['type'];
$user_id = $_SESSION['username'];

// Fetch certificate from appropriate table
$sql = "SELECT * FROM " . $table . " WHERE token_no = '" . mysqli_real_escape_string($conn, $token_no) . "' AND user_id = '" . mysqli_real_escape_string($conn, $user_id) . "'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "<div style='text-align: center; padding: 40px; color: #d32f2f; font-family: Poppins, sans-serif;'>";
    echo "<h2>Error: Certificate not found</h2>";
    echo "<p>The certificate you are looking for does not exist or you don't have access to it.</p>";
    echo "<p><a href='javascript:history.back()' style='color: #1976d2; text-decoration: none;'>Go Back</a></p>";
    echo "</div>";
    exit;
}

$cert = mysqli_fetch_assoc($result);

// Check if certificate is approved
// 🔥 CORRECT APPROVAL CHECK FROM document_requests

$statusQuery = "SELECT status FROM document_requests WHERE token_no = '" . mysqli_real_escape_string($conn, $token_no) . "'";
$statusResult = mysqli_query($conn, $statusQuery);
$statusRow = mysqli_fetch_assoc($statusResult);

$status = strtolower(trim($statusRow['status'] ?? ''));

// DEBUG (optional - remove later)
// echo "<pre>Status from DB: $status</pre>";

if ($status !== 'approved') {
    echo "<div style='text-align: center; padding: 40px; color: #f57c00; font-family: Poppins, sans-serif;'>";
    echo "<h2>Certificate Not Yet Approved</h2>";
    echo "<p>Status: <strong>" . htmlspecialchars($status) . "</strong></p>";
    echo "<p>Please wait for admin approval before downloading.</p>";
    echo "<p><a href='javascript:history.back()' style='color: #1976d2;'>Go Back</a></p>";
    echo "</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($type); ?> Certificate - <?php echo htmlspecialchars($token_no); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .certificate-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border: 3px solid #0F172A;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .certificate-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0F172A;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header-left, .header-right {
            flex: 1;
            text-align: center;
        }
        
        .header-center {
            flex: 2;
            text-align: center;
        }
        
        .certificate-header h1 {
            color: #0F172A;
            font-size: 28px;
            margin: 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .certificate-header p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .certificate-content {
            line-height: 1.8;
        }
        
        .content-section {
            margin: 25px 0;
            padding: 15px;
            background: #f9fafb;
            border-left: 4px solid #6366F1;
            border-radius: 4px;
        }
        
        .content-section h3 {
            color: #0F172A;
            font-size: 16px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .cert-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .cert-row.full {
            grid-template-columns: 1fr;
        }
        
        .cert-field {
            display: flex;
            flex-direction: column;
        }
        
        .cert-field label {
            color: #0F172A;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .cert-field value {
            color: #374151;
            font-size: 15px;
            padding: 8px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            background: #D1FAE5;
            color: #065F46;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            margin: 15px 0;
        }
        
        .certificate-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }
        
        .footer-left, .footer-center, .footer-right {
            flex: 1;
            text-align: center;
        }
        
        .certificate-disclaimer {
            margin-top: 20px;
        }
        
        .action-buttons {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
        }
        
        .btn-print:hover {
            background: linear-gradient(135deg, #3730A3, #4F46E5);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3);
        }
        
        .btn-back {
            background: #6B7280;
            color: white;
        }
        
        .btn-back:hover {
            background: #4B5563;
            transform: translateY(-2px);
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .action-buttons {
                display: none;
            }
            
            .certificate-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
        
        @media (max-width: 768px) {
            .certificate-container {
                padding: 20px;
            }
            
            .certificate-header, .certificate-footer {
                flex-direction: column;
            }
            
            .header-left, .header-center, .header-right, .footer-left, .footer-center, .footer-right {
                margin-bottom: 10px;
            }
            
            .certificate-header h1 {
                font-size: 22px;
            }
            
            .cert-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="certificate-header">
            <div class="header-left">
                <img src="../certificate/assets/logo.jpeg" alt="Government Logo" style="width: 80px; height: auto;">
            </div>
            <div class="header-center">
                <img src="../certificate/assets/ashok.jpeg" alt="Ashok Emblem" style="width: 60px; height: auto; margin-bottom: 10px;">
                <h2 style="margin: 5px 0; font-size: 18px; color: #0F172A;">Government of Maharashtra</h2>
                <h1><?php echo ucfirst($type); ?> Certificate</h1>
                <p>Token No: <strong><?php echo htmlspecialchars($token_no); ?></strong></p>
                <span class="status-badge"><?php echo strtoupper($cert['status']); ?></span>
            </div>
            <div class="header-right">
                <img src="../certificate/assets/logo.jpeg" alt="Government Logo" style="width: 80px; height: auto;">
            </div>
        </div>
        
        <div class="certificate-content">
            <?php
            // Display based on certificate type
            switch ($type) {
                case 'birth':
                    displayBirthCertificate($cert);
                    break;
                case 'death':
                    displayDeathCertificate($cert);
                    break;
                case 'marriage':
                    displayMarriageCertificate($cert);
                    break;
                case 'noc':
                    displayNocCertificate($cert);
                    break;
                case 'residential':
                    displayResidentialCertificate($cert);
                    break;
                case 'senior_citizen':
                    displaySeniorCitizenCertificate($cert);
                    break;
            }
            ?>
        </div>
        
        <div class="certificate-footer">
            <div class="footer-left">
                <img src="../certificate/assets/qr.jpeg" alt="QR Code" style="width: 80px; height: auto;">
            </div>
            <div class="footer-center">
                <img src="../certificate/assets/stamp.jpg" alt="Official Stamp" style="width: 100px; height: auto;">
            </div>
            <div class="footer-right">
                <img src="../certificate/assets/sign.jpg" alt="Signature" style="width: 120px; height: auto; margin-bottom: 5px;">
                <p style="margin: 0; font-size: 12px; text-align: center;">Authorized Signatory</p>
            </div>
        </div>
        
        <div class="certificate-disclaimer">
            <p style="text-align: center; font-size: 12px; color: #666; margin: 20px 0;">This is a system-generated certificate for academic use only.</p>
        </div>
        
        <div class="action-buttons">
            <button onclick="window.print()" class="btn btn-print">📄 Print Certificate</button>
            <a href="javascript:history.back()" class="btn btn-back">← Go Back</a>
        </div>
    </div>
    
    <script>
        // Auto-focus print dialog when page loads
        window.addEventListener('load', function() {
            // Uncomment to auto-print: window.print();
        });
    </script>
</body>
</html>

<?php

function displayBirthCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Child Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Child Name</label>
                <value><?php echo htmlspecialchars($cert['name_of_child'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Gender</label>
                <value><?php echo htmlspecialchars($cert['sex'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Date of Birth</label>
                <value><?php echo htmlspecialchars($cert['date_of_birth'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Place of Birth</label>
                <value><?php echo htmlspecialchars($cert['place_of_birth'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Parent Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Father Name</label>
                <value><?php echo htmlspecialchars($cert['name_of_father'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Mother Name</label>
                <value><?php echo htmlspecialchars($cert['name_of_mother'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Father Aadhaar No</label>
                <value><?php echo htmlspecialchars($cert['father_aadhar_no'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Mother Aadhaar No</label>
                <value><?php echo htmlspecialchars($cert['mother_aadhar_no'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Address Information</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Permanent Address</label>
                <value><?php echo htmlspecialchars($cert['permanent_address'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village</label>
                <value><?php echo htmlspecialchars($cert['village_of_birth'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Taluka</label>
                <value><?php echo htmlspecialchars($cert['birth_tal'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['birth_dist'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Pin Code</label>
                <value><?php echo htmlspecialchars($cert['pin_code'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Mobile No</label>
                <value><?php echo htmlspecialchars($cert['mobile_no'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    <?php
}

function displayDeathCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Deceased Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Name</label>
                <value><?php echo htmlspecialchars($cert['name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Gender</label>
                <value><?php echo htmlspecialchars($cert['gender'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Age</label>
                <value><?php echo htmlspecialchars($cert['age'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Date of Death</label>
                <value><?php echo htmlspecialchars($cert['date_of_death'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Father/Husband Name</label>
                <value><?php echo htmlspecialchars($cert['father_or_husband_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Place of Death</label>
                <value><?php echo htmlspecialchars($cert['place_of_death'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Address Information</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Address at Time of Death</label>
                <value><?php echo htmlspecialchars($cert['address_at_death'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Permanent Address</label>
                <value><?php echo htmlspecialchars($cert['permanent_address'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Registration Details</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Registration No</label>
                <value><?php echo htmlspecialchars($cert['registration_no'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Registration Date</label>
                <value><?php echo htmlspecialchars($cert['registration_date'] ?? ''); ?></value>
            </div>
        </div>
        <?php if (!empty($cert['remarks'])): ?>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Remarks</label>
                <value><?php echo htmlspecialchars($cert['remarks'] ?? ''); ?></value>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php
}

function displayMarriageCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Groom Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Groom Name</label>
                <value><?php echo htmlspecialchars($cert['husband_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Father Name</label>
                <value><?php echo htmlspecialchars($cert['husband_father_name'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village</label>
                <value><?php echo htmlspecialchars($cert['husband_village'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Taluka</label>
                <value><?php echo htmlspecialchars($cert['husband_tal'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['husband_dist'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Bride Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Bride Name</label>
                <value><?php echo htmlspecialchars($cert['wife_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Father Name</label>
                <value><?php echo htmlspecialchars($cert['wife_father_name'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village</label>
                <value><?php echo htmlspecialchars($cert['wife_village'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Taluka</label>
                <value><?php echo htmlspecialchars($cert['wife_tal'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['wife_dist'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Marriage Details</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Date of Marriage</label>
                <value><?php echo htmlspecialchars($cert['solemnized_date'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Place</label>
                <value><?php echo htmlspecialchars($cert['place'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    <?php
}

function displayNocCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Applicant Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Full Name</label>
                <value><?php echo htmlspecialchars($cert['full_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Father/Husband Name</label>
                <value><?php echo htmlspecialchars($cert['father_husband_name'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Date of Birth</label>
                <value><?php echo htmlspecialchars($cert['date_of_birth'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Gender</label>
                <value><?php echo htmlspecialchars($cert['gender'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Address Information</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Full Address</label>
                <value><?php echo htmlspecialchars($cert['full_address'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village</label>
                <value><?php echo htmlspecialchars($cert['village'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['district'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>State</label>
                <value><?php echo htmlspecialchars($cert['state'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Pin Code</label>
                <value><?php echo htmlspecialchars($cert['pin_code'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Certificate Purpose</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Purpose</label>
                <value><?php echo htmlspecialchars($cert['purpose'] ?? ''); ?></value>
            </div>
        </div>
        <?php if (!empty($cert['purpose_details'])): ?>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Purpose Details</label>
                <value><?php echo htmlspecialchars($cert['purpose_details'] ?? ''); ?></value>
            </div>
        </div>
        <?php endif; ?>
        <div class="cert-row">
            <div class="cert-field">
                <label>Identity Proof Type</label>
                <value><?php echo htmlspecialchars($cert['identity_proof_type'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    <?php
}

function displayResidentialCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Applicant Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Full Name</label>
                <value><?php echo htmlspecialchars($cert['full_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Aadhaar Number</label>
                <value><?php echo htmlspecialchars($cert['aadhaar_number'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Grampanchayat Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Grampanchayat Office</label>
                <value><?php echo htmlspecialchars($cert['grampanchayat_office'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Residency Status</label>
                <value><?php echo htmlspecialchars($cert['residency_status'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Residential Address</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Full Address</label>
                <value><?php echo htmlspecialchars($cert['full_address'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village</label>
                <value><?php echo htmlspecialchars($cert['village'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Taluka</label>
                <value><?php echo htmlspecialchars($cert['taluka'] ?? $cert['residence_taluka'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['district'] ?? $cert['residence_district'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Pin Code</label>
                <value><?php echo htmlspecialchars($cert['pin_code'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Proof Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Proof Document Type</label>
                <value><?php echo htmlspecialchars($cert['proof_document_type'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    <?php
}

function displaySeniorCitizenCertificate($cert) {
    ?>
    <div class="content-section">
        <h3>Senior Citizen Information</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Full Name</label>
                <value><?php echo htmlspecialchars($cert['full_name'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Date of Birth</label>
                <value><?php echo htmlspecialchars($cert['date_of_birth'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Age</label>
                <value><?php echo htmlspecialchars($cert['age'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Gender</label>
                <value><?php echo htmlspecialchars($cert['gender'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Father/Husband Name</label>
                <value><?php echo htmlspecialchars($cert['father_or_husband_name'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Address Information</h3>
        <div class="cert-row full">
            <div class="cert-field">
                <label>Residential Address</label>
                <value><?php echo htmlspecialchars($cert['full_address'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Village/Town/City</label>
                <value><?php echo htmlspecialchars($cert['village_town_city'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Taluka</label>
                <value><?php echo htmlspecialchars($cert['taluka'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>District</label>
                <value><?php echo htmlspecialchars($cert['district'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Pin Code</label>
                <value><?php echo htmlspecialchars($cert['pin_code'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    
    <div class="content-section">
        <h3>Identity & Age Proof</h3>
        <div class="cert-row">
            <div class="cert-field">
                <label>Identity Proof Type</label>
                <value><?php echo htmlspecialchars($cert['identity_proof_type'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>ID Document Number</label>
                <value><?php echo htmlspecialchars($cert['id_document_no'] ?? ''); ?></value>
            </div>
        </div>
        <div class="cert-row">
            <div class="cert-field">
                <label>Age Proof Type</label>
                <value><?php echo htmlspecialchars($cert['age_proof_type'] ?? ''); ?></value>
            </div>
            <div class="cert-field">
                <label>Age Document Number</label>
                <value><?php echo htmlspecialchars($cert['age_document_no'] ?? ''); ?></value>
            </div>
        </div>
    </div>
    <?php
}

?>
