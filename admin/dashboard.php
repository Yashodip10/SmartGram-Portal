<?php
require '../database/db.php';

// marriage

$sql="SELECT COUNT(*) AS total FROM marriage_certificates";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$marriage_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM marriage_certificates WHERE status='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$marriage_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$marriage_pending_persentage=($marriage_total_request > 0) ? (float)($marriage_pendings_request / $marriage_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM marriage_certificates WHERE status='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$marriage_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$marriage_rejected_persentage=($marriage_total_request > 0) ? (float)($marriage_rejected_request / $marriage_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM marriage_certificates WHERE status='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$marriage_approved_request=($row['total']) ? (int)$row['total'] : 0;
$marriage_approved_persentage=($marriage_total_request > 0) ? (float)($marriage_approved_request / $marriage_total_request) * 100 : 0;

// birth

$sql="SELECT COUNT(*) AS total FROM birth_certificates";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$birth_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM birth_certificates WHERE status='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$birth_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$birth_pending_persentage=($birth_total_request > 0) ? (float)($birth_pendings_request / $birth_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM birth_certificates WHERE status='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$birth_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$birth_rejected_persentage=($birth_total_request > 0) ? (float)($birth_rejected_request / $birth_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM birth_certificates WHERE status='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$birth_approved_request=($row['total']) ? (int)$row['total'] : 0;
$birth_approved_persentage=($birth_total_request > 0) ? (float)($birth_approved_request / $birth_total_request) * 100 : 0;


// death

$sql="SELECT COUNT(*) AS total FROM death_certificates";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$death_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM death_certificates WHERE status='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$death_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$death_pending_persentage=($death_total_request > 0) ? (float)($death_pendings_request / $death_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM death_certificates WHERE status='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$death_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$death_rejected_persentage=($death_total_request > 0) ? (float)($death_rejected_request / $death_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM death_certificates WHERE status='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$death_approved_request=($row['total']) ? (int)$row['total'] : 0;
$death_approved_persentage=($death_total_request > 0) ? (float)($death_approved_request / $death_total_request) * 100 : 0;



// residential

$sql="SELECT COUNT(*) AS total FROM residential_certificates";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$residential_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM residential_certificates WHERE status='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$residential_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$residential_pending_persentage=($residential_total_request > 0) ? (float)($residential_pendings_request / $residential_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM residential_certificates WHERE status='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$residential_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$residential_rejected_persentage=($residential_total_request > 0) ? (float)($residential_rejected_request / $residential_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM residential_certificates WHERE status='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$residential_approved_request=($row['total']) ? (int)$row['total'] : 0;
$residential_approved_persentage=($residential_total_request > 0) ? (float)($residential_approved_request / $residential_total_request) * 100 : 0;

// No- Objection

$sql="SELECT COUNT(*) AS total FROM noc_certificates";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$noc_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM noc_certificates WHERE status='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$noc_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$noc_pending_persentage=($noc_total_request > 0) ? (float)($noc_pendings_request / $noc_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM noc_certificates WHERE status='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$noc_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$noc_rejected_persentage=($noc_total_request > 0) ? (float)($noc_rejected_request / $noc_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM noc_certificates WHERE status='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$noc_approved_request=($row['total']) ? (int)$row['total'] : 0;
$noc_approved_persentage=($noc_total_request > 0) ? (float)($noc_approved_request / $noc_total_request) * 100 : 0;



// user

$sql="SELECT COUNT(*) AS total FROM user";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$user_total_request=($row['total']) ? (int)$row['total'] :0;

$sql="SELECT COUNT(*) AS total FROM user WHERE approval='pending'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$user_pendings_request=($row['total']) ? (int)$row['total'] : 0;
$user_pending_persentage=($user_total_request > 0) ? (float)($user_pendings_request / $user_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM user WHERE approval='rejected'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$user_rejected_request=($row['total']) ? (int)$row['total'] : 0;
$user_rejected_persentage=($user_total_request > 0) ? (float)($user_rejected_request / $user_total_request) * 100 : 0;

$sql="SELECT COUNT(*) AS total FROM user WHERE approval='approved'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$user_approved_request=($row['total']) ? (int)$row['total'] : 0;
$user_approved_persentage=($user_total_request > 0) ? (float)($user_approved_request / $user_total_request) * 100 : 0;



?>

<style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        .cards-container{
            width: 100%;
            padding: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 24px;
            background: #f1f5f9;
        }
        .card{
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            transition: box-shadow 0.3s ease, transform 0.2s ease;
            border: 1px solid #e2e8f0;
        }
        .card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
        .card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 16px;
            text-align: center;
        }
        .total-count {
            font-size: 48px;
            font-weight: 700;
            color: #2563eb;
            text-align: center;
            margin-bottom: 20px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        .stat-item {
            font-size: 14px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            background: #f8fafc;
        }
        .stat-item.pending {
            color: #f59e0b;
        }
        .stat-item.approved {
            color: #22c55e;
        }
        .stat-item.rejected {
            color: #ef4444;
        }
    </style>

    <div class="cards-container">
        <div class="card">
            <h3>Marriage Requests</h3>
            <div class="total-count"><?php echo $marriage_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $marriage_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $marriage_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $marriage_rejected_request?></div>
            </div>
        </div>

        <div class="card">
            <h3>Birth Requests</h3>
            <div class="total-count"><?php echo $birth_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $birth_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $birth_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $birth_rejected_request?></div>
            </div>
        </div>

        <div class="card">
            <h3>Death Requests</h3>
            <div class="total-count"><?php echo $death_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $death_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $death_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $death_rejected_request?></div>
            </div>
        </div>

        <div class="card">
            <h3>Residential Requests</h3>
            <div class="total-count"><?php echo $residential_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $residential_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $residential_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $residential_rejected_request?></div>
            </div>
        </div>

        <div class="card">
            <h3>No-Objection Requests</h3>
            <div class="total-count"><?php echo $noc_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $noc_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $noc_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $noc_rejected_request?></div>
            </div>
        </div>

        <div class="card">
            <h3>User Requests</h3>
            <div class="total-count"><?php echo $user_total_request ?></div>
            <div class="stats">
                <div class="stat-item pending">Pending: <?php echo $user_pendings_request?></div>
                <div class="stat-item approved">Approved: <?php echo $user_approved_request?></div>
                <div class="stat-item rejected">Rejected: <?php echo $user_rejected_request?></div>
            </div>
        </div>
    </div>