<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "smart";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check for old tables
$old_tables = [
    'birth_certificates',
    'death_certificates',
    'marriage_certificates',
    'noc_certificates',
    'senior_citizen_certificates'
];

foreach ($old_tables as $table) {
    $check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($check && $check->num_rows > 0) {
        echo "Table: $table\n";
        $desc = $conn->query("DESCRIBE $table");
        if ($desc) {
            while ($row = $desc->fetch_assoc()) {
                echo "  - " . $row['Field'] . " (" . $row['Type'] . ")\n";
            }
        }
        echo "\n";
    }
}

$conn->close();
?>
