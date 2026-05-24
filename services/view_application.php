<?php
require_once '../includes/session.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: /smartgram-portal/user/login.php');
    exit;
}

require '../database/db.php';

$applicationId = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($applicationId === '') {
    header('Location: services.php?key=Dashboard');
    exit;
}

// Debug output - check PHP error log for troubleshooting
if (isset($_GET['debug'])) {
    error_log("View Application Debug: ID received = '" . $applicationId . "', User = '" . ($_SESSION['username'] ?? 'unknown') . "'");
}

function formatDocumentUrl($path) {
    if (!$path) return '';

    $path = str_replace('\\', '/', $path);

    // remove system path
    $path = str_replace('C:/xampp/htdocs', '', $path);

    // 🔥 FORCE correct project name
    $path = str_replace('/Digi-gram/', '/SmartGram-Portal/', $path);

    return 'http://localhost' . $path;
}

function detectServiceKey($tokenNo, $serviceName) {
    $tokenLower = strtolower($tokenNo);
    $nameLower = strtolower($serviceName);

    if (strpos($tokenLower, 'noc') === 0 || strpos($nameLower, 'no objection') !== false) {
        return 'NoObjection';
    }
    if (strpos($tokenLower, 'birth') === 0 || strpos($nameLower, 'birth') !== false) {
        return 'Birth';
    }
    if (strpos($tokenLower, 'death') === 0 || strpos($nameLower, 'death') !== false) {
        return 'Death';
    }
    if (strpos($tokenLower, 'marriage') === 0 || strpos($nameLower, 'marriage') !== false) {
        return 'Marriage';
    }
    if (strpos($tokenLower, 'residential') === 0 || strpos($nameLower, 'residential') !== false) {
        return 'Residential';
    }
    if (strpos($tokenLower, 'senior') === 0 || strpos($nameLower, 'senior citizen') !== false || strpos($nameLower, 'senior') !== false) {
        return 'SeniorCitizen';
    }
    return 'Unknown';
}

function getServiceTable($serviceKey) {
    switch ($serviceKey) {
        case 'Birth':
            return 'birth_certificates';
        case 'Death':
            return 'death_certificates';
        case 'Marriage':
            return 'marriage_certificates';
        case 'Residential':
            return 'residential_certificates';
        case 'NoObjection':
            return 'noc_certificates';
        case 'SeniorCitizen':
            return 'senior_citizen_certificates';
        default:
            return null;
    }
}

