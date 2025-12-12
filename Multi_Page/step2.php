<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store form data in session variables
    $_SESSION['email'] = $_POST['email'];

    // Redirect to the next step
    header("Location: summary.php");
    exit();
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit">Next</button>
</form>