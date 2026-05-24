<?php
require_once '../includes/session.php';
include '../database/db.php';

// Fetch all complaints
$query = "SELECT * FROM feedback_complaints ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Manage Complaints</title>
    <style>
   body {
    font-family: 'Segoe UI', sans-serif;
    background: #f8fafc;
}

.container {
    padding: 30px;
}

h2 {
    margin-bottom: 20px;
    color: #1e293b;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

td {
    padding: 10px 12px;   /* reduce from 14px */
    font-size: 14px;
}

th {
    padding: 12px;
    font-size: 14px;
}

tr {
    height: 55px;
}

tr:hover {
    background: #f1f5f9;
}

/* Button */
.btn {
    padding: 6px 12px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    display: inline-block;   /* IMPORTANT */
    width: fit-content;      /* 🔥 FIX */
}
.btn:hover {
    background: #2563eb;
}

/* Status Badge */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    color: white;
    font-size: 13px;
    font-weight: 600;
    display: inline-block;
}

/* Dropdown + Button */
select {
    padding: 6px;
    border-radius: 5px;
    border: 1px solid #cbd5e1;
}

button {
    padding: 6px 10px;
    background: #f59e0b;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 5px;
}

button:hover {
    background: #d97706;
}
</style>
</head>

<body>
<div class="container">
    <div style="margin-bottom:20px;">
    <h2 style="margin:0;">Manage Complaints</h2>
    <p style="color:#64748b;">Monitor and update user complaints efficiently</p>
</div>

    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>User ID</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['subject']; ?></td>
   <td>
<?php
$statusColors = [
    'pending' => '#f59e0b',
    'processing' => '#3b82f6',
    'resolved' => '#22c55e',
    'rejected' => '#ef4444'
];
?>
<span class="status-badge" style="background: <?php echo $statusColors[$row['status']] ?? '#64748b'; ?>">
    <?php echo ucfirst($row['status']); ?>
</span>
</td>
            <td><?php echo $row['created_at']; ?></td>
         <td style="display:flex; flex-direction:column; gap:6px; align-items:flex-start;">
    <!-- View Button -->
    <a class="btn" href="view_complaint.php?id=<?php echo $row['id']; ?>">View</a>

    <br><br>

    <!-- Quick Update Form -->
  <form onsubmit="updateStatus(event, <?php echo $row['id']; ?>)" style="display:flex; gap:5px;">
        
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <select name="status" style="padding:5px;">
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="resolved">Resolved</option>
            <option value="rejected">Rejected</option>
        </select>

       <button type="submit">Update</button>

    </form>

</td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
<script>
function updateStatus(event, id) {
    event.preventDefault();

    let form = event.target;
    let status = form.querySelector("select[name='status']").value;

    fetch("update_complaint.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `id=${id}&status=${status}`
    })
    .then(res => res.text())
    .then(data => {
        // Update UI instantly
        let statusCell = form.closest("tr").querySelector(".status-badge");

        statusCell.innerText = status.charAt(0).toUpperCase() + status.slice(1);

        // Change color
        let colors = {
            pending: "#f39c12",
            processing: "#3498db",
            resolved: "#2ecc71",
            rejected: "#e74c3c"
        };

        statusCell.style.background = colors[status];
    });
}
</script>