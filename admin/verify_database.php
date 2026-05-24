<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "smart";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT service_type, COUNT(*) as cnt FROM applications GROUP BY service_type");
echo "✓ Applications table exists\n";
echo "Application count by service type:\n";
while ($row = $result->fetch_assoc()) {
    echo "  " . ucfirst($row['service_type']) . ": " . $row['cnt'] . "\n";
}

$total = $conn->query("SELECT COUNT(*) as cnt FROM applications")->fetch_assoc()['cnt'];
echo "Total applications: $total\n";

$conn->close();
?>
