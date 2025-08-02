<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("You're not logged in.");
}

$user_id = $_SESSION['user_id'];
$url = trim($_POST['url']);
$category = $_POST['category'];
$note = trim($_POST['note']);
$community_id = $_POST['community_id'];
$save_to_profile = isset($_POST['save_to_profile']); // checkbox

// Check if user has joined this community
$check_stmt = $conn->prepare("SELECT * FROM users_communities WHERE user_id = ? AND community_id = ?");
$check_stmt->bind_param("ii", $user_id, $community_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    die("You haven't joined this community yet.");
}
$note = trim($_POST['note']);
if (strlen($note) > 200) {
    die("Note cannot exceed 200 characters.");
}
$image_url = isset($_POST['image_url']) ? trim($_POST['image_url']) : null;

// Insert the recommendation
$insert_stmt = $conn->prepare("
    INSERT INTO recommendations (user_id, community_id, url, category, note, image_url)
    VALUES (?, ?, ?, ?, ?, ?)
");
$insert_stmt->bind_param("iissss", $user_id, $community_id, $url, $category, $note, $image_url);
$insert_stmt->execute();
$recommendation_id = $conn->insert_id;


// If the user checked "save to profile", insert into favorites
if ($save_to_profile) {
    $fav_stmt = $conn->prepare("
        INSERT INTO recommendation_favorites (user_id, recommendation_id)
        VALUES (?, ?)
    ");
    $fav_stmt->bind_param("ii", $user_id, $recommendation_id);
    $fav_stmt->execute();
}

// Redirect back to recommendations page
header("Location: recommendations.php");
exit;
