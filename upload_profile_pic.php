<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];

if (!isset($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
    die("Image upload failed.");
}

// Create uploads folder if it doesn't exist
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$filename = basename($_FILES['profile_picture']['name']);
$target_file = $upload_dir . time() . "_" . $filename;

if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
    die("Image upload failed. Error code: " . $_FILES['profile_picture']['error']);
}

// Save image path to database
$stmt = $conn->prepare("UPDATE users_info SET profile_picture = ? WHERE user_id = ?");
$stmt->bind_param("si", $target_file, $user_id);
if ($stmt->execute()) {
    header("Location: carrd.php"); // Go back to profile page
    exit;
} else {
    die("DB error: " . $stmt->error);
}
?>
