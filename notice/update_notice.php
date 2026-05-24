<?php
require "../database/db.php";

$notice = "";
$sr = "";

if (isset($_POST['fetch'])) {
    $sr = intval($_POST['sr']);
    $query = "SELECT * FROM notices WHERE sr=$sr";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $notice = $row['notice'];
    } else {
        echo "<p class='notice-update-error'>Notice not found!</p>";
    }
}

if (isset($_POST['update'])) {
    $sr = intval($_POST['sr']);
    $notice = mysqli_real_escape_string($conn, $_POST['notice']);

    // Update Database
    $sql = "UPDATE notices SET notice='$notice' WHERE sr=$sr";
    if (mysqli_query($conn, $sql)) {
        echo "<p class='notice-update-success'>Notice updated successfully!</p>";
    } else {
        echo "<p class='notice-update-error'>Error: " . mysqli_error($conn) . "</p>";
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
    }

    .main-content {
        flex: 1;
    }

    .notice-update-container {
        width: 60%;
        margin: 30px auto;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .notice-update-container h2 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #1e293b;
    }

    .notice-update-container input[type="number"],
    .notice-update-container textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: 5px;
        box-sizing: border-box;
        font-size: 14px;
        font-family: inherit;
    }

    .notice-update-container textarea {
        height: 150px;
        resize: none;
    }

    .notice-update-container button {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: none;
        cursor: pointer;
        color: white;
        background: #28a745;
        border-radius: 5px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .notice-update-container button:hover {
        background: #218838;
    }

    .notice-update-success {
        color: #22c55e;
        font-weight: 600;
        padding: 10px;
        margin-bottom: 15px;
        background: #f0fdf4;
        border-radius: 4px;
    }

    .notice-update-error {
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
    <div class="notice-update-container">
        <h2>Update Notice</h2>
        <form method="POST">
            <input type="number" name="sr" value="<?php echo htmlspecialchars($sr); ?>" placeholder="Enter Notice SR No" required>
            <button type="submit" name="fetch">Fetch Notice</button>
        </form>

        <?php if($notice !== ""): ?>
        <form method="POST">
            <input type="hidden" name="sr" value="<?php echo htmlspecialchars($sr); ?>">
            <textarea name="notice" required><?php echo htmlspecialchars($notice); ?></textarea>
            <button type="submit" name="update">Update Notice</button>
        </form>
        <?php endif; ?>
    </div>
</div>

