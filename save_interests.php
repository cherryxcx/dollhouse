<?php
session_start();
require 'db.php'; // make sure this file sets up your $conn or $mysqli variable

if (!isset($_SESSION['user_id'])) {
    die("You're not logged in.");
}

$user_id = $_SESSION['user_id'];

// Get the 4 interests safely
$interest1 = trim($_POST['interest1'] ?? '');
$interest2 = trim($_POST['interest2'] ?? '');
$interest3 = trim($_POST['interest3'] ?? '');
$interest4 = trim($_POST['interest4'] ?? '');

// Check if all 4 are provided
if (empty($interest1) || empty($interest2) || empty($interest3) || empty($interest4)) {
    die("Please provide exactly 4 interests.");
}

// Combine into one string
$interests = "$interest1, $interest2, $interest3, $interest4";

// Save to database
$stmt = $conn->prepare("UPDATE users_info SET interests = ? WHERE user_id = ?");
$stmt->bind_param("si", $interests, $user_id);

if ($stmt->execute()) {
    header("Location: carrd.php"); // redirect back to profile
    exit;
} else {
    die("Error saving interests: " . $stmt->error);
}
?>
