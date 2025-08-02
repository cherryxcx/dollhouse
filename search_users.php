<?php
require 'db.php';
session_start();

$logged_in_user_id = $_SESSION['user_id'] ?? null;
$query = trim($_GET['q'] ?? '');

if (!$logged_in_user_id || $query === '') {
    echo json_encode([]);
    exit;
}

$searchTerm = "%$query%";
$dollId = intval($query); // if it's a number, it will match user.id

$stmt = $conn->prepare("
    SELECT u.id AS user_id, u.username, ui.profile_picture,
           EXISTS (
               SELECT 1 FROM follows f 
               WHERE f.follower_id = ? AND f.followed_id = u.id
           ) AS is_following
    FROM users u
    JOIN users_info ui ON u.id = ui.user_id
    WHERE u.username LIKE ? OR (u.id - 1) = ?
");

$stmt->bind_param("isi", $logged_in_user_id, $searchTerm, $dollId);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $row['doll_id'] = $row['user_id'] - 1; // Add Doll ID for frontend use
    $users[] = $row;
}

echo json_encode($users);
