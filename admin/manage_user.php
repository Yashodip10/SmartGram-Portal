<?php
include '../database/db.php';
if(isset($_POST['approved']))
{
    $sr=$_POST['sr'];
    $username=$_POST['username'];
    $sql="UPDATE `user` SET approval='approved' WHERE sr='$sr' AND username='$username'";
    $result=mysqli_query($conn,$sql);
}
if(isset($_POST['reject']))
{
    $sr=$_POST['sr'];
    $username=$_POST['username'];
    $sql="UPDATE `user` SET approval='rejected' WHERE sr='$sr' AND username='$username'";
    $result=mysqli_query($conn,$sql);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>manage user</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    />
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Poppins', sans-serif;
            color: #1e293b;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 24px auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            padding: 24px 28px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .panel-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            width: 100%;
        }

        .search-box {
            flex: 1 1 320px;
            min-width: 220px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn.active,
        .tab-btn:hover {
            border-color: #2563eb;
            background: #2563eb;
            color: #ffffff;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: 0 24px 24px;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 860px;
        }

        .user-table thead th {
            text-align: left;
            padding: 16px 14px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 13px;
            letter-spacing: 0.02em;
            color: #475569;
            background: #f8fafc;
        }

        .user-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .user-table tbody tr:hover {
            background: #f8fafc;
        }

        .user-table td {
            padding: 16px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #0f172a;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-badge.active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-badge.blocked {
            background: #fee2e2;
            color: #b91c1c;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        .action-buttons .btn {
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .btn-view {
            background: #ffffff;
            color: #2563eb;
            border: 1px solid #cbd5e1;
        }

        .btn-edit {
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
        }

        .btn-approve {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .btn-danger {
            background: #fecaca;
            color: #7f1d1d;
            border: 1px solid #fca5a5;
        }

        .btn-block {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .btn-unblock {
            background: #e0f2fe;
            color: #0c4a6e;
            border: 1px solid #bae6fd;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 82px;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 50;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }

        .modal-header {
            padding: 20px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
        }

        .modal-body {
            padding: 24px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .field-row p {
            margin: 0;
            padding: 14px 16px;
            background: #f8fafc;
            border-radius: 12px;
            font-size: 14px;
            color: #334155;
        }

        .modal-close {
            background: transparent;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #475569;
        }

        @media (max-width: 900px) {
            .panel-header {
                padding: 18px 20px;
            }

            .user-table {
                min-width: 720px;
            }
        }

        @media (max-width: 680px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons {
                justify-content: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
            $filterKey = $_GET['key'] ?? 'All';
            $initialFilter = 'all';
            if ($filterKey === 'Approved Requests') {
                $initialFilter = 'active';
            } elseif ($filterKey === 'Rejected Requests') {
                $initialFilter = 'blocked';
            }

            $sql = "SELECT * FROM `user` ORDER BY sr DESC";
            $result = mysqli_query($conn, $sql);
            $users = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }
        ?>

        <div class="panel-header">
            <div>
                <h1 class="panel-title">Manage Users</h1>
                <p style="margin: 6px 0 0; color: #64748b; font-size: 14px;">Search, filter, and manage user accounts from a single dashboard view.</p>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <input id="userSearch" type="search" placeholder="Search by name, email, or mobile" oninput="applyFilters()" />
                </div>
                <div class="filter-tabs">
                    <button type="button" class="tab-btn" data-status="all" onclick="setFilter('all', this)">All</button>
                    <button type="button" class="tab-btn" data-status="active" onclick="setFilter('active', this)">Active</button>
                    <button type="button" class="tab-btn" data-status="blocked" onclick="setFilter('blocked', this)">Blocked</button>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="user-table" id="userTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $row):
                        $approval = $row['approval'];
                        $statusLabel = 'Pending';
                        $statusClass = 'pending';
                        $dataStatus = 'pending';

                        if ($approval === 'approved') {
                            $statusLabel = 'Active';
                            $statusClass = 'active';
                            $dataStatus = 'active';
                        } elseif ($approval === 'rejected') {
                            $statusLabel = 'Blocked';
                            $statusClass = 'blocked';
                            $dataStatus = 'blocked';
                        }

                        $documentUrl = '';
                        if (!empty($row['document_path'])) {
                            $docPath = $row['document_path'];
                            // Check if already a web URL
                            if (preg_match('#^https?://#i', $docPath)) {
                                $documentUrl = $docPath;
                            } elseif (strpos($docPath, '/smartgram-portal') === 0 || strpos($docPath, '/uploads') === 0) {
                                // Relative web path
                                $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
                                $documentUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $docPath;
                            } else {
                                // Legacy absolute filesystem path
                                $absolutePath = str_replace('\\', '/', $docPath);
                                $rootPath = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
                                $relativePath = str_replace($rootPath, '', $absolutePath);
                                if (strpos($relativePath, '/') !== 0) {
                                    $relativePath = '/' . $relativePath;
                                }
                                $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
                                $documentUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $relativePath;
                            }
                        }
                    ?>
                        <tr data-status="<?php echo $dataStatus; ?>" data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>" data-email="<?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?>" data-mobile="<?php echo htmlspecialchars($row['mobile'], ENT_QUOTES, 'UTF-8'); ?>">
                            <td><?php echo $row['sr']; ?></td>
                            <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['mobile'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                            <td>N/A</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="admin.php?key=UserDetails&id=<?php echo $row['sr']; ?>" class="btn btn-view btn-action">View</a>
                                    <?php if (!empty($documentUrl)): ?>
                                        <a href="<?php echo htmlspecialchars($documentUrl, ENT_QUOTES, 'UTF-8'); ?>" download class="btn btn-download btn-action">Download</a>
                                    <?php else: ?>
                                        <span class="btn btn-disabled btn-action">No document</span>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-edit btn-action" onclick="showUserModal(this)">Details</button>
                                    <?php if ($approval === 'pending'): ?>
                                        <form action="" method="POST" style="display:inline;">
                                            <input type="hidden" name="sr" value="<?php echo $row['sr']; ?>" />
                                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?>" />
                                            <input type="submit" name="approved" class="btn btn-approve btn-action" value="Approve" />
                                            <input type="submit" name="reject" class="btn btn-danger btn-action" value="Reject" />
                                        </form>
                                    <?php elseif ($approval === 'approved'): ?>
                                        <form action="" method="POST" style="display:inline;">
                                            <input type="hidden" name="sr" value="<?php echo $row['sr']; ?>" />
                                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?>" />
                                            <input type="submit" name="reject" class="btn btn-block btn-action" value="Block" />
                                        </form>
                                    <?php else: ?>
                                        <form action="" method="POST" style="display:inline;">
                                            <input type="hidden" name="sr" value="<?php echo $row['sr']; ?>" />
                                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?>" />
                                            <input type="submit" name="approved" class="btn btn-unblock btn-action" value="Unblock" />
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="userModal" class="modal-backdrop" onclick="closeModal(event)">
        <div class="modal-card" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3>User Details</h3>
                <button class="modal-close" type="button" onclick="closeModal(event)">&times;</button>
            </div>
            <div class="modal-body">
                <div class="field-row">
                    <p><strong>Name:</strong> <span id="modalName"></span></p>
                    <p><strong>Email:</strong> <span id="modalEmail"></span></p>
                    <p><strong>Mobile:</strong> <span id="modalMobile"></span></p>
                    <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const initialFilter = '<?php echo $initialFilter; ?>';

        function setFilter(status, button) {
            document.querySelectorAll('.tab-btn').forEach(tab => tab.classList.remove('active'));
            if (button) button.classList.add('active');
            else {
                const activeTab = document.querySelector(`.tab-btn[data-status="${status}"]`);
                if (activeTab) activeTab.classList.add('active');
            }
            applyFilters();
        }

        function applyFilters() {
            const searchTerm = document.getElementById('userSearch').value.toLowerCase().trim();
            const activeTab = document.querySelector('.tab-btn.active');
            const filterStatus = activeTab ? activeTab.getAttribute('data-status') : 'all';
            const rows = document.querySelectorAll('#userTable tbody tr');

            rows.forEach(row => {
                const name = row.getAttribute('data-name').toLowerCase();
                const email = row.getAttribute('data-email').toLowerCase();
                const mobile = row.getAttribute('data-mobile').toLowerCase();
                const rowStatus = row.getAttribute('data-status');
                const matchesSearch = !searchTerm || name.includes(searchTerm) || email.includes(searchTerm) || mobile.includes(searchTerm);
                const matchesStatus = filterStatus === 'all' || rowStatus === filterStatus;
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }

        function showUserModal(button) {
            const row = button.closest('tr');
            document.getElementById('modalName').textContent = row.getAttribute('data-name');
            document.getElementById('modalEmail').textContent = row.getAttribute('data-email');
            document.getElementById('modalMobile').textContent = row.getAttribute('data-mobile');
            const statusMap = {
                pending: 'Pending',
                active: 'Active',
                blocked: 'Blocked'
            };
            document.getElementById('modalStatus').textContent = statusMap[row.getAttribute('data-status')] || 'Pending';
            document.getElementById('userModal').classList.add('active');
        }

        function closeModal(event) {
            if (event.target.id === 'userModal' || event.target.classList.contains('modal-close')) {
                document.getElementById('userModal').classList.remove('active');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            setFilter(initialFilter);
        });
    </script>
</body>
</html>