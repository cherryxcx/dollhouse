
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();
require_once 'db.php'; // This file should define $mysqli

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION['user_id'])) {
    $biography = trim($_POST['comment']); // The textarea is named "comment"
    $user_id = $_SESSION['user_id'];

    // Prepare and bind safely
    $stmt = $conn->prepare("UPDATE users_info SET biography = ? WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $biography, $user_id);
        if ($stmt->execute()) {
            header("Location: carrd.php?bio_updated=1"); // Redirect on success
            exit();
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $mysqli->error;
    }
} else {
    echo "Invalid request or user not logged in.";
}
?>

