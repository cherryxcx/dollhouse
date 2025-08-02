<?php
session_start();
require 'db.php';



if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $interest1 = trim($_POST['interest1'] ?? '');
    $interest2 = trim($_POST['interest2'] ?? '');
    $interest3 = trim($_POST['interest3'] ?? '');
    $interest4 = trim($_POST['interest4'] ?? '');

    if (empty($interest1) || empty($interest2) || empty($interest3) || empty($interest4)) {
        die("All 4 interests are required.");
    }

    $interests = "$interest1, $interest2, $interest3, $interest4";

    $stmt = $conn->prepare("UPDATE users_info SET interests = ? WHERE user_id = ?");
    $stmt->bind_param("si", $interests, $user_id);

    if ($stmt->execute()) {
        header("Location: carrd.php");
        exit;
    } else {
        die("Error updating interests: " . $stmt->error);
    }
}

$stmt = $conn->prepare("SELECT birthday, personality_type, astrological_sign, favorite_style, profile_picture, interests FROM users_info WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();

$birthday_display = isset($user_info['birthday']) && !empty($user_info['birthday']) 
    ? date('Y-m-d', strtotime($user_info['birthday'])) 
    : "";
?>


<?php
$user_id = $_SESSION['user_id']; 
$doll_id = $user_id - 1;
echo "Doll " . $doll_id;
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
    <input class="searchinput2" type="text" id="usersearch" placeholder="Search by username or Doll id..." autocomplete="off" />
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
                    <li><a class="a3">check your profile!</a></li>
                    <li><a href="communities.php" class="a3">communities joined</a></li>
                    <li><a href="recommendations.php" class="a3">recommendations uploaded</a></li>
                    <li><a href="likes_favorites.php"class="a3">likes and favorites</a></li>
                    <li><a href="logout.php"class="a3">log out :(</a></li>
                  </ul>
            </li>
        </ul>
    </nav>
</header>

<div class="fb">
<h1 class="profil">Profile</h1>

</div>


<div class="profile-pic-wrapper">
    <?php if (!empty($user_info['profile_picture'])): ?>
        <img src="<?= !empty($user_info['profile_picture']) ? htmlspecialchars($user_info['profile_picture']) : 'default.jpg' ?>" class="profile-pic" alt="Profile Picture">
    <?php else: ?>
        <div class="profile-pic default"></div>
    <?php endif; ?>

    <form class="formiee" action="upload_profile_pic.php" method="POST" enctype="multipart/form-data">
    
    <label for="fileUpload" class="custom-file-label">Upload a Profile Picture</label>
    <input type="file" id="fileUpload" name="profile_picture" accept="image/*" required>
    <div class="fkgprofpic">
        <button class="picsubmit"type="submit">Upload</button>
        </div>
    </form>

</div>




    <div class="boxxief">
    <div class="boxxie21">
        <div class="words"><h1 class="welc">Doll: <span class="username1"><?php echo ($_SESSION["username"]); ?></span></h1></div>
        <div class="info1">
            <form class="form" method="POST" action="saveprofile.php">
               
                <label class="userch">birthday:</label>
                <input type="date" id="birthday" name="birthday" value="<?= $birthday_display ?>">
                <label class="pt">personality type:</label>
                <select name="personality">
                <?php
        $types = ["INTJ", "INTP", "ENTJ", "ENTP", "INFJ", "INFP", "ENFJ", "ENFP", "ISTJ", "ISFJ", "ESTJ", "ESFJ", "ISTP", "ISFP", "ESTP", "ESFP", "haven't done the test yet :("];
        foreach ($types as $type) {
            echo '<option value="'.$type.'" '.(isset($user_info['personality_type']) && $user_info['personality_type'] == $type ? 'selected' : '').'>'.$type.'</option>';
        }
        ?>
                </select>
                <label class="as">astrological sign:</label>
                <select name="astrology">
                <?php
        $signs = ["aquarius", "pisces", "aries", "taurus", "gemini", "cancer", "leo", "virgo", "libra", "scorpio", "sagittarius", "capricorn"];
        foreach ($signs as $sign) {
            echo '<option value="'.$sign.'" '.(isset($user_info['astrological_sign']) && $user_info['astrological_sign'] == $sign ? 'selected' : '').'>'.$sign.'</option>';
        }
        ?>
                </select>

                <label class="fs">favorite style:</label>
                <select name="style">
                <?php
        $styles = ["coquette", "goth", "y2k", "grunge", "dark academia", "minimalist", 
        "streetwear", "harajuku", "fairycore"];
        foreach ($styles as $style) {
            echo '<option value="'.$style.'" '.(isset($user_info['favorite_style']) && $user_info['favorite_style'] == $style ? 'selected' : '').'>'.$style.'</option>';
        }
        ?>
                </select>
        <button class="savie" type="submit" name="save">Save</button>
            </form>
        </div>
    </div>
    <div class="additionalinfo">
        <h1 class="dab">Note of the Day</h1>
        <form action="bio.php" method="POST" class="form2">
            <textarea maxlength="500" class="customtxt" name="comment" placeholder="max char: 500"></textarea>
            <button class="button2" type="submit">Submit</button>
        </form>
       
    </div>
    <div class="biggielikie">
        <h1 class="likee">Interests</h1>
        <h2 class="likee2">* tell us four interests of yours Doll ;) *</h2>
    <div class="interestformm">
        <form class="intform" action="save_interests.php" method="POST">        
            <input maxlength="35" placeholder="interest 1" class="narenja" type="text" name="interest1" required>
            <input maxlength="35" placeholder="interest 2" class="narenja" type="text" name="interest2" required>
            <input maxlength="35" placeholder="interest 3" class="narenja" type="text" name="interest3" required>
            <input maxlength="35" placeholder="interest 4" class="narenja" type="text" name="interest4" required>
                <button class="savieint" type="submit">Save Interests</button>
        </form>

    </div>
    </div>
    </div>
   

    <div class="fdollid">
    <div class="dollid">
        <div class="collie">
        <h1 class="top">Doll id:
        </h1>
        <span class="realid"><?php 
    if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $doll_id = $user_id - 1;
    echo "Doll " . $doll_id;
} else {
    echo "Doll ?";
} ?></span>
        </div>
<h6 class="number">(you are the <?php echo $user_id .  "st/th/nd/rd Doll to enter Doll House!)"?></h6>
    </div>
    </div> 
    
<div class="outprofie">
    <button class="seeprofile"><a class="notextdec" href="profile2.php?user=<?= $_SESSION['user_id'] ?>"> See how your profile looks to other users!</a></button>
</div>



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
</html>