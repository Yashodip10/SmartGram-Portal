<?php
require_once '../includes/session.php';
include '../database/db.php';

if(!isset($_SESSION['logged']) || !isset($_SESSION['user_id'])){
    header('location:/smartgram-portal/user/login.php');
    exit;
}

// Get complaints and feedback for logged-in user
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM feedback_complaints WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$complaints = array();

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Status - SmartGram Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8fafc;
            min-height: 100vh;
            padding-top: 70px;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: #1e293b;
        }

        .main-container {
            display: flex;
            min-height: calc(100vh - 70px);
            background: #f8fafc;
        }

        /* Modern Vertical Navigation */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-header {
            padding: 0 30px 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .sidebar-header p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin: 0 20px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            color: #64748b;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .content-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(245, 158, 11, 0.2);
        }

        .content-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .content-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Track Status Form */
        .track-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            padding: 30px;
            margin-bottom: 30px;
        }

        .track-form {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
        }

        .track-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .track-input:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .track-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .track-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        }

        /* Status Result */
        .status-result {
            display: none;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .status-header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-header i {
            font-size: 1.5rem;
        }

        .status-content {
            padding: 30px;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .status-item:last-child {
            border-bottom: none;
        }

        .status-label {
            font-weight: 600;
            color: #374151;
        }

        .status-value {
            color: #6b7280;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge.processing {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-badge.resolved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        .no-result {
            text-align: center;
            padding: 60px 30px;
            color: #6b7280;
        }

        .no-result i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }

            .content {
                padding: 20px;
            }

            .content-header h1 {
                font-size: 2rem;
            }

            .track-form {
                flex-direction: column;
            }

            .status-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .track-input {
                font-size: 16px; /* Prevent zoom on iOS */
            }
        }
    </style>
</head>
<body>
    <?php include '../nav.php'; ?>

    <div class="main-container">
        <!-- Modern Vertical Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Citizen Services</h2>
                <p>Connect with us</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="citizen-corner.php" class="nav-link">
                        <i class="fas fa-comments"></i>
                        Submit Feedback
                    </a>
                </li>
                <li class="nav-item">
                    <a href="complaints.php" class="nav-link">
                        <i class="fas fa-exclamation-triangle"></i>
                        File Complaint
                    </a>
                </li>
                <li class="nav-item">
                    <a href="track-status.php" class="nav-link active">
                        <i class="fas fa-search"></i>
                        Track Status
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Professional Header -->
            <div class="content-header">
                <h1>Track Your Request</h1>
                <p>Check the status of your feedback or complaint</p>
            </div>

            <!-- Track Status Form -->
            <div class="track-card">
                <p style="color: #6b7280; font-size: 1rem; margin: 0;">
                    <i class="fas fa-info-circle"></i>
                    Below is a list of all your complaints and feedback submissions. Click on any item to view details.
                </p>
            </div>

            <!-- Status Results - Dynamic PHP Display -->
            <?php if(count($complaints) > 0): ?>
                <?php foreach($complaints as $complaint): ?>
                    <div class="status-result" style="display: block; margin-bottom: 20px;">
                        <div class="status-header">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h3 style="margin: 0; font-size: 1.2rem;">
                                    <?php echo htmlspecialchars($complaint['subject']); ?>
                                    <span style="font-size: 0.85rem; margin-left: 12px; padding: 3px 8px; background: rgba(255,255,255,0.2); border-radius: 4px; display: inline-block;">
                                        <?php echo strtoupper($complaint['type']); ?>
                                    </span>
                                </h3>
                            </div>
                        </div>
                        <div class="status-content">
                            <div class="status-item">
                                <span class="status-label">Request Type:</span>
                                <span class="status-value"><?php echo htmlspecialchars(ucfirst($complaint['type'])); ?></span>
                            </div>
                            <div class="status-item">
                                <span class="status-label">Submitted Date:</span>
                                <span class="status-value"><?php echo date('F j, Y', strtotime($complaint['created_at'])); ?></span>
                            </div>
                            <div class="status-item">
                                <span class="status-label">Email:</span>
                                <span class="status-value"><?php echo htmlspecialchars($complaint['email']); ?></span>
                            </div>
                            <div class="status-item">
                                <span class="status-label">Mobile:</span>
                                <span class="status-value"><?php echo htmlspecialchars($complaint['mobile']); ?></span>
                            </div>
                            <div class="status-item">
                                <span class="status-label">Description:</span>
                                <span class="status-value"><?php echo htmlspecialchars($complaint['description']); ?></span>
                            </div>
                            <div class="status-item">
                                <span class="status-label">Current Status:</span>
                                <?php 
                                    // Validate status against whitelist
                                    $valid_statuses = array('pending', 'processing', 'resolved', 'rejected');
                                    $status = strtolower($complaint['status']);
                                    if(!in_array($status, $valid_statuses)) {
                                        $status = 'pending'; // Default to pending if invalid
                                    }
                                ?>
                                <span class="status-badge <?php echo $status; ?>"><?php echo htmlspecialchars(ucfirst($status)); ?></span>
                            </div>
                            <?php if(!empty($complaint['resolution_notes'])): ?>
                                <div class="status-item">
                                    <span class="status-label">Resolution Notes:</span>
                                    <span class="status-value"><?php echo htmlspecialchars($complaint['resolution_notes']); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- No Result Message -->
                <div class="status-result" style="display: block;">
                    <div class="no-result">
                        <i class="fas fa-inbox"></i>
                        <h3>No Complaints or Feedback Found</h3>
                        <p>You haven't submitted any complaints or feedback yet. Use the links in the sidebar to submit feedback or file a complaint.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
