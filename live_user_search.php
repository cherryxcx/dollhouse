<?php
session_start();
require 'db.php';

$q = $_GET['q'] ?? '';
$q = trim($q);

if ($q === '') {
    exit;
}

$stmt = $conn->prepare("
    SELECT u.id, u.username, ui.profile_picture 
    FROM users u
    JOIN users_info ui ON u.id = ui.user_id
    WHERE u.username LIKE CONCAT('%', ?, '%')
    LIMIT 10
");
$stmt->bind_param("s", $q);
$stmt->execute();
$results = $stmt->get_result();

while ($user = $results->fetch_assoc()) {
    $doll_id = $user['id'] - 1;
    $already_following_stmt = $conn->prepare("SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?");
    $already_following_stmt->bind_param("ii", $_SESSION['user_id'], $user['id']);
    $already_following_stmt->execute();
    $already_following = $already_following_stmt->get_result()->num_rows > 0;

    echo '<div class="searchrow">';
    echo '<img src="' . htmlspecialchars($user['profile_picture']) . '" alt="Profile Picture">';
    echo '<a href="profile2.php?user=' . $user['id'] . '">@' . htmlspecialchars($user['username']) . '</a>';
    echo '<span>Doll ' . $doll_id . '</span>';

    if ($user['id'] != $_SESSION['user_id']) {
        echo '<form method="POST" action="toggle_follow.php" style="margin: 0;">
            <input type="hidden" name="followed_id" value="' . $user['id'] . '">
            <button type="submit">' . ($already_following ? 'Unfollow' : 'Follow') . '</button>
        </form>';
    }

    echo '</div>';
}
?>
