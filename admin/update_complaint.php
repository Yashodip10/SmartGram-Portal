<?php
require_once '../includes/session.php';
include '../database/db.php';

if(!isset($_SESSION['logged'])){
    header('location:login.php');
    exit;
}

$id = $_POST['id'];
$status = $_POST['status'];

$query = "UPDATE feedback_complaints SET status=? WHERE id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("si", $status, $id);

if($stmt->execute()){
   echo "success";
    exit;
}else{
    echo "Update failed";
}
?>