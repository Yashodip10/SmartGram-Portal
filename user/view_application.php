<?php
require_once '../includes/session.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

require '../database/db.php';

$applicationId = trim($_GET['id'] ?? $_GET['token_no'] ?? '');
if ($applicationId === '') {
    header('Location: dashboard.php');
    exit;
}

$userEmail = $_SESSION['email'];

// Fetch application with user verification
$stmt = mysqli_prepare($conn, "SELECT * FROM document_requests WHERE token_no = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $applicationId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$application = mysqli_fetch_assoc($result);

if (!$application) {
    header('Location: dashboard.php');
    exit;
}

// Verify user owns this application
$userStmt = mysqli_prepare($conn, "SELECT email FROM user WHERE sr = ? LIMIT 1");
mysqli_stmt_bind_param($userStmt, 'i', $application['user_id']);
mysqli_stmt_execute($userStmt);
$userResult = mysqli_stmt_get_result($userStmt);
$applicationUser = mysqli_fetch_assoc($userResult);

if (!$applicationUser || $applicationUser['email'] !== $userEmail) {
    header('Location: dashboard.php');
    exit;
}

function formatDocumentUrl($path) {
    if (!$path) {
        return '';
    }
    $url = str_replace('\\', '/', $path);
    
    // If it's already a full URL, return as is
    if (preg_match('#^https?://#', $url)) {
        return $url;
    }
    
    // If it's an absolute path starting with drive letter, convert to relative URL
    $url = preg_replace('#^[A-Za-z]:/xampp/htdocs(/SmartGram-Portal)?#i', '', $url);
    
    // Ensure it starts with /
    if (strpos($url, '/') !== 0) {
        $url = '/' . $url;
    }
    
    // Build full URL
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
    return $baseUrl . $url;
}

$status = strtolower($application['status'] ?? 'pending');
$statusLabel = htmlspecialchars(ucfirst($application['status'] ?? 'Pending'));
$serviceName = htmlspecialchars($application['service_name'] ?? 'Service Request');
$tokenNo = htmlspecialchars($application['token_no']);
$requestedDate = htmlspecialchars($application['requested_date'] ?? 'N/A');
$statusColor = 'warning';
$statusIcon = 'clock';

if ($status === 'approved') {
    $statusColor = 'success';
    $statusIcon = 'check-circle';
} elseif ($status === 'rejected') {
    $statusColor = 'danger';
    $statusIcon = 'times-circle';
}

// Fetch service-specific details based on service name
$serviceDetails = [];
$serviceName_lower = strtolower($application['service_name'] ?? '');
$serviceTable = null;

if (strpos($serviceName_lower, 'birth') !== false) {
    $serviceTable = 'birth_certificates';
    $detailFields = [
        'name_of_child' => 'Child Name',
        'sex' => 'Gender',
        'date_of_birth' => 'Date of Birth',
        'name_of_father' => 'Father Name',
        'name_of_mother' => 'Mother Name',
        'place_of_birth' => 'Place of Birth',
        'permanent_address' => 'Address',
        'mobile_no' => 'Mobile Number',
    ];
} elseif (strpos($serviceName_lower, 'death') !== false) {
    $serviceTable = 'death_certificates';
    $detailFields = [
        'name' => 'Name',
        'gender' => 'Gender',
        'age' => 'Age',
        'date_of_death' => 'Date of Death',
        'place_of_death' => 'Place of Death',
        'permanent_address' => 'Address',
    ];
} elseif (strpos($serviceName_lower, 'marriage') !== false) {
    $serviceTable = 'marriage_certificates';
    $detailFields = [
        'husband_name' => 'Husband Name',
        'wife_name' => 'Wife Name',
        'solemnized_date' => 'Marriage Date',
        'place' => 'Place',
    ];
} elseif (strpos($serviceName_lower, 'residential') !== false) {
    $serviceTable = 'residential_certificates';
    $detailFields = [
        'full_name' => 'Full Name',
        'aadhaar_number' => 'Aadhaar Number',
        'village' => 'Village',
        'full_address' => 'Address',
    ];
} elseif (strpos($serviceName_lower, 'no objection') !== false) {
    $serviceTable = 'noc_certificates';
    $detailFields = [
        'full_name' => 'Full Name',
        'village' => 'Village',
        'taluka' => 'Taluka',
    ];
} elseif (strpos($serviceName_lower, 'senior') !== false) {
    $serviceTable = 'senior_citizen_certificates';
    $detailFields = [
        'full_name' => 'Full Name',
        'age' => 'Age',
        'date_of_birth' => 'Date of Birth',
        'place' => 'Place',
    ];
}

if ($serviceTable) {
    $query = "SELECT * FROM {$serviceTable} WHERE token_no = ? LIMIT 1";
    $stmt2 = mysqli_prepare($conn, $query);
    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, 's', $applicationId);
        mysqli_stmt_execute($stmt2);
        $result2 = mysqli_stmt_get_result($stmt2);
        $serviceRow = mysqli_fetch_assoc($result2) ?: [];
        
        foreach ($detailFields as $field => $label) {
            if (isset($serviceRow[$field]) && !empty($serviceRow[$field])) {
                $serviceDetails[$label] = htmlspecialchars($serviceRow[$field]);
            }
        }
    }
}

