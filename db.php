<?php
$host = "localhost";
$user = "root"; // Default MySQL user
$pass = ""; // Default password (empty if you haven’t set one)
$dbname = "users_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

return $conn;

?>