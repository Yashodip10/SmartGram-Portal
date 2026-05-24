<?php
include '../database/db.php';
$username=$_SESSION['username'];
if($_GET['key']=='Dashboard'){
    $sql = "SELECT * FROM document_requests WHERE user_id='$username'";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-container {
            width: 100%;
        }

        .dashboard-header {
            margin-bottom: 30px;
            border-bottom: 3px solid #6366F1;
            padding-bottom: 10px;
        }

        .dashboard-header h1 {
            font-size: 32px;
            color: #1F2937;
            font-weight: 700;
        }

        .dashboard-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            overflow: hidden;
            border: 1px solid #E5E7EB;
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .styled-table thead th {
            background-color: #0F172A;
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .styled-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #E5E7EB;
            color: #374151;
        }

        .styled-table tbody tr:hover {
            background-color: #F9FAFB;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #FEF3C7;
            color: #D97706;
        }

        .status-approved {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .status-rejected {
            background-color: #FEE2E2;
            color: #DC2626;
        }

        .action-btn {
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #3730A3, #4F46E5);
            transform: translateY(-1px);
        }

        .action-btn:disabled {
            background: #9CA3AF;
            cursor: not-allowed;
            transform: none;
        }

        .view-btn {
            background: #6B7280;
        }

        .view-btn:hover {
            background: #4B5563;
        }

        .no-requests {
            text-align: center;
            padding: 40px;
            color: #6B7280;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 28px;
            }

            .styled-table {
                font-size: 12px;
            }

            .styled-table thead th,
            .styled-table tbody td {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
        </div>
        <div class="dashboard-content">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                echo "
                <table class='styled-table'>
                    <thead>
                        <tr>
                            <th>Sr</th>
                            <th>Service</th>
                            <th>Requested Date</th>
                            <th>Token No</th>
                            <th>Status</th>
                            <th>Form</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                ";
                $sr = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $form_pdf_url = "http://localhost" . str_replace("C:/xampp/htdocs", "", $row['application_form']);
                    $pdf_url = "http://localhost" . str_replace("C:/xampp/htdocs", "", $row['pdf_file_path']);
                    $view_url = "view_application.php?id=" . urlencode($row['token_no']);

                    $status_class = '';
                    switch (strtolower($row['status'])) {
                        case 'pending':
                            $status_class = 'status-pending';
                            break;
                        case 'approved':
                            $status_class = 'status-approved';
                            break;
                        case 'rejected':
                            $status_class = 'status-rejected';
                            break;
                    }

                    echo "
                        <tr>
                            <td>$sr</td>
                            <td>{$row['service_name']}</td>
                            <td>{$row['requested_date']}</td>
                            <td>{$row['token_no']}</td>
                            <td><span class='status-badge $status_class'>{$row['status']}</span></td>
                            <td><a href='$view_url' class='action-btn view-btn'>View</a></td>
                            <td>";
                  if (strtolower($row['status']) == 'approved') {
    $cert_url = "/smartgram-portal/services/view_certificate.php?token=" . urlencode($row['token_no']);
    echo "<a href='$cert_url' target='_blank' class='action-btn'>Download</a>";
} else {
    echo "<span class='action-btn' style='background: #9CA3AF; cursor: not-allowed;'>Download</span>";
}
                    echo "</td>
                        </tr>
                    ";
                    $sr++;
                }
                echo "
                    </tbody>
                </table>
                ";
            } else {
                echo "<div class='no-requests'>No document requests found.</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>