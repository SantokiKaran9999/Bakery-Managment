<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);

    // Check if product already exists in cart for this user
    $check_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

    if (mysqli_num_rows($check_query) > 0) {
        // Product already in cart, update quantity
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $product_id");
        header("Location: product.php?msg=exists");
        exit();
    } else {
        // Add new product to cart
        $product_info_query = mysqli_query($conn, "SELECT product_name, product_price, image FROM products WHERE id = $product_id");
        if ($product_info_query && mysqli_num_rows($product_info_query) > 0) {
            $product_info = mysqli_fetch_assoc($product_info_query);
            $product_name = mysqli_real_escape_string($conn, $product_info['product_name']);
            $product_price = $product_info['product_price'];
            $product_image = mysqli_real_escape_string($conn, $product_info['image']);

            $insert_query = mysqli_query($conn, "INSERT INTO cart (user_id, product_id, product_name, product_price, product_image, quantity) VALUES ($user_id, $product_id, '$product_name', $product_price, '$product_image', 1)");

            if ($insert_query) {
                header("Location: product.php?msg=added");
                exit();
            } else {
                header("Location: product.php?msg=error");
                exit();
            }
        } else {
            header("Location: product.php?msg=error"); // Product not found
            exit();
        }
    }
} else {
    header("Location: product.php?msg=invalid_request");
    exit();
}
?>