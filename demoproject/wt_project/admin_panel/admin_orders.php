<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php
// Removed session_start() and login check as per user's request.
// WARNING: Removing login verification for an admin page is a significant security risk.
// In a production environment, it is highly recommended to implement robust authentication and authorization.

include("connect.php"); // Assuming connect.php establishes your database connection

// Fetch all orders with product and customer information
$orders_query = "
    SELECT
        o.id AS order_id,
        o.quantity,
        o.total_price,
        o.order_date,
        o.status AS order_status,
        p.product_name,
        p.image AS product_image,
        r.name AS customer_name,
        r.email AS customer_email
    FROM
        orders o
    JOIN
        products p ON o.product_id = p.id
    JOIN
        register r ON o.user_id = r.id
    ORDER BY
        o.order_date DESC;
";
$orders_result = mysqli_query($conn, $orders_query);

// Handle order status updates (Accept/Cancel/Dispatch/Deliver)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = '';
    $action_for_toast = ''; // To pass the correct action for the toast message

    if (isset($_POST['action'])) { // For initial 'accept' or 'cancel' from pending
        $action = $_POST['action'];
        if ($action === 'accept') {
            $new_status = 'Accepted';
            $action_for_toast = 'accepted';
        } elseif ($action === 'cancel') {
            $new_status = 'Cancelled';
            $action_for_toast = 'cancelled';
        }
    } elseif (isset($_POST['new_status_action'])) { // For updates from dropdown
        $action_from_dropdown = $_POST['new_status_action'];
        if ($action_from_dropdown === 'dispatch') {
            $new_status = 'Dispatched';
            $action_for_toast = 'dispatched';
        } elseif ($action_from_dropdown === 'deliver') {
            $new_status = 'Delivered';
            $action_for_toast = 'delivered';
        } elseif ($action_from_dropdown === 'cancel_accepted') {
            $new_status = 'Cancelled'; // Allows cancelling an accepted/dispatched order
            $action_for_toast = 'cancelled';
        }
    }

    if (!empty($new_status)) {
        // Use prepared statements for security against SQL injection
        $update_query = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);

        if (mysqli_stmt_execute($stmt)) {
            // Success, redirect to refresh the page and show updated status
            header("Location: admin_orders.php?status_update=success&action=$action_for_toast&order_id=$order_id");
            exit();
        } else {
            // Error
            header("Location: admin_orders.php?status_update=error&action=" . (isset($action) ? $action : $action_from_dropdown) . "&order_id=$order_id");
            exit();
        }
        mysqli_stmt_close($stmt);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/responsive-style.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif; /* Modern font */
            background: linear-gradient(to right, #f0f2f5, #e0e5ec); /* Softer, modern gradient */
            margin-left: 220px; /* Adjust for sidebar width */
            padding-top: 30px; /* More padding at top */
            padding-right: 30px;
        }
        .container-fluid {
            padding: 20px;
        }
        h2 {
            font-weight: 800; /* Bolder title */
            color: #2c3e50; /* Darker, more professional color */
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: 1px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }
        .order-card {
            background-color: #ffffff;
            border-radius: 15px; /* More rounded corners */
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1); /* Deeper, softer shadow */
            margin-bottom: 30px;
            padding: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e9ecef; /* Subtle border */
        }
        .order-card:hover {
            transform: translateY(-8px); /* More pronounced lift */
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15); /* Even deeper shadow on hover */
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f8f9fa; /* Thicker, lighter separator */
        }
        .order-header h5 {
            margin: 0;
            font-weight: 700;
            color: #34495e; /* Dark blue for headings */
            font-size: 1.6rem; /* Larger order ID */
        }
        .order-info p {
            margin-bottom: 10px;
            font-size: 1.05rem; /* Slightly larger text */
            color: #555;
        }
        .order-info p strong {
            color: #333;
            font-weight: 600;
        }
        h6 {
            font-size: 1.2rem;
            color: #4a69bd; /* A nice blue for section titles */
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .product-details {
            display: flex;
            align-items: center;
            gap: 20px; /* More space */
            margin-top: 15px;
            padding: 15px 0;
            border-top: 1px dashed #e0e0e0;
        }
        .product-details:first-of-type {
            border-top: none; /* No top border for the first product */
        }
        .product-details img {
            width: 80px; /* Larger images */
            height: 80px;
            object-fit: cover;
            border-radius: 10px; /* More rounded image corners */
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .product-details .product-name-qty {
            flex-grow: 1;
        }
        .product-details .product-name-qty strong {
            font-size: 1.15rem; /* Larger product name */
            color: #333;
        }
        .product-details .product-name-qty span {
            font-size: 0.95rem; /* Slightly larger quantity */
            color: #777;
            display: block; /* New line for quantity */
        }
        .total-amount {
            font-size: 1.8rem; /* Larger total amount */
            font-weight: bold;
            color: #e67e22; /* Warm orange for total */
            text-align: right;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0; /* Clearer separator */
        }
        .actions button {
            margin-left: 15px; /* More space between buttons */
            padding: 10px 22px; /* Larger buttons */
            border-radius: 8px; /* More rounded buttons */
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .actions .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .actions .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .actions .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .actions .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .actions .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            cursor: not-allowed;
        }
        .actions .btn-secondary:hover {
            transform: none; /* No lift on hover for disabled button */
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .actions .btn-primary { /* Style for the new update button */
            background-color: #007bff;
            border-color: #007bff;
        }
        .actions .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }


        /* Enhanced Status Badges */
        .order-status {
            font-weight: bold;
            padding: 8px 15px; /* Larger padding */
            border-radius: 20px; /* Pill shape */
            display: inline-block;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .status-Pending {
            background-color: #ffedcc; /* Lighter orange-yellow */
            color: #a06e00;
            border: 1px solid #ffd799;
        }
        .status-Accepted {
            background-color: #d4f8e3; /* Lighter green */
            color: #1a7e44;
            border: 1px solid #b3f2d0;
        }
        .status-Cancelled {
            background-color: #ffe0e6; /* Lighter red */
            color: #a03040;
            border: 1px solid #ffc2cc;
        }
        .status-Dispatched {
            background-color: #d1ecf1; /* Light blue */
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .status-Delivered {
            background-color: #e2f7d9; /* Lighter green/mint */
            color: #218838;
            border: 1px solid #c3e6cb;
        }

        /* Toast Notification Styles - unchanged, but ensure they fit new aesthetic */
        .toast-notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10001;
        }
        .toast-notification {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.4s ease-out, transform 0.4s ease-out;
            margin-bottom: 10px;
            min-width: 250px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .toast-notification.show {
            opacity: 1;
            transform: translateY(0);
        }
        .toast-notification .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            margin-left: 15px;
        }
        .toast-notification.success { background-color: #28a745; }
        .toast-notification.error { background-color: #dc3545; }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                margin-left: 0; /* Remove sidebar margin on small screens */
                padding: 20px;
            }
            .order-card {
                padding: 20px;
            }
            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .order-header h5 {
                margin-bottom: 10px;
            }
            .actions {
                text-align: center !important; /* Center buttons on small screens */
                margin-top: 20px;
            }
            .actions button {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>

<?php include("header.php"); // Includes the admin sidebar/navigation ?>

<div class="container-fluid">
    <h2>Order Management Dashboard</h2>
    <div class="toast-notification-container" id="toastNotificationContainer"></div>

    <?php
    if ($orders_result && mysqli_num_rows($orders_result) > 0) {
        $orders = [];
        while ($row = mysqli_fetch_assoc($orders_result)) {
            // Group products by order_id
            $orders[$row['order_id']]['order_details'] = [
                'total_price' => $row['total_price'],
                'order_date' => $row['order_date'],
                'order_status' => $row['order_status'],
                'customer_name' => $row['customer_name'],
                'customer_email' => $row['customer_email'],
            ];
            $orders[$row['order_id']]['products'][] = [
                'product_name' => $row['product_name'],
                'quantity' => $row['quantity'],
                'product_image' => $row['product_image'], // Corrected key to product_image
            ];
        }

        foreach ($orders as $order_id => $data) {
            $order_details = $data['order_details'];
            $products = $data['products'];
    ?>
            <div class="order-card">
                <div class="order-header">
                    <h5>Order ID: #<?php echo htmlspecialchars($order_id); ?></h5>
                    <span class="order-status status-<?php echo htmlspecialchars($order_details['order_status']); ?>">
                        <?php echo htmlspecialchars($order_details['order_status']); ?>
                    </span>
                </div>
                <div class="order-info">
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order_details['customer_name']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo date("F j, Y, g:i a", strtotime($order_details['order_date'])); ?></p>
                </div>

                <h6>Products:</h6>
                <?php foreach ($products as $product) { ?>
                    <div class="product-details">
                       <img src="images/<?php echo htmlspecialchars($product['product_image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <div class="product-name-qty">
                            <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>
                            <span>Quantity: <?php echo htmlspecialchars($product['quantity']); ?></span>
                        </div>
                    </div>
                <?php } ?>

                <div class="total-amount">
                    Total Amount: ₹<?php echo number_format($order_details['total_price'], 2); ?>
                </div>

                <div class="actions text-end mt-3">
                    <?php if ($order_details['order_status'] == 'Pending') { ?>
                        <form action="admin_orders.php" method="post" style="display: inline-block;">
                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                            <input type="hidden" name="action" value="accept">
                            <button type="submit" class="btn btn-success"><i class="fas fa-check-circle me-1"></i> Accept Order</button>
                        </form>
                        <form action="admin_orders.php" method="post" style="display: inline-block;">
                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit" class="btn btn-danger"><i class="fas fa-times-circle me-1"></i> Cancel Order</button>
                        </form>
                    <?php } elseif ($order_details['order_status'] == 'Accepted' || $order_details['order_status'] == 'Dispatched') { ?>
                        <form action="admin_orders.php" method="post" style="display: inline-block;">
                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                            <div class="input-group">
                                <select class="form-select" name="new_status_action">
                                    <option value="">Update Status</option>
                                    <?php if ($order_details['order_status'] == 'Accepted') { ?>
                                        <option value="dispatch">Dispatch</option>
                                    <?php } ?>
                                    <?php if ($order_details['order_status'] == 'Accepted' || $order_details['order_status'] == 'Dispatched') { ?>
                                        <option value="deliver">Mark as Delivered</option>
                                    <?php } ?>
                                    <option value="cancel_accepted">Cancel Order (Accepted/Dispatched)</option>
                                </select>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    <?php } else { ?>
                        <button type="button" class="btn btn-secondary" disabled>Actions not available (<?php echo htmlspecialchars($order_details['order_status']); ?>)</button>
                    <?php } ?>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<p class='text-center mt-5 fs-4 text-muted'>No orders found.</p>";
    }
    ?>
</div>

<script>
    // Function to show toast notification (copied from product.php)
    function showToast(message, type = 'success') {
        const container = document.getElementById('toastNotificationContainer');
        const toast = document.createElement('div');
        toast.classList.add('toast-notification', type);
        toast.innerHTML = `
            <span>${message}</span>
            <button class="close-btn">&times;</button>
        `;
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        const timeoutId = setTimeout(() => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => toast.remove());
        }, 3000);

        toast.querySelector('.close-btn').addEventListener('click', () => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => toast.remove());
            clearTimeout(timeoutId);
        });
    }

    // Handle messages from PHP GET parameters for status updates
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const statusUpdate = urlParams.get('status_update');
        const action = urlParams.get('action'); // This will now contain 'accepted', 'cancelled', 'dispatched', 'delivered'
        const orderId = urlParams.get('order_id');

        if (statusUpdate) {
            let messageText = '';
            let messageType = '';

            if (statusUpdate === 'success') {
                messageType = 'success';
                if (action === 'accepted') {
                    messageText = `Order #${orderId} has been successfully Accepted!`;
                } else if (action === 'cancelled') {
                    messageText = `Order #${orderId} has been successfully Cancelled.`;
                } else if (action === 'dispatched') {
                    messageText = `Order #${orderId} has been marked as Dispatched!`;
                } else if (action === 'delivered') {
                    messageText = `Order #${orderId} has been marked as Delivered!`;
                }
            } else if (statusUpdate === 'error') {
                messageType = 'error';
                messageText = `Failed to ${action} order #${orderId}. Please try again.`;
            }

            if (messageText) {
                showToast(messageText, messageType);
            }

            // Clean up URL parameters
            urlParams.delete('status_update');
            urlParams.delete('action');
            urlParams.delete('order_id');
            const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
            window.history.replaceState({}, document.title, newUrl);
        }
    });
</script>
</body>
</html>