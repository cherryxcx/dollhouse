<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: loggie.php");
    exit;
}

$user_id = $_SESSION['user_id']; 

$query = "SELECT c.name FROM communities c 
          JOIN users_communities uc ON c.id = uc.community_id 
          WHERE uc.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();


$follow_stmt = $conn->prepare("SELECT followed_id FROM follows WHERE follower_id = ?");
$follow_stmt->bind_param("i", $_SESSION['user_id']);
$follow_stmt->execute();
$follow_result = $follow_stmt->get_result();

$followed_ids = [];
while ($row = $follow_result->fetch_assoc()) {
    $followed_ids[] = $row['followed_id'];
}


$comm_stmt = $conn->prepare("SELECT community_id FROM users_communities WHERE user_id = ?");
$comm_stmt->bind_param("i", $_SESSION['user_id']);
$comm_stmt->execute();
$comm_result = $comm_stmt->get_result();

$joined_communities = [];
while ($row = $comm_result->fetch_assoc()) {
    $joined_communities[] = $row['community_id'];
}



$placeholders_followed = implode(',', array_fill(0, count($followed_ids), '?'));
$placeholders_comm = implode(',', array_fill(0, count($joined_communities), '?'));

$sql = "SELECT r.*, u.username, c.name AS community_name 
        FROM recommendations r 
        JOIN users u ON r.user_id = u.id 
        JOIN communities c ON r.community_id = c.id 
        WHERE ";


$types = '';
$params = [];


if (!empty($followed_ids)) {
    $sql .= "r.user_id IN ($placeholders_followed)";
    $types .= str_repeat('i', count($followed_ids));
    $params = array_merge($params, $followed_ids);
}


if (!empty($joined_communities)) {
    if (!empty($params)) $sql .= " OR ";
    $sql .= "r.community_id IN ($placeholders_comm)";
    $types .= str_repeat('s', count($joined_communities));
    $params = array_merge($params, $joined_communities);
}

if (empty($params)) {
  $sql = "SELECT r.*, u.username, c.name AS community_name 
        FROM recommendations r 
        JOIN users u ON r.user_id = u.id 
        JOIN communities c ON r.community_id = c.id
        WHERE 1=0";
}

// Add ORDER BY RAND() to shuffle
$sql .= " ORDER BY RAND() LIMIT 20";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$recommendations = $stmt->get_result();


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
                    <li><a href="Goth.php" class="a3">goth</a></li>
                    <li><a href="Y2K.php" class="a3">y2k</a></li>
                    <li><a class="a3" href="allstyles.php">see all</a></li>
</ul>
            </li>
            <li><a href="about.php"class="a2">About</a></li>
</li>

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

<h1 class="firstmess">hi!, @<?php echo ($_SESSION["username"]); ?></h1>
<h2 class="interesting">here are some things that might be interesting to you <3</h2>


<div class="norecsdiv">
<?php if ($recommendations->num_rows === 0): ?>
    <p class="norecs">nothing yet... try following people or joining communities to get personalized recommendations!</p>
<?php endif; ?>
</div>

<div class="rec-wrapper45">
<?php while ($rec = $recommendations->fetch_assoc()): ?>
  <?php
    $rec_id = $rec['id'];
    $like_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
    $like_check->bind_param("ii", $user_id, $rec_id);
    $like_check->execute();
    $liked = $like_check->get_result()->num_rows > 0;

    $fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $fav_check->bind_param("ii", $user_id, $rec_id);
    $fav_check->execute();
    $favorited = $fav_check->get_result()->num_rows > 0;
    ?>
  <div class="rec-card2">
            <p class="rekiser"><a class="hrefprof2" href="profile2.php?user=<?= htmlspecialchars($rec['user_id']) ?>">user: @<?= htmlspecialchars($rec['username']) ?></a></p>
            <h6 class="comuntag2">Recommended in: <a href="<?= htmlspecialchars($rec['community_name']) ?>.php"class="commun"><?= htmlspecialchars($rec['community_name']) ?></a></h6>
            <div class="imgrekk"><img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="Item image" style="max-width: 80%;"></div>
            <div class="linkie"><a class="affl"href="about.php">(may be an affiliate link):</a><a class="fkgb"href="<?= $rec['url'] ?>" target="_blank">Link</a></div>
            <div class="kun"><h3 class="rekk3"><span class="hihi">Note: </span><?= htmlspecialchars($rec['note']) ?></h3></div>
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

        icon.classList.toggle("fa-solid", !liked);
        icon.classList.toggle("fa-regular", liked);
        this.dataset.liked = liked ? "0" : "1";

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
      resultsBox.style.display = 'block';

      if (users.length === 0) {
        resultsBox.innerHTML = '<div class="searchrow2">There is no user with this username/Doll id</div>';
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
</body>


