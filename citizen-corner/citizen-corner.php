<?php
require_once '../includes/session.php';
include '../database/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id = $_SESSION['user_id'];
    $full_name = $_POST['fullName'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $category = $_POST['category'];
    $message = $_POST['message'];

    $query = "INSERT INTO feedback_complaints 
    (user_id, full_name, email, mobile, type, subject, description, status, created_at)
    VALUES 
    ('$user_id', '$full_name', '$email', '$mobile', 'feedback', '$category', '$message', 'pending', NOW())";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Feedback submitted successfully'); window.location='track-status.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

}

if(!isset($_SESSION['logged'])){
    header('location:/smartgram-portal/user/login.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Corner - SmartGram Portal</title>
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

        .main-container {
            display: flex;
            min-height: calc(100vh - 70px);
            background: #f8fafc;
        }

        /* Modern Vertical Navigation */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-header {
            padding: 0 30px 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .sidebar-header p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin: 0 20px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            color: #64748b;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .content-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 20px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(30, 58, 138, 0.2);
        }

        .content-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .content-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .form-section {
            padding: 30px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-group label::after {
            content: ' *';
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .rating-stars {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .star {
            font-size: 24px;
            color: #d1d5db;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .star.active {
            color: #fbbf24;
        }

        .declaration {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .declaration input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
        }

        .declaration label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0;
            cursor: pointer;
        }

        .declaration label::after {
            content: none;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .success-message {
            display: none;
            padding: 20px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            border: 1px solid #bbf7d0;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .error-message {
            padding: 12px;
            background: #fef2f2;
            color: #dc2626;
            border-radius: 6px;
            border: 1px solid #fecaca;
            margin-bottom: 16px;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }

            .content {
                padding: 20px;
            }

            .content-header h1 {
                font-size: 2rem;
            }

            .form-section {
                padding: 20px;
            }

            .rating-stars {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .nav-link {
                padding: 12px 16px;
                font-size: 14px;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                font-size: 16px; /* Prevent zoom on iOS */
            }
        }
    </style>
</head>
<body>
    <?php include '../nav.php'; ?>

    <div class="main-container">
        <!-- Modern Vertical Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Citizen Services</h2>
                <p>Connect with us</p>
            </div>
            <ul class="nav-menu">
              <li class="nav-item">
    <a href="#feedback-section" class="nav-link active">
        <i class="fas fa-comments"></i>
        Submit Feedback
    </a>
</li>

<li class="nav-item">
    <a href="complaints.php" class="nav-link">
        <i class="fas fa-exclamation-triangle"></i>
        File Complaint
    </a>
</li>

<li class="nav-item">
    <a href="track-status.php" class="nav-link">
        <i class="fas fa-search"></i>
        Track Status
    </a>
</li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Professional Header -->
            <div class="content-header">
                <h1>Citizen Feedback System</h1>
                <p>Submit your feedback to improve public services</p>
            </div>

            <!-- Feedback Form -->
            <div id="feedback-section" class="form-card">
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i>
                    Your feedback has been submitted successfully!
                </div>

                <form method="POST">
                    <!-- Section 1: Applicant Details -->
                    <div class="form-section">
                        <h3 class="section-title">Applicant Details</h3>

                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="mobile">Mobile Number</label>
                            <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" required>
                        </div>
                    </div>

                    <!-- Section 2: Feedback Details -->
                    <div class="form-section">
                        <h3 class="section-title">Feedback Details</h3>

                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="service">Service Quality</option>
                                <option value="website">Website Experience</option>
                                <option value="staff">Staff Behavior</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="rating">Rating</label>
                            <div class="rating-stars" id="ratingStars">
                                <span class="star" data-rating="1">★</span>
                                <span class="star" data-rating="2">★</span>
                                <span class="star" data-rating="3">★</span>
                                <span class="star" data-rating="4">★</span>
                                <span class="star" data-rating="5">★</span>
                            </div>
                            <input type="hidden" id="rating" name="rating" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Feedback</label>
                            <textarea id="message" name="message" rows="5" placeholder="Please provide detailed feedback..." required></textarea>
                        </div>
                    </div>

                    <!-- Section 3: Declaration -->
                    <div class="form-section">
                        <h3 class="section-title">Declaration</h3>

                        <div class="declaration">
                            <input type="checkbox" id="declaration" name="declaration" required>
                            <label for="declaration">I confirm that the information provided is correct and accurate to the best of my knowledge.</label>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Feedback
                    </button>
                </form>
            </div>
        </div>
    </div>

   <script>
// ⭐ Star Rating (CLEAN VERSION)
const stars = document.querySelectorAll('.star');
const ratingInput = document.getElementById('rating');

stars.forEach((star, index) => {
    star.addEventListener('click', () => {
        const rating = index + 1;
        ratingInput.value = rating;

        // Reset all stars
        stars.forEach(s => s.classList.remove('active'));

        // Highlight selected stars
        for (let i = 0; i < rating; i++) {
            stars[i].classList.add('active');
        }
    });
});


// ✅ Prevent form submit if rating not selected
document.querySelector("form").addEventListener("submit", function(e){
    if(!ratingInput.value){
        alert("Please select a rating ⭐");
        e.preventDefault();
    }
});


// 📱 Mobile number validation
document.getElementById('mobile').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');

    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
});
</script>
</body>
</html>

