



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

<h2 class="doll">Hi, Doll!</h2>
<div class="errorwrap">
<?php
session_start();
if (isset($_SESSION['signup_error'])) {
    echo "<div class='error-message'>" . htmlspecialchars($_SESSION['signup_error']) . "</div>";
    unset($_SESSION['signup_error']);
}
?>
</div>

<div class="container2">
    <form action="signie.php" method="POST" class="form">
        <h2 class="loll">Sign up</h2>
    <div class="blockie2">
        <input type="text" name="username" class="box1" placeholder="enter your username :|" required>
        <input type="email" name="email" class="box1" placeholder="enter your email :]" required>
        <input type="Password" onkeyup="checkPassword(this.value)" name="password" class="box1" placeholder="enter your password ;)" id="pass" required>
        <input type="submit" value="sign in" id="submit">
        <div class="validation"> 
            <ul class="requirements">
                <li class="list" id="lower">at least one lowercase character</li>
                <li class="list"id="upper">at least one uppercase character</li>
                <li class="list"id="number">at least one number</li>
                <li class="list"id="special">at least one special character</li>
                <li class="list"id="length">at least 8 characters</li>
            </ul>
        </div>
    
            <h1 class="dhaa">already have an account :)</h1>
            <i class="fa-solid fa-arrow-down"></i>
            <a href= "signup.php"class="signie">log in</a>
    </div>
        <a href="fashion.php" class="homepa1">wanna go back to the <span class="acc">homepage</span>?</a>
    </form>
    <div class="side2">
        <img src="IMG_4602.jpg">
    </div>

</div>

<script>
    let pass = document.getElementById("pass");
    let lowerCase = document.getElementById("lower");
    let upperCase = document.getElementById("upper");
    let digit = document.getElementById("number");
    let specialChar = document.getElementById("special");
    let minLength = document.getElementById("length");
    function checkPassword(data){
        const lower = new RegExp("(?=.*[a-z])");
        const upper = new RegExp("(?=.*[A-Z])");
        const number = new RegExp("(?=.*[0-9])");
        const special = new RegExp("(?=.*[!@#\$%\^&\*])");
        const length = new RegExp("(?=.{8,})");
        
        if(lower.test(data)){
            lowerCase.classList.add("valid");
        } else{
            lowerCase.classList.remove("valid");
        }

        if(upper.test(data)){
            upperCase.classList.add("valid");
        } else{
            upperCase.classList.remove("valid");
        }

        if(number.test(data)){
            digit.classList.add("valid");
        } else{
            digit.classList.remove("valid");
        }

        if(special.test(data)){
            specialChar.classList.add("valid");
        } else{
            specialChar.classList.remove("valid");
        }

        if(length.test(data)){
            minLength.classList.add("valid");
        } else{
            minLength.classList.remove("valid");
        }

    }
</script>


</body>
