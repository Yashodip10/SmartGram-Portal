<?php
require_once '../includes/session.php';
include '../database/db.php';

if(!isset($_SESSION['logged'])){
    header('location:/smartgram-portal/admin/login.php');
    exit;
}

// Validate and get complaint ID
if(!isset($_GET['id']) || empty($_GET['id'])){
    header('location:/smartgram-portal/admin/manage_complaints.php');
    exit;
}

$id = intval($_GET['id']);

// Fetch complaint details
$query = "SELECT * FROM feedback_complaints WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Check if complaint exists
if(!$data){
    header('location:/smartgram-portal/admin/manage_complaints.php');
    exit;
}

$success_message = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $status = $_POST['status'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // Validate status
    $valid_statuses = array('pending', 'processing', 'resolved', 'rejected');
    if(!in_array(strtolower($status), $valid_statuses)){
        $status = 'pending';
    }
    
    // Update complaint
    $update_query = "UPDATE feedback_complaints SET status = ?, resolution_notes = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("ssi", $status, $notes, $id);
    
    if($update_stmt->execute()){
        $success_message = "Complaint updated successfully";
        // Refresh data
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaint - SmartGram Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f4f6f9;
            padding: 20px;
        }
        
        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 25px;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 10px;
        }
        
        .info-section {
            margin-bottom: 25px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 6px;
        }
        
        .info-row {
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
        }
        
        .info-label {
            font-weight: 600;
            color: #374151;
            min-width: 100px;
        }
        
        .info-value {
            color: #6b7280;
            flex: 1;
            word-break: break-word;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        
        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        select:focus, textarea:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        button {
            padding: 12px 24px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        button:hover {
            background: #229954;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .back-link:hover {
            background: #4b5563;
        }
        
        .success-message {
            padding: 12px 15px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Complaint Details</h2>
    
    <?php if($success_message): ?>
        <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>
    
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Type:</span>
            <span class="info-value"><?php echo htmlspecialchars(ucfirst($data['type'])); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Reference ID:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['reference_id']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Name:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['full_name']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Email:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['email']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Mobile:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['mobile']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Subject:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['subject']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Description:</span>
            <span class="info-value"><?php echo htmlspecialchars($data['description']); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Submitted:</span>
            <span class="info-value"><?php echo date('F j, Y', strtotime($data['created_at'])); ?></span>
        </div>
    </div>

    <form method="POST">
        <div class="form-group">
            <label for="status">Update Status:</label>
            <select name="status" id="status" required>
                <option value="pending" <?php echo ($data['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="processing" <?php echo ($data['status'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                <option value="resolved" <?php echo ($data['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                <option value="rejected" <?php echo ($data['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Resolution Notes:</label>
            <textarea name="notes" id="notes" placeholder="Add your resolution notes here..."><?php echo htmlspecialchars($data['resolution_notes'] ?? ''); ?></textarea>
        </div>

        <button type="submit">Update Complaint</button>
        <a href="manage_complaints.php" class="back-link">← Back to Complaints</a>
    </form>
</div>

</body>
</html>