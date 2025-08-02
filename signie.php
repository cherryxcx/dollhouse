<?php
require_once "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$username = isset($_POST["username"]) ? trim($_POST["username"]) : null;
$email = isset($_POST["email"]) ? trim($_POST["email"]) : null;
$password = isset($_POST["password"]) ? $_POST["password"] : null;

if (empty($username) || empty($email) || empty($password)) {
    $_SESSION["signup_error"] = "all fields are required.";
    header("Location: login.php");
    exit;
}

// Input validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["signup_error"] = "valid email is required";
    header("Location: login.php");
    exit;
}
if (strlen($username) < 5) {
    $_SESSION["signup_error"] = "username must be at least 5 characters long";
    header("Location: login.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION["signup_error"] = "password must be at least 8 characters long";
    header("Location: login.php");
    exit;
}

if (!preg_match("/[a-z]/i", $password)) {
    $_SESSION["signup_error"] = "password must contain at least one letter";
    header("Location: login.php");
    exit;
}

if (!preg_match("/[0-9]/", $password)) {
    $_SESSION["signup_error"] = "password must contain at least one number";
    header("Location: login.php");
    exit;
}

// Check if username or email already exists
$sql = "SELECT id FROM users WHERE email = ? OR username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['signup_error'] = "username or email already exists. try another one!";
    header("Location: login.php");
    exit;
}

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password_hash);

if ($stmt->execute()) {
    header("Location: signup.php"); // or wherever you'd like to redirect
    exit;
} else {
    die("Error: " . $stmt->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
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



    
    <nav class="navbar">
        <div class="icotop">
            <a href="#" class="linnie">*icons of the week*</a>
        </div>
        <div class="navi">
         <a href="fashion.html" class="nav1">Home</a>
    <li class="droppie">
         <a href="#" class="nav2">Styles</a>
         <div class="dropdown-content">
            <a href="#">coquette</a>
            <a href="#">goth</a>
            <a href="#">y2k</a>
            <a href="nailies.html">nails</a>
        </div>
    </li>
         <a href="login.php" class="nav3" id="signup-link">Sign up</a>
         <a href="signup.php" class="nav3" id="login-link">Log in</a>
        </div>
    </nav>






    
<div class="dollie">
        <h1 class="dollhouse">Doll House</h1>
</div>
<div class="dfwhole">
    <div class="idk"> 
        <h2 class="df">DAILY AFFIRMATIONS</h2>
        <ul class="affirm">
            <li class="affirm2">I am divine</li>
            <li class="affirm2">I radiate success</li>
            <li class="affirm2">I have the best and accept only the best</li>
            <li class="affirm2">I let go of all that no longer serves me</li>
            <li class="affirm2">My body is healthy and full of energy</li>
            <li class="affirm2">I expect good news soon</li>
        </ul>
    </div>
</div>


<div class="sliding-rectangle">
    <div class="images">
        <img src="IMG_4259.JPG" alt="Image 1">
        <img src="IMG_4251.JPG" alt="Image 2">
        <img src="IMG_4252.JPG" alt="Image 3">
        <img src="IMG_4253.JPG" alt="Image 4">
        <img src="IMG_4254.JPG" alt="Image 5">
        <img src="IMG_4255.JPG" alt="Image 6">
        <img src="IMG_4256.JPG" alt="Image 7">
        <img src="IMG_4257.JPG" alt="Image 8">
        <img src="IMG_4258.JPG" alt="Image 9">
        <img src="IMG_4602.JPG" alt="Image 10">
        <img src="IMG_4249.JPG" alt="Image 1">
        <img src="IMG_4251.JPG" alt="Image 2">
        <img src="IMG_4252.JPG" alt="Image 3">
        <img src="IMG_4253.JPG" alt="Image 4">
        <img src="IMG_4254.JPG" alt="Image 5">
        <img src="IMG_4255.JPG" alt="Image 6">
        <img src="IMG_4256.JPG" alt="Image 7">
        <img src="IMG_4257.JPG" alt="Image 8">
        <img src="IMG_4258.JPG" alt="Image 9">
        <img src="IMG_4259.JPG" alt="Image 10">
    </div>
</div>


<script src="script.js"></script>
</body>


 

    
    

