<?php 

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start(); 
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_email = isset($_POST['username_email']) ? trim($_POST['username_email']) : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;

    if (empty($username_email) || empty($password)) {
        $_SESSION["error_message"] = "all fields are required!";
        header("Location: loggie.php");
        exit;
    }

    require __DIR__ . "/db.php";  

    if (!$conn) {
        die("Database connection failed.");
    }

    // SQL query to search for username or email
    $stmt = $conn->prepare("SELECT id, username, email, password_hash FROM users WHERE username = ? OR email = ?");
    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    $stmt->bind_param("ss", $username_email, $username_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header("Location: profile.php");
            exit;
        } else {
            $_SESSION["error_message"] = "wrong password :( try again!";
        }
    } else {
        $_SESSION["error_message"] = "wrong username :( try again!";
    }
    
    header("Location: loggie.php");
    exit;
}
?>

<?php
 
$error_message = "";

// Load and clear error message from session (if any)
if (isset($_SESSION["error_message"])) {
    $error_message = $_SESSION["error_message"];
    unset($_SESSION["error_message"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="fash.css">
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


<h2 class="doll">Welcome back, Doll!</h2>

<?php if (!empty($error_message)): ?>
    <div class="anotherdiv">
    <div class="div4error">
        <p class="errormessage"><?php echo htmlspecialchars($error_message); ?></p>
    </div>
    </div>
        <?php endif; 
    ?>


<div class="container">
    <form action="loggie.php" method="POST" class="form">
        <h2>Sign in</h2>
        <input type="text" name="username_email" class="box" placeholder="enter your email or username :)" required>
        <input type="Password" name="password" class="box" placeholder="enter your password ;)" id="pass">
        <input type="submit" id="submit" value="log in"></input>
        
                <div class="blockie">
            <h1 class="dhaa">don't have an account :(</h1>
            <i class="fa-solid fa-arrow-down"></i>
            <a href="login.php" class="signie">sign up</a>
        </div>
        <a href="fashion.php" class="homepa">wanna go back to the <span class="acc">homepage</span>?</a>
    </form>
    <div class="side">
        <img src="IMG_4259.jpg">
    </div>
</div>

</body>