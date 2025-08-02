<?php
session_start();
require 'db.php';

$from_user_id = $_SESSION['user_id'];
$to_user_id = $_POST['followed_id'];

if (!$from_user_id || !$to_user_id) {
    exit("Missing data.");
}

// Check if already following
$stmt = $conn->prepare("SELECT * FROM follows WHERE follower_id = ? AND followed_id = ?");
$stmt->bind_param("ii", $from_user_id, $to_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Unfollow
    $del = $conn->prepare("DELETE FROM follows WHERE follower_id = ? AND followed_id = ?");
    $del->bind_param("ii", $from_user_id, $to_user_id);
    $del->execute();
    echo "unfollowed";
} else {
    // Follow
    $ins = $conn->prepare("INSERT INTO follows (follower_id, followed_id) VALUES (?, ?)");
    $ins->bind_param("ii", $from_user_id, $to_user_id);
    $ins->execute();

    // Insert follow notification
    $type = 'follow';
    $rec_id = null;

   // Check if a follow notification already exists
$check_notif = $conn->prepare("
SELECT id FROM notifications 
WHERE type = 'follow' AND from_user_id = ? AND to_user_id = ?
");
$check_notif->bind_param("ii", $from_user_id, $to_user_id);
$check_notif->execute();
$check_result = $check_notif->get_result();

if ($check_result->num_rows === 0) {
// Only insert if no follow notification exists yet
$type = 'follow';
$rec_id = null;

$notif = $conn->prepare("INSERT INTO notifications (type, from_user_id, to_user_id, recommendation_id) VALUES (?, ?, ?, ?)");
$notif->bind_param("siii", $type, $from_user_id, $to_user_id, $rec_id);
$notif->execute();
}


    echo "followed";
}
?>
