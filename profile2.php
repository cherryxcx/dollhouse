<?php
session_start();
require 'db.php';

$user_id = $_GET['user'] ?? null;

if (!$user_id) {
    die("No user selected.");
}

$stmt = $conn->prepare("SELECT u.username, ui.* FROM users u JOIN users_info ui ON u.id = ui.user_id WHERE u.id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();

if (!$user_info) {
    die("User not found.");
}

$username = $user_info['username']; 

$interests_string = $user_info['interests'] ?? '';
$interests_array = explode(", ", $interests_string);


$profile_user_id = intval($_GET['user']);

// Count following
$stmt1 = $conn->prepare("SELECT COUNT(*) FROM follows WHERE follower_id = ?");
$stmt1->bind_param("i", $profile_user_id);
$stmt1->execute();
$stmt1->bind_result($following_count);
$stmt1->fetch();
$stmt1->close();

// Count followers
$stmt2 = $conn->prepare("SELECT COUNT(*) FROM follows WHERE followed_id = ?");
$stmt2->bind_param("i", $profile_user_id);
$stmt2->execute();
$stmt2->bind_result($follower_count);
$stmt2->fetch();
$stmt2->close();

// Count recommendations
$stmt3 = $conn->prepare("SELECT COUNT(*) FROM recommendations WHERE user_id = ?");
$stmt3->bind_param("i", $profile_user_id);
$stmt3->execute();
$stmt3->bind_result($recommendation_count);
$stmt3->fetch();
$stmt3->close();





// Fetch user info
$stmt = $conn->prepare("SELECT * FROM users_info WHERE user_id = ?");
$stmt->bind_param("i", $profile_user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();

// Fetch communities joined
$comm_stmt = $conn->prepare("
    SELECT c.id, c.name
    FROM communities c
    JOIN users_communities uc ON c.id = uc.community_id
    WHERE uc.user_id = ?
");
$comm_stmt->bind_param("i", $profile_user_id);
$comm_stmt->execute();
$communities = $comm_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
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
                    <li><a href="recommendations.php"class="a3">recommendations uploaded</a></li>
                    <li><a href="likes_favorites.php"class="a3">likes and favorites</a></li>
                    <li><a href="logout.php"class="a3">log out :(</a></li>
                  </ul>
            </li>
        </ul>
    </nav>
</header>

<h1 class="hihihaha">@<?= htmlspecialchars($username) ?> revisited</h1>
<div class="justcuz">
 <div class="big1">
    <div class="big2">
        <div class="searchbarr">
            <div class="searchie">
                <span class="urlbar">https://www.google.com/@<?= htmlspecialchars($username) ?> (this user loves you . . . <i class="fa-solid fa-heart"></i>)</span>
            </div>
        </div>
            <div class="profilee">
            <img class="profile-pic2" src="<?= htmlspecialchars($user_info['profile_picture']) ?>" alt="Profile Picture">
            <h6 class="urlbar2">@<?= htmlspecialchars($username) ?></h6>
           
            <?php
$is_following = false;
if ($_SESSION['user_id'] !== $profile_user_id) {
    $follow_check = $conn->prepare("SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?");
    $follow_check->bind_param("ii", $_SESSION['user_id'], $profile_user_id);
    $follow_check->execute();
    $is_following = $follow_check->get_result()->num_rows > 0;
}
?>

<?php if ($_SESSION['user_id'] !== $profile_user_id): ?>
            <button class="follow" data-user="<?= $profile_user_id ?>">
  <?= $is_following ? 'Unfollow' : 'Follow' ?>
</button>
<?php endif; ?>

        

            </div>
            <div class="following">
            <div class="heyy following-click"><span class="almostdone">Following</span><span class="needscenter"><?= $following_count ?></span></div>
            <div class="heyy followers-click"><span class="almostdone">Followers</span><span class="needscenter"><?= $follower_count ?></span></div>
            <div class="heyy"><span class="almostdone"># of recommendations</span><span class="needscenter"><?= $recommendation_count ?></span></div>
            </div>
            <div class="inprofi2">
            <div class="profilee2">
                <div class="centiee">
                <span class="abbt">about @<?= htmlspecialchars($username) ?></span>
                </div>
                <div class="attheleft">
                    <h5 class="descrip">birthday: <span class="answer"><?= htmlspecialchars($user_info['birthday']) ?></span></h5>
                    <h5 class="descrip">astrological sign: <span class="answer"><?= htmlspecialchars($user_info['astrological_sign']) ?></span></h5>
                    <h5 class="descrip">mbti: <span class="answer"><?= htmlspecialchars($user_info['personality_type']) ?></span></h5>
                    <h5 class="descrip">favorite style: <span class="answer"><?= htmlspecialchars($user_info['favorite_style']) ?></span></h5>
                </div>
            </div>
            <div class="profilee23">
                <h5 class="abbt2">note of the day:</h5>
                <div class="fornotiee">
                <span class="notiee"><?= htmlspecialchars($user_info['biography']) ?></span>
                </div>
            </div>
            </div>
            <div class="nddollie">
                <div class="dollieid">
                <h1 class="lalalll">Doll id: </h1>
                <span class="lili"><?= $profile_user_id - 1 ?></span>
                </div>
                
                <div class="dollieid2">
                    <span class="likiee">Interests <i class="fa-solid fa-star"></i></span>
                    <ul class="interlist">
                        <div class="row">
  <?php foreach ($interests_array as $interest): ?>
    <li class="lilist"><i class="fa-solid fa-star"></i><?= htmlspecialchars($interest) ?> </li>
  <?php endforeach; ?>
                        </div>
</ul>
                </div>
            </div>
    </div>
 </div>
</div>




<div class="div4comm">
<h2 class="commwrite">@<?= htmlspecialchars($username) ?>'s recommendations</h2>
</div>
<div class="communitybut">
  <?php foreach ($communities as $comm): ?>
    <button class="commfil" data-id="<?= $comm['id'] ?>">
        <?= htmlspecialchars($comm['name']) ?>
    </button>
  <?php endforeach; ?>
</div>
</div>
<div id="recommiearea" class="rec-wrapper2"></div>


<div id="overlay" class="overlay hidden"></div>

<div id="followersModal" class="modal hidden">
  <h2 class="followa">Followers</h2>
  <div id="followersList" class="userlist"></div>
  <button class="close-modal">Close</button>
</div>

<div id="followingModal" class="modal hidden">
  <h2 class="followa">Following</h2>
  <div id="followingList" class="userlist"></div>
  <button class="close-modal">Close</button>
</div>




<script>
document.querySelectorAll('.commfil').forEach(button => {
    button.addEventListener('click', () => {
        const commId = button.getAttribute('data-id');
        const userId = <?= $profile_user_id ?>;
        fetch(`get_user_recommendations.php?user=${userId}&comm=${commId}`)
            .then(res => res.text())
            .then(data => {
                document.getElementById('recommiearea').innerHTML = data;
            });
    });
});
</script>


<script>


document.querySelector('.followers-click')?.addEventListener("click", () => {
  overlay.classList.remove("hidden");
  followersModal.classList.remove("hidden");

  fetch(`get_followers.php?user_id=<?= $profile_user_id ?>`)
    .then(res => res.text())
    .then(html => {
      console.log("Followers loaded:", html); 
      document.getElementById("followersList").innerHTML = html;
    })
    .catch(err => console.error("Followers error:", err));
});

document.querySelector('.following-click')?.addEventListener("click", () => {
  overlay.classList.remove("hidden");
  followingModal.classList.remove("hidden");

  fetch(`get_following.php?user_id=<?= $profile_user_id ?>`)
    .then(res => res.text())
    .then(html => {
      console.log("Following loaded:", html); 
      document.getElementById("followingList").innerHTML = html;
    })
    .catch(err => console.error("Following error:", err));
});



document.addEventListener("click", async function (e) {
    // Handle LIKE button
    if (e.target.closest(".like-btn")) {
        const button = e.target.closest(".like-btn");
        const wrapper = button.closest(".reaction-buttons");
        const rec_id = wrapper.dataset.recid;
        const icon = button.querySelector("i");
        const liked = button.dataset.liked === "1";

        icon.classList.toggle("fa-solid", !liked);
        icon.classList.toggle("fa-regular", liked);
        button.dataset.liked = liked ? "0" : "1";

        await fetch("toggle_like.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `rec_id=${rec_id}`
        });
    }

    // Handle FAVORITE button
    if (e.target.closest(".fav-btn")) {
        const button = e.target.closest(".fav-btn");
        const wrapper = button.closest(".reaction-buttons");
        const rec_id = wrapper.dataset.recid;
        const icon = button.querySelector("i");
        const favorited = button.dataset.favorited === "1";

        icon.classList.toggle("fa-solid", !favorited);
        icon.classList.toggle("fa-regular", favorited);
        button.dataset.favorited = favorited ? "0" : "1";

        await fetch("toggle_favorite.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `rec_id=${rec_id}`
        });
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
        resultsBox.innerHTML = '<div class="searchrow2">There is no user with this username/doll id :(</div>';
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
      ${!isCurrentUser ? `<button class="follow-btn2" data-user="${user.user_id}">${followText}</button>` : ''}
      </div>
    </div>
  `;
}).join('');


attachFollowListeners(); 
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
        button.disabled = true;  
        button.classList.add('disabled-follow'); 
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



// In your main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById("overlay");
    const followersModal = document.getElementById("followersModal");
    const followingModal = document.getElementById("followingModal");

    // Followers click
    document.querySelector('.followers-click')?.addEventListener("click", () => {
        console.log("Followers clicked"); // Debug
        overlay.classList.remove("hidden");
        followersModal.classList.remove("hidden");
        
        fetch(`get_followers.php?user_id=<?= $profile_user_id ?>`)
            .then(res => {
                if (!res.ok) throw new Error("Network response was not ok");
                return res.text();
            })
            .then(html => {
                console.log("Followers HTML:", html); // Debug
                document.getElementById("followersList").innerHTML = html;
            })
            .catch(err => console.error("Error:", err));
    });

    // Following click
    document.querySelector('.following-click')?.addEventListener("click", () => {
        console.log("Following clicked"); // Debug
        overlay.classList.remove("hidden");
        followingModal.classList.remove("hidden");
        
        fetch(`get_following.php?user_id=<?= $profile_user_id ?>`)
            .then(res => {
                if (!res.ok) throw new Error("Network response was not ok");
                return res.text();
            })
            .then(html => {
                console.log("Following HTML:", html); // Debug
                document.getElementById("followingList").innerHTML = html;
            })
            .catch(err => console.error("Error:", err));
    });

    // Close handlers
    document.querySelectorAll(".close-modal").forEach(btn => {
        btn.addEventListener("click", () => {
            overlay.classList.add("hidden");
            followersModal.classList.add("hidden");
            followingModal.classList.add("hidden");
        });
    });

    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) {
            overlay.classList.add("hidden");
            followersModal.classList.add("hidden");
            followingModal.classList.add("hidden");
        }
    });
});





</script>



</body>