function getReviewSections($serviceKey, $serviceRow) {
    $sections = [];

    switch ($serviceKey) {
        case 'Birth':
            $sections = [
                'Applicant Details' => [
                    'Child Name' => $serviceRow['name_of_child'] ?? '',
                    'Gender' => $serviceRow['sex'] ?? '',
                    'Date of Birth' => $serviceRow['date_of_birth'] ?? '',
                    'Father Name' => $serviceRow['name_of_father'] ?? '',
                    'Mother Name' => $serviceRow['name_of_mother'] ?? '',
                ],
                'Address Details' => [
                    'Place of Birth' => $serviceRow['place_of_birth'] ?? '',
                    'Village of Birth' => $serviceRow['village_of_birth'] ?? '',
                    'Birth Taluka' => $serviceRow['birth_tal'] ?? '',
                    'Birth District' => $serviceRow['birth_dist'] ?? '',
                    'Permanent Address' => $serviceRow['permanent_address'] ?? '',
                    'Pin Code' => $serviceRow['pin_code'] ?? '',
                ],
                'Contact Details' => [
                    'Mobile Number' => $serviceRow['mobile_no'] ?? '',
                ],
            ];
            break;
        case 'Death':
            $sections = [
                'Applicant Details' => [
                    'Name' => $serviceRow['name'] ?? '',
                    'Gender' => $serviceRow['gender'] ?? '',
                    'Age' => $serviceRow['age'] ?? '',
                    'Father / Husband Name' => $serviceRow['father_or_husband_name'] ?? '',
                ],
                'Death Details' => [
                    'Date of Death' => $serviceRow['date_of_death'] ?? '',
                    'Place of Death' => $serviceRow['place_of_death'] ?? '',
                    'Registration No' => $serviceRow['registration_no'] ?? '',
                    'Registration Date' => $serviceRow['registration_date'] ?? '',
                    'Remarks' => $serviceRow['remarks'] ?? '',
                ],
                'Address Details' => [
                    'Address at Death' => $serviceRow['address_at_death'] ?? '',
                    'Permanent Address' => $serviceRow['permanent_address'] ?? '',
                ],
            ];
            break;
        case 'Marriage':
            $sections = [
                'Husband Details' => [
                    'Name' => $serviceRow['husband_name'] ?? '',
                    'Father Name' => $serviceRow['husband_father_name'] ?? '',
                    'Village' => $serviceRow['husband_village'] ?? '',
                    'Taluka' => $serviceRow['husband_tal'] ?? '',
                    'District' => $serviceRow['husband_dist'] ?? '',
                ],
                'Wife Details' => [
                    'Name' => $serviceRow['wife_name'] ?? '',
                    'Father Name' => $serviceRow['wife_father_name'] ?? '',
                    'Village' => $serviceRow['wife_village'] ?? '',
                    'Taluka' => $serviceRow['wife_tal'] ?? '',
                    'District' => $serviceRow['wife_dist'] ?? '',
                ],
                'Marriage Details' => [
                    'Solemnized Date' => $serviceRow['solemnized_date'] ?? '',
                    'Place' => $serviceRow['place'] ?? '',
                ],
            ];
            break;
        case 'Residential':
            $sections = [
                'Applicant Details' => [
                    'Name' => $serviceRow['full_name'] ?? '',
                    'Aadhaar Number' => $serviceRow['aadhaar_number'] ?? '',
                ],
                'Address Details' => [
                    'Village' => $serviceRow['village'] ?? '',
                    'Residence Taluka' => $serviceRow['residence_taluka'] ?? '',
                    'Residence District' => $serviceRow['residence_district'] ?? '',
                    'Full Address' => $serviceRow['full_address'] ?? '',
                    'Pin Code' => $serviceRow['pin_code'] ?? '',
                ],
                'Request Details' => [
                    'Residency Status' => $serviceRow['residency_status'] ?? '',
                    'Proof Document Type' => $serviceRow['proof_document_type'] ?? '',
                ],
            ];
            break;
        case 'NoObjection':
            $sections = [
                'Applicant Details' => [
                    'Name' => $serviceRow['full_name'] ?? '',
                    'Father / Husband Name' => $serviceRow['father_husband_name'] ?? '',
                    'Date of Birth' => $serviceRow['date_of_birth'] ?? '',
                    'Gender' => $serviceRow['gender'] ?? '',
                ],
                'Address Details' => [
                    'Address' => $serviceRow['full_address'] ?? '',
                    'Village' => $serviceRow['village'] ?? '',
                    'District' => $serviceRow['district'] ?? '',
                    'State' => $serviceRow['state'] ?? '',
                    'Pin Code' => $serviceRow['pin_code'] ?? '',
                ],
                'NOC Details' => [
                    'Purpose' => $serviceRow['purpose'] ?? '',
                    'Purpose Details' => $serviceRow['purpose_details'] ?? '',
                ],
            ];
            break;
        case 'SeniorCitizen':
            $sections = [
                'Applicant Details' => [
                    'Name' => $serviceRow['full_name'] ?? '',
                    'Date of Birth' => $serviceRow['date_of_birth'] ?? '',
                    'Age' => $serviceRow['age'] ?? '',
                    'Gender' => $serviceRow['gender'] ?? '',
                    'Father / Husband Name' => $serviceRow['father_or_husband_name'] ?? '',
                ],
                'Address Details' => [
                    'Village / Town / City' => $serviceRow['village_town_city'] ?? '',
                    'Taluka' => $serviceRow['taluka'] ?? '',
                    'District' => $serviceRow['district'] ?? '',
                    'Pin Code' => $serviceRow['pin_code'] ?? '',
                ],
                'Proof Details' => [
                    'Identity Proof Type' => $serviceRow['identity_proof_type'] ?? '',
                    'Identity Document Number' => $serviceRow['id_document_no'] ?? '',
                    'Age Proof Type' => $serviceRow['age_proof_type'] ?? '',
                    'Age Document Number' => $serviceRow['age_document_no'] ?? '',
                ],
            ];
            break;
        default:
            $sections = [
                'Application Summary' => [
                    'Token' => $serviceRow['token_no'] ?? '',
                    'Service Name' => $serviceRow['service_name'] ?? '',
                ],
            ];
            break;
    }

    return $sections;
}

