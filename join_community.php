<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['community_name'])) {
    die("Invalid request.");
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$user_id = $_SESSION['user_id'];
$community_name = $_POST['community_name'];

// Get community ID
$query = "SELECT id FROM communities WHERE name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $community_name);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Community not found.");
}
$community_id = $result->fetch_assoc()['id'];

// Check if already joined
$check_query = "SELECT * FROM users_communities WHERE user_id = ? AND community_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("ii", $user_id, $community_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    // Not yet joined — insert it
    $insert_query = "INSERT INTO users_communities (user_id, community_id) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ii", $user_id, $community_id);
    if ($insert_stmt->execute()) {
        header("Location: " . $_SERVER['HTTP_REFERER']); // Redirect back to the community page
        exit;
    } else {
        die("Error joining community.");
    }
} else {
    // Already joined — just redirect back
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}