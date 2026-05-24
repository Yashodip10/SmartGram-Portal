<?php
require_once '../includes/session.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../database/db.php';

if (!$conn) {
    die("Database connection failed");
}

$token_no = $_GET['token_no'] ?? '';

if (!$token_no) {
    echo "Invalid request";
    exit;
}

$stmt = $conn->prepare("SELECT dr.*, u.name as full_name FROM document_requests dr LEFT JOIN user u ON dr.user_id = u.sr WHERE dr.token_no = ?");
if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}
$stmt->bind_param("s", $token_no);
if (!$stmt->execute()) {
    die("Query execution failed: " . $stmt->error);
}
$result = $stmt->get_result();
$application = $result->fetch_assoc();
$stmt->close();

if (!$application) {
    echo "Application not found";
    exit;
}

$type_labels = [
    'Birth Certificate Request' => 'Birth Certificate',
    'Death Certificate Request' => 'Death Certificate',
    'Marriage Certificate Request' => 'Marriage Certificate',
    'No Objection Certificate Request' => 'No-Objection Certificate',
    'Residential cerificate Request' => 'Residential Certificate',
    'Senior Citizen Certificate Request' => 'Senior Citizen Certificate'
];

$service = $application['service_name'];
$token_no = $application['token_no'];

switch ($service) {
    case 'Birth Certificate Request':
        $query = "SELECT * FROM birth_certificates WHERE token_no = ?";
        break;
    case 'Death Certificate Request':
        $query = "SELECT * FROM death_certificates WHERE token_no = ?";
        break;
    case 'Marriage Certificate Request':
        $query = "SELECT * FROM marriage_certificates WHERE token_no = ?";
        break;
    case 'No Objection Certificate Request':
        $query = "SELECT * FROM noc_certificates WHERE token_no = ?";
        break;
    case 'Residential cerificate Request':
        $query = "SELECT * FROM residential_certificates WHERE token_no = ?";
        break;
    case 'Senior Citizen Certificate Request':
        $query = "SELECT * FROM senior_citizen_certificates WHERE token_no = ?";
        break;
    default:
        $query = null;
}

$details = [];
if ($query) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $token_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $details = $result->fetch_assoc() ?: [];
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; color: #333; }
        .container { max-width: 900px; margin: 20px auto; padding: 0 20px; }
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 28px; color: #2c3e50; margin-bottom: 5px; }
        .header a { color: #3498db; text-decoration: none; font-size: 14px; }
        
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 30px; margin-bottom: 20px; }
        .card h2 { font-size: 18px; color: #2c3e50; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #ecf0f1; }
        
        .form-row { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; min-width: 250px; }
        .form-group label { display: block; font-weight: 600; color: #2c3e50; margin-bottom: 8px; font-size: 13px; text-transform: uppercase; }
        .form-group .value { background: #f8f9fa; padding: 12px 15px; border-radius: 4px; font-size: 14px; color: #555; word-break: break-all; }
        .form-group .value.json-box { white-space: pre-wrap; max-height: 200px; overflow-y: auto; font-family: 'Courier New', monospace; font-size: 12px; }
        
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 600; transition: all 0.3s; }
        .btn-approve { background: #28a745; color: white; }
        .btn-approve:hover { background: #218838; }
        .btn-reject { background: #dc3545; color: white; }
        .btn-reject:hover { background: #c82333; }
        .btn-back { background: #ecf0f1; color: #333; }
        .btn-back:hover { background: #d5dce0; }
        
        .alert { padding: 15px 20px; margin-bottom: 20px; border-radius: 4px; background: #d4edda; color: #155724; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); max-width: 400px; width: 90%; }
        .modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px; }
        .modal-footer button { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .modal-footer .cancel { background: #ecf0f1; color: #333; }
        .modal-footer .confirm { background: #3498db; color: white; }
        
        @media (max-width: 768px) {
            .form-row { flex-direction: column; gap: 15px; }
            .card { padding: 20px; }
            .actions { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Application Details</h1>
        <a href="admin.php?key=Manage Applications">← Back to Applications</a>
    </div>
    
    <div class="card">
        <h2>Applicant Information</h2>
        <div class="form-row">
            <div class="form-group">
                <label>Application ID</label>
                <div class="value">#<?php echo htmlspecialchars($application['token_no']); ?></div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="value">
                    <span class="status-badge status-<?php echo $application['status']; ?>">
                        <?php echo ucfirst($application['status']); ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <div class="value"><?php echo htmlspecialchars($application['full_name'] ?? 'N/A'); ?></div>
            </div>
            <div class="form-group">
                <label>Service Type</label>
                <div class="value"><?php echo htmlspecialchars($type_labels[$application['service_name']] ?? ucfirst($application['service_name'])); ?></div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Submitted Date</label>
                <div class="value"><?php echo date('d M Y, h:i A', strtotime($application['requested_date'])); ?></div>
            </div>
            <div class="form-group">
                <label>User ID</label>
                <div class="value"><?php echo htmlspecialchars($application['user_id']); ?></div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h2>Submitted Details</h2>
        <?php if (!empty($details)): ?>
        <div class="form-row">
        <?php foreach ($details as $key => $value): ?>
            <?php if (!empty($value)): ?>
                <div class="form-group">
                    <label><?php echo ucwords(str_replace('_',' ', $key)); ?></label>
                    <div class="value">
                        <?php echo htmlspecialchars($value); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p>No details found</p>
        <?php endif; ?>
        </div>
        
<div class="card">
<h3>Uploaded Documents</h3>
<?php
$token = $application['token_no'];

$query = "SELECT * FROM uploaded_documents WHERE token_no='$token'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($doc = mysqli_fetch_assoc($result)) {

        $path = "../" . $doc['file_path'];

        echo "<div style='margin-bottom:10px;'>";

        echo "<strong>{$doc['document_name']}</strong><br>";

        if (preg_match('/\.(jpg|jpeg|png)$/i', $doc['file_path'])) {
            echo "<img src='$path' width='150'><br>";
        } else {
            echo "<a href='$path' target='_blank'>View Document</a><br>";
        }

        echo "</div>";
    }
} else {
    echo "<p>No documents uploaded.</p>";
}
?>
</div>
</div>
</body>
</html>
