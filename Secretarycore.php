<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];
$community_name = 'Secretarycore';

$rec_stmt = $conn->prepare("
    SELECT r.*, u.username
    FROM recommendations r
    JOIN users u ON r.user_id = u.id
    WHERE r.community_id = ?
    ORDER BY r.created_at DESC
");
$rec_stmt->bind_param("i", $community_id);
$rec_stmt->execute();
$rec_result = $rec_stmt->get_result();


$notif_count_stmt = $conn->prepare("
    SELECT COUNT(*) AS unread FROM notifications
    WHERE to_user_id = ? AND is_read = 0
");
$notif_count_stmt->bind_param("i", $_SESSION['user_id']);
$notif_count_stmt->execute();
$count_result = $notif_count_stmt->get_result();
$notif_count = $count_result->fetch_assoc()['unread'];

// Get community ID
$query = "SELECT id FROM communities WHERE name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $community_name);
$stmt->execute();
$result = $stmt->get_result();
$community_id = $result->fetch_assoc()['id'];

// Check if user already joined
$check_query = "SELECT * FROM users_communities WHERE user_id = ? AND community_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("ii", $user_id, $community_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

$buttonText = ($check_result->num_rows > 0) ? "Joined" : "Join ;)";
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
                    <li><a href="Coquette.php"class="a3">coquette</a></li>
                    <li><a href="Goth.php" class="a3">goth</a></li>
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
<h1 class="goth1">Secretary Core</h1>
<div class="butcont">
    <form action="toggle_community.php" method="POST">
        <input type="hidden" name="community_name" value="Secretarycore">
        <input type="hidden" name="action" value="<?= ($check_result->num_rows > 0) ? 'leave' : 'join' ?>">
        <button id="joinButton" type="submit">
            <?= ($check_result->num_rows > 0) ? 'Joined' : 'Join ;)' ?>
        </button>
    </form>
</div>

<h2 class="comm-title">Recommendations in the Secretary Core community</h2>




<h2 class="comm-title2">Filter by Category</h2>
<div class="fullstuff">
<div class="category-filter">
    <div class="div1">
  <?php
  $categories = ['tops', 'bottoms', 'skirts'];
  foreach ($categories as $cat): ?>
    <label class="labelcat">
      <input class="categories" type="checkbox" name="category[]" value="<?= $cat ?>"> <?= ucfirst($cat) ?>
    </label>
  <?php endforeach; ?>
    </div>
    <div class="div1">
  <?php
  $categories = ['dresses', 'shoes', 'pyjamas'];
  foreach ($categories as $cat): ?>
    <label class="labelcat">
      <input class="categories" type="checkbox" name="category[]" value="<?= $cat ?>"> <?= ucfirst($cat) ?>
    </label>
  <?php endforeach; ?>
    </div>
    <div class="div1">
  <?php
  $categories = ['accessories', 'swimwear', 'underwear'];
  foreach ($categories as $cat): ?>
    <label class="labelcat">
      <input class="categories" type="checkbox" name="category[]" value="<?= $cat ?>"> <?= ucfirst($cat) ?>
    </label>
  <?php endforeach; ?>
    </div>
</div>

</div>


<div class="gogodiv">
<button class="gogo" id="filterButton">Go!</button>
</div>

<div id="filteredResults" class="rec-wrapper2"></div>




<div id="defaultResults" class="rec-wrapper2">
    <?php while ($rec = $rec_result->fetch_assoc()): ?>
        <?php
    // Check if user liked this recommendation
    $like_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
    $like_check->bind_param("ii", $user_id, $rec['id']);
    $like_check->execute();
    $liked = $like_check->get_result()->num_rows > 0;

    // Check if user favorited this recommendation
    $fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $fav_check->bind_param("ii", $user_id, $rec['id']);
    $fav_check->execute();
    $favorited = $fav_check->get_result()->num_rows > 0;
?>
        <div class="rec-card2">
            <p class="rec-user"><a class="hrefprof" href="profile2.php?user=<?= htmlspecialchars($rec['user_id']) ?>">user: @<?= htmlspecialchars($rec['username']) ?></a></p>
            <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
            <div class="imgrekk"><img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="Item image" style="max-width: 80%;"></div>
            <div class="linkie"><a class="affl"href="about.php">(may be an affiliate link):</a><a class="fkgb"href="<?= $rec['url'] ?>" target="_blank">Link</a></div>
            <div class="kun"><h3 class="rekk3"><span class="hihi">Note: </span><?= htmlspecialchars($rec['note']) ?></h3></div>
            <!-- inside your rec-card -->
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




<div class="rec-wrapper2">
    <?php while ($rec = $rec_result->fetch_assoc()): ?>
        <?php
    // Check if user liked this recommendation
    $like_check = $conn->prepare("SELECT 1 FROM recommendation_likes WHERE user_id = ? AND recommendation_id = ?");
    $like_check->bind_param("ii", $user_id, $rec['id']);
    $like_check->execute();
    $liked = $like_check->get_result()->num_rows > 0;

    // Check if user favorited this recommendation
    $fav_check = $conn->prepare("SELECT 1 FROM recommendation_favorites WHERE user_id = ? AND recommendation_id = ?");
    $fav_check->bind_param("ii", $user_id, $rec['id']);
    $fav_check->execute();
    $favorited = $fav_check->get_result()->num_rows > 0;
?>
        <div class="rec-card2">
        <p class="rec-user"><a class="hrefprof" href="profile2.php?user=<?= htmlspecialchars($rec['user_id']) ?>">user: @<?= htmlspecialchars($rec['username']) ?></a></p>
            <h3 class="rec-user2"><?= htmlspecialchars($rec['category']) ?></h3>
            <div class="imgrekk"><img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="Item image" style="max-width: 80%;"></div>
            <div class="linkie"><a class="affl"href="about.php">(may be an affiliate link):</a><a class="fkgb"href="<?= $rec['url'] ?>" target="_blank">Link</a></div>
            <div class="kun"><h3 class="rekk3"><span class="hihi">Note: </span><?= htmlspecialchars($rec['note']) ?></h3></div>
            <!-- inside your rec-card -->
<div class="reaction-buttons" data-recid="<?= $rec['id'] ?>">
    <button class="reaction-button like-btn" data-liked="<?= $liked ? '1' : '0' ?>">
        <i class="<?= $liked ? 'fa-solid' : 'fa-regular' ?> fa-heart" style="font-size: 1.3em;"></i>
    </button>
    <button class="reaction-button fav-btn" data-favorited="<?= $favorited ? '1' : '0' ?>">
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




</script>

<script>
document.querySelector(".droppie").addEventListener("mouseenter", () => {
  fetch("mark_notifications_read.php", {
    method: "POST"
  }).then(() => {
    const badge = document.querySelector(".notif-badge");
    if (badge) {
      badge.style.display = "none"; // or badge.remove()
    }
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

document.getElementById("filterButton").addEventListener("click", function () {
  const checked = Array.from(document.querySelectorAll("input[name='category[]']:checked"))
    .map(input => input.value);

  const community = "Coquette"; // Or "Goth", etc.

  fetch("fetch_filtered_recs.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      categories: checked,
      community: community
    })
  })
    .then(res => res.text())
    .then(html => {
      document.getElementById("defaultResults").style.display = "none"; // 🔁 hide original
      const filteredBox = document.getElementById("filteredResults");
      filteredBox.style.display = "flex"; // show filtered container
      filteredBox.innerHTML = html; // replace content, don't append
    });
});

</script>

</body>
</html>