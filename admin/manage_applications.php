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

// Get filter parameters
$service = isset($_GET['service']) ? strtolower(trim($_GET['service'])) : 'all';
$status = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : 'all';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Validate inputs
$allowed_services = ['all', 'birth', 'death', 'marriage', 'noc', 'senior_citizen', 'residential', 'no objection'];
$allowed_status = ['all', 'pending', 'approved', 'rejected'];

if (!in_array($service, $allowed_services)) $service = 'all';
if (!in_array($status, $allowed_status)) $status = 'all';

// Service mapping for database values
$serviceMap = [
    'birth' => 'Birth Certificate Request',
    'death' => 'Death Certificate Request',
    'marriage' => 'Marriage Certificate Request',
    'noc' => 'No Objection Certificate Request',
    'residential' => 'Residential cerificate Request',
    'senior_citizen' => 'Senior Citizen Certificate Request'
];

// Handle POST requests (approve/reject)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_no = $_POST['token_no'] ?? '';
    $new_status = $_POST['status'] ?? '';

    if ($token_no && in_array($new_status, ['approved','rejected'])) {
        $stmt = $conn->prepare("UPDATE document_requests SET status = ? WHERE token_no = ?");
        $stmt->bind_param("ss", $new_status, $token_no);
        $stmt->execute();

        echo "<script>window.location.href='admin.php?key=Manage Applications';</script>";
        exit();
    }
}

// Build SQL query with filters
$sql = "SELECT dr.token_no, dr.service_name, user_id as full_name, dr.status, dr.requested_date 
        FROM document_requests dr 
        LEFT JOIN user u ON dr.user_id = u.sr 
        WHERE 1=1";

$params = [];
$types = "";

// Service filter
if ($service !== 'all') {
    if (isset($serviceMap[$service])) {
        $actualService = $serviceMap[$service];
        $sql .= " AND dr.service_name = ?";
        $params[] = $actualService;
        $types .= "s";
    }
}

// Status filter
if ($status !== 'all') {
    $sql .= " AND dr.status = ?";
    $params[] = $status;
    $types .= "s";
}

// Count total records with filters
$count_sql = "SELECT COUNT(*) as total FROM document_requests dr WHERE 1=1";
if ($service !== 'all' && isset($serviceMap[$service])) {
    $actualService = $serviceMap[$service];
    $count_sql .= " AND dr.service_name = '$actualService'";
}
if ($status !== 'all') {
    $count_sql .= " AND dr.status = '$status'";
}

$count_result = mysqli_query($conn, $count_sql);
$total = $count_result ? $count_result->fetch_assoc()['total'] : 0;

// Pagination
$limit = 10;
$total_pages = $total > 0 ? ceil($total / $limit) : 1;

// Validate page
if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}

$offset = ($page - 1) * $limit;

// Add LIMIT to query
$sql .= " ORDER BY dr.requested_date DESC LIMIT $limit OFFSET $offset";

// Execute filtered query
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$applications = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();

// Get status counts
$stats_sql = "SELECT dr.status, COUNT(*) as cnt FROM document_requests dr WHERE 1=1";
if ($service !== 'all' && isset($serviceMap[$service])) {
    $actualService = $serviceMap[$service];
    $stats_sql .= " AND dr.service_name = '$actualService'";
}
$stats_sql .= " GROUP BY dr.status";

$stats_result = mysqli_query($conn, $stats_sql);
$stats = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
if ($stats_result) {
    while ($row = $stats_result->fetch_assoc()) {
        if (isset($stats[$row['status']])) {
            $stats[$row['status']] = (int)$row['cnt'];
        }
    }
}

// Get total for current service
$all_sql = "SELECT COUNT(*) as total FROM document_requests dr WHERE 1=1";
if ($service !== 'all' && isset($serviceMap[$service])) {
    $actualService = $serviceMap[$service];
    $all_sql .= " AND dr.service_name = '$actualService'";
}
$all_result = mysqli_query($conn, $all_sql);
$all_count = $all_result ? $all_result->fetch_assoc()['total'] : 0;

$service_labels = [
    'birth' => 'Birth Certificate',
    'death' => 'Death Certificate',
    'marriage' => 'Marriage Certificate',
    'noc' => 'No Objection',
    'no objection' => 'No Objection',
    'senior citizen' => 'Senior Citizen',
    'residential' => 'Residential Certificate'
];
?>

