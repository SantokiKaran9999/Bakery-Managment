<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php
include 'connect.php';

// Initialize a variable to hold the display message
$display_message = "";

// Delete logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Start a transaction
    mysqli_begin_transaction($conn);

    try {
        // Step 1: Delete product from cart table first
        $delete_cart_stmt = mysqli_prepare($conn, "DELETE FROM `cart` WHERE product_id = ?");
        if ($delete_cart_stmt) {
            mysqli_stmt_bind_param($delete_cart_stmt, "i", $id);
            mysqli_stmt_execute($delete_cart_stmt);
            mysqli_stmt_close($delete_cart_stmt);
        } else {
            throw new mysqli_sql_exception("Failed to prepare cart delete statement.");
        }

        // Step 2: Delete product from orders table (optional, but good practice)
        // Note: The `ON DELETE SET NULL` constraint on `orders` should handle this, but
        // explicitly deleting is a safer approach for data consistency in some cases.
        $delete_orders_stmt = mysqli_prepare($conn, "DELETE FROM `orders` WHERE product_id = ?");
        if ($delete_orders_stmt) {
            mysqli_stmt_bind_param($delete_orders_stmt, "i", $id);
            mysqli_stmt_execute($delete_orders_stmt);
            mysqli_stmt_close($delete_orders_stmt);
        } else {
            throw new mysqli_sql_exception("Failed to prepare orders delete statement.");
        }

        // Step 3: Delete product from products table
        $delete_product_stmt = mysqli_prepare($conn, "DELETE FROM `products` WHERE id = ?");
        if ($delete_product_stmt) {
            mysqli_stmt_bind_param($delete_product_stmt, "i", $id);
            mysqli_stmt_execute($delete_product_stmt);
            mysqli_stmt_close($delete_product_stmt);
        } else {
            throw new mysqli_sql_exception("Failed to prepare product delete statement.");
        }

        // Commit the transaction if all queries succeed
        mysqli_commit($conn);
        $display_message = "Product and all related records deleted successfully!";

    } catch (mysqli_sql_exception $exception) {
        // Rollback the transaction on any error
        mysqli_rollback($conn);
        $display_message = "Failed to delete product: " . $exception->getMessage();
    }
}

