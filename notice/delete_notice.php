<?php
require "../database/db.php";

if (isset($_POST['delete'])) {
    $sr = intval($_POST['sr']);

    // Delete notice from the database
    $sql = "DELETE FROM notices WHERE sr=$sr";
    if (mysqli_query($conn, $sql)) {
        echo "<p class='notice-success-msg'>Notice deleted successfully!</p>";
    } else {
        echo "<p class='notice-error-msg'>Error deleting notice: " . mysqli_error($conn) . "</p>";
    }
}

// Fetch all notices
$query = "SELECT * FROM notices ORDER BY sr DESC";
$result = mysqli_query($conn, $query);
?>

<style>
    html, body {
        height: 100%;
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
    }

    .main-content {
        flex: 1;
    }

    .notice-table-container {
        text-align: center;
        width: 100%;
        padding: 20px;
        background: white;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .notice-table-container h2 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #1e293b;
    }

    .notice-table {
        width: 100%;
        border-collapse: collapse;
    }

    .notice-table th,
    .notice-table td {
        border: 1px solid #e2e8f0;
        padding: 12px;
        text-align: center;
    }

    .notice-table th {
        background: #0f172a;
        color: white;
        font-weight: 600;
    }

    .notice-table tr:hover {
        background: #f1f5f9;
    }

    .notice-delete-button {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .notice-delete-button:hover {
        background: #c82333;
    }

    .notice-success-msg {
        color: #22c55e;
        font-weight: 600;
        padding: 10px;
        margin-bottom: 15px;
        background: #f0fdf4;
        border-radius: 4px;
    }

    .notice-error-msg {
        color: #ef4444;
        font-weight: 600;
        padding: 10px;
        margin-bottom: 15px;
        background: #fef2f2;
        border-radius: 4px;
    }

    .footer {
        margin-top: auto;
        background: #0f172a;
        color: #cbd5e1;
        text-align: center;
        padding: 12px;
        font-size: 12px;
        border-top: 1px solid #334155;
    }
</style>

<div class="main-content">
    <div class="notice-table-container">
        <h2>Delete Notice</h2>
        <table class="notice-table">
            <tr>
                <th>SR No</th>
                <th>Notice</th>
                <th>Action</th>
            </tr>
            <?php
            if($result){ while ($row = mysqli_fetch_assoc($result)){ 
                ?>
            <tr>
                <td><?php echo $row['sr']; ?></td>
                <td><?php echo htmlspecialchars($row['notice']); ?></td>
                <td>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?');">
                        <input type="hidden" name="sr" value="<?php echo $row['sr']; ?>">
                        <button type="submit" name="delete" class="notice-delete-button">Delete</button>
                    </form>
                </td>
            </tr>
            <?php };} ?>
        </table>
    </div>
</div>

<div class="footer">
    <p>&copy; 2024 Government Portal. All rights reserved.</p>
</div>
