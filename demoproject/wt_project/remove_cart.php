<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$cart_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Delete the item from cart
mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");

header("Location: add_cart.php");
exit();
?>