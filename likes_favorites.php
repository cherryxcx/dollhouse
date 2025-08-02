<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
require 'db.php';


if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="fash2.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sixtyfour+Convergence&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Monsieur+La+Doulaise&family=Sixtyfour+Convergence&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Miss+Fajardose&family=Monsieur+La+Doulaise&family=Sixtyfour+Convergence&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>



<header>
    <a href="profile.php" class="logo">Doll House</a>
    <div class="menuToggle"></div>
    <nav>
        <ul>
        <li class="search-li">
  <a class="a2">Search <span class="mimi">&#9660;</span></a>
  <div class="searchdropdown">
    <input class="searchinput" type="text" id="usersearch" placeholder="Search by username or Doll id..." autocomplete="off" />
    <div id="searchresults" class="searchboxie" style="display:none;"></div>
  </div>
</li>

            <li><a class="a2">Styles <span class="mimi">&#9660;</span></a>

        
 
                 <ul>
                    <li><a href="Coquette.php" class="a3">coquette</a></li>
                    <li><a href="Goth.php"class="a3">goth</a></li>
                    <li><a href="Y2K.php" class="a3">y2k</a></li>
                    <li><a class="a3" href="allstyles.php">see all</a></li>
</ul>
            </li>
            <li><a href="about.php"class="a2">About</a></li>

            <li class="droppie">
            <a class="a2">Notifications <span class="mimi">&#9660;</span></a>
    <div class="notif-box">
        <?php
        $stmt = $conn->prepare("
            SELECT n.type, n.created_at, u.username, ui.profile_picture, r.image_url, r.id AS rec_id, u.id AS liker_id
            FROM notifications n
            JOIN users u ON n.from_user_id = u.id
            JOIN users_info ui ON u.id = ui.user_id
            LEFT JOIN recommendations r ON n.recommendation_id = r.id
            WHERE n.to_user_id = ?
            ORDER BY n.created_at DESC
            LIMIT 10
        ");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $notifs = $stmt->get_result();

        while ($notif = $notifs->fetch_assoc()):
            $type = $notif['type'];
            if ($type === 'follow') {
                $message = "has followed you!";
            } elseif ($type === 'like') {
                $message = "liked your recommendation";
            } elseif ($type === 'favorite') {
                $message = "bookmarked your recommendation";
            }
        ?>
        <div class="notif-row">
            <a class="notif-user" href="profile2.php?user=<?= htmlspecialchars($notif['liker_id']) ?>">
                <img src="<?= htmlspecialchars($notif['profile_picture']) ?>" class="smallpic" />
                @<?= htmlspecialchars($notif['username']) ?>
            </a>
            <span class="notifshyt"><?= $message ?></span>
            <?php if (!empty($notif['created_at'])): ?>
    <span class="notif-time"><?= date("M j, g:i A", strtotime($notif['created_at'])) ?></span>
<?php else: ?>
    <span class="notif-time">Unknown time</span>
<?php endif; ?>

            <?php if ($type === 'follow'): ?>
                <?php
                $check = $conn->prepare("SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?");
                $check->bind_param("ii", $_SESSION['user_id'], $notif['liker_id']);
                $check->execute();
                $already_follows = $check->get_result()->num_rows > 0;
                ?>

                <?php if (!$already_follows): ?>
                    <button type="button" class="followback" data-user="<?= $notif['liker_id'] ?>">Follow back?</button>
                <?php endif; ?>
            <?php elseif ($type !== 'follow' && isset($notif['image_url'])): ?>
                <img src="<?= htmlspecialchars($notif['image_url']) ?>" alt="item" class="notif-img">
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>
</li>



            <li><a class="a2">Profile <span class="mimi">&#9660;</span></a>
                  <ul>
                    <li><a href="carrd.php" class="a3">check your profile!</a></li>
                    <li><a href="communities.php" class="a3">communities joined</a></li>
                    <li><a href="recommendations.php" class="a3">recommendations uploaded</a></li>
                    <li><a href="likes_favorites.php"class="a3">likes and favorites</a></li>
                    <li><a href="logout.php"class="a3">log out :(</a></li>
                  </ul>
            </li>
        </ul>
    </nav>
</header>

<?php


$user_id = $_SESSION['user_id'];


$likes_stmt = $conn->prepare("
    SELECT r.*, u.username 
    FROM recommendation_likes rl
    JOIN recommendations r ON rl.recommendation_id = r.id
    JOIN users u ON r.user_id = u.id
    WHERE rl.user_id = ?
    ORDER BY r.id DESC
");
$likes_stmt->bind_param("i", $user_id);
$likes_stmt->execute();
$likes = $likes_stmt->get_result();

$fav_stmt = $conn->prepare("
    SELECT r.*, u.username 
    FROM recommendation_favorites rf
    JOIN recommendations r ON rf.recommendation_id = r.id
    JOIN users u ON r.user_id = u.id
    WHERE rf.user_id = ?
    ORDER BY r.id DESC
");

$fav_stmt->bind_param("i", $user_id);
$fav_stmt->execute();
$favorites = $fav_stmt->get_result();
?>

<div class="secdiv">
    <h1 class="sectiontitle">Likes and Favorites</h1>
    <h6 class="looki">(look at the recommendations you've liked or bookmarked!)</h6>
</div>

<div class="tappie">
<div class="tabbuttons">
    <button id="showLikes" class="tactive active">Likes</button>
    <button id="showFavorites" class="tactive">Favorites</button>
</div>
</div>


<?php if ($likes->num_rows === 0): ?>
    <p class="looki">you haven’t liked anything yet!</p>
<?php endif; ?>


<div id="likesSection" class="recsection">

<?php while ($rec = $likes->fetch_assoc()): ?>
    <?php
$liked_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
$liked_check->bind_param("ii", $_SESSION['user_id'], $rec['id']);
$liked_check->execute();
$liked = $liked_check->get_result()->num_rows > 0;

$fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
$fav_check->bind_param("ii", $_SESSION['user_id'], $rec['id']);
$fav_check->execute();
$favorited = $fav_check->get_result()->num_rows > 0;
?>
    <div class="rec-card2">
        <p class="rec-user"><a class="hrefprof" href="profile2.php?user=<?= htmlspecialchars($rec['user_id']) ?>">user: @<?= htmlspecialchars($rec['username']) ?></a></p>
        <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
        <div class="imgrekk">
            <img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="item" class="rec-img">
        </div>
        <div class="linkie">
            <a class="affl" href="about.php">(may be an affiliate link)</a>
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


<?php if ($favorites->num_rows === 0): ?>
    <p class="looki2">you haven’t bookmarked anything yet!</p>
<?php endif; ?>


<div id="favoritesSection" class="recsection" style="display: none;">

<?php while ($rec = $favorites->fetch_assoc()): ?>
    <?php
$liked_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
$liked_check->bind_param("ii", $_SESSION['user_id'], $rec['id']);
$liked_check->execute();
$liked = $liked_check->get_result()->num_rows > 0;

$fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
$fav_check->bind_param("ii", $_SESSION['user_id'], $rec['id']);
$fav_check->execute();
$favorited = $fav_check->get_result()->num_rows > 0;
?>
    <div class="rec-card2">
        <p class="rec-user"><a class="hrefprof" href="profile2.php?user=<?= htmlspecialchars($rec['user_id']) ?>">user: @<?= htmlspecialchars($rec['username']) ?></a></p>
        <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
        <div class="imgrekk">
            <img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="item" class="rec-img">
        </div>
        <div class="linkie">
            <a class="affl" href="about.php">(may be an affiliate link)</a>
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

        // Toggle icon class
        icon.classList.toggle("fa-solid", !liked);
        icon.classList.toggle("fa-regular", liked);
        this.dataset.liked = liked ? "0" : "1";

        // Send POST to PHP without reloading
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




document.getElementById('showLikes').addEventListener('click', function () {
  document.getElementById('likesSection').style.display = 'grid';
  document.getElementById('favoritesSection').style.display = 'none';
  document.querySelectorAll('.tactive').forEach(btn => btn.classList.remove('active'));
  this.classList.add('active');
});

document.getElementById('showFavorites').addEventListener('click', function () {
  document.getElementById('favoritesSection').style.display = 'grid';
  document.getElementById('likesSection').style.display = 'none';
  document.querySelectorAll('.tactive').forEach(btn => btn.classList.remove('active'));
  this.classList.add('active');
});


document.getElementById('usersearch').addEventListener('input', function () {
  const query = this.value.trim();
  const resultsBox = document.getElementById('searchresults');

  if (query.length === 0) {
    resultsBox.style.display = 'none';
    resultsBox.innerHTML = '';
    return;
  }

  fetch('search_users.php?q=' + encodeURIComponent(query))
    .then(res => res.json())
    .then(users => {
      resultsBox.style.display = 'flex';

      if (users.length === 0) {
        resultsBox.innerHTML = '<div class="searchrow3">There is no user with this username/Doll id</div>';
        return;
      }


      resultsBox.innerHTML = users.map(user => {
  const isCurrentUser = user.user_id == <?= json_encode($_SESSION['user_id']) ?>;
  const followText = user.is_following ? "Unfollow" : "Follow";
  return `
    <div class="searchrow" data-user-id="${user.user_id}">
    <div class="imgdiv">
      <img class="profimg" src="${user.profile_picture}" alt="pfp">
      </div>
      <div class="maxwidtth">
      <a class="sername" href="profile2.php?user=${user.user_id}">@${user.username}</a>
      </div>
      <div class="spanid">
      <span class="searchdollid">Doll ${user.doll_id}</span>
      </div>
      <div class="flexend">
      ${!isCurrentUser ? `<button class="follow-btn2" data-user="${user.user_id}">${followText}</button>` : ''}      </div>
    </div>
  `;
}).join('');

      attachFollowListeners(); // Attach events to the new buttons
    });
});

function attachFollowListeners() {
  document.querySelectorAll(".follow-btn2").forEach(button => {
    button.addEventListener("click", async () => {
      const followedId = button.dataset.user;

      const response = await fetch('toggle_follow.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `followed_id=${followedId}`
      });

      const result = await response.text();

      if (result === 'followed') {
        button.textContent = 'Unfollow';
      } else if (result === 'unfollowed') {
        button.textContent = 'Follow';
      } else {
        console.error('Unexpected response:', result);
      }
    });
  });
}


document.querySelector('.follow')?.addEventListener('click', async function () {
  const followedId = this.dataset.user;

  const response = await fetch('toggle_follow.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `followed_id=${followedId}`
  });

  const result = await response.text();

  if (result === 'followed') {
    this.textContent = 'Unfollow';
  } else if (result === 'unfollowed') {
    this.textContent = 'Follow';
  } else {
    console.error('Unexpected response:', result);
  }
});

document.querySelectorAll('.followback').forEach(button => {
  button.addEventListener('click', async () => {
    const followedId = button.dataset.user;

    try {
      const response = await fetch('toggle_follow.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `followed_id=${followedId}`
      });

      const result = await response.text();

      if (result === 'followed') {
        button.textContent = 'Following';
        button.disabled = true;  // Optional: disable the button
        button.classList.add('disabled-follow'); // Optional: add style
      } else if (result === 'unfollowed') {
        button.textContent = 'Follow back?';
        button.disabled = false;
        button.classList.remove('disabled-follow');
      } else {
        console.error('Unexpected response:', result);
      }
    } catch (err) {
      console.error('Follow request failed', err);
    }
  });
});

</script>