// Fetch products with category name
$select = mysqli_query($conn, "
    SELECT
        p.id,
        p.product_name,
        p.product_price,
        p.product_quantity,
        p.product_description,
        p.image,
        c.name AS category_name
    FROM
        `products` AS p
    JOIN
        `categories` AS c ON p.category_id = c.id
    ORDER BY p.id DESC
");

if (!$select) {
    $display_message = "Error fetching products: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fcf8f3;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: burlywood;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1001;
        }

        .logo {
            height: 100px;
            text-align: center;
            padding: 10px 0;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 160px;
            height: auto;
            border-radius: 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
            border-left: 5px solid transparent;
        }

        .sidebar a:hover {
            background-color: rgba(0,0,0,0.2);
            border-left-color: #f0ad4e;
        }

        .sidebar a i {
            margin-right: 15px;
            font-size: 18px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
            width: calc(100% - 220px);
            box-sizing: border-box;
            padding-top: 60px;
        }

        h2 {
            color: #8B4513;
            margin-bottom: 25px;
            font-size: 2em;
            border-bottom: 2px solid #D2B48C;
            padding-bottom: 10px;
            display: inline-block;
            text-align: center;
            width: 100%;
        }

        .products-table-container {
            background-color: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            font-size: 0.95em;
            border: 2px solid #e77d37f8;
            margin-left: 15px;
            border-right: 2px solid #e77d37f8;
        }

        table thead th {
            background-color: #f3dac9;
            color: black;
            padding: 15px 10px;
            border-bottom: 2px solid #e77d37f8;
            text-align: center;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        table thead th i {
            margin-right: 8px;
        }

        table tbody tr {
            border-bottom: 1px solid #e0d8cc;
            transition: background-color 0.2s ease-in-out;
        }

        table tbody tr:nth-child(even) {
            background-color: #f5f0eb;
            border: 2px solid #e77d37f8;
        }

        table tbody tr:hover {
            background-color: #ffe0b3;
            cursor: pointer;
        }

        table tbody td {
            padding: 12px 10px;
            border: none;
            vertical-align: middle;
            text-align: center;
            color: #555;
        }

        table tbody td:first-child {
            font-weight: 500;
            color: #333;
        }

        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .action-icons a {
            margin: 0 8px;
            font-size: 18px;
            text-decoration: none;
            transition: transform 0.2s ease-in-out;
            color: #5C3A21;
        }

        .action-icons a:hover {
            transform: scale(1.2);
        }

        .action-icons .fa-trash {
            color: #dc3545;
        }

        .action-icons .fa-pen {
            color: #007bff;
        }

        .no-products-message {
            margin-top: 50px;
            padding: 30px;
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 8px;
            text-align: center;
            font-size: 1.2em;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .no-products-message i {
            color: #ffc107;
        }

        .display_message {
            width: calc(100% - 220px);
            margin-left: 220px;
            background-color: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            box-sizing: border-box;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-weight: bold;
        }

        .display_message.error {
            background-color: #dc3545;
        }

        .display_message span {
            flex-grow: 1;
        }

        .display_message i {
            cursor: pointer;
            font-size: 1.2em;
            margin-left: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                box-shadow: none;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
                padding-top: 20px;
            }

            .display_message {
                width: 100%;
                margin-left: 0;
                position: relative;
                top: auto;
                left: auto;
                margin-bottom: 20px;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            table thead {
                display: none;
            }

            table tbody tr {
                margin-bottom: 15px;
                border: 1px solid #e0d8cc;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            table tbody td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border-bottom: 1px dashed #efe8de;
            }

            table tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: calc(50% - 20px);
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
                color: #8B4513;
            }

            table tbody td:last-child {
                border-bottom: none;
            }
        }
    </style>
</head>
<body>
     
<?php include 'header.php'; ?>

<?php
if (!empty($display_message)) {
    $message_class = (strpos($display_message, 'Failed') !== false || strpos($display_message, 'Error') !== false) ? 'error' : '';
    echo "<div class='display_message {$message_class}'>
              <span>{$display_message}</span>
              <i class='fas fa-times' onclick='this.parentElement.style.display=\"none\";'></i>
          </div>";
}
?>

<div class="content">
    <h2>All Products</h2>
    
    <?php if ($select && mysqli_num_rows($select) > 0) { ?>
        <div class="products-table-container">
            <table>
                <thead>
                    <tr>
                        <th> S.No</th>
                        <th> Image</th>
                        <th> Product Name</th>
                        <th> Category</th>
                        <th> Price (₹)</th>
                        <th> Quantity</th>
                        <th> Description</th>
                        <th> Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $num = 1;
                    while($row = mysqli_fetch_assoc($select)) { ?>
                        <tr>
                            <td data-label="S.No"><?= $num++; ?></td>
                            <td><img src="images/<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['product_name']); ?>"></td>
                            <td data-label="Product Name"><?= htmlspecialchars($row['product_name']); ?></td>
                            <td data-label="Category"><?= htmlspecialchars($row['category_name']); ?></td>
                            <td data-label="Price (₹)"><?= htmlspecialchars($row['product_price']); ?></td>
                            <td data-label="Quantity"><?= htmlspecialchars($row['product_quantity']); ?></td>
                            <td data-label="Description"><?= htmlspecialchars(substr($row['product_description'], 0, 100)); ?>...</td>
                            <td data-label="Action" class="action-icons">
                                <a href="update_product.php?id=<?= $row['id']; ?>" title="Edit"><i class="fas fa-pen"></i></a>
                                <a href="view-product.php?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?');" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="no-products-message">
            <i class="fas fa-box-open" style="font-size: 2em; margin-bottom: 15px;"></i>
            <p>No products available to display.</p>
            <p>Go to "Add Products" to add new items.</p>
        </div>
    <?php } ?>
</div>

</body>
</html>