$certificateUrl = '';
if ($status === 'approved' && !empty($application['pdf_file_path'])) {
    $certificateUrl = formatDocumentUrl($application['pdf_file_path']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - SmartGram Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #F3F4F6; color: #111827; min-height: 100vh; padding: 24px 0; }
        .container { max-width: 900px; margin: 0 auto; padding: 0 24px; }
        .page-header { margin-bottom: 32px; text-align: center; }
        .page-header h1 { font-size: 28px; margin-bottom: 8px; }
        .page-header p { color: #6B7280; font-size: 15px; }
        .back-button { display: inline-block; margin-bottom: 24px; padding: 8px 16px; color: #4F46E5; text-decoration: none; font-size: 14px; border-radius: 6px; }
        .back-button:hover { background: #EEF2FF; }
        .card { background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); margin-bottom: 24px; overflow: hidden; }
        .card-header { background: #F8FAFC; border-bottom: 1px solid #E5E7EB; padding: 20px 24px; }
        .card-header h2 { font-size: 18px; margin: 0; }
        .card-body { padding: 24px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .summary-item { }
        .summary-label { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; margin-bottom: 6px; font-weight: 600; }
        .summary-value { font-size: 16px; font-weight: 600; color: #111827; }
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; margin-top: 4px; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-approved { background: #DCFCE7; color: #166534; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        .details-section { margin-bottom: 28px; }
        .details-section h3 { font-size: 16px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #E5E7EB; color: #1F2937; font-weight: 600; }
        .details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
        .detail-item { }
        .detail-label { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; margin-bottom: 4px; font-weight: 600; }
        .detail-value { font-size: 15px; color: #374151; }
        .action-buttons { display: flex; gap: 12px; margin-top: 24px; }
        .btn { display: inline-block; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s ease; }
        .btn-primary { background: #4F46E5; color: white; }
        .btn-primary:hover { background: #4338CA; }
        .btn-secondary { background: #E5E7EB; color: #374151; }
        .btn-secondary:hover { background: #D1D5DB; }
        .disabled { opacity: 0.5; cursor: not-allowed; }
        .info-box { background: #DBEAFE; border: 1px solid #93C5FD; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #1E40AF; font-size: 14px; }
        @media (max-width: 640px) {
            .page-header h1 { font-size: 22px; }
            .summary-grid, .details-grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-button"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

        <div class="page-header">
            <h1><?php echo $serviceName; ?></h1>
            <p>Application Status & Details</p>
        </div>

        <!-- Application Summary Card -->
        <div class="card">
            <div class="card-body">
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">Application ID</span>
                        <div class="summary-value"><?php echo $tokenNo; ?></div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Service Type</span>
                        <div class="summary-value"><?php echo $serviceName; ?></div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Submitted Date</span>
                        <div class="summary-value"><?php echo $requestedDate; ?></div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Status</span>
                        <div class="summary-value">
                            <span class="status-badge status-<?php echo $status; ?>">
                                <i class="fas fa-<?php echo $statusIcon; ?>"></i> <?php echo $statusLabel; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Info -->
        <?php if ($status === 'pending'): ?>
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Your application is currently under review by the concerned department. You will be notified once the decision is made.
        </div>
        <?php elseif ($status === 'rejected'): ?>
        <div class="info-box" style="background: #FEE2E2; color: #991B1B; border-color: #FECACA;">
            <i class="fas fa-exclamation-circle"></i> Your application has been rejected. Please contact the department for more information or submit a new request.
        </div>
        <?php endif; ?>

        <!-- Personal Details -->
        <?php if (!empty($serviceDetails)): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-user"></i> Personal Details</h2>
            </div>
            <div class="card-body">
                <div class="details-grid">
                    <?php foreach ($serviceDetails as $label => $value): ?>
                    <div class="detail-item">
                        <span class="detail-label"><?php echo htmlspecialchars($label); ?></span>
                        <div class="detail-value"><?php echo $value; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Certificate Download (only if approved) -->
        <?php if ($status === 'approved' && $certificateUrl): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-file-pdf"></i> Certificate</h2>
            </div>
            <div class="card-body">
                <p style="margin-bottom: 16px; color: #4B5563;">Your certificate has been generated and is ready for download.</p>
                <div class="action-buttons">
                    <a href="<?php echo htmlspecialchars($certificateUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-primary">
                        <i class="fas fa-download"></i> Download Certificate
                    </a>
                    <a href="<?php echo htmlspecialchars($certificateUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-secondary">
                        <i class="fas fa-eye"></i> View Certificate
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Additional Information -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-file-alt"></i> Application Information</h2>
            </div>
            <div class="card-body">
                <p style="color: #4B5563; line-height: 1.6;">
                    <strong>Declaration:</strong> I certify that the information provided for this <?php echo strtolower($serviceName); ?> request is complete and accurate to the best of my knowledge. This application was submitted on <?php echo $requestedDate; ?>.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
