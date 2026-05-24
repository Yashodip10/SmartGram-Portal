<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "smart";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Drop and recreate applications table for clean migration
$conn->query("DROP TABLE IF EXISTS applications");

// Create applications table
$sql = "CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(255) NOT NULL,
    service_type ENUM('birth','death','marriage','noc','senior_citizen') NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    details LONGTEXT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_service_type (service_type),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
)";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'applications' created\n";
} else {
    die("✗ Error creating table: " . $conn->error);
}

// BIRTH CERTIFICATES MIGRATION
$check = $conn->query("SHOW TABLES LIKE 'birth_certificates'");
if ($check && $check->num_rows > 0) {
    $result = $conn->query("SELECT * FROM birth_certificates");
    while ($row = $result->fetch_assoc()) {
        $details = json_encode([
            'sex' => $row['sex'],
            'date_of_birth' => $row['date_of_birth'],
            'place_of_birth' => $row['place_of_birth'],
            'village_of_birth' => $row['village_of_birth'],
            'birth_tal' => $row['birth_tal'],
            'birth_dist' => $row['birth_dist'],
            'name_of_mother' => $row['name_of_mother'],
            'name_of_father' => $row['name_of_father'],
            'father_aadhar_no' => $row['father_aadhar_no'],
            'mother_aadhar_no' => $row['mother_aadhar_no'],
            'permanent_address' => $row['permanent_address'],
            'pin_code' => $row['pin_code'],
            'mobile_no' => $row['mobile_no'],
            'remarks' => $row['remarks'],
            'issue_date' => $row['issue_date'],
            'pdf_file' => $row['pdf_file'],
            'token_no' => $row['token_no'],
            'application_form' => $row['application_form']
        ]);
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, service_type, full_name, details, status, created_at) VALUES (?, 'birth', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $row['user_id'], $row['name_of_child'], $details, $row['status'], $row['requested_date']);
        $stmt->execute();
        $stmt->close();
    }
    echo "✓ Migrated birth_certificates\n";
}

// DEATH CERTIFICATES MIGRATION
$check = $conn->query("SHOW TABLES LIKE 'death_certificates'");
if ($check && $check->num_rows > 0) {
    $result = $conn->query("SELECT * FROM death_certificates");
    while ($row = $result->fetch_assoc()) {
        $details = json_encode([
            'gender' => $row['gender'],
            'date_of_death' => $row['date_of_death'],
            'place_of_death' => $row['place_of_death'],
            'father_or_husband_name' => $row['father_or_husband_name'],
            'age' => $row['age'],
            'address_at_death' => $row['address_at_death'],
            'permanent_address' => $row['permanent_address'],
            'registration_no' => $row['registration_no'],
            'registration_date' => $row['registration_date'],
            'remarks' => $row['remarks'],
            'date_of_issue' => $row['date_of_issue'],
            'pdf_file_path' => $row['pdf_file_path'],
            'application_form' => $row['application_form'],
            'token_no' => $row['token_no']
        ]);
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, service_type, full_name, details, status, created_at) VALUES (?, 'death', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $row['user_id'], $row['name'], $details, $row['status'], $row['requested_date']);
        $stmt->execute();
        $stmt->close();
    }
    echo "✓ Migrated death_certificates\n";
}

// MARRIAGE CERTIFICATES MIGRATION
$check = $conn->query("SHOW TABLES LIKE 'marriage_certificates'");
if ($check && $check->num_rows > 0) {
    $result = $conn->query("SELECT * FROM marriage_certificates");
    while ($row = $result->fetch_assoc()) {
        $full_name = $row['husband_name'] . " & " . $row['wife_name'];
        $details = json_encode([
            'husband_name' => $row['husband_name'],
            'husband_village' => $row['husband_village'],
            'husband_tal' => $row['husband_tal'],
            'husband_dist' => $row['husband_dist'],
            'husband_father_name' => $row['husband_father_name'],
            'wife_name' => $row['wife_name'],
            'wife_village' => $row['wife_village'],
            'wife_tal' => $row['wife_tal'],
            'wife_dist' => $row['wife_dist'],
            'wife_father_name' => $row['wife_father_name'],
            'solemnized_date' => $row['solemnized_date'],
            'place' => $row['place'],
            'issue_date' => $row['issue_date'],
            'husband_image' => $row['husband_image'],
            'wife_image' => $row['wife_image'],
            'qr_code' => $row['qr_code'],
            'pdf_file_path' => $row['pdf_file_path'],
            'application_form' => $row['application_form'],
            'token_no' => $row['token_no']
        ]);
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, service_type, full_name, details, status, created_at) VALUES (?, 'marriage', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $row['user_id'], $full_name, $details, $row['status'], $row['requested_date']);
        $stmt->execute();
        $stmt->close();
    }
    echo "✓ Migrated marriage_certificates\n";
}

// NOC CERTIFICATES MIGRATION
$check = $conn->query("SHOW TABLES LIKE 'noc_certificates'");
if ($check && $check->num_rows > 0) {
    $result = $conn->query("SELECT * FROM noc_certificates");
    while ($row = $result->fetch_assoc()) {
        $details = json_encode([
            'father_husband_name' => $row['father_husband_name'],
            'date_of_birth' => $row['date_of_birth'],
            'gender' => $row['gender'],
            'full_address' => $row['full_address'],
            'village' => $row['village'],
            'district' => $row['district'],
            'state' => $row['state'],
            'pin_code' => $row['pin_code'],
            'purpose' => $row['purpose'],
            'purpose_details' => $row['purpose_details'],
            'identity_proof_type' => $row['identity_proof_type'],
            'identity_proof_path' => $row['identity_proof_path'],
            'issue_date' => $row['issue_date'],
            'pdf_file_path' => $row['pdf_file_path'],
            'application_form' => $row['application_form'],
            'token_no' => $row['token_no']
        ]);
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, service_type, full_name, details, status, created_at) VALUES (?, 'noc', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $row['user_id'], $row['full_name'], $details, $row['status'], $row['request_date']);
        $stmt->execute();
        $stmt->close();
    }
    echo "✓ Migrated noc_certificates\n";
}

// SENIOR CITIZEN CERTIFICATES MIGRATION
$check = $conn->query("SHOW TABLES LIKE 'senior_citizen_certificates'");
if ($check && $check->num_rows > 0) {
    $result = $conn->query("SELECT * FROM senior_citizen_certificates");
    while ($row = $result->fetch_assoc()) {
        $details = json_encode([
            'date_of_birth' => $row['date_of_birth'],
            'age' => $row['age'],
            'gender' => $row['gender'],
            'father_or_husband_name' => $row['father_or_husband_name'],
            'full_address' => $row['full_address'],
            'village_town_city' => $row['village_town_city'],
            'taluka' => $row['taluka'],
            'district' => $row['district'],
            'pin_code' => $row['pin_code'],
            'identity_proof_type' => $row['identity_proof_type'],
            'id_document_no' => $row['id_document_no'],
            'age_proof_type' => $row['age_proof_type'],
            'age_document_no' => $row['age_document_no'],
            'sign' => $row['sign'],
            'date_of_issue' => $row['date_of_issue'],
            'pdf_file' => $row['pdf_file'],
            'application_form' => $row['application_form'],
            'token_no' => $row['token_no']
        ]);
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, service_type, full_name, details, status, created_at) VALUES (?, 'senior_citizen', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $row['user_id'], $row['full_name'], $details, $row['status'], $row['requested_date']);
        $stmt->execute();
        $stmt->close();
    }
    echo "✓ Migrated senior_citizen_certificates\n";
}

echo "✓ Database migration complete\n";
$conn->close();
?>
