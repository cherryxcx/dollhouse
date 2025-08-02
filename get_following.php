<?php
require 'db.php';

$user_id = $_GET['user_id'] ?? null;

$stmt = $conn->prepare("
  SELECT u.id, u.username, ui.profile_picture
  FROM follows f
  JOIN users u ON f.followed_id = u.id
  JOIN users_info ui ON u.id = ui.user_id
  WHERE f.follower_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 0) {
    echo "<p class='empty-follow'>No users found.</p>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='user-row'>";
        echo "<img src='" . htmlspecialchars($row['profile_picture']) . "' class='mini-avatar' />";
// Fix the malformed anchor tag - remove the single quote after username
        echo "<a href='profile2.php?user=" . $row['id'] . "' class='atag3'>@" . htmlspecialchars($row['username']) . "</a>";
        echo "</div>";
    }
}