$escapedToken = mysqli_real_escape_string($conn, $applicationId);
$stmt = mysqli_prepare($conn, "SELECT * FROM document_requests WHERE user_id = ? AND token_no = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ss', $_SESSION['username'], $applicationId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$application = mysqli_fetch_assoc($result);

if (!$application) {
    echo "<!DOCTYPE html><html><head><title>Error</title></head><body><div style='text-align:center; padding:50px;'><h1>Application Not Found</h1><p>The requested application could not be found or you do not have permission to view it.</p><a href='services.php?key=Dashboard'>Back to Dashboard</a></div></body></html>";
    exit;
}

$serviceKey = detectServiceKey($application['token_no'], $application['service_name'] ?? '');
$serviceTable = getServiceTable($serviceKey);
$serviceRow = [];
if ($serviceTable) {
    $query = "SELECT * FROM {$serviceTable} WHERE token_no = ? AND user_id = ? LIMIT 1";
    $stmt2 = mysqli_prepare($conn, $query);
    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, 'ss', $applicationId, $_SESSION['username']);
        mysqli_stmt_execute($stmt2);
        $result2 = mysqli_stmt_get_result($stmt2);
        $serviceRow = mysqli_fetch_assoc($result2) ?: [];
    }
}

$applicationUrl = formatDocumentUrl($application['application_form']);
$certificateUrl = '';
if (!empty($application['pdf_file_path'])) {
    $certificateUrl = formatDocumentUrl($application['pdf_file_path']);
}

$details = getReviewSections($serviceKey, $serviceRow);
$additionalDocuments = [];
if (!empty($applicationUrl)) {
    $additionalDocuments[] = ['label' => 'Application Form PDF', 'url' => $applicationUrl];
}
if (!empty($certificateUrl)) {
    $additionalDocuments[] = ['label' => 'Certificate PDF', 'url' => $certificateUrl];
}

