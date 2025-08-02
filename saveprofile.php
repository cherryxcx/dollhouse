<?php
require __DIR__ . "/db.php"; 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

// Get POST data
$birthday = isset($_POST['birthday']) && !empty($_POST['birthday']) 
    ? DateTime::createFromFormat('Y-m-d', $_POST['birthday'])->format('Y-m-d') 
    : NULL;

$personality = isset($_POST['personality']) ? $_POST['personality'] : NULL;
$astrology = isset($_POST['astrology']) ? $_POST['astrology'] : NULL;
$style = isset($_POST['style']) ? $_POST['style'] : NULL;
$user_id = $_SESSION['user_id'];

// Ensure NULL values can be passed correctly
$birthday_param = $birthday ?? NULL;
$personality_param = $personality ?? NULL;
$astrology_param = $astrology ?? NULL;
$style_param = $style ?? NULL;

// Check if user already has a profile
$sql_check = "SELECT * FROM users_info WHERE user_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $user_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    // Update existing record
    $sql = "UPDATE users_info SET birthday=?, personality_type=?, astrological_sign=?, favorite_style=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $birthday_param, $personality_param, $astrology_param, $style_param, $user_id);
} else {
    // Insert new record
    $sql = "INSERT INTO users_info (user_id, birthday, personality_type, astrological_sign, favorite_style) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $user_id, $birthday_param, $personality_param, $astrology_param, $style_param);
}

// Execute statement
if ($stmt->execute()) {
    header("Location: carrd.php?success=1");
    exit;
} else {
    echo "Error: " . $stmt->error;
    exit;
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
            <li><a class="a2">Styles <span class="mimi">&#9660;</span></a>
 
                 <ul>
                    <li><a class="a3">coquette</a></li>
                    <li><a class="a3">goth</a></li>
                    <li><a class="a3">y2k</a></li>
                    <li><a class="a3" href="allstyles.php">see all</a></li>
</ul>
            </li>
            <li><a href="about.php"class="a2">About</a></li>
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


  <div class="boxxie">
    <div class="boxxie21">
        <h1 class="welc">Doll: <?php echo ($_SESSION["username"]); ?></h1>
        <div class="info1">
            <form class="form" method="POST" action="saveprofile.php">
               
                <label class="userch">birthday:</label>
                <input type="date" id="birthday" name="birthday">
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
    </div> 
  </div>
</body>
</html>