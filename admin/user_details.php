<?php
require_once('../database/db.php');

if (empty($_GET['id'] ?? '')) {
    echo "<div style='color: red; padding: 20px;'>Error: User ID not provided.</div>";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM user WHERE sr = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<div style='color: red; padding: 20px;'>Error: User not found.</div>";
    exit;
}

$stmt->close();
?>

<div style="padding: 24px;">
    <h2 style="margin-top: 0; color: #1e293b;">User Details</h2>
    
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="padding: 24px; display: grid; gap: 16px;">
            
            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">ID</p>
                <p style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 500;"><?php echo htmlspecialchars($user['sr'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Name</p>
                <p style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 500;"><?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Email</p>
                <p style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 500;"><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Mobile</p>
                <p style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 500;"><?php echo htmlspecialchars($user['mobile'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Username</p>
                <p style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 500;"><?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div style="padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Status</p>
                <?php 
                    $approval = $user['approval'] ?? 'pending';
                    $statusLabel = 'Pending';
                    $statusBg = '#fef3c7';
                    $statusColor = '#b45309';
                    
                    if ($approval === 'approved') {
                        $statusLabel = 'Active';
                        $statusBg = '#dcfce7';
                        $statusColor = '#15803d';
                    } elseif ($approval === 'rejected') {
                        $statusLabel = 'Blocked';
                        $statusBg = '#fee2e2';
                        $statusColor = '#b91c1c';
                    }
                ?>
                <span style="display: inline-block; background: <?php echo $statusBg; ?>; color: <?php echo $statusColor; ?>; padding: 8px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: uppercase;"><?php echo $statusLabel; ?></span>
            </div>

            <?php if (!empty($user['document_path'])): ?>
                <div>
                    <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Document</p>
                    <?php 
                        $docPath = $user['document_path'];
                        $documentUrl = '';
                        
                        if (preg_match('#^https?://#i', $docPath)) {
                            $documentUrl = $docPath;
                        } elseif (strpos($docPath, '/smartgram-portal') === 0 || strpos($docPath, '/uploads') === 0) {
                            $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
                            $documentUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $docPath;
                        } else {
                            $absolutePath = str_replace('\\\\', '/', $docPath);
                            $rootPath = str_replace('\\\\', '/', $_SERVER['DOCUMENT_ROOT']);
                            $relativePath = str_replace($rootPath, '', $absolutePath);
                            if (strpos($relativePath, '/') !== 0) {
                                $relativePath = '/' . $relativePath;
                            }
                            $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
                            $documentUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $relativePath;
                        }
                    ?>
                    <a href="<?php echo htmlspecialchars($documentUrl, ENT_QUOTES, 'UTF-8'); ?>" download style="display: inline-block; background: #2563eb; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 14px;">Download Document</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <div style="margin-top: 24px;">
        <a href="admin.php?key=Pending%20Requests" style="background: #f1f5f9; color: #1e293b; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 14px; border: 1px solid #e2e8f0; display: inline-block;">← Back to Users</a>
    </div>
</div>
