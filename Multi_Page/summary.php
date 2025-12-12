<?php
session_start();
?>

<h2>Summary</h2>
<p>Name: <?= $_SESSION['name'] ?></p>
<p>Email: <?= $_SESSION['email'] ?></p>
