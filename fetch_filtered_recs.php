<?php
session_start();
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$categories = $data['categories'] ?? [];
$community = $data['community'] ?? '';

if (!$community) {
    http_response_code(400);
    exit("Missing community.");
}

// Get community ID
$stmt = $conn->prepare("SELECT id FROM communities WHERE name = ?");
$stmt->bind_param("s", $community);
$stmt->execute();
$res = $stmt->get_result();
$community_id = $res->fetch_assoc()['id'] ?? null;

if (!$community_id) {
    http_response_code(404);
    exit("Community not found.");
}

$user_id = $_SESSION['user_id'];

if (!empty($categories)) {
    $placeholders = implode(',', array_fill(0, count($categories), '?'));
    $types = str_repeat('s', count($categories));
    $params = array_merge([$community_id], $categories);

    $query = "
        SELECT r.*, u.username 
        FROM recommendations r
        JOIN users u ON r.user_id = u.id
        WHERE r.community_id = ? AND r.category IN ($placeholders)
        ORDER BY r.created_at DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i$types", ...$params);
} else {
    // no filters, return all
    $stmt = $conn->prepare("
        SELECT r.*, u.username 
        FROM recommendations r
        JOIN users u ON r.user_id = u.id
        WHERE r.community_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->bind_param("i", $community_id);
}

$stmt->execute();
$recs = $stmt->get_result();

while ($rec = $recs->fetch_assoc()):
    // Like/fav checks
    $like_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
    $like_check->bind_param("ii", $user_id, $rec['id']);
    $like_check->execute();
    $liked = $like_check->get_result()->num_rows > 0;

    $fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $fav_check->bind_param("ii", $user_id, $rec['id']);
    $fav_check->execute();
    $favorited = $fav_check->get_result()->num_rows > 0;
?>

<div class="rec-card2">
    <p class="rec-user"><a class="hrefprof" href="profile2.php?user=<?= $rec['user_id'] ?>">@<?= htmlspecialchars($rec['username']) ?></a></p>
    <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
    <div class="imgrekk"><img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="Item image" class="rec-img"></div>
    <div class="linkie">
        <a class="affl" href="about.php">(may be an affiliate link)</a>
        <a class="fkgb" href="<?= htmlspecialchars($rec['url']) ?>" target="_blank">Link</a>
    </div>
    <div class="kun"><h3 class="rekk3"><span class="hihi">Note:</span> <?= htmlspecialchars($rec['note']) ?></h3></div>
    <div class="reaction-buttons" data-recid="<?= $rec['id'] ?>">
        <button class="like-btn" data-liked="<?= $liked ? '1' : '0' ?>">
            <i class="<?= $liked ? 'fa-solid' : 'fa-regular' ?> fa-heart" style="font-size: 1.3em;"></i>
        </button>
        <button class="fav-btn" data-favorited="<?= $favorited ? '1' : '0' ?>">
            <i class="<?= $favorited ? 'fa-solid' : 'fa-regular' ?> fa-star" style="font-size: 1.3em;"></i>
        </button>
    </div>
</div>

<?php endwhile; ?>
