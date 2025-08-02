<?php
session_start();
require 'db.php';

$logged_in_user_id = $_SESSION['user_id'] ?? null;
$user_id = $_GET['user'] ?? null;
$comm_id = $_GET['comm'] ?? null;

if (!$user_id || !$comm_id || !$logged_in_user_id) {
    http_response_code(400);
    exit("Invalid request.");
}

$stmt = $conn->prepare("
    SELECT r.*, u.username, u.id AS user_id
    FROM recommendations r
    JOIN users u ON r.user_id = u.id
    WHERE r.user_id = ? AND r.community_id = ?
");
$stmt->bind_param("ii", $user_id, $comm_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="rec-wrapper2">
<?php while ($rec = $result->fetch_assoc()): ?>
    <?php
    // Check if user liked this recommendation
    $like_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
    $like_check->bind_param("ii", $logged_in_user_id, $rec['id']);
    $like_check->execute();
    $liked = $like_check->get_result()->num_rows > 0;

    // Check if user favorited this recommendation
    $fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $fav_check->bind_param("ii", $logged_in_user_id, $rec['id']);
    $fav_check->execute();
    $favorited = $fav_check->get_result()->num_rows > 0;
    ?>
    
    <div class="rec-card3">
        <a href="profile2.php?user=<?= $rec['user_id'] ?>" class="rec-user">@<?= htmlspecialchars($rec['username']) ?></a>
        <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
        <div class="imgrekk">
            <img src="<?= htmlspecialchars($rec['image_url']) ?>" class="rec-img" alt="Recommendation Image">
        </div>
        <div class="linkie">
            <a class="affl" href="about.php" target="_blank">(may be an affiliate link)</a>
            <a class="fkgb" href="<?= htmlspecialchars($rec['url']) ?>" target="_blank">Link</a>
        </div>
        <div class="kun">
            <h3 class="rekk3"><span class="hihi">Note:</span> <?= htmlspecialchars($rec['note']) ?></h3>
        </div>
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
</div>

<script>
    document.querySelectorAll(".like-btn").forEach(button => {
    button.addEventListener("click", async function () {
        const wrapper = this.closest(".reaction-buttons");
        const rec_id = wrapper.dataset.recid;
        const icon = this.querySelector("i");
        const liked = this.dataset.liked === "1";

        // Toggle icon classes
        icon.classList.remove(liked ? "fa-solid" : "fa-regular");
        icon.classList.add(liked ? "fa-regular" : "fa-solid");

        // Update the dataset
        this.dataset.liked = liked ? "0" : "1";

        // Send request
        await fetch("toggle_like.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `rec_id=${rec_id}`
        });
    });
});

document.querySelectorAll(".fav-btn").forEach(button => {
    button.addEventListener("click", async function () {
        const wrapper = this.closest(".reaction-buttons");
        const rec_id = wrapper.dataset.recid;
        const icon = this.querySelector("i");
        const favorited = this.dataset.favorited === "1";

        icon.classList.toggle("fa-solid", !favorited);
        icon.classList.toggle("fa-regular", favorited);
        this.dataset.favorited = favorited ? "0" : "1";

        await fetch("toggle_favorite.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `rec_id=${rec_id}`
        });
    });
});


</script>
