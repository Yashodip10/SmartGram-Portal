<?php
require_once '../includes/session.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../database/db.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'birth';
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$allowed_types = ['birth', 'death', 'marriage', 'noc'];
$allowed_status = ['all', 'pending', 'approved', 'rejected'];

if (!in_array($type, $allowed_types)) $type = 'birth';
if (!in_array($status, $allowed_status)) $status = 'all';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cert_id = (int)($_POST['cert_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';
    
    if ($action && $cert_id && in_array($new_status, ['approved', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE certificates SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $cert_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Certificate " . ($new_status === 'approved' ? 'approved' : 'rejected') . " successfully!";
        }
        $stmt->close();
    }
}

$where = "WHERE type = ?";
$types_str = "s";
$params = [$type];

if ($status !== 'all') {
    $where .= " AND status = ?";
    $types_str .= "s";
    $params[] = $status;
}

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM certificates $where");
$stmt->bind_param($types_str, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$limit = 10;
$offset = ($page - 1) * $limit;
$total_pages = ceil($total / $limit);

$stmt = $conn->prepare("SELECT id, name, details, status, token_no, created_at FROM certificates $where ORDER BY created_at DESC LIMIT ? OFFSET ?");
$types_str .= "ii";
$params[] = $limit;
$params[] = $offset;
$stmt->bind_param($types_str, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$certificates = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$count_query = function($type, $status = null) use ($conn) {
    $sql = "SELECT COUNT(*) as cnt FROM certificates WHERE type = ?";
    $params = [$type];
    $types_str = "s";
    
    if ($status) {
        $sql .= " AND status = ?";
        $params[] = $status;
        $types_str .= "s";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types_str, ...$params);
    $stmt->execute();
    $cnt = $stmt->get_result()->fetch_assoc()['cnt'];
    $stmt->close();
    return $cnt;
};

$count_all = $count_query($type);
$count_pending = $count_query($type, 'pending');
$count_approved = $count_query($type, 'approved');
$count_rejected = $count_query($type, 'rejected');

$type_names = ['birth' => 'Birth', 'death' => 'Death', 'marriage' => 'Marriage', 'noc' => 'NOC'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($type_names[$type]); ?> Certificates</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; color: #333; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 28px; color: #2c3e50; margin-bottom: 5px; }
        .header p { color: #7f8c8d; font-size: 14px; }
        
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #ecf0f1; flex-wrap: wrap; }
        .tab { padding: 12px 20px; background: none; border: none; cursor: pointer; color: #7f8c8d; font-size: 14px; font-weight: 500; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.3s; }
        .tab:hover { color: #3498db; }
        .tab.active { color: #3498db; border-bottom-color: #3498db; }
        .tab span { display: inline-block; margin-left: 8px; background: #ecf0f1; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .tab.active span { background: #3498db; color: white; }
        
        .table-container { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px 20px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #ecf0f1; }
        td { padding: 15px 20px; border-bottom: 1px solid #ecf0f1; }
        tr:hover { background: #f8f9fa; }
        tr:last-child td { border-bottom: none; }
        
        .status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .action-buttons { display: flex; gap: 8px; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s; }
        .btn-approve { background: #28a745; color: white; }
        .btn-approve:hover { background: #218838; }
        .btn-reject { background: #dc3545; color: white; }
        .btn-reject:hover { background: #c82333; }
        .btn-view { background: #17a2b8; color: white; }
        .btn-view:hover { background: #138496; }
        
        .empty { text-align: center; padding: 40px; color: #7f8c8d; }
        .empty i { font-size: 48px; margin-bottom: 15px; opacity: 0.3; }
        
        .pagination { display: flex; gap: 5px; justify-content: center; margin-top: 20px; padding: 20px 0; }
        .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; }
        .pagination a { color: #3498db; cursor: pointer; }
        .pagination a:hover { background: #ecf0f1; }
        .pagination .active { background: #3498db; color: white; border-color: #3498db; }
        
        .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); max-width: 400px; width: 90%; }
        .modal-header { font-size: 18px; font-weight: 600; margin-bottom: 20px; color: #2c3e50; }
        .modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px; }
        .modal-footer button { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .modal-footer .cancel { background: #ecf0f1; color: #333; }
        .modal-footer .confirm { background: #3498db; color: white; }
        
        @media (max-width: 768px) {
            .container { padding: 0 15px; }
            table { font-size: 13px; }
            th, td { padding: 10px; }
            .tabs { gap: 5px; }
            .tab { padding: 10px 12px; font-size: 12px; }
            .action-buttons { flex-wrap: wrap; }
            .btn { padding: 5px 10px; font-size: 11px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><?php echo $type_names[$type]; ?> Certificates</h1>
        <p>Manage and approve <?php echo strtolower($type_names[$type]); ?> certificate applications</p>
    </div>
    
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
    <?php endif; ?>
    
    <div class="tabs">
        <button class="tab <?php echo $status === 'all' ? 'active' : ''; ?>" onclick="navigate('all')">
            All <span><?php echo $count_all; ?></span>
        </button>
        <button class="tab <?php echo $status === 'pending' ? 'active' : ''; ?>" onclick="navigate('pending')">
            Pending <span><?php echo $count_pending; ?></span>
        </button>
        <button class="tab <?php echo $status === 'approved' ? 'active' : ''; ?>" onclick="navigate('approved')">
            Approved <span><?php echo $count_approved; ?></span>
        </button>
        <button class="tab <?php echo $status === 'rejected' ? 'active' : ''; ?>" onclick="navigate('rejected')">
            Rejected <span><?php echo $count_rejected; ?></span>
        </button>
    </div>
    
    <div class="table-container">
        <?php if (count($certificates) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Details</th>
                        <th>Token</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($certificates as $cert): ?>
                        <tr>
                            <td>#<?php echo $cert['id']; ?></td>
                            <td><?php echo htmlspecialchars($cert['name']); ?></td>
                            <td><?php echo htmlspecialchars(substr($cert['details'], 0, 50)) . (strlen($cert['details']) > 50 ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($cert['token_no']); ?></td>
                            <td><?php echo date('d M Y', strtotime($cert['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $cert['status']; ?>">
                                    <?php echo ucfirst($cert['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($cert['status'] === 'pending'): ?>
                                        <button class="btn btn-approve" onclick="confirmAction(<?php echo $cert['id']; ?>, 'approved')">Approve</button>
                                        <button class="btn btn-reject" onclick="confirmAction(<?php echo $cert['id']; ?>, 'rejected')">Reject</button>
                                    <?php elseif ($cert['status'] === 'approved'): ?>
                                        <button class="btn btn-view">View</button>
                                    <?php else: ?>
                                        <span style="color: #7f8c8d; font-size: 12px;">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a onclick="navigate('<?php echo $status; ?>', 1)">« First</a>
                        <a onclick="navigate('<?php echo $status; ?>', <?php echo $page - 1; ?>)">‹ Prev</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a onclick="navigate('<?php echo $status; ?>', <?php echo $i; ?>)"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a onclick="navigate('<?php echo $status; ?>', <?php echo $page + 1; ?>)">Next ›</a>
                        <a onclick="navigate('<?php echo $status; ?>', <?php echo $total_pages; ?>)">Last »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty">
                <i class="fas fa-inbox"></i>
                <p>No certificates found</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">Confirm Action</div>
        <p id="modalText"></p>
        <div class="modal-footer">
            <button class="cancel" onclick="closeModal()">Cancel</button>
            <button class="confirm" onclick="submitAction()">Confirm</button>
        </div>
    </div>
</div>

<form id="actionForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="cert_id" id="formCertId">
    <input type="hidden" name="status" id="formStatus">
</form>

<script>
function navigate(st, pg = 1) {
    window.location.href = `?type=<?php echo $type; ?>&status=${st}&page=${pg}`;
}

let modal_cert_id = 0;
let modal_status = '';

function confirmAction(certId, st) {
    modal_cert_id = certId;
    modal_status = st;
    const text = st === 'approved' ? 'Approve this certificate?' : 'Reject this certificate?';
    document.getElementById('modalText').textContent = text;
    document.getElementById('modal').classList.add('show');
}

function closeModal() {
    document.getElementById('modal').classList.remove('show');
}

function submitAction() {
    document.getElementById('formCertId').value = modal_cert_id;
    document.getElementById('formStatus').value = modal_status;
    document.getElementById('actionForm').submit();
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('modal');
    if (e.target === modal) closeModal();
});
</script>
</body>
</html>