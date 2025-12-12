<?php
session_start();

if (!isset($_SESSION['cart_count'])) {
    $_SESSION['cart_count'] = 0;
}

if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart_count'] ++;
}
?>

<h2>Shopping Cart</h2>
<p>Items in Cart: <?= $_SESSION['cart_count'] ?></p>

<form method="post">
    <button name="add_to_cart">Add to Cart</button>
</form>