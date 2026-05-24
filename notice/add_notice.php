<?php
require "../database/db.php";

if (isset($_POST['submit'])) {
    $notice = mysqli_real_escape_string($conn, $_POST['notice']);

    // Insert without file
    $sql = "INSERT INTO notices (notice, file_path) VALUES ('$notice', '')";

    if (mysqli_query($conn, $sql)) {
        echo "<p class='notice-success'>Notice added successfully!</p>";
    } else {
        echo "<p class='notice-error'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<style>
    html, body {
        height: 100%;
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
        font-family: 'Inter', sans-serif;
        background: #f9fafb;
    }

    .main-content {
        flex: 1;
    }

    .notice-form-container {
        width: 60%;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .notice-form-container h2 {
        font-size: 22px;
        margin-bottom: 20px;
        color: #111827;
        text-align: center;
    }

    .notice-form-container textarea {
        width: 100%;
        height: 150px;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        resize: none;
        font-size: 15px;
        font-family: inherit;
        box-sizing: border-box;
    }

    .notice-form-container button {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        font-size: 15px;
        background: #6366f1;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: 500;
        transition: 0.2s;
    }

    .notice-form-container button:hover {
        background: #4f46e5;
    }

    .notice-success {
        color: #22c55e;
        font-weight: 500;
        padding: 10px;
        margin-bottom: 15px;
        text-align: center;
    }

    .notice-error {
        color: #ef4444;
        font-weight: 500;
        padding: 10px;
        margin-bottom: 15px;
        text-align: center;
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
    <div class="notice-form-container">
        <h2>Add New Notice</h2>

        <form action="" method="POST">
            <textarea name="notice" placeholder="Enter Notice" required></textarea>
            <button type="submit" name="submit">Add Notice</button>
        </form>
    </div>
</div>

<div class="footer">
    <p>&copy; 2024 Government Portal. All rights reserved.</p>
</div>