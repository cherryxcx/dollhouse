<?php
session_start();
require 'db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id']) || !isset($_POST['community_name']) || !isset($_POST['action'])) {
    die("Invalid request.");
}

$user_id = $_SESSION['user_id'];
$community_name = $_POST['community_name'];
$action = $_POST['action'];

// Get the community ID
$stmt = $conn->prepare("SELECT id FROM communities WHERE name = ?");
$stmt->bind_param("s", $community_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Community not found.");
}

$community_id = $result->fetch_assoc()['id'];

// JOIN
if ($action === 'join') {
    $stmt = $conn->prepare("INSERT IGNORE INTO users_communities (user_id, community_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $community_id);
    $stmt->execute();
}

// LEAVE
if ($action === 'leave') {
    $stmt = $conn->prepare("DELETE FROM users_communities WHERE user_id = ? AND community_id = ?");
    $stmt->bind_param("ii", $user_id, $community_id);
    $stmt->execute();
}

// Go back to the community page
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
