<?php
require "../database/db.php";

$sql = "SELECT * FROM notices WHERE visible='yes'";
$result = mysqli_query($conn, $sql);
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

    .notice-view-container {
        text-align: center;
        width: 100%;
        padding: 20px;
        background: white;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .notice-view-container h2 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #1e293b;
    }

    .notice-view-table {
        width: 100%;
        border-collapse: collapse;
    }

    .notice-view-table th,
    .notice-view-table td {
        border: 1px solid #e2e8f0;
        padding: 12px 20px;
        text-align: left;
    }

    .notice-view-table th {
        background: #0f172a;
        color: white;
        font-weight: 600;
        text-align: center;
    }

    .notice-view-table td {
        text-align: center;
    }

    .notice-view-table td:nth-child(2) {
        text-align: left;
    }

    .notice-view-table tr:hover {
        background: #f1f5f9;
    }

    .notice-view-link {
        color: #0f172a;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .notice-view-link:hover {
        color: #334155;
        text-decoration: underline;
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
    <div class="notice-view-container">
        <h2>View Notices</h2>
        <table class="notice-view-table">
            <tr>
                <th>SR No</th>
                <th>Notice</th>
                <th>Date</th>
                <th>Display</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['sr']}</td>
                    <td>{$row['notice']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['visible']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>

<div class="footer">
    <p>&copy; 2024 Government Portal. All rights reserved.</p>
</div>