// Dynamically detect all uploaded files from service row
if (!empty($serviceRow)) {
    foreach ($serviceRow as $columnName => $value) {
        if (!empty($value)) {
            $ext = strtolower(pathinfo($value, PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif'])) {
                // Format column name as label (replace underscores with spaces, capitalize)
                $label = ucwords(str_replace('_', ' ', $columnName));
                $additionalDocuments[] = ['label' => $label, 'url' => formatDocumentUrl($value)];
            }
        }
    }
}

$declaration = sprintf(
    'I certify that the information provided for this application is complete and accurate to the best of my knowledge. This review is in support of the %s request submitted on %s.',
    $application['service_name'] ?? 'service',
    $application['requested_date'] ?? 'N/A'
);

$status = htmlspecialchars($application['status'] ?? 'pending');
$serviceName = htmlspecialchars($application['service_name'] ?? 'Application');
$tokenNo = htmlspecialchars($application['token_no']);
$requestedDate = htmlspecialchars($application['requested_date'] ?? 'N/A');
$userId = htmlspecialchars($application['user_id'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - <?php echo $serviceName; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #F3F4F6; color: #111827; min-height: 100vh; padding: 24px; }
        .page-wrap { max-width: 1120px; margin: 0 auto; }
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 32px; margin-bottom: 10px; }
        .page-header p { color: #4B5563; font-size: 15px; }
        .card { background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 18px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08); overflow: hidden; margin-bottom: 24px; }
        .card-body { padding: 30px; }
        .summary-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
        .summary-item { background: #F8FAFC; border: 1px solid #E5E7EB; border-radius: 14px; padding: 18px; }
        .summary-label { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: .08em; color: #6B7280; margin-bottom: 8px; }
        .summary-value { font-size: 16px; font-weight: 700; color: #111827; }
        .status-pill { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 999px; font-weight: 700; font-size: 14px; }
        .status-pending { background: #FEF3C7; color: #B45309; }
        .status-approved { background: #DCFCE7; color: #166534; }
        .status-rejected { background: #FEE2E2; color: #B91C1C; }
        .section { margin-bottom: 24px; }
        .section-title { font-size: 18px; margin-bottom: 16px; color: #111827; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .field-box { background: #F8FAFC; border: 1px solid #E5E7EB; border-radius: 14px; padding: 18px; }
        .field-label { display: block; font-size: 12px; color: #6B7280; margin-bottom: 8px; text-transform: uppercase; letter-spacing: .08em; }
        .field-value { font-size: 15px; color: #111827; line-height: 1.6; white-space: pre-wrap; }
        .btn-row { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: all .2s ease; }
        .btn-primary { background: #4F46E5; color: #FFFFFF; }
        .btn-secondary { background: #E5E7EB; color: #111827; }
        .btn-success { background: #16A34A; color: #FFFFFF; }
        .btn-danger { background: #DC2626; color: #FFFFFF; }
        .note { color: #475569; font-size: 14px; margin-top: 12px; }
        .doc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px; margin-bottom: 16px; }
        .doc-preview { width: 140px; height: auto; border-radius: 10px; border: 1px solid #ddd; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: pointer; }
        .doc-preview:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .doc-preview-wrapper { text-align: center; }
        .doc-preview-wrapper a { text-decoration: none; }
        .doc-button-row { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; }
        @media (max-width: 860px) { .summary-grid, .grid { grid-template-columns: 1fr; } .doc-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); } }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="page-header">
            <h1>View Application</h1>
            <p>Complete details for your <?php echo $serviceName; ?> application.</p>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">Service</span>
                        <span class="summary-value"><?php echo $serviceName; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Application ID</span>
                        <span class="summary-value"><?php echo $tokenNo; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Requested Date</span>
                        <span class="summary-value"><?php echo $requestedDate; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Status</span>
                        <span class="summary-value"><span class="status-pill <?php echo $status === 'approved' ? 'status-approved' : ($status === 'rejected' ? 'status-rejected' : 'status-pending'); ?>"><?php echo ucfirst($status); ?></span></span>
                    </div>
                </div>

                <div class="grid">
                    <div class="field-box">
                        <span class="field-label">Submitted By</span>
                        <div class="field-value"><?php echo htmlspecialchars($userId); ?></div>
                    </div>
                    <div class="field-box">
                        <span class="field-label">Application Type</span>
                        <div class="field-value"><?php echo htmlspecialchars($serviceName); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php foreach ($details as $sectionTitle => $fields): ?>
            <?php if (!empty(array_filter($fields))): ?>
                <div class="card section">
                    <div class="card-body">
                        <h2 class="section-title"><?php echo htmlspecialchars($sectionTitle); ?></h2>
                        <div class="grid">
                            <?php foreach ($fields as $label => $value): ?>
                                <?php if ($value !== '' && $value !== null): ?>
                                    <div class="field-box">
                                        <span class="field-label"><?php echo htmlspecialchars($label); ?></span>
                                        <div class="field-value"><?php echo htmlspecialchars($value); ?></div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- <div class="card section">
            <div class="card-body">
                <h2 class="section-title">Documents</h2>
                <?php if (!empty($additionalDocuments)): ?>
                    <?php 
                    $images = [];
                    $pdfs = [];
                    foreach ($additionalDocuments as $document) {
                        $ext = strtolower(pathinfo($document['url'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            $images[] = $document;
                        } elseif ($ext === 'pdf') {
                            $pdfs[] = $document;
                        }
                    }
                    ?>
                    <?php if (!empty($images)): ?>
                        <div style="margin-bottom: 20px;">
                            <h3 style="font-size: 14px; font-weight: 600; color: #6B7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">Image Previews</h3>
                            <div class="doc-grid">
                                <?php foreach ($images as $image): ?>
                                    <div class="doc-preview-wrapper">
                                        <a href="<?php echo htmlspecialchars($image['url']); ?>" target="_blank" title="<?php echo htmlspecialchars($image['label']); ?>">
                                            <img src="<?php echo htmlspecialchars($image['url']); ?>" alt="<?php echo htmlspecialchars($image['label']); ?>" class="doc-preview">
                                        </a>
                                        <p style="font-size: 12px; color: #6B7280; margin-top: 8px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($image['label']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($pdfs)): ?>
                        <div>
                            <h3 style="font-size: 14px; font-weight: 600; color: #6B7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">PDF Documents</h3>
                            <div class="doc-button-row">
                                <?php foreach ($pdfs as $pdf): ?>
                                    <a href="<?php echo htmlspecialchars($pdf['url']); ?>" target="_blank" class="btn btn-secondary"><i class="fa fa-file-pdf"></i> <?php echo htmlspecialchars($pdf['label']); ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="field-value">No documents are available yet.</div>
                <?php endif; ?>
            </div>
        </div> -->

        <div class="card section">
            <div class="card-body">
                <h2 class="section-title">Declaration</h2>
                <div class="field-box" style="border:none; background:#FAFAFA;">
                    <div class="field-value"><?php echo htmlspecialchars($declaration); ?></div>
                </div>
            </div>
        </div>

        <div class="card section">
            <div class="card-body">
                <div class="btn-row">
                    <a href="services.php?key=Dashboard" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
                    <!-- <?php if (!empty($applicationUrl)): ?>
                        <a href="<?php echo htmlspecialchars($applicationUrl); ?>" class="btn btn-primary" target="_blank"><i class="fa fa-file-pdf"></i> View Application PDF</a>
                    <?php endif; ?>
                    <?php if (!empty($certificateUrl)): ?>
                        <a href="<?php echo htmlspecialchars($certificateUrl); ?>" class="btn btn-success" target="_blank"><i class="fa fa-certificate"></i> View Certificate</a>
                    <?php endif; ?> -->
                </div>
            </div>
        </div>
    </div>
</body>
</html>
