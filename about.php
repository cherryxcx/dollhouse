<?php
session_start(); // Start the session
require 'db.php';
// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit;
}

session_start();
if (!isset($_SESSION["user_id"])) { 
    header("Location: signup.php"); // Redirect to login if not logged in
    exit();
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


<h1 class="kno">what is Doll House about?</h1>
    
<h4 class="lool">As I am writing those sentences, know that I am still coding the entirety of <span class="dollie2">Doll House </span> (all by myself)
    and I very much am far away from finishing it (my coding's skills aren't the greatest lol)
</h4>
<h4 class="lool">The entire point of this website is to <span class="dolliee">ease up the gathering of people that are passionate about fashion</span>
    and more precisely, <span class="dolliee">ease up the process of one to not only find the style they like the most</span> but also
    the resources, the stores and most precisely the <span class="dolliee">clothes</span> related to the style in question
</h4>
<h4 class="lool">Therefore, each <span class="dollie2">Doll</span>  will (hopefully, if all goes well) use this website will join the <a href="communities.php"class="comm">communities</a> (specific
    <a href="allstyles.php" class="comm">styles</a>) of their choice and will contribute to it either by <a href="recommendations.php"class="comm">adding recommendations</a> or  <a href="profile.php" class="comm">scrolling through them and purchasing
    items</a>
</h4>
<h4 class="lool">If you wish for me to add a certain style (I'm <span class="dolliee">incredibly</span> aware of the fact that there aren't much of them right now), do not hesitate to email me
  at supremed0llh0ouse5@gmail.com. Similarly, if you have any comments on the website <span class="dolliee">(ways to improve it, features you would like for me to add, problems you had to deal with
  when using DollHouse)</span>, email me <span class="dolliee">immediately</span>. If any users here exhibit through their recommendations or their "note of the day" any sort of discriminatory behavior or use derogatory vocabular, <span class="dolliee">report them
  to me as soon as possible</span>
</h4> 
<h4 class="lool">Lastly, remember that this website was created with the intention of making sure that anyone who wishes to start dressing the way they've always dreamed of 
  will be provided with <span class="dolliee">plenty of resources </span> will be able to do so <span class="dolliee">without paying an exorbitant amount of money</span>. I therefore encourage anyone who may have <span class="dolliee">their own promo codes</span>
  to feel free to share them in the note of their recommendations. I will also kindly ask from each of you that you recommend websites with <span class="dolliee">prices as affordable as possible</span> (nobody will stop you from
  listing clothes from any website; <span class="dolliee">do not feel pressured to not put out whatever item you want to put out</span>)
</h4>
<script>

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


