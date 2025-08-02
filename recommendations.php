<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];

// Check if the user has submitted any recommendations
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM recommendations WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$has_recommendations = ($row['total'] > 0);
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
                    <li><a href="Coquette.php" class="a3">coquette</a></li>
                    <li><a href="Goth.php" class="a3">goth</a></li>
                    <li><a href="Y2K.php"class="a3">y2k</a></li>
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
                    <li><a href="carrd.php"class="a3">check your profile!</a></li>
                    <li><a href="communities.php" class="a3">communities joined</a></li>
                    <li><a href="recommendations.php"class="a3">recommendations uploaded</a></li>
                    <li><a href="likes_favorites.php"class="a3">likes and favorites</a></li>
                    <li><a href="logout.php"class="a3">log out :(</a></li>
                  </ul>
            </li>
        </ul>
    </nav>
</header>



<h1 class="reci2">Recommendations</h1>
<div class="reci">
    <button class="createrecbttn2" id="openFormBtnTop">create a recommendation</button>
</div>


    <?php if (!$has_recommendations): ?>
        <div class="lilmessage">
        <p class="norecsmess">You haven't created any recommendations yet :(</p>
        </div>

        <?php else: ?>
    <?php
    $stmt = $conn->prepare("
    SELECT r.*, c.name AS community_name
    FROM recommendations r
    JOIN communities c ON r.community_id = c.id
    WHERE r.user_id = ?
");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

<div class="rec-wrapper">
        <?php while ($rec = $result->fetch_assoc()): ?>
            <div class="rec-card">
                <h3 class="rekk1">"<?= htmlspecialchars($rec['category']) ?>" Recommendation</h3>
                <div class="imgrekk"><img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="Item image" style="max-width: 80%;"></div>
                <div class="linkie"><a class="affl"href="about.php">(may be an affiliate link):</a><a class="fkgb"href="<?= $rec['url'] ?>" target="_blank">Link</a></div>
                <div class="kun"><h3 class="rekk3"><span class="hihi">Note: </span><?= htmlspecialchars($rec['note']) ?></h3></div>
                <h6 class="comuntag">Recommended in: <a href="<?= htmlspecialchars($rec['community_name']) ?>.php"class="commun"><?= htmlspecialchars($rec['community_name']) ?></a></h6>
            </div>
        <?php endwhile; ?>
    </div>

    <?php endif; ?>

    <?php

$community_stmt = $conn->prepare("
    SELECT c.id, c.name
    FROM communities c
    JOIN users_communities uc ON c.id = uc.community_id
    WHERE uc.user_id = ?
");
$community_stmt->bind_param("i", $user_id);
$community_stmt->execute();
$community_result = $community_stmt->get_result();
?>





    

    <div id="overlayRec" class="overlay2"></div>

<div id="recModal" class="modal2">
  <div class="modalcent">
    <span class="close" id="closeModal">&times;</span>
    <h2 class="modal-title">Create a Recommendation</h2>
    <form class="rec-form" method="POST" action="submit_recommendation.php" enctype="multipart/form-data">
        <input type="url" name="url" placeholder="paste the URL of the item you wish to recommend" required>
        <select class="fullwidth" name="category" required>
            <option value="">Select a category</option>
            <option value="Tops">Tops</option>
            <option value="Bottoms">Bottoms</option>
            <option value="Skirts">Skirts</option>
            <option value="Dresses">Dresses</option>
            <option value="Shoes">Shoes</option>
            <option value="Pyjamas">Pyjamas</option>
            <option value="Accessories">Accessories</option>
            <option value="Swimwear">Swimwear</option>
            <option value="Underwear">Underwear</option>
        </select>
        <textarea maxlength="150" name="note" class="recnote" placeholder="Add a note... (max characters: 150)"></textarea>
        <?php

$community_stmt = $conn->prepare("
    SELECT c.id, c.name
    FROM communities c
    JOIN users_communities uc ON c.id = uc.community_id
    WHERE uc.user_id = ?
");
$community_stmt->bind_param("i", $user_id);
$community_stmt->execute();
$community_result = $community_stmt->get_result();
?>

<select name="community_id" required>
    <option value="">Select one of your communities</option>
    <?php while ($row = $community_result->fetch_assoc()): ?>
        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
    <?php endwhile; ?>
</select>
<input id="imageURL" type="url" name="image_url" placeholder="paste the URL of the image of your item">
<img id="previewImage" style="max-width: 100%; display: none;" />
    
      <div class="div4button">
        <button type="submit">Submit the Recommendation</button>
      </div>
    </form>
  </div>
</div>











<script>
const openBtnTop = document.getElementById("openFormBtnTop");
const modal = document.getElementById("recModal");
const overlay = document.getElementById("overlayRec");
const closeBtn = document.getElementById("closeModal");

function openModal() {
    modal.style.display = "block";
    overlay.style.display = "block";
}

function closeModal() {
    modal.style.display = "none";
    overlay.style.display = "none";
}

if (openBtnTop) openBtnTop.addEventListener("click", openModal);
if (closeBtn) closeBtn.addEventListener("click", closeModal);

// Modified overlay click handler (Solution 1)
if (overlay) overlay.addEventListener('click', function(e) {
    if (e.target === overlay) {
        closeModal();
    }
});

// Preview image when typing image URL
document.getElementById('imageURL').addEventListener('input', function() {
    const url = this.value;
    const img = document.getElementById('previewImage');
    if (url.match(/\.(jpeg|jpg|gif|png|webp)$/)) {
        img.src = url;
        img.style.display = "block";
    } else {
        img.style.display = "none";
    }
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