<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store form data in session variables
    $_SESSION['name'] = $_POST['name'];

    // Redirect to the next step
    header("Location: step2.php");
    exit();
}
?>

<form method="POST">
    <input type="text" name="name" placeholder="Enter your name" required>
    <button type="submit">Next</button>
</form>