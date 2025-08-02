<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];
$rec_id = $_POST['rec_id'];

$stmt = $conn->prepare("SELECT * FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
$stmt->bind_param("ii", $user_id, $rec_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Unlike
    $del = $conn->prepare("DELETE FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $del->bind_param("ii", $user_id, $rec_id);
    $del->execute();

    $notif_del = $conn->prepare("DELETE FROM notifications WHERE from_user_id = ? AND recommendation_id = ? AND type = 'like'");
    $notif_del->bind_param("ii", $user_id, $rec_id);
    $notif_del->execute();
} else {
    // Like
    $ins = $conn->prepare("INSERT INTO recommendation_favorites (user_id, recommendation_id) VALUES (?, ?)");
    $ins->bind_param("ii", $user_id, $rec_id);
    $ins->execute();
    $owner_stmt = $conn->prepare("SELECT user_id FROM recommendations WHERE id = ?");
    $owner_stmt->bind_param("i", $rec_id);
    $owner_stmt->execute();
    $owner_result = $owner_stmt->get_result();
    $owner = $owner_result->fetch_assoc();

    if ($owner && $owner['user_id'] != $user_id) {
        $notif_stmt = $conn->prepare("
            INSERT INTO notifications (type, from_user_id, to_user_id, recommendation_id)
            VALUES ('like', ?, ?, ?)
        ");
        $notif_stmt->bind_param("iii", $user_id, $owner['user_id'], $rec_id);
        $notif_stmt->execute();

    }
}

http_response_code(200); 
exit;

