<?php
include '../database/db.php';
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];

$full_name = $data['fullName'];
$email = $data['email'];
$mobile = $data['mobile'];
$type = $data['type'];
$subject = $data['subject'];
$description = $data['description'];

$reference_id = "CMP" . time();

$query = "INSERT INTO feedback_complaints 
(user_id, full_name, email, mobile, type, subject, description, reference_id)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ssssssss", $user_id, $full_name, $email, $mobile, $type, $subject, $description, $reference_id);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "reference_id" => $reference_id
]);
?>