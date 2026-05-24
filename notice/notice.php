<?php
include '../database/db.php';
require_once '../includes/session.php';
if (!isset($_SESSION['logged'])) {
    header('Location:../user/login.php');
}

$sql = "SELECT * FROM `notices` ORDER BY sr DESC";
$result = mysqli_query($conn, $sql);

// Function to format date
function formatDate($dateString) {
    $date = new DateTime($dateString);
    return $date->format('j F Y') . ' • ' . $date->format('g:i A');
}

// Function to get category type
function getCategoryType($notice) {
    $notice_lower = strtolower($notice);

    if (strpos($notice_lower, 'urgent') !== false || strpos($notice_lower, 'emergency') !== false) {
        return 'urgent';
    } elseif (strpos($notice_lower, 'update') !== false || strpos($notice_lower, 'revision') !== false) {
        return 'update';
    } else {
        return 'general';
    }
}

// Function to get category badge
function getCategoryBadge($notice) {
    $category = getCategoryType($notice);
    
    if ($category === 'urgent') {
        return '<span class="badge badge-urgent">Urgent</span>';
    } elseif ($category === 'update') {
        return '<span class="badge badge-update">Update</span>';
    } else {
        return '<span class="badge badge-general">General</span>';
    }
}

// Function to truncate text
function truncateText($text, $length = 150) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Notices & Announcements</title>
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
            padding: 20px;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Section */
        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 20px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(30, 58, 138, 0.2);
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Search and Filter Section */
        .controls-section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #e2e8f0;
            background: white;
            color: #64748b;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            border-color: #3b82f6;
            background: #3b82f6;
            color: white;
        }

        /* Notices Grid */
        .notices-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        /* Notice Card */
        .notice-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            padding: 24px;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        .notice-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .notice-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #3b82f6;
        }

        .notice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .notice-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.4;
            flex: 1;
            min-width: 0;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-urgent {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-general {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
        }

        .badge-update {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #dcfce7;
        }

        .notice-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .notice-meta i {
            font-size: 12px;
        }

        .notice-description {
            color: #475569;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .notice-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-outline {
            background: white;
            border: 2px solid #3b82f6;
            color: #3b82f6;
        }

        .btn-outline:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .file-not-available {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #dc2626;
            font-size: 14px;
            font-weight: 500;
        }

        .file-not-available i {
            font-size: 16px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            color: #475569;
            font-size: 1.25rem;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #64748b;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #64748b;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: #334155;
        }

        .modal-body {
            padding: 24px;
            max-height: calc(90vh - 140px);
            overflow-y: auto;
        }

        .modal-body iframe {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .notices-grid {
                grid-template-columns: 1fr;
            }

            .header-section {
                padding: 24px 16px;
            }

            .header-section h1 {
                font-size: 2rem;
            }

            .controls-section {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-buttons {
                justify-content: center;
            }

            .notice-card {
                padding: 20px;
            }

            .notice-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .notice-actions {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .header-section h1 {
                font-size: 1.75rem;
            }

            .notice-title {
                font-size: 1.1rem;
            }

            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
        }

        .notice-container {
  max-width: 1100px;
  margin: 40px auto;
}

.notice-card {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.05);
  transition: 0.3s;
}

.notice-card:hover {
  transform: translateY(-5px);
}

.notice-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

.notice-meta {
  font-size: 13px;
  color: #777;
  margin-bottom: 10px;
}

.notice-btn {
  margin-right: 10px;
}

<!-- VIEW BUTTON -->
<a href="notice/uploads/<?php echo $row['pdf_file']; ?>" 
   target="_blank" 
   class="btn btn-outline">
   View Notice
</a>

<!-- DOWNLOAD BUTTON -->
<a href="notice/uploads/<?php echo $row['pdf_file']; ?>" 
   download 
   class="btn btn-primary">
   Download
</a>
    </style>
</head>
<body>
<?php include '../nav.php'; ?>

<div class="container">
    <!-- Header Section -->
    <div class="header-section">
        <h1><i class="fas fa-bullhorn"></i> Official Notices & Announcements</h1>
        <p>Stay updated with latest government announcements</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="controls-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search notices...">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="urgent">Urgent</button>
            <button class="filter-btn" data-filter="general">General</button>
            <button class="filter-btn" data-filter="update">Updates</button>
        </div>
    </div>

    <!-- Notices Grid -->
    <div class="notices-grid" id="noticesContainer">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $file_path = $row['file_path'];
                $web_file_path = "http://localhost" . str_replace("C:/xampp/htdocs", "", $file_path);
                $notice = $row['notice'];
                $date = formatDate($row['date']);
                $category = getCategoryType($notice);
                $badge = getCategoryBadge($notice);
                $short_description = truncateText($notice, 150);
                $notice_id = $row['sr'];
                
                // Check if PDF file exists
                $file_exists = file_exists($file_path);
                $file_name = basename($file_path);

                echo "
                <div class='notice-card' data-category='$category'>
                    <div class='notice-header'>
                        <h3 class='notice-title'>$notice</h3>
                        $badge
                    </div>
                    <div class='notice-meta'>
                        <i class='fas fa-calendar-alt'></i>
                        <span>$date</span>
                    </div>
                    <div class='notice-description'>
                        $short_description
                    </div>
                    <div class='notice-actions'>";
                
                if ($file_exists) {
                    echo "
                        <a href='$web_file_path' class='btn btn-outline' target='_blank'>
                            <i class='fas fa-eye'></i> View PDF
                        </a>
                        <a href='$web_file_path' class='btn btn-primary' download='$file_name'>
                            <i class='fas fa-download'></i> Download
                        </a>";
                } else {
                  
                }
                
                echo "
                    </div>
                </div>
                ";
            }
        } else {
            echo "
            <div class='empty-state'>
                <i class='fas fa-bullhorn'></i>
                <h3>Currently no notices available</h3>
                <p>Please check back later for new announcements.</p>
            </div>
            ";
        }
        ?>
    </div>
</div>

<!-- Modal for PDF Preview -->
<div id="pdfModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Notice Preview</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <iframe id="pdfViewer" src="" title="PDF Preview"></iframe>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const noticeCards = document.querySelectorAll('.notice-card');

    noticeCards.forEach(card => {
        const title = card.querySelector('.notice-title').textContent.toLowerCase();
        const description = card.querySelector('.notice-description').textContent.toLowerCase();

        if (title.includes(searchTerm) || description.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        this.classList.add('active');

        const filter = this.getAttribute('data-filter');
        const noticeCards = document.querySelectorAll('.notice-card');

        noticeCards.forEach(card => {
            if (filter === 'all') {
                card.style.display = 'block';
            } else {
                const category = card.getAttribute('data-category');
                if (category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    });
});

// Modal functionality
function openModal(pdfUrl) {
    document.getElementById('pdfViewer').src = pdfUrl;
    document.getElementById('pdfModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('pdfModal').style.display = 'none';
    document.getElementById('pdfViewer').src = '';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('pdfModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Keyboard navigation for modal
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>

</body>
</html>