<style>
    .manage-apps { max-width: 1200px; padding: 0; }
    .manage-apps .filters { background: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 15px; flex-wrap: wrap; }
    .manage-apps .filters select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; }
    
    .manage-apps .tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #ecf0f1; flex-wrap: wrap; }
    .manage-apps .tab { display: inline-block; padding: 12px 20px; background: none; border: none; text-decoration: none; color: #7f8c8d; font-size: 14px; font-weight: 500; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.3s; cursor: pointer; }
    .manage-apps .tab:hover { color: #3498db; }
    .manage-apps .tab.active { color: #3498db; border-bottom-color: #3498db; }
    .manage-apps .tab span { display: inline-block; margin-left: 8px; background: #ecf0f1; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .manage-apps .tab.active span { background: #3498db; color: white; }
    
    .manage-apps .table-container { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; }
    .manage-apps table { width: 100%; border-collapse: collapse; }
    .manage-apps th { background: #f8f9fa; padding: 15px 20px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid #ecf0f1; }
    .manage-apps td { padding: 15px 20px; border-bottom: 1px solid #ecf0f1; }
    .manage-apps tr:hover { background: #f8f9fa; }
    
    .manage-apps .status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .manage-apps .status-pending { background: #fff3cd; color: #856404; }
    .manage-apps .status-approved { background: #d4edda; color: #155724; }
    .manage-apps .status-rejected { background: #f8d7da; color: #721c24; }
    
    .manage-apps .action-buttons { display: flex; gap: 8px; }
    .manage-apps .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s; text-decoration: none; display: inline-block; }
    .manage-apps .btn-view { background: #17a2b8; color: white; }
    .manage-apps .btn-view:hover { background: #138496; }
    .manage-apps .btn-approve { background: #28a745; color: white; }
    .manage-apps .btn-approve:hover { background: #218838; }
    .manage-apps .btn-reject { background: #dc3545; color: white; }
    .manage-apps .btn-reject:hover { background: #c82333; }
    
    .manage-apps .empty { text-align: center; padding: 40px; color: #7f8c8d; }
    .manage-apps .pagination { display: flex; gap: 5px; justify-content: center; margin-top: 20px; padding: 20px 0; }
    .manage-apps .pagination a, .manage-apps .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #3498db; cursor: pointer; display: inline-block; }
    .manage-apps .pagination a:hover { background: #ecf0f1; }
    .manage-apps .pagination span { background: #3498db; color: white; }
    
    .manage-apps .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 4px; background: #d4edda; color: #155724; }
</style>

<div class="manage-apps">
    
    <div class="filters">
        <select onchange="filterService(this.value)">
            <option value="all" <?php echo $service === 'all' ? 'selected' : ''; ?>>All Services</option>
            <option value="birth" <?php echo $service === 'birth' ? 'selected' : ''; ?>>Birth Certificates</option>
            <option value="death" <?php echo $service === 'death' ? 'selected' : ''; ?>>Death Certificates</option>
            <option value="marriage" <?php echo $service === 'marriage' ? 'selected' : ''; ?>>Marriage Certificates</option>
            <option value="noc" <?php echo $service === 'noc' ? 'selected' : ''; ?>>No-Objection</option>
            <option value="residential" <?php echo $service === 'residential' ? 'selected' : ''; ?>>Residential</option>
            <option value="senior_citizen" <?php echo $service === 'senior_citizen' ? 'selected' : ''; ?>>Senior Citizen</option>
        </select>
    </div>
    
    <div class="tabs">
        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=all" class="tab <?php echo $status === 'all' ? 'active' : ''; ?>">
            All <span><?php echo $all_count; ?></span>
        </a>
        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=pending" class="tab <?php echo $status === 'pending' ? 'active' : ''; ?>">
            Pending <span><?php echo $stats['pending']; ?></span>
        </a>
        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=approved" class="tab <?php echo $status === 'approved' ? 'active' : ''; ?>">
            Approved <span><?php echo $stats['approved']; ?></span>
        </a>
        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=rejected" class="tab <?php echo $status === 'rejected' ? 'active' : ''; ?>">
            Rejected <span><?php echo $stats['rejected']; ?></span>
        </a>
    </div>
    
    <div class="table-container">
        <?php if (count($applications) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Id</th>
                        <th>Service Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($app['token_no']); ?></td>
                            <td><?php echo htmlspecialchars($app['full_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($service_labels[$app['service_name']] ?? ucfirst($app['service_name'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($app['requested_date'])); ?></td>
                            <td><span class="status-badge status-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="admin.php?key=ViewApplication&token_no=<?php echo urlencode($app['token_no']); ?>" class="btn btn-view">View</a>
                                    <?php if ($app['status'] === 'pending'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="token_no" value="<?php echo $app['token_no']; ?>">
                                            <button type="submit" name="status" value="approved" class="btn btn-approve">Approve</button>
                                            <button type="submit" name="status" value="rejected" class="btn btn-reject">Reject</button>
                                        </form>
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
                        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=<?php echo $status; ?>&page=1">« First</a>
                        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=<?php echo $status; ?>&page=<?php echo $page - 1; ?>">‹ Prev</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=<?php echo $status; ?>&page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=<?php echo $status; ?>&page=<?php echo $page + 1; ?>">Next ›</a>
                        <a href="admin.php?key=Manage Applications&service=<?php echo $service; ?>&status=<?php echo $status; ?>&page=<?php echo $total_pages; ?>">Last »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty"><p>No applications found</p></div>
        <?php endif; ?>
    </div>
</div>





<script>
function filterService(service) {
    const url = new URL(window.location.href);
    url.searchParams.set('service', service);
    url.searchParams.set('key', 'Manage Applications');
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}
</script>